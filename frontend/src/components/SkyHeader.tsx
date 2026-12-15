import type { CSSProperties, ReactNode } from 'react'
import KhText from './KhText'

interface Props {
  title: string
  lede?: string
  /** Illustration de fond. */
  background?: string
  /** Le fond est un motif à répéter en largeur (sinon : une illustration qui couvre le bandeau). */
  tiled?: boolean
  /** Titre centré, façon bannière (accueil). */
  centered?: boolean
  children?: ReactNode
}

/** Bannière de page : illustration encadrée, titre, texte d'intro et contenu libre (carte…). */
export default function SkyHeader({ title, lede, background, tiled, centered, children }: Props) {
  const classes = ['hero', tiled ? 'tiled' : '', centered ? 'centered' : ''].filter(Boolean).join(' ')
  return (
    <header className={classes} style={background ? ({ '--art': `url("${background}")` } as CSSProperties) : undefined}>
      <div className="wrap">
        <div className="hero-text">
          <h1>
            <KhText>{title}</KhText>
          </h1>
          {lede && <p className="lede">{lede}</p>}
        </div>
        {children}
      </div>
    </header>
  )
}
