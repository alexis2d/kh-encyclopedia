import { renderHook, waitFor } from '@testing-library/react'
import { describe, expect, it, vi } from 'vitest'
import { NotFoundError } from './api'
import { useApi } from './useApi'

describe('useApi', () => {
  it('passe de loading à ok', async () => {
    const load = vi.fn().mockResolvedValue({ value: 1 })
    const { result } = renderHook(() => useApi('a', load))

    expect(result.current).toEqual({ status: 'loading' })
    await waitFor(() => expect(result.current).toEqual({ status: 'ok', data: { value: 1 } }))
    expect(load).toHaveBeenCalledWith('a', expect.any(AbortSignal))
  })

  it('signale une ressource introuvable', async () => {
    const load = vi.fn().mockRejectedValue(new NotFoundError('a'))
    const { result } = renderHook(() => useApi('a', load))

    await waitFor(() => expect(result.current).toEqual({ status: 'not-found' }))
  })

  it("signale les autres erreurs avec leur message", async () => {
    const load = vi.fn().mockRejectedValue(new Error('réseau coupé'))
    const { result } = renderHook(() => useApi('a', load))

    await waitFor(() => expect(result.current).toEqual({ status: 'error', message: 'réseau coupé' }))
  })

  it("n'affiche pas les données de l'ancienne clé pendant le chargement de la nouvelle", async () => {
    const load = vi.fn((key: string) => (key === 'a' ? Promise.resolve('A') : new Promise<string>(() => {})))
    const { result, rerender } = renderHook(({ key }) => useApi(key, load), { initialProps: { key: 'a' } })
    await waitFor(() => expect(result.current).toEqual({ status: 'ok', data: 'A' }))

    rerender({ key: 'b' })

    expect(result.current).toEqual({ status: 'loading' })
  })

  it('annule la requête au démontage', () => {
    let signal: AbortSignal | undefined
    const load = vi.fn((_key: string, s: AbortSignal) => {
      signal = s
      return new Promise<never>(() => {})
    })
    const { unmount } = renderHook(() => useApi('a', load))

    unmount()

    expect(signal?.aborted).toBe(true)
  })
})
