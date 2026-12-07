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
const patches = {
  [routes + '+page.svelte']: [[/const showcase = \[[\s\S]*?\n  \]/, 'const showcase = bb.showcase'], useBb],
  [routes + 'uslugi/+page.svelte']: [[/const works = \[[^\]]*\]/, 'const works = bb.tiles'], useBb],
  [routes + 'process/+page.svelte']: [[/const short = \[[^\]]*\]/, 'const short = process.map(step => step.short || step.title)']],
  [routes + 'proekty/[slug]/+page.svelte']: [[/let clip = [^\n]*/, 'let clip = $derived(project.clip)'], ['base + clip.src', 'clip.src']],
  [routes + 'uslugi/[slug]/+page.svelte']: [[/let clip = [^\n]*/, 'let clip = $derived(service.clip)'], ['base + clip.src', 'clip.src'],
    ['{clip.title}. Ролик из нашего Telegram-канала.', '{clip.title}']],
  [routes + '+layout.svelte']: [["import { onNavigate } from '$app/navigation'", "import { onNavigate, initNavigation } from '$app/navigation'"],
    ['  onNavigate(navigation', '  $effect(() => { initNavigation(shutter) })\n\n  onNavigate(navigation']],
  [site + 'Shutter.svelte']: [['<div class="door"', '<div class="door" data-door']],
  [site + 'VideoReel.svelte']: [[/base \+ video\./g, 'video.']],
  [site + 'IdeaSlider.svelte']: [['`${base}/images/idea`', '`${assets}/images/idea`'], [/import \{ base \} from '\$app\/paths'/, "import { base, assets } from '$app/paths'"]],
  [site + 'ServiceBike.svelte']: [[/\{base\}\{photo\}/g, '{assets}{photo}'], [/import \{ base \} from '\$app\/paths'/, "import { base, assets } from '$app/paths'"]],
}

/* ---------- Editable texts ---------- */
const pages = {
  '+page.svelte': 'Главная', 'o-nas/+page.svelte': 'О нас', 'uslugi/+page.svelte': 'Услуги', 'uslugi/[slug]/+page.svelte': 'Страница услуги',
  'motocikly/+page.svelte': 'Мотоциклы', 'motocikly/[slug]/+page.svelte': 'Страница стиля', 'proekty/+page.svelte': 'Наши проекты',
  'proekty/[slug]/+page.svelte': 'Страница проекта', 'v-nalichii/+page.svelte': 'В наличии', 'process/+page.svelte': 'Процесс',
  'kontakty/+page.svelte': 'Контакты', '+error.svelte': 'Ошибка 404',
}
const blocks = {
  Header: 'Шапка и меню', Footer: 'Подвал', MapBlock: 'Карта', RequestForm: 'Форма заявки', StockTeaser: 'Блок «В наличии» на главной', WhyPlates: 'Блок преимуществ',
  IdeaSlider: 'Слайдер «идея — мотоцикл»', ServiceBike: 'Схема мотоцикла', ServiceIndex: 'Список услуг', ProcessRoad: 'Этапы (тахометр)', Reviews: 'Отзывы', HeroDoor: 'Первый экран',
}
// Lists of texts inside the scripts: only their values, never keys.
const lists = new Set(['inHouse', 'passport', 'fobs', 'lines', 'stamps', 'kinds', 'estimate', 'legs', 'steps'])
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
    if (node.type === 'Attribute' && node.name === 'content' && Array.isArray(node.value) && node.value.length === 1 && node.value[0].type === 'Text' && cyrillic.test(node.value[0].data)) {
      edits.push([node.start, node.end, `content={${call(node.value[0].data)}}`])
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
