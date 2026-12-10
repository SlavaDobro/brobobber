// Stands in for src/lib/site/stock.js: the bikes come from WordPress; the three kinds and the places
// are copied from the site by wordpress/build.mjs.
import { bb } from 'bb'
import fixed from './stock-fixed.json'
export const stock = bb.stock
export const stockAds = bb.stockAds ?? []
export const stockKinds = fixed.stockKinds
export const stockPlaces = fixed.stockPlaces
