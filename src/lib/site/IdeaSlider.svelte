<script>
  // One gesture: drag the nut and the line drawing becomes the finished motorcycle. Both pictures
  // of a bike are made from one real photo of the project, so they match line for line; all bikes
  // are levelled on one floor and brought to one size. Press or drag anywhere; a vertical swipe still scrolls the page; arrow keys move the nut.
  import { base } from '$app/paths'
  import { tick } from 'svelte'
  import { ArrowRight } from '@lucide/svelte'

  const bikes = [
    { key: 'heritage', slug: 'harley-davidson-heritage-114', name: 'Harley-Davidson Heritage 114', short: 'Heritage 114' },
    { key: 'vrod', slug: 'harley-davidson-v-rod', name: 'Harley-Davidson V-Rod', short: 'V-Rod' },
    { key: 'scrambler', slug: 'harley-davidson-scrambler', name: 'Harley-Davidson Scrambler', short: 'Scrambler' },
    { key: 'vmax', slug: 'yamaha-v-max-1700', name: 'Yamaha V-Max 1700', short: 'V-Max 1700' },
  ]
  const dir = `${base}/images/idea`
  const hex = '5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96'

  let pick = $state(0)
  let bike = $derived(bikes[pick])
  let at = $state(86) // the seam, percent from the left; the drawing is to the left of it
  let glide = $state(false) // animated move: the hint on first view and the keyboard
  let held = $state(false)
  /** @type {ReturnType<typeof setTimeout> | undefined} */ let timer
  let sure = false, fromX = 0, fromY = 0 // touch: is this a sideways drag or a page scroll?
  /** @type {HTMLElement} */ let stage

  /** @param {number} v */
  const clamp = v => Math.min(100, Math.max(0, v))
  /** @param {PointerEvent} e */
  const follow = e => { const r = stage.getBoundingClientRect(); at = clamp((e.clientX - r.left) / r.width * 100) }

  /** @param {PointerEvent} e */
  function down(e) {
    if (e.button !== 0) return
    clearTimeout(timer) // a hand on the nut beats the slide
    glide = false; held = true
    stage.setPointerCapture(e.pointerId)
    // A finger may be starting a page scroll: it takes the nut only once it moves sideways.
    sure = e.pointerType === 'mouse'
    fromX = e.clientX; fromY = e.clientY
    if (sure) follow(e)
  }
  /** @param {PointerEvent} e */
  function move(e) {
    if (!held) return
    if (!sure) {
      const dx = Math.abs(e.clientX - fromX), dy = Math.abs(e.clientY - fromY)
      if (dy > 8 && dy > dx) { held = false; return }
      if (dx < 8) return
      sure = true
    }
    follow(e)
  }
  /** @param {PointerEvent} e */
  function up(e) { if (held && e.type === 'pointerup') follow(e); held = false }

  /** @param {KeyboardEvent} e */
  function keys(e) {
    const to = { ArrowLeft: at - 5, ArrowDown: at - 5, ArrowRight: at + 5, ArrowUp: at + 5, Home: 0, End: 100 }[e.key]
    if (to === undefined) return
    clearTimeout(timer)
    e.preventDefault(); glide = true; at = clamp(to)
  }

  /** Another bike starts as a drawing and opens up to the middle. @param {number} i */
  async function choose(i) {
    if (i === pick) return
    pick = i
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) { at = 50; return }
    glide = false; at = 92
    await tick()
    stage.getBoundingClientRect() // the jump is laid out before the slide is switched on
    clearTimeout(timer)
    timer = setTimeout(() => { glide = true; at = 50 }, 220)
  }

  /** The pictures of a bike are fetched as soon as the cursor is on its button. @param {number} i */
  function warm(i) {
    for (const kind of ['drawing', 'bike']) { const img = new Image(); img.sizes = '(max-width: 1320px) 100vw, 1320px'; img.srcset = set(bikes[i].key, kind) }
  }
  /** @param {string} key @param {string} kind */
  const set = (key, kind) => `${dir}/${key}-${kind}-800.webp 800w, ${dir}/${key}-${kind}-1320.webp 1320w`

  // The first time it comes into view the seam slides to the middle by itself: no words needed.
  $effect(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) { at = 50; return }
    const io = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return
      io.disconnect(); glide = true; at = 50
    }, { threshold: .45 })
    io.observe(stage)
    return () => io.disconnect()
  })
</script>

<!-- svelte-ignore a11y_no_static_element_interactions -->
<div class="stage" class:glide class:held bind:this={stage} style={`--p:${at}%`} onpointerdown={down} onpointermove={move} onpointerup={up} onpointercancel={up}>
  <div class="layer paper">
    {#key bike.key}<img src={`${dir}/${bike.key}-drawing-1320.webp`} srcset={set(bike.key, 'drawing')} sizes="(max-width: 1320px) 100vw, 1320px" alt={`${bike.name}: рисунок проекта`} width="1320" height="910" loading="lazy" decoding="async" draggable="false" />{/key}
    <span class="tag left" aria-hidden="true">Идея</span>
  </div>
  <div class="layer studio">
    {#key bike.key}<img src={`${dir}/${bike.key}-bike-1320.webp`} srcset={set(bike.key, 'bike')} sizes="(max-width: 1320px) 100vw, 1320px" alt={`${bike.name} из мастерской Brobobber`} width="1320" height="910" loading="lazy" decoding="async" draggable="false" />{/key}
    <span class="tag right" aria-hidden="true">Мотоцикл</span>
  </div>

  <span class="seam" aria-hidden="true"></span>
  <div class="nut" role="slider" tabindex="0" aria-label="Сравнить идею и готовый мотоцикл" aria-valuemin="0" aria-valuemax="100" aria-valuenow={Math.round(at)} aria-valuetext={`Идея видна на ${Math.round(at)}%`} onkeydown={keys}>
    <svg class="hex" viewBox="-12 -12 24 24" style={`transform:rotate(${(at * 3.6).toFixed(1)}deg)`} aria-hidden="true"><polygon points={hex} /></svg>
    <svg class="arrows" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 7 4 12l5 5M15 7l5 5-5 5" /></svg>
  </div>
</div>
<div class="row">
  <div class="garage" role="group" aria-label="Выбрать мотоцикл">
    {#each bikes as b, i (b.key)}
      <button class:on={i === pick} aria-label={b.name} aria-pressed={i === pick} onclick={() => choose(i)} onpointerenter={() => warm(i)}>
        <img src={`${dir}/${b.key}-thumb.webp`} alt={b.name} width="260" height="179" loading="lazy" decoding="async" />
        <span>{b.short}</span>
      </button>
    {/each}
  </div>
  <a class="project" href={`${base}/proekty/${bike.slug}`}>{bike.short}: весь список работ <ArrowRight size={16} /></a>
</div>

<style>
  .stage { position: relative; aspect-ratio: 1320 / 720; overflow: hidden; border-radius: 4px; border: 1px solid var(--rule); background: #131313; cursor: ew-resize; touch-action: pan-y; user-select: none; -webkit-user-select: none; }
  .layer { position: absolute; inset: 0; }
  .layer img { position: absolute; left: 50%; bottom: 3%; height: 88%; width: auto; max-width: none; transform: translateX(-50%); pointer-events: none; -webkit-user-drag: none; }
  /* Each label belongs to its layer and is cut by the seam together with it. */
  /* Drafting paper under the drawing. */
  .paper { background:
    linear-gradient(#ebebea0b 1px, transparent 1px) 0 0 / 24px 24px, linear-gradient(90deg, #ebebea0b 1px, transparent 1px) 0 0 / 24px 24px,
    linear-gradient(#ebebea16 1px, transparent 1px) 0 0 / 120px 120px, linear-gradient(90deg, #ebebea16 1px, transparent 1px) 0 0 / 120px 120px, #151515; }
  /* A plain concrete studio under the finished bike: a lit wall and a floor. */
  .studio { clip-path: inset(0 0 0 var(--p)); background:
    radial-gradient(ellipse 38% 3.6% at 49% 88%, #000000c7, transparent 78%),
    linear-gradient(180deg, transparent 80%, #00000059 80.2%, transparent 100%),
    radial-gradient(ellipse 70% 85% at 48% 42%, #c9c9c7, #8d8d8b 45%, #3a3a39 100%); }
  .glide .studio { transition: clip-path 1.6s var(--ease); }
  .glide .seam, .glide .nut { transition: left 1.6s var(--ease); }
  .glide .hex { transition: transform 1.6s var(--ease); }

  .seam { position: absolute; left: var(--p); top: 0; bottom: 0; width: 2px; margin-left: -1px; background: var(--signal); pointer-events: none; }
  .nut { position: absolute; left: var(--p); top: 50%; width: 68px; height: 68px; margin: -34px 0 0 -34px; display: grid; place-items: center; }
  .nut svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
  .hex { filter: drop-shadow(0 6px 10px #000a); }
  .hex polygon { fill: var(--signal); stroke: #fff; stroke-width: .7; stroke-linejoin: round; }
  .nut .arrows { inset: 18px; width: 32px; height: 32px; }
  .arrows path { fill: none; stroke: #fff; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
  .nut:focus-visible { outline: 2px solid #fff; outline-offset: 4px; border-radius: 50%; }

  .tag { position: absolute; top: 18px; padding: 8px 14px; border-radius: 3px; font-family: var(--display); font-weight: 700; font-size: clamp(15px, 1.5vw, 20px); line-height: 1; pointer-events: none; }
  .tag.left { left: 18px; border: 1px dashed #ebebea80; background: #151515cc; color: var(--paper); }
  .tag.right { right: 18px; background: #131313e6; color: var(--paper); }

  /* The bikes to choose from: their own drawings on the same paper. */
  .row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 12px; }
  .garage { display: flex; gap: 10px; }
  .garage button { display: grid; gap: 4px; width: clamp(120px, 12vw, 168px); padding: 10px 10px 9px; border: 1px solid var(--rule); border-radius: 3px; text-align: center;
    background: linear-gradient(#ebebea0b 1px, transparent 1px) 0 0 / 16px 16px, linear-gradient(90deg, #ebebea0b 1px, transparent 1px) 0 0 / 16px 16px, #151515; transition: border-color .2s; }
  .garage img { width: 100%; height: auto; opacity: .5; transition: opacity .25s; }
  .garage span { font-family: var(--display); font-weight: 650; font-size: 15px; line-height: 1.2; color: var(--concrete); transition: color .2s; }
  .garage button:hover { border-color: #ebebea66; }
  .garage button:hover img, .garage button.on img { opacity: 1; }
  .garage button.on { border-color: var(--signal); }
  .garage button.on span, .garage button:hover span { color: var(--paper); }

  .project { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; color: var(--steel); transition: color .2s; }
  .project:hover { color: var(--paper); }
  .project :global(svg) { color: var(--signal); transition: transform .25s var(--ease); }
  .project:hover :global(svg) { transform: translateX(3px); }

  @media (max-width: 700px) {
    .stage { aspect-ratio: 1 / .86; }
    .layer img { height: auto; width: 100%; bottom: 10.2%; }
    .studio { background:
      radial-gradient(ellipse 50% 3.4% at 49% 83%, #000000c7, transparent 78%),
      linear-gradient(180deg, transparent 76%, #00000059 76.2%, transparent 100%),
      radial-gradient(ellipse 80% 80% at 48% 45%, #c9c9c7, #8d8d8b 45%, #3a3a39 100%); }
    .garage { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); width: 100%; }
    .garage button { width: auto; }
    .nut { width: 56px; height: 56px; margin: -28px 0 0 -28px; top: auto; bottom: 8px; }
    .nut .arrows { inset: 14px; width: 28px; height: 28px; }
  }
</style>
