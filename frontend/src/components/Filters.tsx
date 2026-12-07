import type { CSSProperties } from 'react'
import type { Game } from '../types'

interface Props {
  games: Game[]
  active: Set<string>
  onToggle: (gameId: string) => void
  query: string
  onQuery: (q: string) => void
  shown: number
  total: number
}

export default function Filters({ games, active, onToggle, query, onQuery, shown, total }: Props) {
  return (
    <div className="ctrl band">
      <div className="wrap" role="group" aria-label="Filtres">
        {games.map((g) => (
          <button
            key={g.id}
            type="button"
            className="chip"
            style={{ '--c': g.color } as CSSProperties}
            aria-pressed={active.has(g.id)}
            onClick={() => onToggle(g.id)}
          >
            <i />
            {g.short}
          </button>
        ))}
        <input
          type="search"
          value={query}
          onChange={(e) => onQuery(e.target.value)}
          placeholder="Rechercher un événement ou un personnage"
          aria-label="Rechercher"
        />
        {total > 0 && (
          <span className="count" aria-live="polite">
            {shown} événement{shown > 1 ? 's' : ''} sur {total}
          </span>
        )}
      </div>
    </div>
  )
}
