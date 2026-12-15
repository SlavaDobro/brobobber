(function () {
  var setup = JSON.parse(document.getElementById('bbc-cookies-setup').textContent)
  var KEY = 'bbc-cookies', YEAR = 31536e6, root = document.documentElement, box = document.querySelector('.bbc-cookies')
  var calm = matchMedia('(prefers-reduced-motion: reduce)'), now = null, back = null, started = false, leaving = 0
  function read() { try { var v = (localStorage.getItem(KEY) || '').split(':'); return (v[0] === 'yes' || v[0] === 'no') && Date.now() - v[1] < YEAR ? v[0] : null } catch (e) { return now } }
  function save(v) { now = v; try { localStorage.setItem(KEY, v + ':' + Date.now()) } catch (e) {} }
  // The wheel turns exactly as much as it travels along the top edge of the card.
  function size() {
    if (box.hidden) return
    var road = box.querySelector('.bbc-road'), wheel = road.querySelector('img')
    var d = wheel.offsetWidth, way = wheel.offsetLeft + d, out = road.offsetWidth - wheel.offsetLeft + 30
    box.style.setProperty('--way', -way + 'px'); box.style.setProperty('--turn', -way / (Math.PI * d) + 'turn')
    box.style.setProperty('--out', out + 'px'); box.style.setProperty('--out-turn', out / (Math.PI * d) + 'turn')
    root.style.setProperty('--bbc-h', box.offsetHeight + 'px')
  }
  function show() { clearTimeout(leaving); box.className = 'bbc-cookies'; box.hidden = false; root.classList.add('bbc-ask'); size() }
  function hide(answer) {
    root.classList.remove('bbc-ask')
    if (!answer || calm.matches) { box.hidden = true; return }
    box.classList.add(answer === 'yes' ? 'is-eaten' : 'is-gone')
    leaving = setTimeout(function () { box.hidden = true }, answer === 'yes' ? 900 : 620)
  }
  function state() {
    var v = read(), p = document.querySelector('[data-bbc-cookies-state]')
    if (p) p.textContent = v === 'yes' ? 'Сейчас вы согласны на cookie.' : v === 'no' ? 'Сейчас cookie отключены.' : 'Вы ещё не выбрали.'
  }
  function start() {
    if (started) return
    started = true
    if (setup.counter) {
      window.ym = window.ym || function () { (window.ym.a = window.ym.a || []).push(arguments) }
      window.ym.l = +new Date()
      var s = document.createElement('script'); s.async = true; s.src = 'https://mc.yandex.ru/metrika/tag.js?id=' + setup.counter; document.head.appendChild(s)
      // The settings of the code Yandex gives for the counter.
      window.ym(setup.counter, 'init', { ssr: true, clickmap: true, trackLinks: true, accurateTrackBounce: true, webvisor: setup.webvisor, ecommerce: 'dataLayer', referrer: document.referrer, url: location.href })
    }
    if (setup.codes) {
      // Scripts put in with innerHTML do not run: each one is made anew. The fallback pictures of <noscript> are not needed.
      var t = document.createElement('template'); t.innerHTML = setup.codes
      t.content.querySelectorAll('noscript').forEach(function (n) { n.remove() })
      t.content.querySelectorAll('script').forEach(function (old) {
        var fresh = document.createElement('script'); fresh.async = false
        for (var i = 0; i < old.attributes.length; i++) fresh.setAttribute(old.attributes[i].name, old.attributes[i].value)
        fresh.textContent = old.textContent; old.replaceWith(fresh)
      })
      document.body.appendChild(t.content)
    }
  }
  // A withdrawn consent: what the counters have left goes away too. WordPress keeps its own.
  function forget() {
    document.cookie.split('; ').forEach(function (c) {
      var n = c.split('=')[0], h = location.hostname.split('.')
      if (!n || /^(wordpress|wp-|wp_|PHPSESSID|comment_)/.test(n)) return
      document.cookie = n + '=;path=/;max-age=0'
      while (h.length > 1) { document.cookie = n + '=;path=/;max-age=0;domain=.' + h.join('.'); h.shift() }
    })
    try { Object.keys(localStorage).forEach(function (k) { if (!/^(bbc-|wp|WP)/.test(k)) localStorage.removeItem(k) }) } catch (e) {}
  }
  function ready(f) { document.readyState === 'loading' ? addEventListener('DOMContentLoaded', f) : f() }

  box.addEventListener('click', function (e) {
    var b = e.target.closest('button')
    if (!b || box.matches('.is-eaten, .is-gone')) return
    save(b.value); hide(b.value); state()
    if (b.value === 'yes') start()
    else { forget(); if (started) { location.reload(); return } }
    if (back && back.isConnected) back.focus()
    back = null
  })
  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('.bbc-cookies-change')
    if (b) { back = b; show(); box.querySelector('button').focus() }
  })
  addEventListener('resize', size)
  // Another tab has already answered.
  addEventListener('storage', function (e) { if (e.key === KEY && read()) { hide(); state(); if (read() === 'yes') start() } })
  ready(state); addEventListener('load', state)
  var v = read()
  if (v === 'yes') ready(start); else if (!v) show()
})()
