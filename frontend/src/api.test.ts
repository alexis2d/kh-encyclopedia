import { describe, expect, it, vi } from 'vitest'
import { eventKey, fetchChronicle, fetchEvent, fetchHome, NotFoundError } from './api'
import { homeData, jsonResponse } from './test/fixtures'

function stubFetch(response: Response) {
  const fetch = vi.fn().mockResolvedValue(response)
  vi.stubGlobal('fetch', fetch)
  return fetch
}

describe('api', () => {
  it("charge l'accueil depuis /api/chronicles", async () => {
    const fetch = stubFetch(jsonResponse(homeData))

    await expect(fetchHome('home')).resolves.toEqual(homeData)
    expect(fetch).toHaveBeenCalledWith('/api/chronicles', expect.objectContaining({ headers: { Accept: 'application/json' } }))
  })

  it("encode l'id de la chronique dans l'adresse", async () => {
    const fetch = stubFetch(jsonResponse({}))

    await fetchChronicle('a/b?c')

    expect(fetch.mock.calls[0][0]).toBe('/api/chronicles/a%2Fb%3Fc')
  })

  it("charge un point depuis /api/chronicles/{id}/events/{eventId}", async () => {
    const fetch = stubFetch(jsonResponse({}))

    await fetchEvent(eventKey('ere-x', 'a/b'))

    expect(fetch.mock.calls[0][0]).toBe('/api/chronicles/ere-x/events/a%2Fb')
  })

  it('transmet le signal d’annulation', async () => {
    const fetch = stubFetch(jsonResponse({}))
    const signal = new AbortController().signal

    await fetchChronicle('ere-x', signal)

    expect(fetch.mock.calls[0][1].signal).toBe(signal)
  })

  it('lève NotFoundError sur une 404', async () => {
    stubFetch(jsonResponse({}, 404))

    await expect(fetchChronicle('inconnue')).rejects.toBeInstanceOf(NotFoundError)
  })

  it('lève une erreur avec le code HTTP sur les autres échecs', async () => {
    stubFetch(jsonResponse({}, 500))

    await expect(fetchChronicle('ere-x')).rejects.toThrow('chronicles/ere-x (HTTP 500)')
  })
})
