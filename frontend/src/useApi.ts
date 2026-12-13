import { useEffect, useState } from 'react'
import { NotFoundError } from './api'

export type ApiState<T> =
  | { status: 'loading' }
  | { status: 'error'; message: string }
  | { status: 'not-found' }
  | { status: 'ok'; data: T }

/**
 * Charge `load(key)` ; relance quand la clé change, annule à la sortie.
 * `load` doit être stable (une fonction de module, pas une fonction fléchée créée au rendu).
 */
export function useApi<T>(key: string, load: (key: string, signal: AbortSignal) => Promise<T>): ApiState<T> {
  const [state, setState] = useState<{ key: string; value: ApiState<T> }>({ key, value: { status: 'loading' } })

  useEffect(() => {
    const ctrl = new AbortController()
    load(key, ctrl.signal)
      .then((data) => setState({ key, value: { status: 'ok', data } }))
      .catch((err: unknown) => {
        if (ctrl.signal.aborted) return
        setState({
          key,
          value:
            err instanceof NotFoundError
              ? { status: 'not-found' }
              : { status: 'error', message: err instanceof Error ? err.message : String(err) },
        })
      })
    return () => ctrl.abort()
  }, [key, load])

  // Tant que la nouvelle clé n'a pas répondu, on n'affiche pas les données de l'ancienne.
  return state.key === key ? state.value : { status: 'loading' }
}
