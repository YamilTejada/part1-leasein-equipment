export const MAX_CODES = 500
export const MAX_CODE_LENGTH = 100

/**
 * Read a pasted spreadsheet column, accepting Windows and Unix line endings.
 * Blank lines are skipped and repeated fragments are kept in input order.
 *
 * @param {string} text
 * @returns {string[]}
 */
export function splitEquipmentCodes(text) {
  return text
    .split(/\r\n|\r|\n/)
    .map((line) => line.trim())
    .filter(Boolean)
}

/**
 * Keep equipment whose code contains any supplied fragment, ignoring case.
 * An empty fragment list produces an empty result.
 *
 * @param {import('./equipment.entity.js').Equipment[]} equipment
 * @param {string[]} codes Validated fragments reported as found by the API.
 * @returns {import('./equipment.entity.js').Equipment[]}
 */
export function filterEquipmentByCodes(equipment, codes) {
  const searchTerms = codes.map((code) => code.toLowerCase())

  return equipment.filter(({ code }) => {
    const normalizedCode = code.toLowerCase()

    return searchTerms.some((term) => normalizedCode.includes(term))
  })
}
