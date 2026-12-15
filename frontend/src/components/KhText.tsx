import { toKhGlyphs } from '../khGlyphs'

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
