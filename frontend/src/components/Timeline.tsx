import { useMemo, type CSSProperties } from 'react'
import type { ChronicleData, ChronicleEvent, Game, Source } from '../types'
import KhText from './KhText'

interface Props {
  data: ChronicleData
  shown: ChronicleEvent[]
  highlighted?: string
}

const UNKNOWN_GAME = { short: '?', color: '#888' }

/** La chronique, groupée par époque, avec le titre de l'époque collant à gauche. */
export default function Timeline({ data, shown, highlighted }: Props) {
  const games = useMemo(() => new Map(data.games.map((g) => [g.id, g])), [data.games])
  const sources = useMemo(() => new Map(data.sources.map((s) => [s.id, s])), [data.sources])
  // Numéro stable dans toute la chronique, même quand des filtres masquent des événements.
  const rank = useMemo(() => new Map(data.events.map((ev, i) => [ev.id, i + 1])), [data.events])

  const sections = data.eras
    .map((era) => ({ era, list: shown.filter((ev) => ev.era === era.id) }))
    .filter((s) => s.list.length)

  if (!sections.length) return <p className="empty">Aucun événement ne correspond à ces filtres.</p>

  return sections.map(({ era, list }) => (
    <section className="era" id={era.id} key={era.id}>
      <div className="era-h">
        <h2><KhText>{era.name}</KhText></h2>
        <p>{era.summary}</p>
      </div>
      <ol className="list">
        {list.map((ev) => (
          <EventItem
            key={ev.id}
            ev={ev}
            n={rank.get(ev.id)!}
            games={games}
            sources={sources}
            highlighted={ev.id === highlighted}
          />
        ))}
      </ol>
    </section>
  ))
}

interface ItemProps {
  ev: ChronicleEvent
  n: number
  games: Map<string, Game>
  sources: Map<string, Source>
  highlighted: boolean
}

function EventItem({ ev, n, games, sources, highlighted }: ItemProps) {
  const gameOf = (id: string) => games.get(id) ?? { ...UNKNOWN_GAME, short: id }

  return (
    <li
      className={highlighted ? 'ev hl' : 'ev'}
      id={ev.id}
      style={{ '--c1': gameOf(ev.games[0] ?? '').color } as CSSProperties}
    >
      <h3>
        <span className="n">{n}.</span>
        {ev.title}
      </h3>
      <div className="tags">
        {ev.games.map((id) => (
          <span key={id} className="tag" style={{ '--c': gameOf(id).color } as CSSProperties}>
            {gameOf(id).short}
          </span>
        ))}
      </div>
      <p>{ev.summary}</p>
      {ev.note && <p className="note">{ev.note}</p>}
      <div className="meta">
        {ev.characters.length > 0 && `Personnages : ${ev.characters.join(', ')}. `}
        Sources :{' '}
        {ev.sources.map((id, i) => {
          const s = sources.get(id)
          return (
            <span key={id}>
              {i > 0 && ', '}
              {s ? (
                <a href={s.url} target="_blank" rel="noopener noreferrer">{s.label}</a>
              ) : (
                id
              )}
            </span>
          )
        })}
      </div>
    </li>
  )
}
