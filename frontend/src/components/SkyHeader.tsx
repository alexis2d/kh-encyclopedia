import type { CSSProperties, ReactNode } from 'react'
import KhText from './KhText'

interface Props {
  title: string
  lede?: string
  background?: string
  tiled?: boolean
  centered?: boolean
  children?: ReactNode
}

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
