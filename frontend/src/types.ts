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

export interface Chronicle {
  id: string
  name: string
  title: string
  period: string
  summary: string
  published: boolean
}

export interface ChronicleSummary extends Chronicle {
  stats: { eras: number; events: number }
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
  games: string[]
  characters: string[]
  sources: string[]
  note: string | null
}

export interface Source extends Link {
  id: string
}

export interface HomeData {
  chronicles: ChronicleSummary[]
  games: Game[]
}

export interface ChronicleData {
  chronicle: Chronicle
  games: Game[]
  eras: Era[]
  events: ChronicleEvent[]
  sources: Source[]
}

export interface EventLink {
  id: string
  title: string
}

export interface EventPageData {
  chronicle: Chronicle
  era: Era | null
  event: ChronicleEvent & { details: string | null }
  number: number
  total: number
  games: Game[]
  sources: Source[]
  previous: EventLink | null
  next: EventLink | null
}
