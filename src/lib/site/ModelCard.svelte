<script>
  // A model in the archive: the cover of its first build, the make on a riveted plate, and how
  // many builds and tuning points sit behind it.
  import { base } from '$app/paths'
  import { Wrench } from '@lucide/svelte'
  import Photo from './Photo.svelte'
  import { plural } from './data.js'

  /** @type {{ model: import('./models.js').Model, sizes?: string, eager?: boolean }} */
  let { model, sizes = '(max-width: 700px) 85vw, 30vw', eager = false } = $props()
  let builds = $derived(model.builds.length)
</script>

<a class="card" href={`${base}/proekty/${model.slug}`}>
  <span class="frame">
    {#if model.cover}<Photo base={model.cover.src} alt={model.name} {sizes} {eager} w={model.cover.w} h={model.cover.h} />{/if}
    <span class="plate" aria-hidden="true">{model.brand}</span>
  </span>
  <span class="strip">
    <span class="name">{model.name}</span>
    <span class="meta">
      <span>{builds} {plural(builds, ['проект', 'проекта', 'проектов'])} · {model.photos} фото</span>
      {#if model.tuningCount}<span class="works"><Wrench size={13} />{model.tuningCount} {plural(model.tuningCount, ['пункт', 'пункта', 'пунктов'])} тюнинга</span>{/if}
    </span>
  </span>
</a>

<style>
  .card { display: grid; height: 100%; grid-template-rows: 1fr auto; background: #101010; border: 1px solid var(--rule); border-radius: 4px; overflow: hidden; color: var(--paper); transition: border-color .3s, transform .35s var(--ease); }
  .card:hover { border-color: #ebebea40; transform: translateY(-3px); }
  .frame { position: relative; display: block; min-height: 0; aspect-ratio: var(--a, 3 / 4); overflow: hidden; background: var(--asphalt-2); }
  .frame :global(img) { width: 100%; height: 100%; object-fit: cover; transition: transform .8s var(--ease); }
  .card:hover .frame :global(img) { transform: scale(1.04); }
  .plate { position: absolute; left: 12px; top: 12px; padding: 4px 10px 3px; background: linear-gradient(180deg, #d9dcdf, #9ea3a8); color: #141414; border-radius: 2px;
    font-family: var(--display); font-weight: 800; font-stretch: 112%; font-size: 11px; letter-spacing: .16em; box-shadow: inset 0 1px 0 #fff8, 0 2px 4px #000a; }
  .strip { display: grid; gap: 6px; padding: 14px 16px 16px; border-top: 2px solid #0a0a0a; }
  .name { font-family: var(--display); font-weight: 700; font-size: 19px; line-height: 1.2; }
  .meta { display: flex; flex-wrap: wrap; gap: 6px 14px; font-size: 13px; color: var(--concrete); }
  .works { display: inline-flex; align-items: center; gap: 6px; }
  .works :global(svg) { color: var(--signal); }
  @media (prefers-reduced-motion: reduce) {
    .card, .frame :global(img) { transition: none; }
    .card:hover { transform: none; }
    .card:hover .frame :global(img) { transform: none; }
  }
</style>
