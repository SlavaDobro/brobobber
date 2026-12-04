<script>
  // The models the workshop specialises in (client edits 2.0), led by the one it builds most:
  // the same Sportster Forty Eight in three characters. Three side shots of real builds sit on
  // top of each other and cross-fade when a paint chip is chosen; the line under the photo names
  // the build. Next to it the whole range as a parts-catalogue list, each model leading to a build.
  import { base } from '$app/paths'
  import { ArrowRight } from '@lucide/svelte'
  import Photo from './Photo.svelte'
  import { projects } from './data.js'

  const builds = [
    { name: 'Белый Forty Eight', note: 'Белые боковины шин, бак в цвет', paint: '#ecebe6', photo: '/images/photos/48white/01', slug: 'harley-davidson-forty-eight-white' },
    { name: 'Чёрный №13', note: 'Full Black, надписи BROBOBBER на шинах', paint: '#101010', photo: '/images/photos/fullback/01', slug: 'harley-davidson-sportster-1200-full-back' },
    { name: 'Серый Nardo', note: 'Бак Nardo Grey, пружинное седло', paint: '#8c9094', photo: '/images/photos/48nardogray/18', slug: 'harley-davidson-48-nardo-gray' },
  ]
  let pick = $state(0)

  /** The client's own list; a model links to a build when there is one on the site. */
  const range = [
    { brand: 'Harley-Davidson', models: [
      { name: 'Sportster 883', slug: 'harley-davidson-sportster-883' },
      { name: 'Sportster 1200', slug: 'harley-davidson-sportster-1200-full-back' },
      { name: 'Forty Eight', slug: 'harley-davidson-forty-eight-white' },
      { name: 'Fat Boy', slug: 'harley-davidson-fat-boy' },
      { name: 'Breakout', soon: 'Проект в работе' },
    ] },
    { brand: 'Triumph', models: [
      { name: 'Bonneville T100 / T120', slug: 'triumph-bonneville-t100' },
      { name: 'Bonneville Bobber', slug: 'triumph-bonneville-bobber' },
      { name: 'Rocket 3', slug: 'triumph-rocket-3r' },
    ] },
    { brand: 'Indian', models: [{ name: 'Scout', slug: 'indian-scout-bobber' }] },
  ]
  const known = new Set(projects.map(p => p.slug))
</script>

<div class="range">
  <figure class="sportster">
    <div class="stage">
      {#each builds as build, i}
        <div class="frame" class:on={i === pick} aria-hidden={i !== pick}>
          <Photo base={build.photo} alt={`Harley-Davidson Sportster: ${build.name.toLowerCase()}`} sizes="(max-width: 900px) 100vw, 58vw" cover />
        </div>
      {/each}
      <span class="caption-tag">Один Sportster — три характера</span>
    </div>
    <figcaption>
      <div class="chips" role="group" aria-label="Выбрать сборку">
        {#each builds as build, i}
          <button class:on={i === pick} aria-pressed={i === pick} onclick={() => pick = i} onmouseenter={() => pick = i}>
            <span class="paint" style={`--paint:${build.paint}`} aria-hidden="true"></span>{build.name}
          </button>
        {/each}
      </div>
      <p class="note">{builds[pick].note}</p>
      {#if known.has(builds[pick].slug)}<a class="link-steel go" href={`${base}/proekty/${builds[pick].slug}`}>Смотреть проект <ArrowRight size={15} /></a>{/if}
    </figcaption>
  </figure>

  <div class="catalog">
    {#each range as group}
      <div class="group">
        <h3 class="brand">{group.brand}</h3>
        <ul>
          {#each group.models as model}
            <li>
              {#if model.slug && known.has(model.slug)}
                <a href={`${base}/proekty/${model.slug}`}><span>{model.name}</span><ArrowRight size={16} /></a>
              {:else}
                <span class="row"><span>{model.name}</span>{#if model.soon}<em>{model.soon}</em>{/if}</span>
              {/if}
            </li>
          {/each}
        </ul>
      </div>
    {/each}
  </div>
</div>

<style>
  .range { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 4fr); gap: clamp(24px, 4vw, 56px); align-items: start; }

  /* Three builds stacked in one frame; only opacity changes, so nothing jumps. */
  .sportster { margin: 0; display: grid; gap: 16px; }
  .stage { position: relative; aspect-ratio: 4 / 3; overflow: hidden; border-radius: 4px; background: var(--asphalt-2); }
  .frame { position: absolute; inset: 0; opacity: 0; transition: opacity .6s var(--ease); }
  .frame.on { opacity: 1; }
  .frame :global(img) { width: 100%; height: 100%; object-fit: cover; }
  .caption-tag { position: absolute; left: 14px; top: 14px; padding: 6px 10px; background: #131313d9; border-radius: 2px; font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 11px; letter-spacing: .18em; text-transform: uppercase; color: var(--paper); }
  figcaption { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; }
  .chips { display: flex; flex-wrap: wrap; gap: 8px; }
  .chips button { display: inline-flex; align-items: center; gap: 10px; min-height: 44px; padding: 8px 14px 8px 10px; border: 1px solid var(--rule); border-radius: 100px; font-family: var(--display); font-weight: 650; font-size: 14px; color: var(--concrete); transition: border-color .2s, color .2s; }
  .chips button:hover { color: var(--paper); border-color: #ebebea59; }
  .chips button.on { color: var(--paper); border-color: var(--signal); }
  /* A paint chip: the tank colour as a small glossy drop. */
  .paint { width: 22px; height: 22px; border-radius: 50%; background: radial-gradient(circle at 35% 30%, #ffffff8c, transparent 45%), var(--paint); box-shadow: inset 0 0 0 1px #ffffff2e, 0 2px 6px #000a; }
  .note { flex: 1 1 220px; font-size: 14.5px; color: var(--concrete); }
  .go { display: inline-flex; align-items: center; gap: 6px; }

  /* The range as a parts-catalogue page: brand headings, models on dotted lines. */
  .catalog { display: grid; gap: 26px; padding: clamp(20px, 2.5vw, 28px); background: #0e0e0e; border: 1px solid var(--rule); border-radius: 4px; }
  .brand { font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 12px; letter-spacing: .2em; text-transform: uppercase; color: var(--signal); margin-bottom: 6px; }
  .group ul { display: grid; }
  .group li a, .row { display: flex; align-items: center; justify-content: space-between; gap: 12px; min-height: 44px; padding: 8px 0; border-bottom: 1px dashed #ebebea1f;
    font-family: var(--display); font-weight: 650; font-size: 17px; color: var(--paper); }
  .group li a :global(svg) { flex: none; color: var(--concrete); transition: transform .2s, color .2s; }
  .group li a:hover :global(svg) { transform: translateX(3px); color: var(--signal); }
  .row em { font-style: normal; font-family: var(--text); font-weight: 400; font-size: 12.5px; color: var(--concrete); padding: 3px 8px; border: 1px solid var(--rule); border-radius: 100px; }

  @media (max-width: 900px) {
    .range { grid-template-columns: 1fr; }
  }
  @media (prefers-reduced-motion: reduce) {
    .frame { transition: none; }
  }
</style>
