import { screen } from '@testing-library/react'
import { describe, expect, it } from 'vitest'
import { renderApp, stubApi } from '../test/renderApp'

describe('NotFoundPage', () => {
  it("s'affiche pour une adresse inconnue, avec un lien vers l'accueil", () => {
    stubApi()
    renderApp('/nulle-part')

    expect(screen.getByRole('heading', { level: 1, name: 'Page introuvable' })).toBeInTheDocument()
    expect(screen.getByRole('link', { name: "Revenir à l'accueil" })).toHaveAttribute('href', '/')
    expect(document.title).toBe('Page introuvable · Encyclopédie Kingdom Hearts')
  })
})
