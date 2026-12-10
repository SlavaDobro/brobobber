// How the Svelte site becomes the WordPress front end: which modules are replaced, which lines of
// the pages are pointed at WordPress content, and which texts become editable in the admin.
import { createHash } from 'node:crypto'
import { readFileSync } from 'node:fs'
import path from 'node:path'
import { parse } from 'svelte/compiler'

const root = process.cwd().replace(/\\/g, '/')
const app = `${root}/wordpress/app`

const replaced = {
  'src/lib/site/data.js': 'data.js', 'src/lib/site/faq.js': 'faq.js', 'src/lib/site/stock.js': 'stock.js',
  'src/lib/site/videos.json': 'videos.js', 'src/lib/site/photo-widths.json': 'photo-widths.js', 'src/lib/site/RequestForm.svelte': 'RequestForm.svelte',
  'src/lib/site/models.js': 'models.js',
}
const kit = { '$app/paths': 'paths.js', '$app/state': 'state.js', '$app/navigation': 'navigation.js', 'bb-texts': 'texts.js' }

/** @param {'client' | 'php' | 'node'} target */
export function aliases(target) {
  return {
    name: 'bb-aliases',
    enforce: 'pre',
    resolveId(source, importer) {
      if (source === 'bb') return target === 'php' ? { id: 'bb', external: true } : `${app}/bb.${target}.js`
      if (kit[source]) return `${app}/${kit[source]}`
      const from = (importer ?? '').replace(/\\/g, '/').split('?')[0]
      if (/@lucide\/svelte\/dist\/icons\//.test(from) && /\/Icon\.svelte$/.test(source)) return `${app}/Icon.svelte`
      let file = null
      if (source.startsWith('$lib/')) file = `${root}/src/lib/${source.slice(5)}`
      else if (source.startsWith('.') && from) file = path.posix.join(path.posix.dirname(from), source)
      if (!file || !file.startsWith(root + '/')) return null
      const rel = file.slice(root.length + 1)
      // The form's own "./data.js" and friends live next to it under src/lib/site.
      if (replaced[rel]) return `${app}/${replaced[rel]}`
      if (source.startsWith('$lib/')) return file
      return null
    },
  }
}

/* ---------- Lines pointed at WordPress content ---------- */
const site = 'src/lib/site/', routes = 'src/routes/'
const useBb = code => code.replace('<script>', "<script>\n  import { bb } from 'bb'")
const usePhotos = code => code.replace('<script>', "<script>\n  import { photoSrc } from './data.js'")
const patches = {
  [routes + '+page.svelte']: [[/const showcase = \[[\s\S]*?\n  \]/, 'const showcase = bb.showcase'], useBb],
  [routes + 'uslugi/+page.svelte']: [[/const works = \[[^\]]*\]/, 'const works = bb.tiles'], useBb],
  [routes + 'process/+page.svelte']: [[/const short = \[[^\]]*\]/, 'const short = process.map(step => step.short || step.title)']],
  [routes + 'proekty/[slug]/+page.svelte']: [[/let clip = [^\n]*/, 'let clip = $derived(build?.clip)'], ['base + clip.src', 'clip.src']],
  [routes + 'uslugi/[slug]/+page.svelte']: [[/let clip = [^\n]*/, 'let clip = $derived(service.clip)'], ['base + clip.src', 'clip.src']],
  [routes + '+layout.svelte']: [["import { onNavigate } from '$app/navigation'", "import { onNavigate, initNavigation } from '$app/navigation'"],
    ['  onNavigate(navigation', '  $effect(() => { initNavigation(shutter) })\n\n  onNavigate(navigation']],
  [site + 'Shutter.svelte']: [['<div class="door"', '<div class="door" data-door']],
  [site + 'VideoReel.svelte']: [[/base \+ video\./g, 'video.']],
  // "Идея — мотоцикл": the bikes, their drawings and photos are chosen in the admin ("Слайдеры и модельный ряд").
  [site + 'IdeaSlider.svelte']: [[/const bikes = \[[\s\S]*?\n  \]/, 'const bikes = bb.idea.map(b => ({ ...b, drawing: photoSrc(b.drawing), bike: photoSrc(b.bike), thumb: photoSrc(b.thumb).src }))'],
    [/const set = \(key, kind\) => [^\n]*/, 'const set = (b, kind) => b[kind].srcset'], ['set(bikes[i].key, kind)', 'set(bikes[i], kind)'],
    ["src={`${dir}/${bike.key}-drawing-1320.webp`} srcset={set(bike.key, 'drawing')}", "src={bike.drawing.src} srcset={set(bike, 'drawing')}"],
    ["src={`${dir}/${bike.key}-bike-1320.webp`} srcset={set(bike.key, 'bike')}", "src={bike.bike.src} srcset={set(bike, 'bike')}"],
    ['src={`${dir}/${b.key}-thumb.webp`}', 'src={b.thumb}'], code => code.replace(/(<a class="project"[^\n]*<\/a>)/, '{#if bike.slug}$1{/if}'), useBb, usePhotos],
  // The Sportster switch and the list of models on the home and motorcycles pages, from the admin.
  [site + 'ModelRange.svelte']: [[/const builds = \[[\s\S]*?\n  \]/, 'const builds = bb.range.builds'], [/const range = \[[\s\S]*?\n  \]/, 'const range = bb.range.groups'], useBb],
  [site + 'Logo.svelte']: [['{base}/images/logo/', '{assets}/images/logo/'], [/import \{ base \} from '\$app\/paths'/, "import { base, assets } from '$app/paths'"]],
  // The film and its poster live in the media library and can be replaced; the teaser and chapter frames belong to the theme.
  [site + 'PromoFilm.svelte']: [['src="{base}/video/promo-1.mp4" poster="{base}/video/promo-1.webp"', 'src={bb.promo.src} poster={bb.promo.poster}'],
    [/const chapters = \[[\s\S]*?\n  \]/, 'const chapters = bb.promo.chapters'],
    [/\{base\}\/video\/promo-teaser/g, '{assets}/video/promo-teaser'], ['${base}/video/${c.thumb}.webp', '${c.thumb}'],
    [/import \{ base \} from '\$app\/paths'/, "import { base, assets } from '$app/paths'"], useBb],
  [site + 'ServiceBike.svelte']: [[/\{base\}\{photo\}/g, '{assets}{photo}'], [/import \{ base \} from '\$app\/paths'/, "import { base, assets } from '$app/paths'"]],
}

/* ---------- Editable texts ---------- */
const pages = {
  '+page.svelte': 'Главная', 'o-nas/+page.svelte': 'О нас', 'uslugi/+page.svelte': 'Услуги', 'uslugi/[slug]/+page.svelte': 'Страница услуги',
  'motocikly/+page.svelte': 'Мотоциклы', 'motocikly/[slug]/+page.svelte': 'Страница стиля', 'proekty/+page.svelte': 'Наши проекты',
  'proekty/[slug]/+page.svelte': 'Страница проекта', 'v-nalichii/+page.svelte': 'В наличии', 'process/+page.svelte': 'Процесс',
  'kontakty/+page.svelte': 'Контакты', '+layout.svelte': 'Общее', 'garantiya/+page.svelte': 'Гарантия', '+error.svelte': 'Ошибка 404',
}
const blocks = {
  Header: 'Шапка и меню', Footer: 'Подвал', MapBlock: 'Карта', RequestForm: 'Форма заявки', StockTeaser: 'Блок «В наличии» на главной', WhyPlates: 'Блок преимуществ',
  IdeaSlider: 'Слайдер «идея — мотоцикл»', ServiceBike: 'Схема мотоцикла', ServiceIndex: 'Список услуг', ProcessRoad: 'Этапы (тахометр)', Reviews: 'Отзывы', HeroPhoto: 'Первый экран',
  PromoFilm: 'Промо-ролик', ModelRange: 'Линейка моделей', ModelCard: 'Карточка модели', PriceTag: 'Ценник',
  PageHero: 'Шапки страниц', PhotoCredit: 'Подпись к фото стиля', PhotoSlides: 'Слайдер проектов на главной', ProjectCard: 'Карточка проекта',
  ProjectRail: 'Карусель проектов', VideoReel: 'Ролики мастерской',
}
// Lists of texts inside the scripts: only their values, never keys.
const lists = new Set(['inHouse', 'passport', 'fobs', 'lines', 'stamps', 'kinds', 'estimate', 'legs', 'steps', 'history', 'clauses', 'questions'])
const skipProps = new Set(['size', 'tone', 'icon', 'href', 'key', 'slug'])
const cyrillic = /[А-Яа-яЁё]{2}/

export const catalogue = {}
const hash = text => createHash('md5').update(text).digest('hex').slice(0, 8)

function textify(code, group) {
  const ast = parse(code, { modern: true })
  const edits = []
  const keyFor = text => {
    const key = `${hash(group)}.${hash(text)}`
    ;(catalogue[group] ??= {})[key] = text
    return key
  }
  const call = text => `bbText(${JSON.stringify(keyFor(text))}, ${JSON.stringify(text)})`
  const walk = (node, parents) => {
    if (!node || typeof node !== 'object') return
    if (Array.isArray(node)) { for (const x of node) walk(x, parents); return }
    if (node.type === 'Text' && !parents.some(p => p.type === 'Attribute') && cyrillic.test(node.data)) {
      const raw = code.slice(node.start, node.end)
      const lead = raw.match(/^\s*/)[0], trail = raw.match(/\s*$/)[0]
      edits.push([node.start, node.end, `${lead}{${call(node.data.trim().replace(/\s+/g, ' '))}}${trail}`])
      return
    }
    if (node.type === 'Attribute' && ['content', 'alt', 'title', 'placeholder'].includes(node.name) && Array.isArray(node.value) && node.value.length === 1 && node.value[0].type === 'Text' && cyrillic.test(node.value[0].data)) {
      edits.push([node.start, node.end, `${node.name}={${call(node.value[0].data)}}`])
      return
    }
    if (['Script', 'StyleSheet'].includes(node.type)) return
    for (const k of Object.keys(node)) if (!['type', 'start', 'end', 'parent', 'loc', 'name_loc', 'metadata'].includes(k)) walk(node[k], [...parents, node])
  }
  walk(ast.fragment, [])
  const literals = (node, prop) => {
    if (!node || typeof node !== 'object') return
    if (Array.isArray(node)) { for (const x of node) literals(x, prop); return }
    if (node.type === 'Property') { if (!skipProps.has(node.key.name)) literals(node.value, node.key.name); return }
    if (node.type === 'Literal' && typeof node.value === 'string' && cyrillic.test(node.value)) { edits.push([node.start, node.end, call(node.value)]); return }
    if (['ArrayExpression', 'ObjectExpression'].includes(node.type)) for (const k of ['elements', 'properties']) literals(node[k], prop)
  }
  for (const st of ast.instance?.content.body ?? []) if (st.type === 'VariableDeclaration') for (const d of st.declarations) if (lists.has(d.id.name)) literals(d.init)
  if (!edits.length) return code
  edits.sort((a, b) => b[0] - a[0])
  for (const [start, end, text] of edits) code = code.slice(0, start) + text + code.slice(end)
  const add = "import { bbText } from 'bb-texts'"
  return code.includes('<script>') ? code.replace('<script>', `<script>\n  ${add}`) : `<script>\n  ${add}\n</script>\n${code}`
}

export function sources() {
  const missing = []
  return {
    name: 'bb-sources',
    enforce: 'pre',
    load(id) {
      const file = id.replace(/\\/g, '/').split('?')[0]
      if (!file.startsWith(root + '/') || !file.endsWith('.svelte') || id.includes('?')) return null
      const rel = file.slice(root.length + 1)
      if (!rel.startsWith('src/') && rel !== 'wordpress/app/RequestForm.svelte') return null
      let code = readFileSync(file, 'utf8').replace(/\r\n/g, '\n')
      for (const patch of patches[rel] ?? []) {
        const before = code
        code = typeof patch === 'function' ? patch(code) : code.replace(patch[0], () => patch[1])
        if (before === code) missing.push(`${rel}: ${patch}`)
      }
      if (missing.length) this.error('Not found in the site, update wordpress/tools/sources.mjs: ' + missing.join('; '))
      const name = path.posix.basename(file, '.svelte')
      const group = rel.startsWith(routes) ? pages[rel.slice(routes.length)] : blocks[name]
      return group ? textify(code, group) : code
    },
  }
}
