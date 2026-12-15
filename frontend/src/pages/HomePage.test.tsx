import { screen } from '@testing-library/react'
import { describe, expect, it, vi } from 'vitest'
import { jsonResponse } from '../test/fixtures'
import { renderApp, stubApi } from '../test/renderApp'

describe('HomePage', () => {
  it('liste les chroniques, avec un lien seulement pour celles qui sont publiées', async () => {
    stubApi()
    renderApp('/')

    const published = await screen.findByRole('link', { name: /Lire la chronique/ })
    expect(published).toHaveAttribute('href', '/chroniques/ere-x')
    expect(published).toHaveTextContent('3 événements · Lire la chronique')

    expect(screen.getByRole('heading', { name: 'La saga de Xehanort' }).closest('a')).toBeNull()
    expect(screen.getByText('Chronique en préparation.')).toBeInTheDocument()
  })

  it('résume le registre', async () => {
    stubApi()
    renderApp('/')

    expect(await screen.findByText('1 / 2')).toBeInTheDocument()
  })

  it("affiche l'erreur quand l'API ne répond pas", async () => {
    vi.stubGlobal('fetch', vi.fn(async () => jsonResponse({}, 500)))
    renderApp('/')

    expect(await screen.findByText('Impossible de charger les chroniques (chronicles (HTTP 500)).')).toBeInTheDocument()
  })

  it('montre les chroniques publiées dans le menu', async () => {
    stubApi()
    renderApp('/')

    const menu = screen.getByRole('navigation', { name: 'Navigation principale' })
    expect(await screen.findByRole('link', { name: "L'ère χ", current: false })).toBeInTheDocument()
    expect(menu).not.toHaveTextContent('Xehanort')
  })
})
