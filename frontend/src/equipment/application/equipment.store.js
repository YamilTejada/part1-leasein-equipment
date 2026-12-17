import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import {
  filterEquipmentByCodes,
  MAX_CODE_LENGTH,
  MAX_CODES,
  splitEquipmentCodes,
} from '../domain/equipment-code.js'
import { getEquipment, validateEquipmentCodes } from '../infrastructure/equipment-api.js'

export const useEquipmentStore = defineStore('equipment', () => {
  /** @type {import('vue').Ref<import('../domain/equipment.entity.js').Equipment[]>} */
  const equipment = ref([])
  /**
   * Last successful validation. Null shows the full inventory.
   * A result with no found fragments intentionally shows an empty table.
   *
   * @type {import('vue').Ref<import('../infrastructure/equipment-api.js').CodeValidationResult | null>}
   */
  const validation = ref(null)
  const loading = ref(false)
  const validating = ref(false)
  const loadError = ref('')
  const validationError = ref('')

  const visibleEquipment = computed(() => {
    return validation.value
      ? filterEquipmentByCodes(equipment.value, validation.value.found)
      : equipment.value
  })

  async function loadEquipment() {
    if (loading.value) return

    loading.value = true
    loadError.value = ''

    try {
      equipment.value = await getEquipment()
    } catch {
      loadError.value = 'No se pudo cargar el inventario. Inténtalo de nuevo.'
    } finally {
      loading.value = false
    }
  }

  /**
   * Check the same limits as Laravel after trimming and removing blank lines.
   * Update the applied filter only after server validation succeeds.
   *
   * @param {string} text Raw textarea content, with one fragment per line.
   */
  async function applyCodeFilter(text) {
    if (validating.value) return

    const codes = splitEquipmentCodes(text)
    validationError.value = ''

    if (codes.length === 0) {
      validationError.value = 'Pega al menos un código para filtrar.'
      return
    }

    if (codes.length > MAX_CODES) {
      validationError.value = `Puedes pegar hasta ${MAX_CODES} códigos por búsqueda.`
      return
    }

    if (codes.some((code) => [...code].length > MAX_CODE_LENGTH)) {
      validationError.value = `Cada código puede tener hasta ${MAX_CODE_LENGTH} caracteres.`
      return
    }

    validating.value = true

    try {
      validation.value = await validateEquipmentCodes(codes)
    } catch (error) {
      validationError.value = error?.status === 422
        ? 'La API rechazó los códigos. Revisa el contenido y vuelve a intentarlo.'
        : 'No se pudieron validar los códigos. Inténtalo de nuevo.'
    } finally {
      validating.value = false
    }
  }

  function clearCodeFilter() {
    if (validating.value) return

    validation.value = null
    validationError.value = ''
  }

  return {
    equipment,
    validation,
    visibleEquipment,
    loading,
    validating,
    loadError,
    validationError,
    loadEquipment,
    applyCodeFilter,
    clearCodeFilter,
  }
})
