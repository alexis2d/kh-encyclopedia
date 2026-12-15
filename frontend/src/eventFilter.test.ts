import { describe, expect, it } from 'vitest'
import { matchesEvent, normalizeQuery } from './eventFilter'
import { events } from './test/fixtures'

const [livre, unions] = events
const none = new Set<string>()

describe('normalizeQuery', () => {
  it('met en minuscules et retire les espaces autour', () => {
    expect(normalizeQuery('  Ira ')).toBe('ira')
  })
})

describe('matchesEvent', () => {
  it('garde tout sans filtre ni recherche', () => {
    expect(events.every((ev) => matchesEvent(ev, none, ''))).toBe(true)
  })

  it('garde les événements qui ont au moins un des jeux actifs', () => {
    const uc = new Set(['uc'])
    expect(matchesEvent(livre, uc, '')).toBe(true)
    expect(matchesEvent(unions, uc, '')).toBe(false)
  })

  it.each([
    ['le titre', 'prophéties'],
    ['le résumé', 'maître des maîtres'],
    ['la note', 'back cover'],
    ['les personnages', 'ira'],
  ])('cherche dans %s', (_where, query) => {
    expect(matchesEvent(livre, none, query)).toBe(true)
    expect(matchesEvent(unions, none, query)).toBe(false)
  })

  it('combine le filtre de jeux et la recherche', () => {
    expect(matchesEvent(livre, new Set(['x']), 'ira')).toBe(true)
    expect(matchesEvent(livre, new Set(['dr']), 'ira')).toBe(false)
  })
})
