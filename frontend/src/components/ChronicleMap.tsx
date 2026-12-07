import type { ChronicleEvent, Era, Game } from '../types'

interface Props {
  games: Game[]
  eras: Era[]
  events: ChronicleEvent[]
  onSelect: (eventId: string) => void
}

const pct = (x: number) => `${(x * 100).toFixed(2)}%`

/** Un couloir par jeu, un point par événement, les époques en graduations. */
export default function ChronicleMap({ games, eras, events, onSelect }: Props) {
  const n = events.length
  if (!n) return null

  const starts = eras
    .map((era) => ({ era, start: events.findIndex((ev) => ev.era === era.id) }))
    .filter((t) => t.start >= 0)

  return (
    <div className="map" aria-label="Carte des événements par jeu">
      <div className="eras">
        <span />
        <div className="ticks">
          {starts.map(({ era, start }, k) => (
            <span
              key={era.id}
              style={{ left: pct(start / n), maxWidth: pct(((starts[k + 1]?.start ?? n) - start) / n) }}
            >
              {era.name}
            </span>
          ))}
        </div>
      </div>
      {games.map((game) => (
        <div className="lane" key={game.id}>
          <span className="nm" title={game.name}>{game.short}</span>
          <div className="track">
            {events.map((ev, i) =>
              ev.games.includes(game.id) ? (
                <button
                  key={ev.id}
                  type="button"
                  className="dot"
                  style={{ left: pct((i + 0.5) / n), background: game.color }}
                  title={ev.title}
                  aria-label={ev.title}
                  onClick={() => onSelect(ev.id)}
                />
              ) : null,
            )}
          </div>
        </div>
      ))}
    </div>
  )
}
