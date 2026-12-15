import type { CSSProperties } from 'react'
import type { Game } from '../types'

interface GameFilterProps {
  games: Game[]
  active: Set<string>
  onToggle: (gameId: string) => void
}

/** Un interrupteur par jeu ; aucun coché = tous les jeux. */
export function GameFilter({ games, active, onToggle }: GameFilterProps) {
  return (
    <div className="game-filter" role="group" aria-label="Filtrer par jeu">
      {games.map((g) => (
        <button
          key={g.id}
          type="button"
          className="game-toggle"
          style={{ '--c': g.color } as CSSProperties}
          aria-pressed={active.has(g.id)}
          onClick={() => onToggle(g.id)}
        >
          <i aria-hidden="true" />
          {g.name}
        </button>
      ))}
    </div>
  )
}

interface SearchBarProps {
  query: string
  onQuery: (q: string) => void
  shown: number
  total: number
}

export function SearchBar({ query, onQuery, shown, total }: SearchBarProps) {
  return (
    <div className="searchbar">
      <input
        type="search"
        value={query}
        onChange={(e) => onQuery(e.target.value)}
        placeholder="Rechercher un événement ou un personnage"
        aria-label="Rechercher"
      />
      {total > 0 && (
        <span className="count" aria-live="polite">
          {shown === total ? `${total} événements` : `${shown} sur ${total}`}
        </span>
      )}
    </div>
  )
}
