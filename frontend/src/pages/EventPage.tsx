import { useEffect } from 'react'
import { Link } from 'react-router'
import { eventKey, fetchEvent } from '../api'
import { chronicleBackgrounds } from '../chronicleArt'
import EventNav from '../components/EventNav'
import EventStory from '../components/EventStory'
import GameList from '../components/GameList'
import Panel from '../components/Panel'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'
import { chroniclePath } from '../paths'
import { useApi } from '../useApi'
import NotFoundPage from './NotFoundPage'

export default function EventPage({ chronicleId, eventId }: { chronicleId: string; eventId: string }) {
  const state = useApi(eventKey(chronicleId, eventId), fetchEvent)
  const data = state.status === 'ok' ? state.data : null

  useEffect(() => {
    window.scrollTo(0, 0)
  }, [])

  useEffect(() => {
    if (data) document.title = `${data.event.title} · ${data.chronicle.title} · Encyclopédie Kingdom Hearts`
  }, [data])

  if (state.status === 'not-found') return <NotFoundPage />

  const kicker = data && (
    <>
      <Link to={chroniclePath(data.chronicle.id)}>{data.chronicle.name}</Link>
      {data.era && <> · {data.era.name}</>} · Point {data.number} sur {data.total}
    </>
  )

  return (
    <>
      <SkyHeader
        background={chronicleBackgrounds[chronicleId]}
        plainTitle
        kicker={kicker}
        title={data?.event.title ?? 'Chargement…'}
      />

      <main className="wrap layout">
        <div className="main-col">
          {state.status === 'error' && (
            <Panel>
              <p className="empty">Impossible de charger ce point ({state.message}).</p>
            </Panel>
          )}
          {data && (
            <>
              <Panel title="Récit">
                <EventStory details={data.event.details} summary={data.event.summary} note={data.event.note} />
              </Panel>
              <EventNav chronicleId={data.chronicle.id} previous={data.previous} next={data.next} />
            </>
          )}
        </div>

        {data && (
          <aside className="side-col">
            <Panel variant="box" title="Jeux">
              <GameList games={data.games} />
            </Panel>
            {data.event.characters.length > 0 && (
              <Panel variant="box" title="Personnages">
                <ul className="plain">
                  {data.event.characters.map((c) => (
                    <li key={c}>{c}</li>
                  ))}
                </ul>
              </Panel>
            )}
            {data.sources.length > 0 && (
              <Panel variant="box" title="Sources">
                <ul className="plain">
                  {data.sources.map((s) => (
                    <li key={s.id}>
                      <a href={s.url} target="_blank" rel="noopener noreferrer">
                        {s.label}
                      </a>
                    </li>
                  ))}
                </ul>
              </Panel>
            )}
            <p className="back-link">
              <Link to={`${chroniclePath(data.chronicle.id)}#${encodeURIComponent(data.event.id)}`}>
                Revenir à la chronique
              </Link>
            </p>
          </aside>
        )}
      </main>

      <SiteFooter />
    </>
  )
}
