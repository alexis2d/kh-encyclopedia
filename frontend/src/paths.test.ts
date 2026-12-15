import { describe, expect, it } from 'vitest'
import { chroniclePath, eventPath } from './paths'

describe('paths', () => {
  it("construit l'adresse d'une chronique et d'un point", () => {
    expect(chroniclePath('ere-x')).toBe('/chroniques/ere-x')
    expect(eventPath('ere-x', 'livre')).toBe('/chroniques/ere-x/livre')
  })

  it('encode les identifiants', () => {
    expect(eventPath('a/b', 'c?d')).toBe('/chroniques/a%2Fb/c%3Fd')
  })
})
