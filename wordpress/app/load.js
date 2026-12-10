// The site's +page.js loaders: what each kind of page shows besides its own texts.
import { bb } from 'bb'
import { projects, services, styles } from './data.js'
import { models, modelBySlug, modelOfBuild } from './models.js'

export function load() {
  const { route, slug } = bb
  if (route === '/motocikly/[slug]') {
    const style = styles.find(s => s.slug === slug)
    return { style, own: projects.filter(p => p.style === slug), topic: 'Кастомизация', requestTitle: `Хотите ${style.name.toLowerCase()}? Обсудим` }
  }
  if (route === '/proekty/[slug]') {
    // A model page lives at the model's slug; a project's own address opens its model with the project picked.
    const model = modelBySlug(slug) ?? modelOfBuild(slug)
    const pick = model.slug === slug ? '' : slug
    const index = models.indexOf(model)
    const others = models.filter(m => m !== model)
    const more = [...others.filter(m => m.brand === model.brand), ...others.filter(m => m.brand !== model.brand)].slice(0, 3)
    return { model, pick, next: models[(index + 1) % models.length], more, topic: 'Кастомизация', requestTitle: `Хотите доработать свой ${model.name.replace(/^(Harley-Davidson|Triumph|Suzuki|Yamaha|Indian|BMW) /, '')}?` }
  }
  if (route === '/uslugi/[slug]') {
    const service = services.find(s => s.slug === slug)
    return { service, related: service.projects.map(p => projects.find(x => x.slug === p)).filter(Boolean), topic: service.name, requestTitle: `Обсудим: ${service.name.toLowerCase()}` }
  }
  return {}
}
