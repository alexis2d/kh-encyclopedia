/**
 * La police de la licence n'a ni accents ni χ : les lettres accentuées sont ramenées
 * à leur lettre de base (é → e, œ → oe) et χ devient X.
 */
export function toKhGlyphs(text: string): string {
  return text
    .normalize('NFD')
    .replace(/\p{M}/gu, '')
    .replace(/œ/g, 'oe')
    .replace(/Œ/g, 'OE')
    .replace(/æ/g, 'ae')
    .replace(/Æ/g, 'AE')
    .replace(/χ/g, 'X')
}
