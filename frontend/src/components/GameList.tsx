import type { CSSProperties } from 'react'
import type { Game } from '../types'

export default function GameList({ games }: { games: Game[] }) {
  return (
    <ul className="game-list">
      {games.map((g) => (
        <li key={g.id} style={{ '--c': g.color } as CSSProperties}>
          <i aria-hidden="true" />
          <span>
            {g.name}
            <small>
              {g.platform}, {g.years}
            </small>
          </span>
        </li>
      ))}
    </ul>
  )
}
