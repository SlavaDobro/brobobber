import { error } from '@sveltejs/kit'
import { projects } from '$lib/site/data.js'
import { models, modelBySlug, modelOfBuild } from '$lib/site/models.js'

// A model page lives at the model's slug. The old project addresses (/proekty/<build>) still work:
// they open the model page with that build picked, and point search engines to the model address.
export const entries = () => [...new Set([...models.map(m => m.slug), ...projects.map(p => p.slug)])].map(slug => ({ slug }))

export function load({ params }) {
  const model = modelBySlug(params.slug) ?? modelOfBuild(params.slug)
  if (!model) error(404, 'Такой модели нет')
  const pick = model.slug === params.slug ? '' : params.slug
  const index = models.indexOf(model)
  const others = models.filter(m => m !== model)
  const more = [...others.filter(m => m.brand === model.brand), ...others.filter(m => m.brand !== model.brand)].slice(0, 3)
  return { model, pick, next: models[(index + 1) % models.length], more, topic: 'Кастомизация', requestTitle: `Хотите доработать свой ${model.name.replace(/^(Harley-Davidson|Triumph|Suzuki|Yamaha|Indian|BMW) /, '')}?` }
}
