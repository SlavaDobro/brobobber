// Stands in for src/lib/site/data.js: the same names, filled from WordPress.
import { bb } from 'bb'

export const base = bb.base
export const contacts = bb.contacts
export const mapLinks = bb.mapLinks
export const nav = bb.nav
export const services = bb.services
export const styles = bb.styles
export const process = bb.process
export const faq = bb.faq
export const reviews = bb.reviews
export const advantages = bb.advantages
export const projects = bb.projects
// A plugin older than the switch says nothing: the decoration is on.
export const newYear = bb.newYear ?? true

export const projectBySlug = slug => projects.find(p => p.slug === slug)
export const serviceBySlug = slug => services.find(s => s.slug === slug)
export const styleBySlug = slug => styles.find(s => s.slug === slug)

export const plural = (n, forms) => {
  const a = Math.abs(n) % 100, b = a % 10
  return forms[a > 10 && a < 20 ? 2 : b === 1 ? 0 : b >= 2 && b <= 4 ? 1 : 2]
}

/** Photos of the media library by key: [src, srcset, blur, aspect]. */
export const photoSrc = stem => {
  const p = bb.photos[stem]
  return p ? { src: p[0], srcset: p[1], blur: p[2] } : { src: '', srcset: '', blur: '' }
}
export const photoAspect = stem => bb.photos[stem] ? bb.photos[stem][3] : 1.5
export const cardStyle = project => `--a:${project.gallery[0] ? photoAspect(project.gallery[0].src) : .75}`
