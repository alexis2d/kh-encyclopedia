import { describe, expect, it } from 'vitest'
import { toKhGlyphs } from './khGlyphs'

describe('toKhGlyphs', () => {
  it('retire les accents', () => {
    expect(toKhGlyphs('Encyclopédie à la Forêt')).toBe('Encyclopedie a la Foret')
  })

  it('remplace χ par X', () => {
    expect(toKhGlyphs("L'ère χ")).toBe("L'ere X")
  })

  it('décompose les ligatures', () => {
    expect(toKhGlyphs('Cœur Œil ætas Æon')).toBe('Coeur OEil aetas AEon')
  })

  it('laisse un texte sans accent intact', () => {
    expect(toKhGlyphs('Kingdom Hearts')).toBe('Kingdom Hearts')
  })
})
