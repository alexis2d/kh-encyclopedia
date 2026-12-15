import { toKhGlyphs } from '../khGlyphs'

/**
 * Texte dans la police de la licence. Le texte d'origine reste lu par les lecteurs
 * d'écran et trouvé par la recherche du navigateur.
 */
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
