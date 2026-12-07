// WordPress pages load one by one. The roller door still works: it comes down before the page is
// left and goes up on the next one (the theme keeps it down until then, see "bb-door" in render.php).
let leave = null
export const onNavigate = callback => { leave = callback }

const KEY = 'bb-door'

/** @param {{ open: () => Promise<void> }} shutter */
export function initNavigation(shutter) {
  const door = document.querySelector('[data-door]')
  let arrived = false
  try { arrived = sessionStorage.getItem(KEY) === '1'; sessionStorage.removeItem(KEY) } catch {}
  if (arrived && door instanceof HTMLElement) {
    door.style.visibility = 'visible'
    door.style.transform = 'translateY(0)'
    requestAnimationFrame(() => { document.documentElement.classList.remove('bb-door-down'); shutter.open() })
  }
  document.addEventListener('click', event => {
    if (event.defaultPrevented || event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return
    const link = event.target instanceof Element ? event.target.closest('a[href]') : null
    if (!(link instanceof HTMLAnchorElement) || link.target || link.hasAttribute('download')) return
    const url = new URL(link.href, location.href)
    if (url.origin !== location.origin || /\/wp-(admin|login|content)/.test(url.pathname)) return
    if (url.pathname === location.pathname && url.search === location.search) return
    if (!leave || document.hidden || matchMedia('(prefers-reduced-motion: reduce)').matches) return
    event.preventDefault()
    const go = () => { location.href = url.href }
    try { sessionStorage.setItem(KEY, '1') } catch {}
    Promise.resolve(leave({ from: { url: new URL(location.href) }, to: { url }, complete: new Promise(() => {}) })).then(go, go)
  })
  // Back and forward restore a page as it was left: with the door down.
  addEventListener('pageshow', event => {
    if (!event.persisted) return
    try { sessionStorage.removeItem(KEY) } catch {}
    shutter.open()
  })
}
