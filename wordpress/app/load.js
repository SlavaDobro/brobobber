// The site's +page.js loaders: what each kind of page shows besides its own texts.
import { bb } from 'bb'
import { projects, services, styles } from './data.js'

export function load() {
  const { route, slug } = bb
  if (route === '/motocikly/[slug]') {
    const style = styles.find(s => s.slug === slug)
    return { style, own: projects.filter(p => p.style === slug), topic: 'Кастомизация', requestTitle: `Хотите ${style.name.toLowerCase()}? Обсудим` }
  }
  if (route === '/proekty/[slug]') {
    const index = projects.findIndex(p => p.slug === slug)
    const project = projects[index]
    const more = projects.filter(p => p.slug !== slug && (p.brand === project.brand || p.style === project.style)).slice(0, 3)
    return { project, next: projects[(index + 1) % projects.length], more: more.length ? more : projects.filter(p => p.slug !== slug).slice(0, 3), topic: 'Кастомизация', requestTitle: 'Хотите похожий проект?' }
  }
  if (route === '/uslugi/[slug]') {
    const service = services.find(s => s.slug === slug)
    return { service, related: service.projects.map(p => projects.find(x => x.slug === p)).filter(Boolean), topic: service.name, requestTitle: `Обсудим: ${service.name.toLowerCase()}` }
  }
  return {}
}
