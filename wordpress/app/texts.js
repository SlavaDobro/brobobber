// Texts of the fixed pages; the admin keeps only the changed ones.
import { bb } from 'bb'
export const bbText = (key, text) => bb.texts[key] ?? text
