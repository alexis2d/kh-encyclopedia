import { useMemo, type CSSProperties } from 'react'
import { Link } from 'react-router'
import { eventPath } from '../paths'
import type { ChronicleData, ChronicleEvent, Game, Source } from '../types'
import Panel from './Panel'

interface Props {
  data: ChronicleData
  shown: ChronicleEvent[]
  highlighted?: string
}

const UNKNOWN_GAME = { short: '?', color: '#888' }

export default function Timeline({ data, shown, highlighted }: Props) {
  const games = useMemo(() => new Map(data.games.map((g) => [g.id, g])), [data.games])
  const sources = useMemo(() => new Map(data.sources.map((s) => [s.id, s])), [data.sources])
  const rank = useMemo(() => new Map(data.events.map((ev, i) => [ev.id, i + 1])), [data.events])

  const sections = data.eras
    .map((era) => ({ era, list: shown.filter((ev) => ev.era === era.id) }))
    .filter((s) => s.list.length)

  if (!sections.length)
    return (
      <Panel>
        <p className="empty">Aucun événement ne correspond à ces filtres.</p>
      </Panel>
    )

  return sections.map(({ era, list }) => (
    <Panel key={era.id} id={era.id} title={era.name} className="era">
      <p className="era-intro">{era.summary}</p>
      <ol className="list">
        {list.map((ev) => (
          <EventItem
            key={ev.id}
            ev={ev}
            href={eventPath(data.chronicle.id, ev.id)}
            n={rank.get(ev.id)!}
            games={games}
            sources={sources}
            highlighted={ev.id === highlighted}
          />
        ))}
      </ol>
    </Panel>
  ))
}

interface ItemProps {
  ev: ChronicleEvent
  href: string
  n: number
  games: Map<string, Game>
  sources: Map<string, Source>
  highlighted: boolean
}

function EventItem({ ev, href, n, games, sources, highlighted }: ItemProps) {
  const gameOf = (id: string) => games.get(id) ?? { ...UNKNOWN_GAME, short: id }

  return (
    <li
      className={highlighted ? 'ev hl' : 'ev'}
      id={ev.id}
      style={{ '--c1': gameOf(ev.games[0] ?? '').color } as CSSProperties}
    >
      <h3>
        <span className="n">{n}</span>
        <Link to={href}>{ev.title}</Link>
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
        {ev.characters.length > 0 && (
          <p>
            <span className="meta-k">Personnages</span> {ev.characters.join(', ')}
          </p>
        )}
        <p>
          <span className="meta-k">Sources</span>{' '}
          {ev.sources.map((id, i) => {
            const s = sources.get(id)
            return (
              <span key={id}>
                {i > 0 && ', '}
                {s ? (
                  <a href={s.url} target="_blank" rel="noopener noreferrer">
                    {s.label}
                  </a>
                ) : (
                  id
                )}
              </span>
            )
          })}
        </p>
      </div>
      <Link to={href} className="more">
        Détails
      </Link>
    </li>
  )
}
