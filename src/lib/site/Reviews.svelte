<script>
  // Reviews as workshop job tickets: the card that hangs on a motorcycle while it is in the
  // workshop. The stub names the bike and the day the review was published, a perforated tear
  // line with notches, the client's words from Yandex Maps, a signature line and the red
  // "ВЫДАН" stamp: the bike went home.
  import { ChevronLeft, ChevronRight, Star, ArrowUpRight } from '@lucide/svelte'
  import { reviews, mapLinks } from './data.js'
  import { dragScroll } from './drag-scroll.js'

  /** @type {HTMLElement} */ let row
  /** @param {number} dir */
  const scrollBy = dir => row.scrollBy({ left: dir * row.clientWidth * .8, behavior: 'smooth' })
  const hex = '5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96'
  const months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря']
  /** "23 сентября 2026" from 2026-09-23, the same on the server and in the browser. @param {string} d */
  const day = d => { const [y, m, n] = d.split('-').map(Number); return `${n} ${months[m - 1]} ${y}` }
</script>

<div class="reviews">
  <ul class="row shelf" bind:this={row} use:dragScroll>
    {#each reviews as review, i}
      <li>
        <article class="ticket" style={`--tilt:${(i % 3 - 1) * .6}deg`}>
          <header class="stub">
            <span class="no">{review.bike}</span>
            <time class="date" datetime={review.date}>{day(review.date)}</time>
          </header>
          <blockquote>
            <p>{review.text}</p>
          </blockquote>
          <footer>
            <span class="sign"><small>Клиент</small>{review.author}</span>
            <span class="stamp" aria-hidden="true">Выдан</span>
          </footer>
        </article>
      </li>
    {/each}
  </ul>
  <div class="controls">
    <a class="source" href={mapLinks.reviews} target="_blank" rel="noopener">
      <span class="stars" aria-hidden="true">{#each Array(5) as _}<Star size={14} fill="currentColor" />{/each}</span>
      <span><b>5,0</b> · отзывы на Яндекс Картах</span><ArrowUpRight size={15} />
    </a>
    <button aria-label="Предыдущие отзывы" onclick={() => scrollBy(-1)}>
      <svg viewBox="-12 -12 24 24" aria-hidden="true"><polygon points={hex} /></svg><ChevronLeft size={18} />
    </button>
    <button aria-label="Следующие отзывы" onclick={() => scrollBy(1)}>
      <svg viewBox="-12 -12 24 24" aria-hidden="true"><polygon points={hex} /></svg><ChevronRight size={18} />
    </button>
  </div>
</div>

<style>
  .row { display: flex; gap: 22px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding-block: 6px 10px; }
  .row li { flex: none; width: min(84vw, 460px); scroll-snap-align: start; display: flex; }

  /* The ticket: dark card stock, notches cut at the tear line. */
  .ticket { --cut: 58px; position: relative; flex: 1; display: flex; flex-direction: column; background: linear-gradient(170deg, #202020, #181818 60%, #151515);
    border-radius: 4px; box-shadow: inset 0 0 0 1px #ebebea1c; transform: rotate(var(--tilt)); transition: transform .35s var(--ease);
    -webkit-mask: radial-gradient(circle 10px at left var(--cut), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 10px at right var(--cut), #0000 97%, #000) right / 51% 100% no-repeat;
    mask: radial-gradient(circle 10px at left var(--cut), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 10px at right var(--cut), #0000 97%, #000) right / 51% 100% no-repeat; }
  .ticket:hover { transform: rotate(0deg) translateY(-3px); }
  .stub { height: var(--cut); display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 0 24px;
    border-bottom: 2px dashed #ebebea26; }
  .no { font-family: var(--display); font-weight: 600; font-stretch: 108%; font-size: 11.5px; letter-spacing: .14em; text-transform: uppercase; color: var(--concrete); }
  .no { min-width: 0; color: var(--paper); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .date { flex: none; font-family: var(--display); font-weight: 600; font-stretch: 104%; font-size: 12px; letter-spacing: .06em; color: var(--concrete); font-variant-numeric: tabular-nums; }

  blockquote { flex: 1; margin: 0; padding: 22px 24px 18px; }
  blockquote p { font-size: 16px; line-height: 1.55; color: var(--paper); }
  blockquote p::before { content: '«'; color: var(--signal); font-family: var(--display); font-weight: 700; margin-right: 2px; }
  blockquote p::after { content: '»'; color: var(--signal); font-family: var(--display); font-weight: 700; margin-left: 2px; }

  footer { position: relative; display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; padding: 0 24px 22px; }
  .sign { display: grid; gap: 4px; min-width: 0; padding-top: 8px; border-top: 1px solid #ebebea33; flex: 0 1 60%;
    font-family: var(--display); font-weight: 650; font-stretch: 100%; font-size: 17px; }
  .sign small { font-family: var(--text); font-weight: 400; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; color: var(--concrete); }
  /* A rubber stamp: uneven red frame, slightly turned, a little faded. */
  .stamp { flex: none; padding: 6px 12px 5px; border: 2px solid var(--signal); border-radius: 3px; box-shadow: inset 0 0 0 1.5px #131313, inset 0 0 0 3px #d23f2a99;
    font-family: var(--display); font-weight: 800; font-stretch: 118%; font-size: 15px; letter-spacing: .16em; text-transform: uppercase; color: var(--signal);
    transform: rotate(-9deg); opacity: .82; mix-blend-mode: screen; }

  .controls { display: flex; align-items: center; gap: 10px; margin-top: 18px; }
  .source { order: 3; margin-left: auto; display: inline-flex; align-items: center; gap: 10px; padding: 8px 4px; font-size: 14px; color: var(--concrete); transition: color .2s; }
  .source b { color: var(--paper); font-family: var(--display); }
  .source:hover { color: var(--paper); }
  .stars { display: inline-flex; gap: 1px; color: #f5b301; }
  .controls button { position: relative; width: 46px; height: 46px; display: grid; place-items: center; color: var(--paper); }
  .controls svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; transition: transform .45s var(--ease); }
  .controls polygon { fill: #111; stroke: #ebebea4d; stroke-width: 1.1; stroke-linejoin: round; transition: fill .25s, stroke .25s; }
  .controls button :global(svg.lucide) { position: relative; }
  .controls button:hover svg { transform: rotate(60deg); }
  .controls button:hover polygon { fill: var(--signal); stroke: var(--signal); }

  @media (max-width: 560px) {
    .ticket { --cut: 64px; }
    .stub, blockquote, footer { padding-left: 18px; padding-right: 18px; }
    .stub { flex-direction: column; align-items: flex-start; justify-content: center; gap: 4px; }
    .no { max-width: 100%; white-space: normal; line-height: 1.25; font-size: 10.5px; }
    .source { margin-left: 0; order: 0; width: 100%; }
    .controls { flex-wrap: wrap; }
    blockquote p { font-size: 15px; }
  }
</style>
