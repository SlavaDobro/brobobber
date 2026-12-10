<script>
  import { base } from '$app/paths'
  // "Discuss a project" form. The request is sent to WordPress: it is kept in "Заявки" and mailed
  // to the workshop. Without JavaScript the same form posts to admin-post.php.
  import { onMount } from 'svelte'
  import { Send, Mail, Check } from '@lucide/svelte'
  import { bb } from 'bb'
  import { contacts, services } from './data.js'

  /** @type {{ title?: string, topic?: string }} */
  let { title = 'Обсудим ваш мотоцикл', topic = '' } = $props()

  let name = $state('')
  let phone = $state('')
  let bike = $state('')
  let service = $state('')
  $effect(() => { service = topic })
  let message = $state('')
  let website = $state('')
  let agreed = $state(false)
  let sent = $state(bb.requestState === 'sent')
  let busy = $state(false)
  let failed = $state(false)
  let copied = $state(false)
  /** @type {HTMLElement | undefined} */ let result = $state()
  // The submit button is gone once there is a result: keyboard and screen reader land on the result.
  $effect(() => { if (sent || failed) result?.focus() })
  let text = $derived([
    'Заявка с сайта Brobobber',
    name && `Имя: ${name}`,
    phone && `Телефон: ${phone}`,
    bike && `Мотоцикл: ${bike}`,
    service && `Услуга: ${service}`,
    message && `Задача: ${message}`,
  ].filter(Boolean).join('\n'))
  let mailto = $derived(`mailto:${contacts.email}?subject=${encodeURIComponent('Заявка с сайта: ' + (service || 'обсудить проект'))}&body=${encodeURIComponent(text)}`)
  async function sendTelegram() {
    try { await navigator.clipboard.writeText(text); copied = true } catch { copied = false }
    window.open(`https://t.me/${contacts.phones[0].telegram}`, '_blank', 'noopener')
  }
  let error = $state(bb.requestState === 'error' ? 'Не получилось отправить заявку. Проверьте телефон и согласие или позвоните нам.' : '')
  let started = 0
  onMount(() => { started = Math.floor(Date.now() / 1000) })

  /** @param {SubmitEvent} event */
  async function submit(event) {
    event.preventDefault()
    if (busy) return
    if (!phone.trim()) { error = 'Укажите телефон: по нему мастер перезвонит.'; return }
    if (!agreed) { error = 'Отметьте согласие на обработку данных.'; return }
    error = ''
    busy = true
    try {
      const response = await fetch(bb.requestUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, phone, bike, service, message, website, started, consent: 1, page: location.href }),
      })
      const answer = await response.json().catch(() => ({}))
      if (response.ok) sent = true
      else if (response.status === 422 || response.status === 429) error = answer.message || 'Проверьте телефон и согласие.'
      else failed = true
    } catch {
      failed = true
    }
    busy = false
  }
</script>

<section class="request" id="zayavka" aria-labelledby="request-title">
  <div class="wrap grid">
    <div class="intro">
      <h2 class="h2" id="request-title">{title}</h2>
      <p class="muted">Расскажите, что за мотоцикл и что хочется изменить. Мастер перезвонит, уточнит детали и предложит, с чего начать.</p>
      <ul class="people">
        {#each contacts.phones as person}
          <li><a href={person.href}>{person.phone}</a><span>{person.name}, <a class="link-steel" href={`https://t.me/${person.telegram}`} target="_blank" rel="noopener">Telegram</a></span></li>
        {/each}
      </ul>
    </div>

    {#if failed}
      <div class="form done" role="status" tabindex="-1" bind:this={result}>
        <p class="h3">Не получилось отправить заявку</p>
        <p class="muted">Отправьте её письмом или в Telegram: текст уже готов.</p>
        <pre class="preview">{text}</pre>
        <div class="send">
          <a class="btn btn-signal" href={mailto}><Mail size={18} />Отправить письмом</a>
          <button class="btn btn-line" onclick={sendTelegram}><Send size={18} />Написать в Telegram</button>
        </div>
        {#if copied}<p class="muted note"><Check size={15} />Текст заявки скопирован — вставьте его в чат.</p>{/if}
        <button class="link-steel edit" onclick={() => failed = false}>Изменить заявку</button>
      </div>
    {:else if !sent}
      <form class="form" method="post" action={bb.formUrl} onsubmit={submit} novalidate>
        <input type="hidden" name="action" value="bbc_request" />
        <label><span>Имя</span><input bind:value={name} name="name" autocomplete="name" /></label>
        <label><span>Телефон</span><input bind:value={phone} name="phone" type="tel" autocomplete="tel" inputmode="tel" required aria-invalid={!!error && !phone.trim()} /></label>
        <label><span>Мотоцикл</span><input bind:value={bike} name="bike" placeholder="Марка, модель, год" /></label>
        <label><span>Услуга</span>
          <select bind:value={service} name="service">
            <option value="">Пока не знаю</option>
            {#each services as item}<option value={item.name}>{item.name}</option>{/each}
          </select>
        </label>
        <label class="full"><span>Что хотите сделать</span><textarea bind:value={message} name="message" rows="3"></textarea></label>
        <label class="trap" aria-hidden="true"><span>Сайт</span><input bind:value={website} name="website" tabindex="-1" autocomplete="off" /></label>
        <label class="consent full"><input type="checkbox" name="consent" value="1" bind:checked={agreed} /><span>Согласен на обработку персональных данных по <a class="link-steel" href="{base}/politika">политике конфиденциальности</a></span></label>
        {#if error}<p class="error full" role="alert">{error}</p>{/if}
        <button class="btn btn-signal full" type="submit" disabled={busy}>{busy ? 'Отправляем…' : 'Отправить заявку'}</button>
      </form>
    {:else}
      <div class="form done" role="status" tabindex="-1" bind:this={result}>
        <p class="h3 sent"><Check size={22} />Заявка отправлена</p>
        <p class="muted">Мастер перезвонит в рабочее время: {contacts.hoursShort}. Фото мотоцикла можно прислать в Telegram.</p>
        <a class="btn btn-line" href={`https://t.me/${contacts.phones[0].telegram}`} target="_blank" rel="noopener">Написать в Telegram</a>
      </div>
    {/if}
  </div>
</section>

<style>
  .request { padding: clamp(72px, 9vw, 128px) 0; background: var(--asphalt-2); border-top: 1px solid var(--rule); }
  .grid { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: clamp(32px, 6vw, 96px); align-items: start; }
  .intro { display: grid; gap: 20px; }
  .intro p { max-width: 40ch; }
  .people { display: grid; gap: 14px; margin-top: 8px; }
  .people li { display: grid; gap: 2px; }
  .people li > a { font-family: var(--display); font-stretch: 100%; font-size: 24px; font-weight: 600; font-variant-numeric: tabular-nums; }
  .people span { color: var(--concrete); font-size: 14px; }
  .form { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .full { grid-column: 1 / -1; }
  label { display: grid; gap: 6px; font-size: 14px; color: var(--concrete); }
  input:not([type='checkbox']), select, textarea { width: 100%; padding: 13px 14px; background: var(--asphalt); border: 1px solid var(--rule); border-radius: 4px; color: var(--paper); transition: border-color .2s; }
  input:focus, select:focus, textarea:focus { outline: none; border-color: var(--steel); }
  input[aria-invalid='true'] { border-color: var(--signal); }
  textarea { resize: vertical; }
  .consent { grid-template-columns: auto 1fr; align-items: start; gap: 10px; }
  .consent input { width: 18px; height: 18px; margin-top: 2px; accent-color: var(--steel); }
  .error { color: #f08a78; font-size: 14px; }
  /* A field people never see: bots fill it. */
  .trap { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
  .done:focus { outline: none; }
  .sent { display: flex; align-items: center; gap: 10px; }
  .sent :global(svg) { color: var(--signal); flex: none; }
  .preview { margin: 0; white-space: pre-wrap; font: inherit; font-size: 15px; color: var(--concrete); padding: 16px; border-left: 2px solid var(--steel); background: var(--asphalt-2); justify-self: stretch; }
  .send { display: flex; gap: 12px; flex-wrap: wrap; }
  .note { display: flex; align-items: center; gap: 8px; font-size: 14px; }
  .edit { font-size: 14px; }
  .done { grid-template-columns: 1fr; justify-items: start; gap: 18px; padding: 28px; border: 1px solid var(--rule); border-radius: 6px; background: var(--asphalt); }
  @media (max-width: 860px) {
    .grid { grid-template-columns: 1fr; }
    .form { grid-template-columns: 1fr; }
  }
</style>
