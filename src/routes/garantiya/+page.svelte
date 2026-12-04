<script>
  // Warranty and service, as a warranty coupon from the workshop: the paper card with a tear-off
  // stub ("1 год"), the conditions as its clauses and the workshop stamp. Under it, what the
  // warranty means for the bikes that are for sale, and the way to ask.
  import { base } from '$app/paths'
  import { Wrench, CalendarCheck, MapPinOff, ShieldCheck, Phone, Send } from '@lucide/svelte'
  import Logo from '$lib/site/Logo.svelte'
  import Faq from '$lib/site/Faq.svelte'
  import { contacts } from '$lib/site/data.js'
  import { stockKinds } from '$lib/site/stock.js'

  const master = contacts.phones[0]
  const clauses = [
    { icon: Wrench, title: 'Что такое сервис', text: 'Всё, что мы делаем с мотоциклом после выдачи: плановое ТО, подготовка к сезону, консультации, помощь, если что-то случилось в дороге, и новые доработки. Всё это в той же мастерской, где его строили.' },
    { icon: CalendarCheck, title: 'Когда действует гарантия', text: 'Год на работы и запчасти, купленные в мастерской. Гарантия действует, пока мотоцикл обслуживается у нас и соблюдаются межсервисные интервалы.' },
    { icon: MapPinOff, title: 'Когда может не действовать', text: 'Если мотоцикл обслуживается в другой мастерской или в другом городе, последующие неисправности могут не относиться к гарантийным случаям: мы не знаем, что и как с ним делали.' },
  ]
  const questions = [
    { q: 'Что делать, если что-то сломалось?', a: 'Позвоните мастеру или напишите в Telegram: опишите, что случилось, и пришлите фото. Договоримся, когда привезти мотоцикл. Если нужно, заберём его на мотоэвакуаторе.' },
    { q: 'Нужно ли проходить ТО только у вас?', a: 'Чтобы гарантия сохранялась — да. Мы знаем мотоцикл от первой гайки и видим, если что-то начинает изнашиваться раньше времени.' },
    { q: 'Распространяется ли гарантия на детали клиента?', a: 'На установку — да, на саму деталь — нет: гарантию на неё даёт продавец. На запчасти, купленные через мастерскую, гарантия год.' },
  ]
</script>

<svelte:head>
  <title>Гарантия и сервис — Brobobber</title>
  <meta name="description" content="Гарантия мастерской Brobobber: год на работы и запчасти при обслуживании в мастерской. Что такое сервис, когда гарантия действует и какие условия у мотоциклов из наличия." />
</svelte:head>

<section class="hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Вы здесь"><a href="{base}/">Главная</a><span aria-hidden="true">/</span></nav>
    <h1 class="h1">Гарантия и сервис</h1>
    <p class="lead">Год гарантии на работы и запчасти мастерской. Ниже все условия.</p>

    <!-- The warranty coupon -->
    <article class="coupon">
      <div class="stub" aria-hidden="true">
        <span class="term"><b>1</b>год</span>
        <span class="stub-note">гарантии на работы и запчасти мастерской</span>
      </div>
      <div class="body">
        <header>
          <span class="doc">Гарантийный талон</span>
          <span class="brand">Brobobber Custom Workshop</span>
        </header>
        <ol class="clauses">
          {#each clauses as clause}
            {@const Icon = clause.icon}
            <li>
              <span class="ico" aria-hidden="true"><Icon size={20} /></span>
              <div><h2 class="h3">{clause.title}</h2><p>{clause.text}</p></div>
            </li>
          {/each}
        </ol>
        <span class="seal" aria-hidden="true"><Logo size={92} word={false} ring /></span>
      </div>
    </article>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><h2 class="h2">Мотоциклы из наличия</h2><p>Условия зависят от того, чей это мотоцикл. Говорим о них до покупки.</p></div>
    <ul class="kinds">
      {#each Object.entries(stockKinds) as [key, kind]}
        <li class={key}>
          <span class="k-name">{kind.name}</span>
          <span class="k-terms"><ShieldCheck size={18} />{kind.warranty}</span>
        </li>
      {/each}
    </ul>
    <a class="link-steel to-stock" href="{base}/v-nalichii">Мотоциклы в наличии</a>
  </div>
</section>

<section class="section">
  <div class="wrap two">
    <div class="ask">
      <h2 class="h2">Вопросы о гарантии</h2>
      <p class="muted">Что-то случилось с мотоциклом — звоните мастеру напрямую.</p>
      <div class="ask-actions">
        <a class="btn btn-signal" href={master.href}><Phone size={16} />{master.phone}</a>
        <a class="btn btn-line" href={`https://t.me/${master.telegram}`} target="_blank" rel="noopener"><Send size={16} />Telegram</a>
      </div>
    </div>
    <Faq items={questions} />
  </div>
</section>

<style>
  .hero { padding: calc(var(--header) + clamp(36px, 5vw, 72px)) 0 clamp(48px, 6vw, 88px); border-bottom: 1px solid var(--rule);
    background: radial-gradient(circle at 1px 1px, #ffffff0d 1px, transparent 1.5px) 0 0 / 26px 26px, linear-gradient(180deg, #181818, var(--asphalt)); }
  .crumbs { display: flex; gap: 8px; font-size: 14px; color: var(--concrete); margin-bottom: 22px; }
  .crumbs a:hover { color: var(--paper); }
  .hero .lead { margin-top: 16px; max-width: 46ch; }

  /* The coupon: paper with a perforated tear line between the stub and the body. */
  .coupon { position: relative; display: grid; grid-template-columns: minmax(150px, 220px) minmax(0, 1fr); margin-top: clamp(32px, 5vw, 56px); max-width: 1040px;
    background: linear-gradient(170deg, #f1efe9, #dedbd3); color: #141414; border-radius: 6px; box-shadow: 0 30px 50px -30px #000; }
  .stub { display: grid; align-content: center; justify-items: center; gap: 10px; padding: 28px 18px; text-align: center; border-right: 2px dashed #14141433; }
  .term { display: grid; justify-items: center; font-family: var(--display); font-weight: 800; font-stretch: 104%; font-size: 22px; text-transform: uppercase; letter-spacing: .1em; color: var(--signal-deep, #a8301f); }
  .term b { font-size: clamp(84px, 9vw, 120px); line-height: .9; letter-spacing: -.02em; color: #141414; }
  .stub-note { font-size: 13px; color: #555; max-width: 16ch; }
  /* Notches where the stub tears off. */
  .coupon::before, .coupon::after { content: ''; position: absolute; left: clamp(150px, 22%, 220px); width: 22px; height: 22px; margin-left: -11px; border-radius: 50%; background: var(--asphalt); }
  .coupon::before { top: -11px; }
  .coupon::after { bottom: -11px; }
  .body { position: relative; display: grid; gap: 22px; padding: clamp(24px, 3vw, 36px) clamp(22px, 3vw, 40px) clamp(28px, 3vw, 40px); }
  .body header { display: flex; justify-content: space-between; align-items: baseline; gap: 12px 20px; flex-wrap: wrap; padding-bottom: 14px; border-bottom: 1px solid #1414141f; }
  .doc { font-family: var(--display); font-weight: 800; font-stretch: 112%; font-size: 14px; letter-spacing: .2em; text-transform: uppercase; }
  .brand { font-family: var(--display); font-weight: 600; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: #6a6a6a; }
  .clauses { display: grid; gap: 22px; }
  .clauses li { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 16px; align-items: start; }
  .ico { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: #14141410; color: var(--signal); }
  .clauses .h3 { color: #141414; }
  .clauses p { margin-top: 6px; font-size: 16px; line-height: 1.55; color: #3a3a3a; max-width: 62ch; }
  .seal { position: absolute; right: clamp(16px, 3vw, 36px); bottom: clamp(14px, 2vw, 26px); opacity: .22; transform: rotate(-12deg); filter: grayscale(1) contrast(1.4); pointer-events: none; }

  .kinds { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
  .kinds li { display: grid; gap: 14px; align-content: start; padding: 22px 22px 24px; background: #0e0e0e; border: 1px solid var(--rule); border-top: 2px solid var(--concrete); border-radius: 3px; }
  .kinds li.new { border-top-color: var(--signal); }
  .kinds li.commission { border-top-color: var(--steel); }
  .k-name { font-family: var(--display); font-weight: 700; font-size: 19px; line-height: 1.2; }
  .k-terms { display: flex; gap: 10px; align-items: flex-start; font-size: 15px; color: var(--concrete); }
  .k-terms :global(svg) { flex: none; margin-top: 2px; color: var(--signal); }
  .to-stock { display: inline-block; margin-top: 20px; }

  .two { display: grid; grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); gap: 40px; align-items: start; }
  .ask { display: grid; gap: 16px; justify-items: start; }
  .ask-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 6px; }
  .ask-actions .btn { gap: 8px; }

  @media (max-width: 900px) {
    .two, .kinds { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .coupon { grid-template-columns: 1fr; }
    .stub { grid-template-columns: auto 1fr; justify-items: start; text-align: left; border-right: 0; border-bottom: 2px dashed #14141433; padding: 20px 22px; gap: 16px; }
    .term { grid-auto-flow: column; align-items: baseline; gap: 8px; }
    .term b { font-size: 64px; }
    .coupon::before, .coupon::after { display: none; }
    .seal { display: none; }
  }
</style>
