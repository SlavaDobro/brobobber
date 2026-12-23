<script>
  // The archive by model (client edits 2.0): a registry board with the totals on instrument drums;
  // the model with the most builds as the cover story; filters as chrome tank emblems (makes) and
  // stamped tags (styles); then one card per model with the best photos and its tuning list inside.
  import { base } from '$app/paths'
  import { flip } from 'svelte/animate'
  import { fade } from 'svelte/transition'
  import Photo from '$lib/site/Photo.svelte'
  import Odometer from '$lib/site/Odometer.svelte'
  import ProcessRoad from '$lib/site/ProcessRoad.svelte'
  import Faq from '$lib/site/Faq.svelte'
  import ModelCard from '$lib/site/ModelCard.svelte'
  import { ArrowRight, Wrench } from '@lucide/svelte'
  import { projects, styles, cardStyle, plural, photoAspect } from '$lib/site/data.js'
  import { models } from '$lib/site/models.js'

  const brands = [...new Set(models.map(m => m.brand))]
  const usedStyles = styles.filter(s => models.some(m => m.styles.includes(s.slug)))
  // Cover story: the model with the most builds, on a wide shot with the whole bike.
  const cover = [...models].sort((a, b) => b.builds.length - a.builds.length)[0]
  const coverPhoto = (cover.gallery.find(g => photoAspect(g.src) >= 1.25) ?? cover.gallery[0]).src
  const coverPoints = cover.tuning.map(([, items]) => items[0]).slice(0, 4)
  let brand = $state('')
  let style = $state('')
  let shown = $derived(models.filter(m => (!brand || m.brand === brand) && (!style || m.styles.includes(style))))
  const count = (/** @type {number} */ n, /** @type {[string, string, string]} */ forms) => `${n} ${plural(n, forms)}`
</script>

<svelte:head>
  <title>Проекты по моделям — Brobobber</title>
  <meta name="description" content="Проекты мастерской Brobobber по моделям: Harley-Davidson Sportster, Triumph Bonneville, Fat Boy, V-Rod, Rocket 3 R и другие. Фото сборок и список тюнинга для каждой модели." />
</svelte:head>

<section class="archive">
  <div class="wrap">
    <nav class="crumbs" aria-label="Вы здесь"><a href="{base}/">Главная</a><span aria-hidden="true">/</span></nav>
    <div class="intro">
      <div>
        <span class="kicker">Примеры работ</span>
        <h1 class="h1">Наши лучшие проекты</h1>
        <p class="lead">За 10 с лишним лет мы сделали больше 100 проектов. Здесь собраны лучшие из них по моделям. Внутри фото мотоциклов и список того, что мы делали с каждой моделью.</p>
      </div>
      <div class="registry" aria-label="Проекты на сайте в цифрах">
        <Odometer value={String(projects.length)} label={plural(projects.length, ['мотоцикл на сайте', 'мотоцикла на сайте', 'мотоциклов на сайте'])} />
        <Odometer value={String(models.length)} label={plural(models.length, ['модель', 'модели', 'моделей'])} />
        <Odometer value={String(brands.length)} label={plural(brands.length, ['марка', 'марки', 'марок'])} />
      </div>
    </div>

    <!-- Cover story -->
    <a class="cover" href={`${base}/proekty/${cover.slug}`}>
      <span class="cover-shot"><Photo base={coverPhoto} alt={cover.name} sizes="(max-width: 900px) 100vw, 55vw" cover eager /></span>
      <span class="cover-sheet">
        <span class="cover-tag">Больше всего проектов</span>
        <span class="cover-name">{cover.name}</span>
        <span class="cover-meta">{count(cover.builds.length, ['проект', 'проекта', 'проектов'])} · {cover.photos} фото · {count(cover.tuningCount, ['пункт', 'пункта', 'пунктов'])} тюнинга</span>
        <span class="cover-works">{#each coverPoints as w}<span><Wrench size={13} />{w}</span>{/each}</span>
        <span class="cover-go">Открыть модель <ArrowRight size={17} /></span>
      </span>
    </a>
  </div>
</section>

<section class="section catalog">
  <div class="wrap">
    <div class="filters" role="group" aria-label="Фильтры">
      <div class="emblems" role="group" aria-label="Марка">
        <button class="emblem" class:on={!brand} aria-pressed={!brand} onclick={() => brand = ''}>Все марки</button>
        {#each brands as item}<button class="emblem" class:on={brand === item} aria-pressed={brand === item} onclick={() => brand = brand === item ? '' : item}>{item}</button>{/each}
      </div>
      <div class="stamps" role="group" aria-label="Стиль">
        <button class="stamp" class:on={!style} aria-pressed={!style} onclick={() => style = ''}>Любой стиль</button>
        {#each usedStyles as item}<button class="stamp" class:on={style === item.slug} aria-pressed={style === item.slug} onclick={() => style = style === item.slug ? '' : item.slug}>{item.name}</button>{/each}
      </div>
      <p class="found" aria-live="polite">Моделей: <b>{shown.length}</b> из {models.length}</p>
    </div>

    {#if shown.length}
      <ul class="justified builds">
        {#each shown as model (model.slug)}
          <li style={cardStyle(model)} animate:flip={{ duration: 400 }} in:fade={{ duration: 250 }}><ModelCard {model} /></li>
        {/each}
      </ul>
    {:else}
      <p class="empty">В этом сочетании моделей нет. <button class="link-steel" onclick={() => { brand = ''; style = '' }}>Сбросить фильтры</button></p>
    {/if}
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="h2 head">С чего начинается проект</h2>
    <ProcessRoad compact />
  </div>
</section>

<section class="section">
  <div class="wrap two"><h2 class="h2">Вопросы</h2><Faq /></div>
</section>

<style>
  .head { margin-bottom: 40px; }
  .two { display: grid; grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); gap: 40px; }

  /* Archive hero */
  .archive { padding: calc(var(--header) + clamp(32px, 4vw, 60px)) 0 clamp(48px, 6vw, 88px); border-bottom: 1px solid var(--rule); background: linear-gradient(180deg, #181818, var(--asphalt)); }
  .crumbs { display: flex; gap: 8px; font-size: 14px; color: var(--concrete); margin-bottom: 20px; }
  .crumbs a:hover { color: var(--paper); }
  .intro { display: grid; grid-template-columns: minmax(0, 6fr) minmax(0, 6fr); gap: clamp(24px, 5vw, 72px); align-items: end; margin-bottom: clamp(32px, 4vw, 56px); }
  .intro > div:first-child { display: grid; gap: 16px; }
  .kicker { font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 12px; letter-spacing: .24em; text-transform: uppercase; color: var(--signal); }
  .registry { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); background: #0e0e0e; border: 1px solid var(--rule); border-radius: 3px; }
  .registry > :global(*) { padding: 18px 20px; }
  .registry > :global(* + *) { border-left: 1px solid var(--rule); }

  .cover { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); background: #101010; border: 1px solid var(--rule); border-radius: 4px; overflow: hidden; }
  .cover-shot { display: block; position: relative; min-height: 420px; }
  .cover-shot :global(img) { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .9s var(--ease), filter .5s; }
  .cover:hover .cover-shot :global(img) { transform: scale(1.03); }
  .cover-sheet { display: grid; align-content: center; gap: 16px; padding: clamp(24px, 3vw, 44px); }
  .cover-tag { justify-self: start; padding: 4px 10px; border: 1.5px solid var(--signal); border-radius: 2px; font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--signal); transform: rotate(-2deg); }
  .cover-name { font-family: var(--display); font-weight: 800; font-size: clamp(30px, 3.4vw, 52px); line-height: 1.02; }
  .cover-meta { font-family: var(--display); font-weight: 600; font-stretch: 108%; font-size: 13px; letter-spacing: .1em; text-transform: uppercase; color: var(--concrete); }
  .cover-works { display: grid; gap: 6px; }
  .cover-works span { display: flex; gap: 10px; align-items: baseline; font-size: 14px; color: var(--concrete); }
  .cover-works :global(svg) { flex: none; color: var(--signal); transform: translateY(2px); }
  .cover-go { display: inline-flex; align-items: center; gap: 8px; justify-self: start; font-family: var(--display); font-weight: 700; color: var(--paper); border-bottom: 2px solid var(--signal); padding-bottom: 3px; }
  .cover:hover .cover-go :global(svg) { transform: translateX(3px); }
  .cover-go :global(svg) { transition: transform .25s var(--ease); }

  /* Filters: chrome tank emblems for makes, stamped tags for styles. */
  .filters { display: grid; gap: 16px; margin-bottom: 44px; }
  .emblems, .stamps { display: flex; flex-wrap: wrap; gap: 10px; }
  .emblem { padding: 9px 18px; border-radius: 100px; font-family: var(--display); font-weight: 800; font-stretch: 104%; font-size: 14px; letter-spacing: .03em; color: #1a1a1a;
    background: linear-gradient(180deg, #f2f3f5, #a9aeb4 48%, #d7dade 52%, #8d9298); box-shadow: inset 0 1px 0 #fff, inset 0 -1px 0 #0005, 0 3px 6px #0008; opacity: .55; transition: opacity .2s, transform .2s, box-shadow .2s; }
  .emblem:hover { opacity: .85; }
  .emblem.on { opacity: 1; box-shadow: inset 0 1px 0 #fff, inset 0 -1px 0 #0005, 0 0 0 2px var(--signal), 0 3px 8px #000a; transform: translateY(-1px); }
  .stamp { padding: 6px 12px 5px; border: 1.5px dashed #ebebea4d; border-radius: 2px; font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: var(--concrete); transition: color .2s, border-color .2s; }
  .stamp:hover { color: var(--paper); border-color: #ebebea99; }
  .stamp.on { border-style: solid; border-color: var(--signal); color: var(--signal); transform: rotate(-2deg); }
  .found { font-size: 14px; color: var(--concrete); }
  .found b { color: var(--paper); font-family: var(--display); }
  .empty { color: var(--concrete); }

  @media (max-width: 960px) {
    .intro, .cover, .two { grid-template-columns: 1fr; }
    .cover-shot { min-height: 0; aspect-ratio: 4 / 3; }
  }
  @media (max-width: 560px) {
    .registry { grid-template-columns: 1fr; }
    .registry > :global(* + *) { border-left: 0; border-top: 1px solid var(--rule); }
  }
</style>
