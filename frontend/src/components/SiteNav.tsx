import { Link, NavLink } from 'react-router'
import { fetchHome } from '../api'
import { scrollToId } from '../scroll'
import { useApi } from '../useApi'
import KhText from './KhText'

/** Barre du haut : logo et menu, une entrée par chronique publiée. */
export default function SiteNav() {
  const state = useApi('home', fetchHome)
  const published = state.status === 'ok' ? state.data.chronicles.filter((c) => c.published) : []

  return (
    <div className="topbar">
      <div className="wrap topbar-in">
        <Link to="/" className="logo" aria-label="Encyclopédie Kingdom Hearts, accueil">
          <span className="logo-kh" aria-hidden="true">Kingdom Hearts</span>
          <span className="logo-sub" aria-hidden="true">Encyclopédie</span>
        </Link>
        <nav className="menu" aria-label="Navigation principale">
          <NavLink to="/" end>
            <KhText>Accueil</KhText>
          </NavLink>
          {published.map((c) => (
            <NavLink key={c.id} to={`/chroniques/${c.id}`}>
              <KhText>{c.name}</KhText>
            </NavLink>
          ))}
          <a href="#a-propos" onClick={(e) => scrollToId(e, 'a-propos')}>
            <KhText>À propos</KhText>
          </a>
        </nav>
      </div>
    </div>
  )
}
