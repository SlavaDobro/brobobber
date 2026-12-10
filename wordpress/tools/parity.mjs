// Compares the HTML the theme prints with Svelte's own server renderer on the same content.
// Usage: node wordpress/tools/parity.mjs http://localhost:8088 / /o-nas …   (after build.mjs)
import { pathToFileURL } from 'node:url'
import path from 'node:path'

const [base, ...pages] = process.argv.slice(2)
const url = pathToFileURL(path.resolve('wordpress/dist/node/server.js')).href
const { render } = await import(pathToFileURL(path.resolve('node_modules/svelte/src/server/index.js')).href).catch(() => import('svelte/server'))
let bad = 0, n = 0
for (const page of pages) {
  const html = await (await fetch(base + page)).text()
  const json = html.match(/<script type="application\/json" id="bb-data">([\s\S]*?)<\/script>/)?.[1]
  const start = html.indexOf('<div id="bb-app" style="display:contents">')
  if (!json || start < 0) { console.log('NO DATA', page); bad++; continue }
  const php = html.slice(start + 42, html.indexOf('</div>\n<script type="application/json"'))
  globalThis.__BB__ = JSON.parse(json)
  const { App } = await import(url + '?' + n++)
  const { body } = render(App)
  if (php === body) { console.log('same', page, body.length); continue }
  bad++
  let i = 0
  while (php[i] === body[i]) i++
  console.log(`DIFFERENT ${page} at ${i} (php ${php.length}, svelte ${body.length})\n  php:    ${JSON.stringify(php.slice(Math.max(0, i - 120), i + 120))}\n  svelte: ${JSON.stringify(body.slice(Math.max(0, i - 120), i + 120))}`)
}
console.log(bad ? `${bad} of ${pages.length} differ` : `all ${pages.length} pages match`)
process.exit(bad ? 1 : 0)
