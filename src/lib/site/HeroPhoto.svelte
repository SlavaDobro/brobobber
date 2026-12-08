<script>
  // Home hero (client edits 2.0: a motorcycle instead of the roller door). Full Black Sportster №13
  // from the workshop, BROBOBBER on its tyres, fills the screen above a dark band with the text.
  // The photo comes up from the dark once, like a lamp switched on in the workshop.
  import Photo from './Photo.svelte'

  /** @type {{ photo?: string, alt?: string, children?: import('svelte').Snippet }} */
  let { photo = '/images/photos/hero/01', alt = 'Harley-Davidson Sportster Full Black №13 мастерской Brobobber, на шинах надпись BROBOBBER', children } = $props()
</script>

<section class="hero">
  <div class="shot"><Photo base={photo} {alt} sizes="100vw" cover eager /></div>
  <div class="copy">{@render children?.()}</div>
</section>

<style>
  .hero { position: relative; display: grid; grid-template-rows: minmax(0, 1fr) auto; height: 100vh; height: 100svh; background: var(--asphalt); overflow: hidden; }
  .shot { position: relative; min-height: 0; }
  /* The bike sits in the middle of the frame, a little above centre to clear the header. */
  .shot :global(img) { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 55%;
    animation: lamp 1.6s cubic-bezier(.22, 1, .36, 1) both; }
  /* Top: the header reads over the brick wall. Bottom: the paving melts into the text band. */
  .shot::after { content: ''; position: absolute; inset: 0; pointer-events: none;
    background: linear-gradient(180deg, #0f100ea6 0, #0f100e00 calc(var(--header) + 60px), #0f100e00 72%, var(--asphalt) 100%); }
  @keyframes lamp { from { opacity: 0; filter: brightness(.35); transform: scale(1.04); } to { opacity: 1; filter: none; transform: none; } }

  .copy { position: relative; z-index: 1; width: 100%; max-width: var(--max); margin: 0 auto; padding: clamp(8px, 2vh, 20px) var(--gutter) clamp(24px, 5vh, 48px); }
  /* Wide screens: the heading and lead on the left, the buttons on the right. */
  @media (min-width: 1000px) {
    .copy :global(.hero-copy) { max-width: none; grid-template-columns: minmax(0, 1fr) auto; align-items: end; column-gap: 48px; }
    .copy :global(.hero-title), .copy :global(.lead) { grid-column: 1; max-width: 680px; }
    .copy :global(.hero-actions) { grid-column: 2; grid-row: 1 / span 2; align-self: end; flex-wrap: nowrap; }
  }
  @media (prefers-reduced-motion: reduce) {
    .shot :global(img) { animation: none; }
  }
  /* Phones on their side: only the heading and buttons stay. */
  @media (max-height: 520px) {
    .hero { height: auto; grid-template-rows: 62vh auto; }
    .copy :global(.lead) { display: none; }
    .copy :global(.hero-copy) { gap: 10px; }
    .copy :global(.hero-title) { font-size: 22px; }
    .copy :global(.hero-actions) { display: flex; }
    .copy :global(.hero-actions .btn) { height: 42px; padding: 0 16px; }
    .copy { padding-bottom: 12px; }
  }
  /* Phones and tablets: the dashboard bar takes the bottom of the screen. */
  @media (max-width: 1250px) and (min-height: 521px) {
    .hero { height: calc(100svh - 64px - env(safe-area-inset-bottom)); }
  }
  /* Narrow screens: a cover crop would cut the wheels, so the photo is sized to the bike's length
     and stands on the text band; the wall above it fades into the page. */
  @media (max-aspect-ratio: 1 / 1) {
    .shot :global(img) { inset: auto; left: -19%; bottom: 0; width: 138%; max-width: none; height: auto; max-height: none;
      -webkit-mask-image: linear-gradient(180deg, transparent, #000 30%); mask-image: linear-gradient(180deg, transparent, #000 30%); }
    .shot::after { background: linear-gradient(180deg, #0f100e00 84%, var(--asphalt) 100%); }
  }
  @media (max-width: 640px) {
    .copy { padding-bottom: 20px; }
    .copy :global(.lead) { font-size: 16px; }
    .copy :global(.hero-actions) { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    .copy :global(.hero-actions .btn) { padding: 0 6px; height: 50px; font-size: clamp(12.5px, 3.7vw, 15px); }
  }
</style>
