import { Equipment } from '../domain/equipment.entity.js'

/**
 * @typedef {Object} EquipmentResource
 * @property {number} id
 * @property {string} codigo
 * @property {string} cliente
 * @property {string} tipo
 * @property {string} estado
 * @property {string} fecha_entrega
 */

/**
 * Map the Spanish API fields to the frontend domain model.
 *
 * @param {EquipmentResource} resource
 * @returns {Equipment}
 */
export function toEquipment(resource) {
  return new Equipment({
    id: resource.id,
    code: resource.codigo,
    customer: resource.cliente,
    type: resource.tipo,
    status: resource.estado,
    deliveryDate: resource.fecha_entrega,
  })
}
