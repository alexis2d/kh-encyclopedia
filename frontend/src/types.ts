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

export interface Era {
  id: string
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

export interface Chronicle {
  games: Game[]
  eras: Era[]
  /** Déjà triés dans l'ordre de l'histoire par l'API. */
  events: ChronicleEvent[]
  sources: Source[]
}
