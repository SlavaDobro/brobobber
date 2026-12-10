// Stands in for src/lib/site/models.js. The grouping of projects into models is edited in WordPress
// ("Модели"); a project that is in no model gets a card of its own, so nothing disappears.
import { bb } from 'bb'
import { projects, projectBySlug } from './data.js'

const BEST = 4
// Projects that were deleted are dropped; a project listed in two models stays in the first one.
const listed = (bb.models ?? []).map(entry => ({ ...entry, builds: entry.builds.filter(slug => projectBySlug(slug)) }))
const grouped = listed.map((entry, i) => ({ ...entry, builds: entry.builds.filter(slug => !listed.slice(0, i).some(e => e.builds.includes(slug))) }))
  .filter(entry => entry.builds.length)
const loose = projects.filter(p => !grouped.some(e => e.builds.includes(p.slug))).map(p => ({ slug: p.slug, name: p.name, builds: [p.slug] }))
const entries = [...grouped, ...loose]

export const models = entries.map(entry => {
  const builds = entry.builds.map(slug => /** @type {any} */ (projectBySlug(slug)))
  const single = builds.length === 1
  const tuning = entry.tuning?.length ? entry.tuning : null
  return {
    ...entry,
    builds,
    brand: builds[0].brand,
    styles: [...new Set(builds.map(b => b.style).filter(Boolean))],
    tuning: tuning ?? (builds[0].works.length ? [['', builds[0].works]] : []),
    specs: single ? builds[0].specs : [],
    gallery: single ? builds[0].gallery : builds.flatMap(b => b.gallery.slice(0, BEST)),
    cover: builds[0].gallery[0],
    photos: builds.reduce((sum, b) => sum + b.gallery.length, 0),
    tuningCount: (tuning ?? []).reduce((sum, [, items]) => sum + items.length, 0) || builds[0].works.length,
  }
})

export const modelBySlug = slug => models.find(m => m.slug === slug)
export const modelOfBuild = slug => models.find(m => m.builds.some(b => b.slug === slug))
