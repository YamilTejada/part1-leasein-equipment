/**
 * @typedef {Object} EquipmentAttributes
 * @property {number} id
 * @property {string} code
 * @property {string} customer
 * @property {string} type
 * @property {string} status
 * @property {string} deliveryDate Calendar date in YYYY-MM-DD format.
 */

export class Equipment {
  /** @param {EquipmentAttributes} attributes */
  constructor({ id, code, customer, type, status, deliveryDate }) {
    this.id = id
    this.code = code
    this.customer = customer
    this.type = type
    this.status = status
    this.deliveryDate = deliveryDate
  }
}
