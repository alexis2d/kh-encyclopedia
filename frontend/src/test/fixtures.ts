import type { ChronicleData, ChronicleEvent, EventPageData, Game, HomeData } from '../types'

export const games: Game[] = [
  { id: 'x', name: 'Kingdom Hearts χ', short: 'χ', platform: 'Navigateur', years: '2013', color: '#c98a00', summary: '', sources: [] },
  { id: 'uc', name: 'Unchained χ', short: 'Uχ', platform: 'Mobile', years: '2016', color: '#336699', summary: '', sources: [] },
]

export const events: ChronicleEvent[] = [
  {
    id: 'livre',
    order: 10,
    era: 'contes',
    title: 'Le livre des prophéties',
    summary: 'Le Maître des Maîtres remet le livre.',
    games: ['x', 'uc'],
    characters: ['Ira'],
    sources: ['wiki'],
    note: 'Développé dans Back Cover.',
  },
  {
    id: 'unions',
    order: 20,
    era: 'contes',
    title: 'Les cinq Unions',
    summary: 'Chaque Foreteller dirige une Union.',
    games: ['x'],
    characters: [],
    sources: [],
    note: null,
  },
  {
    id: 'guerre',
    order: 10,
    era: 'guerre',
    title: 'La guerre éclate',
    summary: 'Les Unions s’affrontent.',
    games: ['uc'],
    characters: ['Ventus'],
    sources: ['inconnue'],
    note: null,
  },
]

export const chronicleData: ChronicleData = {
  chronicle: {
    id: 'ere-x',
    name: "L'ère χ",
    title: "Chronique de l'ère χ",
    period: 'Il y a longtemps',
    summary: 'Résumé de la chronique.',
    published: true,
  },
  games,
  eras: [
    { id: 'contes', chronicle: 'ere-x', name: "L'Âge des contes", summary: 'Les Foretellers dirigent les Unions.' },
    { id: 'guerre', chronicle: 'ere-x', name: 'La Guerre des Keyblades', summary: 'Le conflit éclate.' },
    { id: 'vide', chronicle: 'ere-x', name: 'Époque sans événement', summary: '' },
  ],
  events,
  sources: [{ id: 'wiki', label: 'Wikipedia', url: 'https://example.org/wiki' }],
}

export const homeData: HomeData = {
  chronicles: [
    { ...chronicleData.chronicle, stats: { eras: 2, events: 3 }, games: ['x', 'uc'] },
    {
      id: 'saga',
      name: 'La saga de Xehanort',
      title: 'Chronique de la saga',
      period: 'Plus tard',
      summary: 'À venir.',
      published: false,
      stats: { eras: 0, events: 0 },
      games: [],
    },
  ],
  games,
}

export function jsonResponse(body: unknown, status = 200): Response {
  return new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json' } })
}

export const eventPageData: EventPageData = {
  chronicle: chronicleData.chronicle,
  era: chronicleData.eras[0],
  event: {
    ...events[1],
    details: 'Premier paragraphe du récit.\n\nSecond paragraphe du récit.',
  },
  number: 2,
  total: 3,
  games: [games[0]],
  sources: [],
  previous: { id: 'livre', title: 'Le livre des prophéties' },
  next: { id: 'guerre', title: 'La guerre éclate' },
}
