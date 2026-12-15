import { useEffect } from 'react'
import { Link } from 'react-router'
import { homeBackground } from '../chronicleArt'
import Panel from '../components/Panel'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'

export default function NotFoundPage() {
  useEffect(() => {
    document.title = 'Page introuvable · Encyclopédie Kingdom Hearts'
  }, [])

  return (
    <>
      <SkyHeader background={homeBackground} tiled centered title="Page introuvable" />
      <main className="wrap layout single">
        <Panel title="Perdu dans les ténèbres">
          <p className="empty">
            Cette page n'existe pas, ou la chronique n'est pas encore rédigée. <Link to="/">Revenir à l'accueil</Link>
          </p>
        </Panel>
      </main>
      <SiteFooter />
    </>
  )
}
