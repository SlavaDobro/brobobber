<script>
  // A model page (client edits 2.0): photos of every build on this model first, a switch between
  // the builds, then one list of what the workshop can do with the model.
  import { base } from '$app/paths'
  import { X, ChevronLeft, ChevronRight, Check, ArrowRight, ArrowUpRight } from '@lucide/svelte'
  import Photo from '$lib/site/Photo.svelte'
  import Odometer from '$lib/site/Odometer.svelte'
  import ModelCard from '$lib/site/ModelCard.svelte'
  import { photoSrc, plural, cardStyle } from '$lib/site/data.js'
  import { stock } from '$lib/site/stock.js'
  import { seoTexts } from '$lib/site/seo.js'
  import videos from '$lib/site/videos.json'

  let { data } = $props()
  let model = $derived(data.model)
  let multi = $derived(model.builds.length > 1)
  /** The build picked in the switch; '' shows the best photos of all of them. */
  let pick = $derived(data.pick)
  let build = $derived(model.builds.find(b => b.slug === pick) ?? (multi ? undefined : model.builds[0]))
  let photos = $derived(build ? build.gallery : model.gallery)

  // The opening row: as many photos as it takes to fill the width, each one whole.
  let opening = $derived.by(() => {
    const row = []
    let sum = 0
    for (const photo of photos) {
      row.push(photo)
      sum += photo.w / photo.h
      if (sum >= 2.1 || row.length === 3) break
    }
    return { row, sum }
  })
  let rest = $derived(photos.slice(opening.row.length))

  const brandless = (/** @type {string} */ name) => name.replace(/^(Harley-Davidson|Triumph|Suzuki|Yamaha|Indian|BMW) /, '')
  let short = $derived(brandless(model.name))
  let builds = $derived(model.builds.length)
  let meta = $derived(`${builds} ${plural(builds, ['проект', 'проекта', 'проектов'])} в мастерской, ${model.photos} фото.`)
  let clip = $derived(build?.post ? videos.find(v => v.post === build.post) : undefined)
  let tuningTitle = $derived(multi || model.tuning.length > 1 ? `Что можно сделать с ${short}` : 'Что сделали')
  // What the address stands for: a build opened by its own address, or the model.
  /** @type {{ slug: string, name: string, works?: string[], seo?: { title: string, description: string } | null } | undefined} */
  let own = $derived(data.pick ? model.builds.find(b => b.slug === data.pick) : multi ? model : model.builds[0])
  // On a build's address the heading follows the switch; on the model page it stays the model's name.
  let heading = $derived(data.pick && build ? build.name : model.name)
  let subject = $derived(data.pick && own ? own.name : model.name)
  let facts = $derived(data.pick && own?.works?.length ? own.works : model.tuning.flatMap(([, items]) => items))
  let title = $derived(own?.seo?.title || seoTexts[own?.slug ?? '']?.title || `${subject} — проекты и тюнинг в Brobobber`)
  let description = $derived(own?.seo?.description || seoTexts[own?.slug ?? '']?.description
    || `${subject} в мастерской Brobobber: ${data.pick ? 'фото проекта.' : meta.toLowerCase()} ${facts.slice(0, 3).map(fact => fact.replace(/\.$/, '')).join('. ')}.`.slice(0, 300))
  // Bikes of this model on sale now.
  let key = $derived(short.split(' ')[0])
  let onSale = $derived(stock.filter(bike => bike.status === 'sale' && (bike.name.includes(key) || (key === 'Sportster' && /Forty/.test(bike.name)))))
  const money = (/** @type {number} */ n) => !n ? 'цена по запросу' : n.toLocaleString('ru-RU').replace(/\s/g, ' ') + ' ₽'

  /** The switch is made of links, so every build can be found and opened in a new tab; a plain click
   *  changes the photos in place. @param {MouseEvent} e @param {string} slug */
  function choose(e, slug) {
    if (e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return
    e.preventDefault()
    pick = slug
  }

  /** @type {HTMLDialogElement} */ let viewer
  let shown = $state(0)
  /** @param {number} i */
  function open(i) { shown = i; viewer.showModal() }
  /** @param {number} d */
  function step(d) { shown = (shown + d + photos.length) % photos.length }
  /** @param {KeyboardEvent} e */
  function onkeydown(e) { if (e.key === 'ArrowRight') step(1); if (e.key === 'ArrowLeft') step(-1) }
</script>

<svelte:head>
  <title>{title}</title>
  <meta name="description" content={description} />
</svelte:head>

<section class="project-hero">
  <div class="wrap top">
    <nav class="crumbs" aria-label="Вы здесь"><a href="{base}/">Главная</a><span>/</span><a href="{base}/proekty">Проекты</a><span>/</span></nav>
    <h1 class="h1">{heading}</h1>
    <p class="meta">{meta}</p>
    {#if multi}
      <div class="builds" role="group" aria-label="Проекты на этой модели">
        <a class:on={!pick} aria-current={!pick ? 'true' : undefined} href={`${base}/proekty/${model.slug}`} onclick={e => choose(e, '')}>Лучшие фото</a>
        {#each model.builds as item}
          <a class:on={pick === item.slug} aria-current={pick === item.slug ? 'true' : undefined} href={`${base}/proekty/${item.slug}`} onclick={e => choose(e, item.slug)}>{brandless(item.name)}<i>{item.gallery.length}</i></a>
        {/each}
      </div>
    {/if}
  </div>
  {#key photos}
    {#if opening.row.length}
      <div class="cover-row" style={`--sum:${opening.sum}`}>
        {#each opening.row as photo, i}
          <button style={`--a:${photo.w / photo.h}`} onclick={() => open(i)} aria-label={`Фото ${i + 1} на весь экран`}>
            <Photo base={photo.src} alt={i === 0 ? (build?.name ?? model.name) : `${build?.name ?? model.name}, фото ${i + 1}`} sizes="50vw" eager w={photo.w} h={photo.h} />
          </button>
        {/each}
      </div>
    {/if}
  {/key}
</section>

{#if build && (build.story?.length || build.post) || model.note}
  <section class="section story-block">
    <div class="wrap two">
      <h2 class="h2">{build && multi ? brandless(build.name) : 'О проекте'}</h2>
      <div class="story">
        {#each build?.story ?? [] as paragraph, i}<p class:first={i === 0}>{paragraph}</p>{/each}
        {#if model.note && (!build || !multi)}<p class:first={!build?.story?.length}>{model.note}</p>{/if}
        {#if build?.post}<a class="link-steel" href={build.post} target="_blank" rel="noopener">Пост о проекте в Telegram-канале <ArrowUpRight size={14} /></a>{/if}
        {#if clip}
          <!-- svelte-ignore a11y_media_has_caption -->
          <video class="clip" src={`${base + clip.src}#t=0.6`} controls playsinline preload="metadata"></video>
        {/if}
      </div>
    </div>
  </section>
{/if}

{#if rest.length}
  <section class="section photos">
    <div class="wrap">
      {#key photos}
        <ul class="gallery">
          {#each rest as photo, i}
            <li>
              <button onclick={() => open(i + opening.row.length)} aria-label={`Фото ${i + opening.row.length + 1} из ${photos.length}`}>
                <Photo base={photo.src} alt={`${build?.name ?? model.name}, фото ${i + opening.row.length + 1}`} sizes="(max-width: 700px) 50vw, 25vw" w={photo.w} h={photo.h} />
              </button>
            </li>
          {/each}
        </ul>
      {/key}
    </div>
  </section>
{/if}

{#if model.specs.length}
  <section class="section specs">
    <div class="wrap grid3">
      {#each model.specs as [value, unit, label]}<Odometer {value} {unit} {label} />{/each}
    </div>
  </section>
{/if}

{#if model.tuning.length}
  <section class="section">
    <div class="wrap two">
      <div class="sticky">
        <h2 class="h2">{tuningTitle}</h2>
        <p class="muted">
          {#if multi || model.tuning.length > 1}Всё это мы уже делали на {short}. Выберите, что нравится на фото, и обсудим ваш мотоцикл.{:else}Полный список работ по мотоциклу, как его записали мастера.{/if}
        </p>
        <a class="btn btn-signal" href="#zayavka">Обсудить мой {short}</a>
      </div>
      <div class="tuning">
        {#each model.tuning as [group, items]}
          <div class="group">
            {#if group}<h3>{group}</h3>{/if}
            <ul class="works">
              {#each items as work}<li><span class="n" aria-hidden="true"></span><span>{work}</span><Check size={16} /></li>{/each}
            </ul>
          </div>
        {/each}
      </div>
    </div>
  </section>
{/if}

{#if onSale.length}
  <section class="section sale">
    <div class="wrap">
      <a class="sale-strip" href="{base}/v-nalichii">
        <span class="sale-label">Сейчас в продаже</span>
        <span class="sale-list">{#each onSale as bike}<span>{bike.name}, {bike.year} · {money(bike.price)}</span>{/each}</span>
        <ArrowRight size={20} />
      </a>
    </div>
  </section>
{/if}

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <h2 class="h2">Другие модели</h2>
      <a class="next" href={`${base}/proekty/${data.next.slug}`}>Следующая: {data.next.name}<ArrowRight size={18} /></a>
    </div>
    <ul class="justified fill">{#each data.more as item}<li style={cardStyle(item)}><ModelCard model={item} /></li>{/each}</ul>
  </div>
</section>

<dialog class="viewer" bind:this={viewer} {onkeydown} aria-label="Просмотр фото">
  {#if photos[shown]}
    <img src={photoSrc(photos[shown].src).src} alt={`${build?.name ?? model.name}, фото ${shown + 1}`} />
  {/if}
  <p class="counter">{shown + 1} / {photos.length}</p>
  <button class="close" aria-label="Закрыть" onclick={() => viewer.close()}><X size={22} /></button>
  <button class="prev" aria-label="Предыдущее фото" onclick={() => step(-1)}><ChevronLeft size={26} /></button>
  <button class="nextb" aria-label="Следующее фото" onclick={() => step(1)}><ChevronRight size={26} /></button>
</dialog>

<style>
  .project-hero { padding-top: calc(var(--header) + clamp(32px, 5vw, 72px)); }
  .top { display: grid; gap: 18px; padding-bottom: clamp(28px, 4vw, 48px); }
  .crumbs { display: flex; gap: 8px; font-size: 14px; color: var(--concrete); }
  .crumbs a:hover { color: var(--paper); }
  .h1 { max-width: 22ch; text-wrap: balance; }
  .meta { color: var(--concrete); font-size: 17px; }
  /* The build switch: one row of plain tabs with the photo count. */
  .builds { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
  .builds a { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; padding: 8px 14px; border: 1px solid var(--rule); border-radius: 100px; font-size: 14px; color: var(--concrete); transition: color .2s, border-color .2s, background-color .2s; }
  .builds a:hover { color: var(--paper); border-color: #ebebea59; }
  .builds a.on { color: var(--asphalt); background: var(--paper); border-color: var(--paper); }
  .builds i { font-style: normal; font-size: 12px; font-variant-numeric: tabular-nums; }
  /* Justified row: the height is what lets all the photos fit the width at their own proportions. */
  .cover-row { display: flex; justify-content: center; gap: 6px; padding-inline: var(--gutter);
    height: min(80vh, calc((var(--page-w, 100vw) - 2 * var(--gutter) - 12px) / var(--sum))); }
  .cover-row button { flex: none; height: 100%; aspect-ratio: var(--a); overflow: hidden; border-radius: 4px; cursor: zoom-in; }
  .cover-row :global(img) { width: 100%; height: 100%; object-fit: cover; animation: rollup 1.2s var(--ease) both; }
  .cover-row button:nth-child(2) :global(img) { animation-delay: .12s; }
  .cover-row button:nth-child(3) :global(img) { animation-delay: .24s; }
  @keyframes rollup { from { clip-path: inset(0 0 100% 0); transform: scale(1.08); } to { clip-path: inset(0 0 0 0); transform: scale(1); } }
  .photos { padding-top: 16px; }
  .grid3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; }
  .specs { padding: clamp(48px, 6vw, 80px) 0; }
  .two { display: grid; grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); gap: clamp(28px, 5vw, 80px); align-items: start; }
  .sticky { position: sticky; top: calc(var(--header) + 32px); display: grid; gap: 18px; justify-items: start; }
  .story { display: grid; gap: 18px; max-width: 64ch; justify-items: start; }
  .story p { font-size: 18px; line-height: 1.65; color: #ebebead9; }
  .story p.first { font-size: clamp(20px, 1.8vw, 24px); color: var(--paper); }
  .story .link-steel { display: inline-flex; align-items: center; gap: 6px; }
  .story .clip { width: min(100%, 320px); aspect-ratio: 9 / 16; border-radius: 6px; background: var(--asphalt-2); object-fit: cover; margin-top: 8px; }
  .tuning { display: grid; gap: clamp(28px, 3vw, 40px); }
  .group h3 { font-family: var(--display); font-weight: 700; font-stretch: 108%; font-size: 13px; letter-spacing: .14em; text-transform: uppercase; color: var(--signal); margin-bottom: 6px; }
  .works li { display: grid; grid-template-columns: 18px 1fr 18px; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--rule); font-size: 17px; align-items: start; }
  .works .n { width: 11px; height: 10px; margin-top: 8px; background: var(--signal); clip-path: polygon(25% 0, 75% 0, 100% 50%, 75% 100%, 25% 100%, 0 50%); }
  .works :global(svg) { color: var(--steel); margin-top: 4px; }
  .gallery { columns: 4 240px; column-gap: 14px; }
  .gallery li { break-inside: avoid; margin-bottom: 14px; }
  .gallery button { display: block; width: 100%; overflow: hidden; border-radius: 4px; cursor: zoom-in; }
  .gallery :global(img) { width: 100%; height: auto; transition: transform .6s var(--ease); }
  .gallery button:hover :global(img) { transform: scale(1.04); }
  .sale { padding: 0; }
  .sale-strip { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 20px; align-items: center; padding: 20px 24px; border: 1px solid var(--signal); border-radius: 4px; background: linear-gradient(90deg, #d23f2a1a, transparent 70%); color: var(--paper); }
  .sale-label { font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: var(--signal); }
  .sale-list { display: grid; gap: 4px; font-size: 16px; }
  .sale-strip :global(svg) { transition: transform .25s var(--ease); }
  .sale-strip:hover :global(svg) { transform: translateX(3px); }
  .next { display: inline-flex; align-items: center; gap: 8px; color: var(--steel); }
  .viewer { width: 100vw; height: 100vh; max-width: none; max-height: none; margin: 0; padding: 0; border: 0; background: #0f100ef2; color: var(--paper); }
  .viewer::backdrop { background: transparent; }
  .viewer[open] { display: grid; place-items: center; }
  .viewer img { max-width: 92vw; max-height: 86vh; object-fit: contain; }
  .viewer button { position: absolute; width: 52px; height: 52px; display: grid; place-items: center; border-radius: 50%; background: #131313cc; border: 1px solid var(--rule); }
  .close { top: 20px; right: 20px; }
  .prev { left: 20px; top: 50%; margin-top: -26px; }
  .nextb { right: 20px; top: 50%; margin-top: -26px; }
  .counter { position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%); font-size: 14px; color: var(--concrete); }
  @media (prefers-reduced-motion: reduce) {
    .cover-row :global(img) { animation: none; }
    .gallery :global(img), .builds a { transition: none; }
  }
  @media (max-width: 860px) {
    .two { grid-template-columns: 1fr; }
    .sticky { position: static; }
    .grid3 { grid-template-columns: 1fr; }
    /* Phones: the build tabs scroll sideways in one row instead of stacking up. */
    .builds { flex-wrap: nowrap; overflow-x: auto; margin-inline: calc(-1 * var(--gutter)); padding-inline: var(--gutter); scrollbar-width: none; }
    .builds a { flex: none; }
    /* The first photo across the width, the others share one row at equal height. */
    .cover-row { flex-wrap: wrap; height: auto; }
    .cover-row button { flex: var(--a) 1 0; min-width: 0; height: auto; }
    .cover-row button:first-child { flex-basis: 100%; }
    .gallery { columns: 2; column-gap: 10px; }
    .gallery li { margin-bottom: 10px; }
    .sale-strip { grid-template-columns: minmax(0, 1fr) auto; }
    .sale-label { grid-column: 1 / -1; }
  }
</style>
