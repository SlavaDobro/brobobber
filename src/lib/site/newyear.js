// New Year decoration: its dates, the shape of the garland and the snow. Used by NewYear.svelte in
// the browser only, so a cached page never keeps the garland after the holidays.
import { assets } from '$app/paths'

/** The holidays by Moscow time: 1 December – 14 January. Null outside them. */
export function season(now = Date.now()) {
  const day = new Date(now + 3 * 3600e3)
  const month = day.getUTCMonth()
  if (month === 11) return { year: day.getUTCFullYear() + 1, hello: 'С наступающим!' }
  if (month === 0 && day.getUTCDate() <= 14) return { year: day.getUTCFullYear(), hello: 'С Новым годом!' }
  return null
}

/**
 * A brake hose hung in arcs with motorcycle lamps on it. The top one ends at its switch and carries
 * the number plate; the one over the footer is a plain garland.
 * @param {number} width @param {boolean} foot
 */
export function garland(width, foot) {
  const big = width > 1250 && !foot
  const lamp = big ? 44 : 28, sag = big ? 18 : 13
  const gutter = Math.min(Math.max(width * .04, 16), 56)
  const end = foot ? width : width - gutter - 18
  const drop = foot ? 0 : big ? 30 : 23
  const arcs = Math.max(2, Math.round(end / (big ? 260 : 172)))
  const arc = end / arcs
  const plateAt = foot ? -1 : arcs > 2 ? arcs - 2 : 1
  const lamps = [], nuts = []
  let hose = 'M0 0', plate = { x: 0, y: 0 }
  for (let a = 0; a < arcs; a++) {
    const fall = a === arcs - 1 ? drop : 0
    hose += `Q${(arc * (a + .5)).toFixed(1)} ${2 * sag + fall / 2} ${(arc * (a + 1)).toFixed(1)} ${fall}`
    if (a) nuts.push(arc * a)
    for (const t of [.17, .5, .83]) {
      const x = arc * (a + t), y = 4 * sag * t * (1 - t) + fall * t
      if (a === plateAt && t === .5) plate = { x, y }
      else lamps.push({ x, y, kind: lamps.length % 4 })
    }
  }
  return { big, lamp, hose, lamps, nuts, plate, end, drop, height: sag + drop + lamp + 8 }
}

/**
 * Snow over the first screen. Every few flakes one is a snowflake made of spanners, like the logo.
 * Stops while the first screen or the tab is out of sight. Returns the way to stop it.
 * @param {HTMLCanvasElement} canvas
 */
export function snow(canvas) {
  const ctx = canvas.getContext('2d')
  if (!ctx) return () => {}
  const flake = new Image()
  flake.src = `${assets}/images/newyear/flake.webp`
  /** @type {{ x: number, y: number, r: number, v: number, sway: number, turn: number, spin: number, tool: boolean, a: number }[]} */
  let bits = []
  let w = 0, h = 0, frame = 0, last = 0, seen = true
  /** @param {boolean} tool */
  const bit = tool => {
    const near = Math.random()
    return { x: Math.random() * w, y: Math.random() * h, r: tool ? (w > 700 ? 9 : 6) + near * (w > 700 ? 8 : 5) : .8 + near * 1.7, v: tool ? 22 + near * 16 : 16 + near * 30,
      sway: Math.random() * 6.3, turn: Math.random() * 6.3, spin: (Math.random() - .5) * .7, tool, a: tool ? .5 + near * .35 : .3 + near * .5 }
  }
  const fit = () => {
    const ratio = Math.min(devicePixelRatio || 1, innerWidth > 1250 ? 2 : 1.5)
    const wide = canvas.clientWidth
    // The address bar of a phone changes the height only: the flakes stay where they are.
    if (wide !== w) { w = wide; h = canvas.clientHeight; bits = Array.from({ length: Math.round(Math.min(w / 24, 64)) }, (_, i) => bit(i % 6 === 0)) }
    h = canvas.clientHeight
    canvas.width = w * ratio
    canvas.height = h * ratio
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0)
  }
  /** @param {number} now */
  const draw = now => {
    const dt = Math.min((now - last) / 1000, .05)
    last = now
    ctx.clearRect(0, 0, w, h)
    ctx.fillStyle = '#ebebea'
    for (const b of bits) {
      b.y += b.v * dt
      b.x += Math.sin(now / 1900 + b.sway) * 9 * dt
      b.turn += b.spin * dt
      if (b.y > h + 20) { b.y = -20; b.x = Math.random() * w }
      ctx.globalAlpha = b.a
      if (!b.tool) { ctx.beginPath(); ctx.arc(b.x, b.y, b.r, 0, 6.3); ctx.fill() }
      else if (flake.complete && flake.naturalWidth) {
        ctx.save()
        ctx.translate(b.x, b.y)
        ctx.rotate(b.turn)
        ctx.drawImage(flake, -b.r, -b.r, b.r * 2, b.r * 2)
        ctx.restore()
      }
    }
    frame = requestAnimationFrame(draw)
  }
  const play = () => {
    cancelAnimationFrame(frame)
    if (seen && !document.hidden) { last = performance.now(); frame = requestAnimationFrame(draw) }
  }
  const size = new ResizeObserver(fit)
  const sight = new IntersectionObserver(([entry]) => { seen = entry.isIntersecting; play() })
  size.observe(canvas)
  sight.observe(canvas)
  document.addEventListener('visibilitychange', play)
  return () => { cancelAnimationFrame(frame); size.disconnect(); sight.disconnect(); document.removeEventListener('visibilitychange', play) }
}
