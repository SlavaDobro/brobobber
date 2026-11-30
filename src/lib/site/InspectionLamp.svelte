<script>
  // An inspection in a dark box. The visitor moves a lamp over a real build and finds what the
  // workshop changed on it; every find is written into the inspection card beside the photo.
  // Mouse: the lamp follows the cursor. Touch: tap or drag sideways (a vertical swipe scrolls the
  // page). Keyboard and screen readers: every line of the card is a button that takes the lamp to
  // its spot. The switch lights the whole box. Texts come from the projects' own work lists.
  import { base } from '$app/paths'
  import { ArrowRight, Lightbulb, LightbulbOff, RotateCcw } from '@lucide/svelte'
  import { photoAspect, photoSrc } from './data.js'

  /** @typedef {{ x: number, y: number, part: string, work: string }} Spot  x and y: percent of the photo */
  /** @type {{ slug: string, name: string, photo: string, spots: Spot[] }[]} */
  const bikes = [
    { slug: 'harley-davidson-v-rod', name: 'Harley-Davidson V-Rod', photo: '/images/photos/v-rod/01', spots: [
      { x: 81, y: 65, part: 'Заднее колесо', work: 'Колесо 300 мм: расширили маятник и диск, выточили новую ось и втулки амортизаторов' },
      { x: 40.5, y: 32, part: 'Руль', work: 'Создали руль и поставили новые стойки' },
      { x: 33, y: 37, part: 'Фара', work: 'LED-фара и обтекатель, изготовили для них кронштейны' },
      { x: 26, y: 52, part: 'Вилка', work: 'Выточили из алюминия кожухи вилки' },
      { x: 65, y: 47, part: 'Сиденье', work: 'Создали свою форму сиденья и обтянули премиальными материалами' },
      { x: 49, y: 60, part: 'Двигатель', work: 'Демонтировали и покрасили двигатель с частичным разбором' },
    ] },
    { slug: 'harley-davidson-heritage-114', name: 'Harley-Davidson Heritage 114', photo: '/images/photos/hd114/01', spots: [
      { x: 37, y: 15, part: 'Руль', work: 'Руль DC&CS Z-bar Apehanger' },
      { x: 24, y: 35, part: 'Фара', work: 'Фара и обтекатель H.D. Fat Bob' },
      { x: 38, y: 41, part: 'Бак', work: 'Цвет: серый матовый AMG' },
      { x: 56, y: 49, part: 'Сиденье', work: 'Сиденье с подогревом, индивидуальный пошив из премиальных материалов' },
      { x: 65, y: 45, part: 'Заднее крыло', work: 'Заднее крыло и подрамник изготовлены индивидуально' },
      { x: 14.5, y: 70, part: 'Колесо', work: 'Диски H.D. Fat Bob, резина Metzeler Marathon Ultra 888' },
    ] },
    { slug: 'harley-davidson-scrambler', name: 'Harley-Davidson Scrambler', photo: '/images/photos/scrambler/01', spots: [
      { x: 37, y: 14, part: 'Руль', work: 'Руль Z-bar и грипсы, сделанные на ЧПУ' },
      { x: 24, y: 25, part: 'Фара', work: 'Гриль на оптику' },
      { x: 44, y: 27, part: 'Бак', work: 'Оранжевый цвет Harley-Davidson' },
      { x: 62, y: 40, part: 'Сиденье', work: 'Сиденье с пружинами в стиле боббер' },
      { x: 72, y: 57, part: 'Подвеска', work: 'Перебрали вилку и заменили амортизаторы: больше клиренс и ход подвески' },
      { x: 28, y: 54, part: 'Дуги', work: 'Оригинальные дуги с Sportster 48' },
    ] },
  ]
  const STAGE = 4 / 3
  const hex = '5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96'

  let at = $state(0)
  let lit = $state(false) // the whole box is lit
  let touched = $state(false) // the hint goes away after the first move
  let found = $state(bikes.map(b => b.spots.map(() => false)))
  let last = $state(-1) // the latest find, highlighted in the card
  /** @type {HTMLElement} */ let stage
  /** @type {HTMLElement} */ let plate

  let bike = $derived(bikes[at])
  let source = $derived(photoSrc(bike.photo))
  let aspect = $derived(photoAspect(bike.photo))
  let count = $derived(found[at].filter(Boolean).length)
  let done = $derived(count === bike.spots.length)

  /** Put the lamp at a point of the stage (px) and pick up every spot under the beam.
   *  @param {number} x @param {number} y @param {boolean} [pick] */
  function aim(x, y, pick = true) {
    stage.style.setProperty('--x', `${x}px`)
    stage.style.setProperty('--y', `${y}px`)
    const s = stage.getBoundingClientRect(), p = plate.getBoundingClientRect()
    // The photo may be wider than the box: its mask needs the point in its own coordinates.
    plate.style.setProperty('--mx', `${x - (p.left - s.left)}px`)
    plate.style.setProperty('--my', `${y - (p.top - s.top)}px`)
    if (!pick) return
    const reach = s.width * .08
    bike.spots.forEach((spot, i) => {
      const dx = p.left - s.left + p.width * spot.x / 100 - x, dy = p.top - s.top + p.height * spot.y / 100 - y
      if (Math.hypot(dx, dy) < reach && !found[at][i]) { found[at][i] = true; last = i }
    })
  }

  /** @param {PointerEvent} e */
  function move(e) {
    // A finger only leads the lamp while it is down; a mouse always does.
    if (e.pointerType !== 'mouse' && e.type === 'pointermove' && !e.buttons) return
    touched = true
    const s = stage.getBoundingClientRect()
    aim(e.clientX - s.left, e.clientY - s.top)
  }

  /** Take the lamp to a spot: lines of the card and keyboard. @param {number} i */
  function go(i) {
    touched = true
    const s = stage.getBoundingClientRect(), p = plate.getBoundingClientRect(), spot = bike.spots[i]
    aim(p.left - s.left + p.width * spot.x / 100, p.top - s.top + p.height * spot.y / 100)
    last = i
  }

  function flip() {
    lit = !lit
    touched = true
    if (lit) found[at] = bike.spots.map(() => true)
  }

  /** @param {number} i */
  function choose(i) { at = i; last = -1; lit = false }

  function reset() { found[at] = bike.spots.map(() => false); last = -1; lit = false }

  // On load and on every new bike the lamp hangs over the middle of the frame.
  $effect(() => {
    at
    const s = stage.getBoundingClientRect()
    aim(s.width * .5, s.height * .52, false)
  })
</script>

<div class="box">
  <div class="bikes" role="group" aria-label="Мотоцикл для осмотра">
    {#each bikes as b, i (b.slug)}
      <button class:on={i === at} aria-pressed={i === at} onclick={() => choose(i)}>
        <span>{b.name}</span>
        <span class="pips" aria-hidden="true">{#each found[i] as f}<i class:f></i>{/each}</span>
      </button>
    {/each}
  </div>

  <div class="work">
    <!-- svelte-ignore a11y_no_static_element_interactions -->
    <div class="stage" class:lit bind:this={stage} onpointermove={move} onpointerdown={move}>
      <div class="plate" bind:this={plate} style={`width:${Math.max(1, aspect / STAGE) * 100}%`}>
        {#key bike.photo}
          <img class="dark" src={source.src} srcset={source.srcset} sizes="(max-width: 960px) 100vw, 62vw" alt={`${bike.name} из мастерской Brobobber`} loading="lazy" decoding="async" draggable="false" />
          <img class="bright" src={source.src} srcset={source.srcset} sizes="(max-width: 960px) 100vw, 62vw" alt="" aria-hidden="true" loading="lazy" decoding="async" draggable="false" />
        {/key}
        {#each bike.spots as spot, i}
          <span class="spot" class:found={found[at][i]} class:last={last === i} style={`left:${spot.x}%;top:${spot.y}%`} aria-hidden="true">
            <svg viewBox="-12 -12 24 24"><polygon points={hex} /></svg>
            <b>{spot.part}</b>
          </span>
        {/each}
      </div>
      <span class="halo" aria-hidden="true"></span>
      {#if !touched}<span class="hint" aria-hidden="true"><Lightbulb size={18} />Посветите на мотоцикл</span>{/if}
      <button class="switch" aria-pressed={lit} onclick={flip} onpointerdown={e => e.stopPropagation()} onpointermove={e => e.stopPropagation()}>
        {#if lit}<LightbulbOff size={16} />Погасить свет{:else}<Lightbulb size={16} />Включить свет{/if}
      </button>
    </div>

    <div class="card">
      <span class="clamp" aria-hidden="true"></span>
      <div class="card-head">
        <h3>Карта осмотра</h3>
        <span class="score" class:passed={done} aria-live="polite">{done ? 'Осмотрено' : `Найдено ${count} из ${bike.spots.length}`}</span>
      </div>
      <ul>
        {#each bike.spots as spot, i}
          <li class:found={found[at][i]} class:last={last === i}>
            <button onclick={() => go(i)} aria-label={found[at][i] ? `${spot.part}: ${spot.work}` : `Посветить: ${spot.part}`}>
              <svg viewBox="-12 -12 24 24" aria-hidden="true"><polygon points={hex} /></svg>
              <span class="line">
                <b>{spot.part}</b>
                {#if found[at][i]}<span class="what">{spot.work}</span>{:else}<span class="blank" aria-hidden="true"></span>{/if}
              </span>
            </button>
          </li>
        {/each}
      </ul>
      <div class="card-foot">
        <a class="btn btn-signal" href={`${base}/proekty/${bike.slug}`}>Весь список работ <ArrowRight size={16} /></a>
        {#if count}<button class="again" onclick={reset}><RotateCcw size={14} />Заново</button>{/if}
      </div>
    </div>
  </div>
</div>

<style>
  .box { display: grid; gap: 14px; }

  /* Bikes: a row of tabs with a hex pip for every find. */
  .bikes { display: flex; flex-wrap: wrap; gap: 8px; }
  .bikes button { display: inline-flex; align-items: center; gap: 14px; padding: 11px 16px; background: #0e0e0e; border: 1px solid var(--rule); border-radius: 3px; font-family: var(--display); font-weight: 650; font-size: 15px; color: var(--concrete); transition: color .2s, border-color .2s; }
  .bikes button:hover { color: var(--paper); border-color: #ebebea59; }
  .bikes button.on { color: var(--paper); border-color: var(--signal); }
  .pips { display: inline-flex; gap: 3px; }
  .pips i { width: 9px; height: 8px; clip-path: polygon(25% 0, 75% 0, 100% 50%, 75% 100%, 25% 100%, 0 50%); background: #3a3a3a; transition: background-color .3s; }
  .pips i.f { background: var(--signal); }

  .work { display: grid; grid-template-columns: minmax(0, 8fr) minmax(0, 4fr); gap: clamp(16px, 2vw, 28px); align-items: stretch; }

  /* The dark box. `--r` is the reach of the beam. */
  .stage { --r: clamp(84px, 13vw, 190px); position: relative; aspect-ratio: 4 / 3; align-self: start; overflow: hidden; border-radius: 4px; background: #050505; border: 1px solid var(--rule); cursor: crosshair; touch-action: pan-y; user-select: none; -webkit-user-select: none; }
  /* A wider photo is cut on the right only: the bikes stand on the left, both wheels stay in. */
  .plate { position: absolute; left: 0; top: 0; height: 100%; }
  .plate img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; pointer-events: none; -webkit-user-drag: none; }
  .dark { filter: grayscale(1) brightness(.2) contrast(1.15); transition: filter .6s var(--ease); }
  .bright { filter: grayscale(.15) contrast(1.06);
    -webkit-mask: radial-gradient(circle var(--r) at var(--mx, 50%) var(--my, 50%), #000 0 42%, transparent 100%); mask: radial-gradient(circle var(--r) at var(--mx, 50%) var(--my, 50%), #000 0 42%, transparent 100%); }
  /* With the light on the photo is monochrome like the rest of the site; the lamp shows colour. */
  .stage.lit .dark { filter: grayscale(1) contrast(1.1); }
  .stage.lit .bright, .stage.lit .halo { opacity: 0; }
  .halo { position: absolute; left: 0; top: 0; width: calc(var(--r) * 2); height: calc(var(--r) * 2); margin: calc(var(--r) * -1) 0 0 calc(var(--r) * -1); transform: translate(var(--x, 50%), var(--y, 50%)); border-radius: 50%; pointer-events: none; background: radial-gradient(circle, #ffffff1a, transparent 62%); transition: opacity .3s; }

  /* Finds */
  .spot { position: absolute; z-index: 2; width: 26px; height: 26px; margin: -13px 0 0 -13px; pointer-events: none; opacity: 0; transform: scale(.3); transition: opacity .3s, transform .45s cubic-bezier(.3, 1.6, .5, 1); }
  .spot svg { width: 100%; height: 100%; overflow: visible; }
  .spot polygon { fill: #131313cc; stroke: #ebebeacc; stroke-width: 2; stroke-linejoin: round; transition: fill .3s, stroke .3s; }
  .spot b { position: absolute; left: 50%; top: calc(100% + 6px); transform: translateX(-50%); padding: 3px 8px; white-space: nowrap; background: #0b0b0be6; border-radius: 2px; font-family: var(--display); font-weight: 650; font-size: 12px; opacity: 0; transition: opacity .25s; }
  .spot.found { opacity: 1; transform: none; }
  .spot.last { z-index: 3; }
  .spot.last polygon { fill: var(--signal); stroke: var(--signal); }
  .spot.last b { opacity: 1; }

  .hint { position: absolute; left: 50%; top: 24px; transform: translateX(-50%); display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; background: #0b0b0bd9; border: 1px solid #ebebea40; border-radius: 3px; font-family: var(--display); font-weight: 650; font-size: 15px; white-space: nowrap; pointer-events: none; }
  .hint :global(svg) { color: var(--signal); }
  .switch { position: absolute; z-index: 4; right: 14px; bottom: 14px; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 16px; background: #0b0b0bd9; border: 1px solid #ebebea4d; border-radius: 3px; font-family: var(--display); font-weight: 650; font-size: 14px; cursor: pointer; transition: border-color .2s; }
  .switch:hover { border-color: var(--signal); }
  .switch :global(svg) { color: var(--signal); }

  /* Inspection card on a clipboard */
  .card { position: relative; display: flex; flex-direction: column; gap: 14px; padding: 34px 22px 22px; background: #ebe8e1; color: #141414; border-radius: 3px; box-shadow: 0 0 0 7px #262626; margin: 7px; }
  .clamp { position: absolute; left: 50%; top: -18px; width: 104px; height: 28px; margin-left: -52px; border-radius: 6px 6px 3px 3px; background: linear-gradient(180deg, #d9dcdf, #8c9196); box-shadow: 0 3px 4px #0008; }
  .card-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 4px 12px; padding-bottom: 12px; border-bottom: 2px solid #141414; }
  .card h3 { font-family: var(--display); font-weight: 800; font-size: 21px; }
  .score { font-family: var(--display); font-weight: 650; font-size: 14px; color: var(--signal-deep); }
  .card ul { display: grid; flex: 1; align-content: start; }
  .card li { border-bottom: 1px solid #14141426; }
  .card li button { display: grid; grid-template-columns: 18px minmax(0, 1fr); gap: 12px; align-items: start; width: 100%; min-height: 48px; padding: 9px 0; text-align: left; }
  .card li svg { width: 18px; height: 18px; margin-top: 2px; overflow: visible; }
  .card li polygon { fill: none; stroke: #14141480; stroke-width: 2; stroke-linejoin: round; transition: fill .3s, stroke .3s; }
  .card li.found polygon { fill: var(--signal); stroke: var(--signal); }
  .line { display: grid; gap: 2px; min-width: 0; }
  .line b { font-family: var(--display); font-weight: 700; font-size: 15px; }
  .what { font-size: 13.5px; line-height: 1.35; color: #3c3c3c; }
  .blank { height: 1px; margin-top: 12px; background: repeating-linear-gradient(90deg, #14141466 0 4px, transparent 4px 8px); }
  .card li.last b { color: var(--signal-deep); }
  .card li button:hover b { text-decoration: underline; text-underline-offset: 3px; }
  .card :focus-visible { outline-color: #141414; }
  .card-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
  .again { display: inline-flex; align-items: center; gap: 7px; min-height: 44px; padding: 0 4px; font-size: 14px; color: #3c3c3c; }
  .again:hover { color: var(--signal-deep); }
  /* The stamp on a finished card */
  .score.passed { padding: 3px 10px; border: 2px solid var(--signal-deep); border-radius: 3px; font-weight: 800; font-size: 15px; letter-spacing: .06em; text-transform: uppercase; transform: rotate(-5deg); animation: stamp .35s cubic-bezier(.3, 1.6, .5, 1); }
  @keyframes stamp { from { transform: rotate(-5deg) scale(1.8); opacity: 0; } }

  @media (max-width: 1100px) { .work { grid-template-columns: 1fr; } }
  @media (max-width: 560px) {
    .bikes { display: grid; }
    .bikes button { justify-content: space-between; min-height: 46px; }
    .stage { --r: 92px; }
    .card { padding: 32px 16px 18px; }
    .hint { top: 14px; font-size: 14px; }
  }
</style>
