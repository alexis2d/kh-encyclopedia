export interface Link {
  label: string
  url: string
}

export interface Game {
  id: string
  name: string
  short: string
  platform: string
  years: string
  color: string
  summary: string
  sources: Link[]
}

/** Une grande partie de l'histoire : l'ère χ, la saga de Xehanort… */
export interface Chronicle {
  /** Slug utilisé dans l'URL /chroniques/:id. */
  id: string
  /** Nom court, pour l'accueil. */
  name: string
  /** Titre de la page de la chronique. */
  title: string
  period: string
  summary: string
  /** Faux tant que la chronique n'est pas rédigée. */
  published: boolean
}

export interface ChronicleSummary extends Chronicle {
  stats: { eras: number; events: number }
  /** Ids des jeux présents dans la chronique. */
  games: string[]
}

export interface Era {
  id: string
  chronicle: string
  name: string
  summary: string
}

export interface ChronicleEvent {
  id: string
  order: number
  era: string
  title: string
  summary: string
  /** Ids des jeux ; le premier donne sa couleur à l'événement. */
  games: string[]
  characters: string[]
  sources: string[]
  note: string | null
}

export interface Source extends Link {
  id: string
}

/** GET /api/chronicles */
export interface HomeData {
  /** Dans l'ordre de l'histoire. */
  chronicles: ChronicleSummary[]
  games: Game[]
}

/** GET /api/chronicles/:id */
export interface ChronicleData {
  chronicle: Chronicle
  /** Seulement les jeux présents dans la chronique. */
  games: Game[]
  eras: Era[]
  /** Déjà triés dans l'ordre de l'histoire par l'API. */
  events: ChronicleEvent[]
  /** Seulement les sources citées dans la chronique. */
  sources: Source[]
}
