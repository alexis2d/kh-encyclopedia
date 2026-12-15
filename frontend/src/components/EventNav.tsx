import { Link } from 'react-router'
import { eventPath } from '../paths'
import type { EventLink } from '../types'

interface Props {
  chronicleId: string
  previous: EventLink | null
  next: EventLink | null
}

export default function EventNav({ chronicleId, previous, next }: Props) {
  if (!previous && !next) return null
  return (
    <nav className="event-nav" aria-label="Points voisins">
      {previous && (
        <Link to={eventPath(chronicleId, previous.id)} className="prev" rel="prev">
          <small>Point précédent</small>
          {previous.title}
        </Link>
      )}
      {next && (
        <Link to={eventPath(chronicleId, next.id)} className="next" rel="next">
          <small>Point suivant</small>
          {next.title}
        </Link>
      )}
    </nav>
  )
}
