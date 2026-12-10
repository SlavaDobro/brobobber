<script>
  // Any page or post written in WordPress.
  import { bb } from 'bb'
  const entry = bb.entry
</script>

<section class="entry-page">
  <div class="wrap">
    {#if entry.title}<h1 class="h2">{entry.title}</h1>{/if}
    <div class="entry">{@html entry.html}</div>
  </div>
</section>

<style>
  .entry-page { padding: calc(var(--header) + clamp(40px, 6vw, 88px)) 0 clamp(64px, 8vw, 112px); }
  .entry { max-width: 78ch; margin-top: 28px; display: grid; gap: 14px; line-height: 1.6; }
  .entry :global(> *) { margin: 0; min-width: 0; }
  .entry :global(h2) { margin-top: 24px; font-family: var(--display); font-weight: 700; font-size: 22px; line-height: 1.25; }
  .entry :global(h3) { margin-top: 14px; font-family: var(--display); font-weight: 650; font-size: 18px; }
  .entry :global(p), .entry :global(li) { color: var(--concrete); }
  .entry :global(ul) { list-style: disc; padding-left: 22px; }
  .entry :global(ol) { list-style: decimal; padding-left: 22px; }
  .entry :global(a) { color: var(--paper); text-decoration: underline; text-underline-offset: 3px; }
  .entry :global(img) { max-width: 100%; height: auto; border-radius: 4px; }
</style>
