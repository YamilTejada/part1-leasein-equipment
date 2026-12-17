import { toEquipment } from './equipment.assembler.js'

/** @typedef {{ codigos: string[] }} CodeValidationRequest */
/** @typedef {{ encontrados: string[], no_encontrados: string[] }} CodeValidationResponse */
/** @typedef {{ found: string[], missing: string[] }} CodeValidationResult */

const baseUrl = (import.meta.env?.VITE_API_BASE_URL || '/api').replace(/\/+$/, '')

/**
 * Request JSON and expose the HTTP status so callers can distinguish validation errors.
 *
 * @param {string} path
 * @param {CodeValidationRequest} [body]
 * @returns {Promise<unknown>}
 */
async function request(path, body) {
  const response = await fetch(`${baseUrl}/${path}`, {
    method: body ? 'POST' : 'GET',
    headers: body
      ? { Accept: 'application/json', 'Content-Type': 'application/json' }
      : { Accept: 'application/json' },
    body: body && JSON.stringify(body),
    signal: AbortSignal.timeout(30_000),
  })

  if (!response.ok) {
    throw Object.assign(new Error(`Equipment API returned HTTP ${response.status}`), {
      status: response.status,
    })
  }

  return response.json()
}

/** @returns {Promise<import('../domain/equipment.entity.js').Equipment[]>} */
export async function getEquipment() {
  const data = /** @type {import('./equipment.assembler.js').EquipmentResource[]} */ (
    await request('equipos')
  )

  return data.map(toEquipment)
}

/**
 * Validate pasted fragments against the inventory stored by Laravel.
 *
 * @param {string[]} codes
 * @returns {Promise<CodeValidationResult>}
 */
export async function validateEquipmentCodes(codes) {
  const data = /** @type {CodeValidationResponse} */ (
    await request('validar-equipos', { codigos: codes })
  )

  if (!Array.isArray(data?.encontrados) || !Array.isArray(data?.no_encontrados)) {
    throw new Error('Invalid equipment validation response')
  }

  return { found: data.encontrados, missing: data.no_encontrados }
}
