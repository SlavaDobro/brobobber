<script>
  // New Year on every page: a garland of motorcycle lamps under the header with a "2027" number
  // plate and its own switch, light snow over the first screen and a second garland over the footer.
  // Nothing is printed on the server: the browser hangs it up over the page, so nothing shifts.
  import { assets } from '$app/paths'
  import { Power } from '@lucide/svelte'
  import { newYear } from './data.js'
  import { season, garland, snow } from './newyear.js'

  /** @type {{ foot?: boolean }} */
  let { foot = false } = $props()

  /** @type {ReturnType<typeof season>} */
  let party = $state(null)
  let width = $state(0)
  let on = $state(false)
  let still = $state(false)
  let idle = $state(false)
  /** @type {ReturnType<typeof garland> | null} */
  let line = $state.raw(null)
  /** @type {HTMLCanvasElement | undefined} */ let canvas = $state()
  /** @type {HTMLElement | undefined} */ let rope = $state()

  $effect(() => {
    const now = newYear ? season() : null
    party = now
    if (!now) return
    const calm = matchMedia('(prefers-reduced-motion: reduce)')
    still = calm.matches
    /** @param {MediaQueryListEvent} e */
    const onCalm = e => { still = e.matches }
    calm.addEventListener('change', onCalm)
    // Both garlands listen to one switch.
    /** @param {Event} e */
    const onPower = e => { on = /** @type {CustomEvent<boolean>} */ (e).detail }
    addEventListener('ny-power', onPower)
    let off = false, met = true
    try { off = localStorage.getItem('ny-off') === '1'; met = sessionStorage.getItem('ny-met') === '1'; if (!foot) sessionStorage.setItem('ny-met', '1') } catch {}
    // The first page of a visit lights the lamps one by one; on the next pages they already burn.
    const timer = off ? 0 : setTimeout(() => { on = true }, met || foot ? 0 : 700)
    return () => { clearTimeout(timer); calm.removeEventListener('change', onCalm); removeEventListener('ny-power', onPower) }
  })

  $effect(() => { line = width ? garland(width, foot) : null })
  $effect(() => { if (canvas) return snow(canvas) })
  $effect(() => {
    if (!rope) return
    const sight = new IntersectionObserver(([entry]) => { idle = !entry.isIntersecting })
    sight.observe(rope)
    return () => sight.disconnect()
  })

  function flip() {
    const next = !on
    try { next ? localStorage.removeItem('ny-off') : localStorage.setItem('ny-off', '1') } catch {}
    dispatchEvent(new CustomEvent('ny-power', { detail: next }))
  }
</script>

{#if party}
  <div class="ny" class:foot class:on class:idle bind:clientWidth={width}>
    {#if !foot && on && !still}<canvas class="snow" bind:this={canvas} aria-hidden="true"></canvas>{/if}
    {#if line}
      <div class="rope" class:big={line.big} bind:this={rope} style={`height:${line.height}px;--lamp:${line.lamp}px`}>
        <div aria-hidden="true">
          <svg {width} height={line.height} viewBox={`0 0 ${width} ${line.height}`}>
            <path class="hose" d={line.hose} />
            <path class="braid" d={line.hose} />
          </svg>
          {#each line.nuts as x}<i class="nut" style={`left:${x}px`}></i>{/each}
          {#each line.lamps as l, i}
            <span class="lamp" class:red={l.kind % 2} style={`left:${l.x}px;top:${l.y}px;--i:${i};--k:${l.kind};--sheet:url(${assets}/images/newyear/lamps.webp)`}>
              <span class="power"><span class="lit"></span></span>
            </span>
          {/each}
          {#if !foot}
            <span class="plate" style={`left:${line.plate.x}px;top:${line.plate.y}px`}>
              {#if line.big}<small>{party.hello}</small>{/if}<b>{party.year}</b>
            </span>
          {/if}
        </div>
        {#if !foot}
          <button class="switch" style={`left:${line.end}px;top:${line.drop}px`} aria-label={on ? 'Выключить гирлянду и снег' : 'Включить гирлянду и снег'} title={on ? 'Выключить гирлянду и снег' : 'Включить гирлянду и снег'} onclick={flip}>
            <svg viewBox="-12 -12 24 24" aria-hidden="true"><polygon points="5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96" /></svg>
            <Power size={15} strokeWidth={2.4} />
          </button>
        {/if}
      </div>
    {/if}
  </div>
{/if}

<style>
  /* Takes no room: hangs over the page, under the header's own menus. */
  .ny { position: relative; z-index: 40; height: 0; pointer-events: none; }
  .foot { z-index: 1; }
  .snow { position: absolute; inset: 0 0 auto; width: 100%; height: min(100svh, 900px); max-width: none;
    -webkit-mask-image: linear-gradient(#000 45%, transparent 92%); mask-image: linear-gradient(#000 45%, transparent 92%); }
  .rope { position: absolute; left: 0; right: 0; top: calc(var(--header) - 8px); overflow-x: clip; }
  .foot .rope { top: 0; }
  .rope svg { max-width: none; overflow: visible; }

  /* Braided brake hose: a black core with steel stitches. */
  .hose { fill: none; stroke: #050505; stroke-width: 4.5; }
  .braid { fill: none; stroke: #b9bdc2; stroke-width: 2; stroke-dasharray: 2.5 2.5; opacity: .6; }
  .nut { position: absolute; top: -5px; width: 12px; height: 11px; margin-left: -6px; background: var(--steel); clip-path: polygon(25% 0, 75% 0, 100% 50%, 75% 100%, 25% 100%, 0 50%); }

  /* One sheet: four lamps, lit on top and dark below. */
  .lamp, .lit { background: var(--sheet) calc(var(--k) * 100% / 3) 100% / 400% 200% no-repeat; }
  .lamp { --w: calc(var(--lamp) * .744); position: absolute; width: var(--w); height: var(--lamp); margin: -4px 0 0 calc(var(--w) / -2); }
  .power, .lit { position: absolute; inset: 0; }
  .lit { background-position-y: 0; animation: wave 4.8s calc(var(--i) * -.4s) ease-in-out infinite; }
  .lit::before { content: ''; position: absolute; left: 50%; top: 62%; width: calc(var(--lamp) * 2.4); aspect-ratio: 1; transform: translate(-50%, -50%); background: radial-gradient(closest-side, #dfe9f259, #dfe9f21f 45%, transparent); }
  .red .lit::before { background: radial-gradient(closest-side, #e0301f73, #d23f2a26 45%, transparent); }
  /* Ignition: the lamps come on one after another along the hose, and go out together. */
  .power { opacity: 0; transition: opacity .2s ease-out; }
  .on .power { opacity: 1; transition: opacity .35s calc(var(--i) * 70ms) ease-out; }
  .ny:not(.on) .lit, .idle .lit { animation-play-state: paused; }
  @keyframes wave { 0%, 45%, 100% { opacity: 1; } 72% { opacity: .22; } }

  /* Number plate on two bolts. */
  .plate { position: absolute; display: grid; justify-items: center; align-content: center; width: 62px; height: 32px; margin: 7px 0 0 -31px; border: 2px solid #111; outline: 2px solid var(--paper); border-radius: 3px; background: var(--paper); color: #111; font-family: var(--display); line-height: 1; }
  .plate::before, .plate::after { content: ''; position: absolute; bottom: calc(100% + 1px); width: 2px; height: 9px; background: var(--steel); }
  .plate::before { left: 9px; }
  .plate::after { right: 9px; }
  .plate b { font-weight: 750; font-size: 20px; letter-spacing: .02em; font-variant-numeric: tabular-nums; }
  .plate small { font-weight: 650; font-size: 12px; }
  /* Plain text pages start with a long heading right under the garland: no plate over it. */
  :global(body:has(.entry-page, .policy)) .plate { display: none; }
  .big .plate { width: 112px; height: 56px; margin-left: -56px; gap: 3px; }
  .big .plate b { font-size: 30px; }

  .switch { position: absolute; width: 36px; height: 36px; margin: -18px 0 0 -18px; display: grid; place-items: center; color: var(--concrete); pointer-events: auto; touch-action: manipulation; }
  .switch::after { content: ''; position: absolute; inset: -4px; }
  .switch svg { position: absolute; inset: 0; width: 100%; height: 100%; transition: transform .45s var(--ease); }
  .switch polygon { fill: var(--asphalt-2); stroke: #ebebea59; stroke-width: 1.2; stroke-linejoin: round; transition: fill .25s, stroke .25s; }
  .switch :global(svg.lucide) { position: relative; width: 15px; height: 15px; }
  .on .switch { color: #fff; }
  .on .switch polygon { fill: var(--signal); stroke: var(--signal); }
  .on .switch > svg:first-child { transform: rotate(60deg); }
  @media (hover: hover) { .switch:hover polygon { stroke: var(--paper); } }

  @media (prefers-reduced-motion: reduce) { .lit { animation: none; } }
</style>
