<script>
  // Bikes for sale, laid out like the workshop's own garage: an inventory board up top, then every
  // bike as a lot with a price tag on its photo, a strip of frames, an instrument row with year,
  // mileage and price, and a checklist of what the workshop did to it.
  import { base } from '$app/paths'
  import Photo from '$lib/site/Photo.svelte'
  import PriceTag from '$lib/site/PriceTag.svelte'
  import Odometer from '$lib/site/Odometer.svelte'
  import Faq from '$lib/site/Faq.svelte'
  import { ArrowUpRight, Check, Send, ShieldCheck, MapPin, Clock } from '@lucide/svelte'
  import { contacts, plural } from '$lib/site/data.js'
  import { stock, stockKinds, stockPlaces, stockAds } from '$lib/site/stock.js'
  import { stockFaq } from '$lib/site/faq.js'

  // For sale now, and sold ones kept on their own tab so the history of the builds stays.
  const live = stock.filter(bike => bike.status === 'sale')
  const sold = stock.filter(bike => bike.status === 'sold')
  const count = (/** @type {string} */ k) => live.filter(bike => bike.kind === k).length
  const latest = live.map(bike => bike.date).sort().at(-1)
  /** '' — everything for sale, a kind, or 'sold'. */
  let kind = $state('')
  let shown = $derived(kind === 'sold' ? sold : live.filter(bike => !kind || bike.kind === kind))
  /** @type {Record<string, number>} */
  let frame = $state({})

  const money = (/** @type {number} */ n) => !n ? 'по запросу' : n.toLocaleString('ru-RU').replace(/\s/g, ' ') + ' ₽'
  const day = (/** @type {string} */ d) => new Date(d).toLocaleDateString('ru-RU', { day: 'numeric', month: 'long' })
  const hex = '5.75,-9.96 11.5,0 5.75,9.96 -5.75,9.96 -11.5,0 -5.75,-9.96'
</script>

<svelte:head>
  <title>Мотоциклы в наличии — Brobobber</title>
  <meta name="description" content="Мотоциклы, которые можно купить в мастерской Brobobber в Москве: новые проекты мастерской, проекты клиентов на комиссии и б/у. Фото, пробег, цена, гарантия и где посмотреть." />
</svelte:head>

<section class="garage">
  <div class="wrap garage-grid">
    <div class="copy">
      <nav class="crumbs" aria-label="Вы здесь"><a href="{base}/">Главная</a><span aria-hidden="true">/</span></nav>
      <h1 class="h1">Мотоциклы в наличии</h1>
      <p class="lead">Новые проекты мастерской, мотоциклы клиентов на комиссии и б/у на реализации. На каждой карточке видно, где стоит мотоцикл и какая на него гарантия.</p>
      <div class="actions">
        <a class="btn btn-signal" href="#zayavka">Спросить о мотоцикле</a>
        <a class="btn btn-line" href={contacts.channel.href} target="_blank" rel="noopener"><Send size={16} />Telegram-канал</a>
      </div>
    </div>

    <!-- Inventory board on the garage wall. -->
    <aside class="board" aria-label="Сейчас в гараже">
      <span class="rivets" aria-hidden="true"></span>
      <span class="board-title">Гараж · учёт</span>
      <Odometer value={String(live.length)} label={plural(live.length, ['мотоцикл в наличии', 'мотоцикла в наличии', 'мотоциклов в наличии'])} />
      <ul class="tally">
        {#each Object.entries(stockKinds) as [key, item]}{#if count(key)}<li><span class={`dot ${key}`}></span>{item.short}<b>{count(key)}</b></li>{/if}{/each}
        {#if sold.length}<li class="sold-row"><span class="dot sold"></span>Продано<b>{sold.length}</b></li>{/if}
      </ul>
      {#if latest}<span class="updated">Обновлено {day(latest)}</span>{/if}
    </aside>
  </div>
</section>

<section class="section lots-section">
  <div class="wrap">
    {#if live.length || sold.length}
      <div class="switch" role="group" aria-label="Категория">
        <button class:on={!kind} aria-pressed={!kind} onclick={() => kind = ''}>В продаже<i>{live.length}</i></button>
        {#each Object.entries(stockKinds) as [key, item]}
          {#if count(key)}<button class:on={kind === key} aria-pressed={kind === key} onclick={() => kind = kind === key ? '' : key}>{item.short}<i>{count(key)}</i></button>{/if}
        {/each}
        {#if sold.length}<button class="sold-tab" class:on={kind === 'sold'} aria-pressed={kind === 'sold'} onclick={() => kind = kind === 'sold' ? '' : 'sold'}>Продано<i>{sold.length}</i></button>{/if}
      </div>

      <ol class="lots">
        {#each shown as bike, i (bike.slug)}
          {@const n = frame[bike.slug] ?? 0}
          {@const sale = bike.status === 'sale'}
          <li class="lot" class:flip={i % 2 === 1} class:gone={!sale}>
            <div class="gallery">
              <div class="shot tag-host">
                <Photo base={bike.photos[n]} alt={`${bike.name}, фото ${n + 1}`} sizes="(max-width: 900px) 100vw, 46vw" />
                <PriceTag kind={sale || !(bike.sold || bike.price) ? stockKinds[bike.kind].short : 'Продан'} price={sale ? bike.price : bike.sold ?? bike.price} was={sale ? 0 : bike.price} sold={!sale} year={bike.year} km={bike.km} swing={i % 2 ? 5 : -6} size="l" />
              </div>
              {#if bike.photos.length > 1}
                <div class="frames" role="group" aria-label="Фото">
                  {#each bike.photos as photo, j}
                    <button class:on={j === n} aria-label={`Фото ${j + 1}`} aria-pressed={j === n} onclick={() => frame[bike.slug] = j}><Photo base={photo} sizes="110px" cover /></button>
                  {/each}
                </div>
              {/if}
            </div>

            <div class="sheet">
              <div class="sheet-top">
                <span class={`kind ${bike.kind}`}>{stockKinds[bike.kind].name}</span>
                {#if sale}
                  <span class="place" class:away={bike.place === 'owner'}><MapPin size={14} /><b>{stockPlaces[bike.place].name}</b> · {stockPlaces[bike.place].note}</span>
                {:else}
                  <span class="place away"><b>Продан</b></span>
                {/if}
              </div>
              <h2 class="name">{bike.name}</h2>
              {#if bike.text}<p class="text">{bike.text}</p>{/if}
              <dl class="dash">
                <div><dt>Год</dt><dd>{bike.year}</dd></div>
                <div><dt>Пробег</dt><dd>{bike.kmNote ?? (bike.km ? bike.km.toLocaleString('ru-RU') : '—')}<small>{bike.km || bike.kmNote ? 'км' : ''}</small></dd></div>
                {#if sale}
                  <div class="price"><dt>Цена</dt><dd>{money(bike.price)}</dd></div>
                {:else if bike.sold || bike.price}
                  <div class="price"><dt>Продан за</dt><dd>{#if bike.sold && bike.sold !== bike.price}<s>{money(bike.price)}</s> {/if}{money(bike.sold ?? bike.price)}</dd></div>
                {/if}
              </dl>
              {#if sale}<p class="warranty"><ShieldCheck size={17} />{stockKinds[bike.kind].warranty}</p>{/if}
              {#if bike.works.length}
                <div class="works">
                  <span class="works-title">{bike.kind === 'used' ? 'Что важно' : 'Сделано в мастерской'}</span>
                  <ul>
                    {#each bike.works as work}
                      <li><span class="nut" aria-hidden="true"><svg viewBox="-12 -12 24 24"><polygon points={hex} /></svg><Check size={11} strokeWidth={3} /></span>{work}</li>
                    {/each}
                  </ul>
                </div>
              {/if}
              {#if sale}
                <p class="date"><Clock size={13} />Цена и наличие на {day(bike.date)}. {contacts.visit}.</p>
                <div class="actions">
                  <a class="btn btn-signal" href="#zayavka">Узнать о мотоцикле</a>
                  {#if bike.post}<a class="link-steel" href={`${contacts.channel.href}/${bike.post}`} target="_blank" rel="noopener">Пост в канале <ArrowUpRight size={14} /></a>{/if}
                  {#if bike.ad}<a class="link-steel" href={bike.ad} target="_blank" rel="noopener">Объявление на Авито <ArrowUpRight size={14} /></a>{/if}
                </div>
              {:else}
                <p class="date">{#if bike.date}Продан {day(bike.date)}. {/if}Нужен похожий — подберём или построим.</p>
                <div class="actions"><a class="btn btn-line" href="#zayavka">Хочу такой же</a></div>
              {/if}
            </div>
          </li>
        {/each}
      </ol>

      {#if kind !== 'sold' && stockAds.length}
        <!-- The rest of the selection, without photos yet: a plain list of listings. -->
        <div class="more-ads">
          <h2 class="h3">Ещё в продаже</h2>
          <p class="muted">Фото, цена и подробности — в объявлениях. Спросите мастера: расскажем о мотоцикле и покажем вживую.</p>
          <ul>
            {#each stockAds as ad}
              <li><a href={ad.ad} target="_blank" rel="noopener"><span class="ad-name">{ad.name}</span><span class="ad-meta">{ad.year} · {ad.km.toLocaleString('ru-RU')} км</span><ArrowUpRight size={16} /></a></li>
            {/each}
          </ul>
        </div>
      {/if}
    {:else}
      <div class="empty">
        <span class="rivets" aria-hidden="true"></span>
        <h2 class="h2">Гараж пока пуст</h2>
        <p class="lead">Новые мотоциклы первыми появляются в нашем Telegram-канале. Или расскажите, что ищете, — подберём на рынке.</p>
        <a class="btn btn-signal" href={contacts.channel.href} target="_blank" rel="noopener">Открыть канал {contacts.channel.handle}</a>
      </div>
    {/if}
  </div>
</section>

<section class="section">
  <div class="wrap two">
    <h2 class="h2">Вопросы о покупке</h2>
    <Faq items={stockFaq} />
  </div>
</section>

<style>
  .actions { display: flex; flex-wrap: wrap; gap: 12px 20px; align-items: center; }
  .actions .btn :global(svg) { margin-right: 2px; }
  .actions .link-steel { display: inline-flex; align-items: center; gap: 6px; }
  .rivets { position: absolute; inset: 10px; pointer-events: none;
    background: radial-gradient(circle at 3px 3px, #5c5c5c 0 1.6px, #0a0a0a 2.4px, transparent 3.2px) 0 0 / 100% 100% no-repeat,
      radial-gradient(circle at calc(100% - 3px) 3px, #5c5c5c 0 1.6px, #0a0a0a 2.4px, transparent 3.2px) 0 0 / 100% 100% no-repeat,
      radial-gradient(circle at 3px calc(100% - 3px), #5c5c5c 0 1.6px, #0a0a0a 2.4px, transparent 3.2px) 0 0 / 100% 100% no-repeat,
      radial-gradient(circle at calc(100% - 3px) calc(100% - 3px), #5c5c5c 0 1.6px, #0a0a0a 2.4px, transparent 3.2px) 0 0 / 100% 100% no-repeat; }

  /* Garage: title on the left, the inventory board on the right, over a slatted door. */
  .garage { padding: calc(var(--header) + clamp(40px, 6vw, 88px)) 0 clamp(40px, 5vw, 72px);
    background: repeating-linear-gradient(180deg, #ffffff06 0 1px, transparent 1px 44px), linear-gradient(180deg, #181818, var(--asphalt)); border-bottom: 1px solid var(--rule); }
  .garage-grid { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 4fr); gap: clamp(28px, 5vw, 80px); align-items: end; }
  .copy { display: grid; gap: 22px; justify-items: start; container-type: inline-size; }
  .copy .h1 { font-size: clamp(34px, min(6vw, 10.5cqi), 84px); }
  .crumbs { display: flex; gap: 8px; font-size: 14px; color: var(--concrete); }
  .crumbs a:hover { color: var(--paper); }
  .board { position: relative; display: grid; gap: 18px; padding: 30px 28px 26px; background: linear-gradient(155deg, #1f1f1f, #141414); border: 1px solid var(--rule); border-radius: 3px; box-shadow: 0 24px 40px -28px #000; }
  .board-title { font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 11px; letter-spacing: .22em; text-transform: uppercase; color: var(--signal); }
  .board :global(.value) { font-size: clamp(64px, 7vw, 104px); }
  .tally { display: grid; gap: 2px; border-top: 1px dashed #ebebea26; padding-top: 12px; }
  .tally li { display: flex; align-items: center; gap: 10px; padding: 6px 0; font-size: 15px; color: var(--concrete); }
  .tally b { margin-left: auto; font-family: var(--display); font-weight: 700; font-size: 20px; color: var(--paper); font-variant-numeric: tabular-nums; }
  .dot { width: 10px; height: 10px; clip-path: polygon(25% 0, 75% 0, 100% 50%, 75% 100%, 25% 100%, 0 50%); background: var(--signal); }
  .dot.commission { background: var(--steel); }
  .dot.used { background: var(--concrete); }
  .dot.sold { background: #3a3a3a; box-shadow: inset 0 0 0 1px #ebebea40; }
  .sold-row { opacity: .7; }
  .updated { font-size: 12.5px; color: var(--concrete); }

  /* Type switch: a toggle with a red hex on the chosen side. */
  .switch { display: inline-flex; flex-wrap: wrap; gap: 4px; padding: 4px; margin-bottom: clamp(36px, 5vw, 64px); background: #0e0e0e; border: 1px solid var(--rule); border-radius: 4px; }
  .switch button { display: inline-flex; align-items: center; gap: 10px; padding: 10px 16px; border-radius: 3px; font-family: var(--display); font-weight: 650; font-stretch: 104%; font-size: 14px; color: var(--concrete); transition: background-color .2s, color .2s; }
  .switch button i { font-style: normal; min-width: 22px; padding: 1px 6px; border-radius: 3px; background: #ffffff0f; font-size: 12px; text-align: center; font-variant-numeric: tabular-nums; }
  .switch button:hover { color: var(--paper); }
  .switch button.on { background: var(--paper); color: var(--asphalt); }
  .switch button.on i { background: var(--signal); color: #fff; }

  /* Lots */
  .lots { display: grid; gap: clamp(64px, 8vw, 120px); }
  .lot { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); gap: clamp(28px, 5vw, 80px); align-items: center; }
  .lot.flip .gallery { order: 2; }
  .gallery { display: grid; gap: 10px; min-width: 0; }
  .shot { position: relative; aspect-ratio: 4 / 5; border-radius: 3px; overflow: hidden; background: var(--asphalt-2); }
  .shot :global(img) { width: 100%; height: 100%; }
  .frames { display: grid; grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)); gap: 8px; padding: 8px; background: #0a0a0a; border-radius: 3px; }
  .frames button { aspect-ratio: 1; border-radius: 2px; overflow: hidden; opacity: .5; box-shadow: inset 0 0 0 1px #ebebea1a; transition: opacity .2s, box-shadow .2s; }
  .frames button:hover { opacity: .85; }
  .frames button.on { opacity: 1; box-shadow: 0 0 0 2px var(--signal); }
  .frames :global(img) { width: 100%; height: 100%; object-fit: cover; }

  .sheet { display: grid; gap: 18px; justify-items: start; min-width: 0; }
  .sheet-top { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
  .kind { padding: 4px 10px; border: 1.5px solid var(--signal); border-radius: 2px; font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--signal); transform: rotate(-3deg); }
  .kind.commission { border-color: var(--steel); color: var(--steel); }
  .kind.used { border-color: var(--concrete); color: var(--concrete); }
  /* Where the bike is: a key tag colour — green-grey for the workshop, dim for an owner's garage. */
  .place { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; color: var(--concrete); }
  .place b { color: var(--paper); font-weight: 600; }
  .place :global(svg) { color: var(--signal); flex: none; }
  .place.away :global(svg) { color: var(--concrete); }
  .warranty { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-left: 2px solid var(--signal); background: #ffffff08; font-size: 14.5px; }
  .warranty :global(svg) { color: var(--signal); flex: none; }
  .dash dd s { font-size: .62em; color: var(--concrete); font-weight: 600; margin-right: 4px; }
  .sold-tab i { background: #3a3a3a; }
  .lot.gone .shot :global(img) { filter: grayscale(1) brightness(.75); }
  .name { font-family: var(--display); font-weight: 700; font-stretch: 96%; font-size: clamp(30px, 3.4vw, 50px); line-height: 1.02; }
  .text { color: var(--concrete); font-size: 17px; max-width: 48ch; }
  /* Instrument row */
  .dash { width: 100%; display: grid; grid-template-columns: auto auto 1fr; background: #0e0e0e; border: 1px solid var(--rule); border-radius: 3px; }
  .dash > div { padding: 14px 20px; display: grid; gap: 4px; }
  .dash > div + div { border-left: 1px solid var(--rule); }
  .dash dt { font-family: var(--display); font-weight: 600; font-stretch: 112%; font-size: 10.5px; letter-spacing: .2em; text-transform: uppercase; color: var(--concrete); }
  .dash dd { font-family: var(--display); font-weight: 700; font-stretch: 104%; font-size: 24px; line-height: 1.1; font-variant-numeric: tabular-nums; white-space: nowrap; }
  .dash dd small { font-size: .55em; color: var(--concrete); margin-left: 5px; font-weight: 600; }
  .dash .price dd { color: var(--paper); }
  .dash .price { background: linear-gradient(90deg, #d23f2a1f, transparent); }
  .works { display: grid; gap: 10px; width: 100%; }
  .works-title { font-family: var(--display); font-weight: 700; font-stretch: 112%; font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: var(--signal); }
  .works ul { display: grid; gap: 8px; }
  .works li { display: flex; align-items: center; gap: 12px; font-size: 15.5px; }
  .nut { position: relative; flex: none; width: 22px; height: 22px; display: grid; place-items: center; color: var(--paper); }
  .nut svg { position: absolute; inset: 0; width: 100%; height: 100%; }
  .nut polygon { fill: #1c1c1c; stroke: #ebebea4d; stroke-width: 1.4; stroke-linejoin: round; }
  .nut :global(svg.lucide) { position: relative; }
  .more-ads { margin-top: clamp(64px, 8vw, 120px); display: grid; gap: 12px; max-width: 860px; }
  .more-ads ul { display: grid; margin-top: 8px; border-top: 1px solid var(--rule); }
  .more-ads a { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; align-items: center; gap: 16px; min-height: 56px; padding: 12px 4px; border-bottom: 1px solid var(--rule); transition: background-color .2s; }
  .more-ads a:hover { background: #ffffff06; }
  .ad-name { font-family: var(--display); font-weight: 650; font-size: 17px; }
  .ad-meta { font-size: 14px; color: var(--concrete); font-variant-numeric: tabular-nums; white-space: nowrap; }
  .more-ads a :global(svg) { color: var(--concrete); }
  @media (max-width: 560px) { .more-ads a { grid-template-columns: minmax(0, 1fr) auto; } .ad-meta { grid-column: 1; grid-row: 2; } }
  .date { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--concrete); }
  .date :global(svg) { flex: none; }

  .empty { position: relative; display: grid; gap: 20px; justify-items: start; max-width: 720px; padding: 40px 36px; background: linear-gradient(155deg, #1f1f1f, #141414); border: 1px solid var(--rule); border-radius: 3px; }
  .two { display: grid; grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); gap: 40px; align-items: start; }

  @media (max-width: 900px) {
    .garage-grid, .lot, .two { grid-template-columns: 1fr; }
    .lot.flip .gallery { order: 0; }
    .board { max-width: 460px; }
  }
  @media (max-width: 560px) {
    .dash { grid-template-columns: 1fr 1fr; }
    .dash .price { grid-column: 1 / -1; border-left: 0; border-top: 1px solid var(--rule); }
    .dash > div { padding: 12px 14px; }
    .switch { display: flex; }
    .switch button { flex: 1 1 auto; justify-content: center; padding: 10px 12px; }
  }
</style>
