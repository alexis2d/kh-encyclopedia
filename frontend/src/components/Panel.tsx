import type { ReactNode } from 'react'
import KhText from './KhText'

interface Props {
  title?: string
  id?: string
  className?: string
  /** `box` : encart de colonne latérale, titre plus petit. */
  variant?: 'panel' | 'box'
  children: ReactNode
}

/** Panneau encadré (double filet doré, losanges aux coins) avec son titre sur cartouche. */
export default function Panel({ title, id, className, variant = 'panel', children }: Props) {
  return (
    <section id={id} className={[variant, className].filter(Boolean).join(' ')}>
      {title &&
        (variant === 'box' ? (
          <h2 className="box-title">
            <KhText>{title}</KhText>
          </h2>
        ) : (
          <h2 className="plaque">
            <span>
              <KhText>{title}</KhText>
            </span>
          </h2>
        ))}
      {children}
    </section>
  )
}
