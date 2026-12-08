<script>
  // The workshop film as a small cinema. When the block scrolls into view the black letterbox bars
  // part (the one accent here) and a silent five-second teaser from the workshop plays once behind
  // the start button. Under the screen are the film's own four chapters, named by its captions:
  // a chapter starts the film with sound from its timecode, and its strip fills while it plays.
  // `wide` is the home page cut: the screen runs edge to edge and opens with the scroll, from a
  // narrow inset 2.39:1 slit to the full 16:9 frame, as if the curtain moved with your finger.
  import { onMount } from 'svelte'
  import { base } from '$app/paths'
  import { Play } from '@lucide/svelte'

  const chapters = [
    { at: 0, end: 17.5, title: 'Индивидуальность в каждой детали', thumb: 'promo-ch1' },
    { at: 17.5, end: 22.5, title: 'Ваши идеи — наш приоритет', thumb: 'promo-ch2' },
    { at: 22.5, end: 28.5, title: 'Качество, проверенное временем', thumb: 'promo-ch3' },
    { at: 28.5, end: 40.1, title: 'Ваш мотоцикл — наше искусство', thumb: 'promo-ch4' },
  ]
  /** @type {{ wide?: boolean }} */
  let { wide = false } = $props()

  const tc = (/** @type {number} */ s) => `0:${String(Math.floor(s)).padStart(2, '0')}`

  /** @type {HTMLElement} */ let el
  /** @type {HTMLVideoElement | undefined} */ let teaser = $state()
  /** @type {HTMLVideoElement | undefined} */ let film = $state()
  let armed = $state(false)
  let seen = $state(false)
  let playing = $state(false)
  let time = $state(0)
  let startAt = 0
  let teaserDone = false

  let current = $derived(playing ? chapters.find(c => time >= c.at && time < c.end) : undefined)
  const share = (/** @type {typeof chapters[number]} */ c) => Math.min(1, Math.max(0, (time - c.at) / (c.end - c.at)))

  onMount(() => {
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches
    armed = !still
    const io = new IntersectionObserver(([e]) => {
      if (e.isIntersecting) {
        seen = true
        if (!still && !teaserDone && !playing) teaser?.play().catch(() => {})
      } else teaser?.pause()
    }, { threshold: .35 })
    io.observe(el)
    // Wide: the aperture follows the scroll, open once the screen's top has risen 3/4 of a screen.
    let frame = 0
    const open = () => {
      frame = 0
      const top = el.querySelector('.screen')?.getBoundingClientRect().top ?? 0
      el.style.setProperty('--o', String(Math.min(1, Math.max(0, (innerHeight - top) / (innerHeight * .75)))))
    }
    const onScroll = () => { if (!frame) frame = requestAnimationFrame(open) }
    if (wide && !still) { open(); addEventListener('scroll', onScroll, { passive: true }); addEventListener('resize', onScroll) }
    return () => { io.disconnect(); removeEventListener('scroll', onScroll); removeEventListener('resize', onScroll); cancelAnimationFrame(frame) }
  })

  function start(/** @type {number} */ at) {
    startAt = at
    if (playing && film) { film.currentTime = at; film.play().catch(() => {}); return }
    teaser?.pause()
    playing = true
  }
</script>

<div class="film" class:wide class:armed class:seen class:playing bind:this={el}>
  {#if wide}
    <div class="wrap film-head">
      <h2 class="film-title">Фильм о мастерской</h2>
      <span class="film-meta">Brobobber · Custom Club Moscow · 0:40</span>
    </div>
  {/if}
  <div class="screen">
    {#if playing}
      <!-- svelte-ignore a11y_media_has_caption -->
      <video bind:this={film} src="{base}/video/promo-1.mp4" poster="{base}/video/promo-1.webp" controls autoplay playsinline
        onloadedmetadata={() => { if (film && startAt) film.currentTime = startAt }} ontimeupdate={() => time = film?.currentTime ?? 0}></video>
    {:else}
      <video class="teaser" bind:this={teaser} src="{base}/video/promo-teaser.mp4" poster="{base}/video/promo-teaser.webp"
        muted playsinline preload="none" aria-hidden="true" tabindex="-1" onended={() => teaserDone = true}></video>
      <button class="start" onclick={() => start(0)}>
        <span class="play" aria-hidden="true"><svg viewBox="-12 -12 24 24"><polygon points="5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96" /></svg><Play size={26} fill="currentColor" /></span>
        <span class="start-text"><b>Смотреть фильм</b><small>0:40 · со звуком</small></span>
      </button>
      {#if !wide}<span class="slate" aria-hidden="true">Brobobber · Custom Club Moscow</span>{/if}
    {/if}
    <span class="bar top" aria-hidden="true"></span>
    <span class="bar bottom" aria-hidden="true"></span>
  </div>

  <div class:wrap={wide}>
  <ol class="chapters" aria-label="Главы фильма">
    {#each chapters as c}
      <li>
        <button class:on={current === c} aria-current={current === c ? 'true' : undefined} onclick={() => start(c.at)}
          aria-label={`Смотреть с ${tc(c.at)}: ${c.title}`}>
          <span class="thumb" style={`background-image:url(${base}/video/${c.thumb}.webp)`}></span>
          <span class="tc">{tc(c.at)}</span>
          <span class="name">{c.title}</span>
          <span class="track"><i style={`transform:scaleX(${current === c || (playing && time >= c.end) ? share(c) : 0})`}></i></span>
        </button>
      </li>
    {/each}
  </ol>
  </div>
</div>

<style>
  .film { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; }
  .screen { position: relative; aspect-ratio: 16 / 9; border-radius: 4px; overflow: hidden; background: #000; box-shadow: 0 30px 60px -36px #000, inset 0 0 0 1px #ebebea14; }
  .screen video { position: absolute; inset: 0; width: 100%; height: 100%; display: block; object-fit: cover; background: #000; }
  .teaser { pointer-events: none; }

  /* The start button covers the screen; the dark vignette keeps its label readable over the teaser. */
  .start { position: absolute; inset: 0; z-index: 1; display: flex; align-items: center; justify-content: center; gap: 18px; color: #fff;
    background: radial-gradient(ellipse at center, #00000059, #00000026 45%, #000000a6 100%); cursor: pointer; }
  .play { position: relative; width: 84px; height: 84px; flex: none; display: grid; place-items: center; transition: transform .4s var(--ease); }
  .play svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
  .play polygon { fill: var(--signal); }
  .play :global(svg.lucide) { position: relative; margin-left: 4px; transition: transform .4s var(--ease); }
  .start:hover .play { transform: rotate(30deg); }
  .start:hover .play :global(svg.lucide) { transform: rotate(-30deg); }
  .start:active .play { scale: .96; transition: transform .4s var(--ease), scale .15s ease-out; }
  .start-text { display: grid; gap: 4px; text-align: left; }
  .start-text b { font-family: var(--display); font-weight: 750; font-stretch: 96%; font-size: clamp(22px, 2.4vw, 34px); line-height: 1; }
  .start-text small { font-family: var(--display); font-weight: 650; font-stretch: 110%; font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: var(--paper); }
  .slate { position: absolute; left: 20px; bottom: 16px; z-index: 1; font-family: var(--display); font-weight: 700; font-stretch: 108%; font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: #ebebeab3; pointer-events: none; }

  /* Letterbox: 2.39:1 bars over the 16:9 screen, parted once the block is in view. Only set up
     by script and never under reduced motion, so without either the screen is simply open. */
  .bar { position: absolute; left: 0; right: 0; z-index: 2; height: 12.8%; background: #000; display: none; pointer-events: none;
    transition: transform .9s cubic-bezier(.2, 0, 0, 1) .15s; }
  .bar.top { top: 0; }
  .bar.bottom { bottom: 0; }
  .armed .bar { display: block; }
  .seen .bar.top { transform: translateY(-101%); }
  .seen .bar.bottom { transform: translateY(101%); }
  .playing .bar { display: none; }

  /* Chapters: the film's captions as a strip under the screen. */
  .chapters { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
  .chapters button { width: 100%; height: 100%; display: grid; grid-template-columns: auto 1fr; grid-template-rows: auto auto 1fr auto; column-gap: 10px; row-gap: 8px; align-items: start;
    padding: 10px 10px 12px; text-align: left; background: #0e0e0e; border: 1px solid var(--rule); border-radius: 3px; cursor: pointer; transition: border-color .2s, background-color .2s; }
  .chapters button:hover { border-color: #ebebea59; }
  .chapters button.on { border-color: var(--signal); background: #161210; }
  .thumb { grid-column: 1 / -1; aspect-ratio: 12 / 5; border-radius: 2px; background: center / cover no-repeat #000; filter: grayscale(1) brightness(.85); transition: filter .3s ease-out; }
  .chapters button:hover .thumb, .chapters button.on .thumb { filter: none; }
  .tc { font-family: var(--display); font-weight: 700; font-stretch: 108%; font-size: 12px; letter-spacing: .12em; color: #e5533d; padding-top: 2px; } /* signal red lifted to 5:1 on the dark card */
  .name { font-family: var(--display); font-weight: 650; font-size: 15px; line-height: 1.25; color: var(--paper); }
  .track { grid-column: 1 / -1; align-self: end; height: 2px; background: #ebebea1f; overflow: hidden; }
  .track i { display: block; height: 100%; background: var(--signal); transform-origin: left; transition: transform .25s linear; }

  /* Wide (home): edge to edge, scaled in and letterboxed until the scroll opens it (--o, 0 to 1).
     Without script or with reduced motion --o is unset and the screen simply stands open. */
  .film.wide { gap: 16px; }
  .film-head { display: flex; justify-content: space-between; align-items: baseline; gap: 8px 24px; flex-wrap: wrap; }
  .film-title { font-family: var(--display); font-weight: 750; font-stretch: 112%; font-size: clamp(15px, 1.4vw, 19px); letter-spacing: .22em; text-transform: uppercase; }
  .film-meta { font-family: var(--display); font-weight: 650; font-stretch: 110%; font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: var(--concrete); }
  .film.wide .screen { aspect-ratio: auto; height: min(56.25vw, calc(100svh - 72px)); border-radius: calc((1 - var(--o, 1)) * 14px); scale: calc(.9 + .1 * var(--o, 1)); box-shadow: none; }
  /* Once the film plays the frame stands fully open, wherever the scroll is. */
  .film.wide.playing .screen { scale: 1; border-radius: 0; }
  .film.wide .bar { height: 14%; transition: none; }
  .film.wide .bar.top { transform: translateY(calc(-101% * var(--o, 1))); }
  .film.wide .bar.bottom { transform: translateY(calc(101% * var(--o, 1))); }

  @media (max-width: 760px) {
    /* Chapters become one swipeable row so the film block stays short on a phone. */
    .chapters { grid-template-columns: none; grid-auto-flow: column; grid-auto-columns: 64%; gap: 8px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
    .chapters::-webkit-scrollbar { display: none; }
    .chapters li { scroll-snap-align: start; }
    .chapters button { grid-template-columns: 1fr; row-gap: 6px; padding: 8px 8px 10px; }
    .name { font-size: 14px; }
    .play { width: 64px; height: 64px; }
    .start { flex-direction: column; gap: 12px; }
    .start-text { text-align: center; }
    .slate { display: none; }
  }
  @media (max-width: 400px) {
    .start-text small { font-size: 11px; letter-spacing: .12em; }
  }
</style>
