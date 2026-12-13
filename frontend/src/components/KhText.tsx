/**
 * Texte affiché dans la police de la licence, qui n'a ni accents ni χ.
 * Les lettres accentuées sont ramenées à leur lettre de base (é → e, œ → oe) et χ devient X,
 * pour que tout le titre reste dans la même police. Le texte d'origine reste lu par les
 * lecteurs d'écran et trouvé par la recherche du navigateur.
 */
function toKhGlyphs(text: string): string {
  return text
    .normalize('NFD')
    .replace(/\p{M}/gu, '') // signes diacritiques séparés par NFD
    .replace(/œ/g, 'oe')
    .replace(/Œ/g, 'OE')
    .replace(/æ/g, 'ae')
    .replace(/Æ/g, 'AE')
    .replace(/χ/g, 'X')
}

export default function KhText({ children }: { children: string }) {
  const shown = toKhGlyphs(children)
  if (shown === children) return children
  return (
    <>
      <span className="sr-only">{children}</span>
      <span aria-hidden="true">{shown}</span>
    </>
  )
}
