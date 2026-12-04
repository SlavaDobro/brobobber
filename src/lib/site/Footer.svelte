<script>
  import { base } from '$app/paths'
  import { nav, contacts, services, mapLinks } from './data.js'
  import Logo from './Logo.svelte'
</script>

<footer class="footer">
  <div class="wrap top">
    <div class="brand">
      <a class="badge" href="{base}/" aria-label="Brobobber, на главную"><Logo size={132} word={false} /></a>
      <a class="word" href="{base}/">Brobobber</a>
      <p class="muted">Кастом-ателье мотоциклов. Строим, тюнингуем и обслуживаем.</p>
    </div>
    <nav aria-label="Разделы">
      <h2>Разделы</h2>
      <ul>
        {#each nav as item}<li><a href={base + item.href}>{item.label}</a></li>{/each}
      </ul>
    </nav>
    <nav aria-label="Популярные услуги">
      <h2>Услуги</h2>
      <ul>
        {#each services.slice(0, 6) as item}<li><a href={`${base}/uslugi/${item.slug}`}>{item.name}</a></li>{/each}
        <li><a href="{base}/uslugi">Все услуги</a></li>
      </ul>
    </nav>
    <div class="contact">
      <h2>Связаться</h2>
      <ul>
        {#each contacts.phones as person}<li><a href={person.href}>{person.phone}</a> <span class="muted">{person.name}</span></li>{/each}
        <li><a href={`mailto:${contacts.email}`}>{contacts.email}</a></li>
        <li><a href={contacts.channel.href} target="_blank" rel="noopener">Telegram {contacts.channel.handle}</a></li>
        <li><a class="muted" href={mapLinks.yandex} target="_blank" rel="noopener">{contacts.address}</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap bottom">
    <span>© {new Date().getFullYear()} Brobobber{#if contacts.legal}. {contacts.legal}{/if}</span>
    <!-- Developer credit. A pun on the studio's name: on hover the little zero drops onto its
         line and lands flat, with no bounce at all. -->
    <span class="dev">Разработано в <a href="https://zerobounce.ru/" target="_blank" rel="noopener"><span class="zero" aria-hidden="true"><i></i></span>ZeroBounce</a></span>
    <a href="{base}/politika">Политика конфиденциальности</a>
  </div>
</footer>

<style>
  .footer { border-top: 1px solid var(--rule); padding: 56px 0 28px; background: #0e0e0e; }
  .top { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.2fr; gap: 32px; }
  .word { font-family: var(--display); font-weight: 800; font-stretch: 118%; font-size: 30px; letter-spacing: .04em; text-transform: uppercase; line-height: 1; }
  .badge { justify-self: start; margin-bottom: 8px; }
  .brand { display: grid; gap: 12px; align-content: start; }
  .brand p { max-width: 30ch; font-size: 15px; }
  h2 { font-family: var(--display); font-stretch: 108%; letter-spacing: .08em; text-transform: uppercase; font-size: 12px; font-weight: 600; color: var(--concrete); margin-bottom: 12px; }
  ul { display: grid; gap: 8px; font-size: 15px; }
  a:hover { color: var(--steel); }
  .bottom { display: flex; justify-content: space-between; gap: 16px; margin-top: 48px; padding-top: 20px; border-top: 1px solid var(--rule); font-size: 13px; color: var(--concrete); }
  .bottom { align-items: baseline; }
  .bottom > :first-child { flex: 1; }
  .bottom > :last-child { flex: 1; text-align: right; }

  /* The credit: a small ring (the zero) standing on a short line, then the name. */
  .dev { white-space: nowrap; }
  /* Plain inline text, so the name sits on the same baseline as the rest of the line. */
  .dev a { color: var(--paper); font-family: var(--display); font-weight: 700; font-stretch: 108%; letter-spacing: .03em; }
  .zero { position: relative; display: inline-block; width: 11px; height: 12px; margin-right: 5px; vertical-align: -1px; border-bottom: 1.5px solid var(--concrete); }
  .zero i { position: absolute; left: 1px; bottom: 1px; width: 9px; height: 9px; border: 2px solid var(--signal); border-radius: 50%; transform-origin: 50% 100%; }
  .dev a:hover { color: var(--signal); }
  .dev a:hover .zero i, .dev a:focus-visible .zero i { animation: drop .62s cubic-bezier(.3, 0, .2, 1); }
  /* Up, down and flat: it squashes on landing and stays put, no rebound. */
  @keyframes drop {
    0% { transform: translateY(0); }
    38% { transform: translateY(-9px) scale(.92, 1.08); }
    70% { transform: translateY(0) scale(1.28, .7); }
    100% { transform: translateY(0) scale(1, 1); }
  }
  @media (prefers-reduced-motion: reduce) { .dev a:hover .zero i, .dev a:focus-visible .zero i { animation: none; } }

  @media (max-width: 900px) { .top { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 560px) {
    .top { grid-template-columns: 1fr; }
    .bottom { flex-direction: column; }
    .bottom > :last-child { text-align: left; }
    .dev { line-height: 24px; }
  }
</style>
