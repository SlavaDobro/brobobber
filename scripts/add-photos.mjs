#!/usr/bin/env node
// Adds new photos to the site without rebuilding the rest: for every "original target" pair it
// writes public/images/photos/<target>-1600.webp, -800.webp and -blur.webp and records the size
// in src/lib/site/photo-widths.json. Keep the originals in .local/ (rebuild-photos does not know them).
// Usage: node scripts/add-photos.mjs .local/v2/48-white/01.jpg 48white/01 [more pairs…]
import { loadImage } from '@napi-rs/canvas'
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import path from 'node:path'
import { writeBlur, writePhoto } from './photo-output.mjs'

const list = 'src/lib/site/photo-widths.json'
const widths = JSON.parse(readFileSync(list, 'utf8'))
const pairs = process.argv.slice(2)
if (!pairs.length || pairs.length % 2) throw new Error('give pairs: original target')
for (let i = 0; i < pairs.length; i += 2) {
  const [file, target] = [pairs[i], pairs[i + 1]]
  const stem = path.join('public/images/photos', target)
  mkdirSync(path.dirname(stem), { recursive: true })
  const image = await loadImage(file)
  const sizes = writePhoto(image, stem)
  writeBlur(image, stem)
  widths[target] = [...sizes, +(image.width / image.height).toFixed(3)]
  console.log(target, image.width, 'x', image.height)
}
writeFileSync(list, JSON.stringify(Object.fromEntries(Object.entries(widths).sort(([a], [b]) => a.localeCompare(b)))) + '\n')
