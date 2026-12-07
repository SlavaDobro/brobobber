<script>
  import { base } from '$app/paths'
  // "Discuss a project" form. The request is sent to WordPress: it is kept in "Заявки" and mailed
  // to the workshop. Without JavaScript the same form posts to admin-post.php.
  import { onMount } from 'svelte'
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
      const result = await response.json().catch(() => ({}))
      if (response.ok) sent = true
      else error = result.message || 'Не получилось отправить заявку. Позвоните нам.'
    } catch {
      error = 'Нет связи с сайтом. Позвоните нам или попробуйте ещё раз.'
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

    {#if !sent}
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
      <div class="form done" role="status">
        <p class="h3">Заявка отправлена</p>
        <p class="muted">Мастер перезвонит, чтобы уточнить детали. Фото мотоцикла можно прислать в Telegram.</p>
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
  .done { grid-template-columns: 1fr; justify-items: start; gap: 18px; padding: 28px; border: 1px solid var(--rule); border-radius: 6px; background: var(--asphalt); }
  @media (max-width: 860px) {
    .grid { grid-template-columns: 1fr; }
    .form { grid-template-columns: 1fr; }
  }
</style>
