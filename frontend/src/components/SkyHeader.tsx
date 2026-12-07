import type { ReactNode } from 'react'

interface Props {
  stats: { events: number; games: number; eras: number } | null
  children?: ReactNode
}

/** Bandeau « Daybreak Town à l'aube » : titre, compteurs et carte. */
export default function SkyHeader({ stats, children }: Props) {
  return (
    <header className="band">
      <svg className="sky" viewBox="0 0 1200 120" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
        <defs>
          <linearGradient id="sky-g" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stopColor="#f6c9a0" stopOpacity="0" />
            <stop offset="1" stopColor="#f6c9a0" stopOpacity=".35" />
          </linearGradient>
        </defs>
        <rect width="1200" height="120" fill="url(#sky-g)" />
        <path
          fill="#0b1a33"
          opacity=".8"
          d="M0 120V92h60v-14h40v14h30V70h24v-16h10v16h24v50zM210 120V84h50v-20h30v20h40v36zM900 120V80h40V60h12V30h8V12h6v18h8v30h12v20h40v40zM1050 120V90h60v-12h40v12h50v30zM380 120v-26h70v-10h40v10h60v26z"
        />
      </svg>
      <div className="wrap">
        <div className="top">
          <div>
            <h1>Chronique de l'ère χ</h1>
            <p className="lede">
              Les événements de Kingdom Hearts χ, Unchained χ, Union χ et Dark Road, dans l'ordre de l'histoire, avec
              le jeu où chacun se produit.
            </p>
          </div>
          {stats && (
            <div className="stats">
              <div><b>{stats.events}</b>événements</div>
              <div><b>{stats.games}</b>jeux</div>
              <div><b>{stats.eras}</b>époques</div>
            </div>
          )}
        </div>
        {children}
      </div>
    </header>
  )
}
