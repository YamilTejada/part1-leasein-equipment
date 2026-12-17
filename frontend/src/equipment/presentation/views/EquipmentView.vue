<script setup>
import { defineAsyncComponent, onMounted } from 'vue'
import { useEquipmentStore } from '../../application/equipment.store.js'
import CodeFilter from '../components/CodeFilter.vue'

const EquipmentTable = defineAsyncComponent(() => import('../components/EquipmentTable.vue'))

const store = useEquipmentStore()
onMounted(store.loadEquipment)
</script>

<template>
  <main class="shell workspace">
    <div class="page-heading">
      <h1>Inventario de equipos</h1>
      <p>Consulta los equipos de alquiler y verifica los códigos de tu hoja de cálculo.</p>
    </div>

    <CodeFilter
      :validating="store.validating"
      :disabled="store.loading || Boolean(store.loadError)"
      :validation="store.validation"
      :error="store.validationError"
      @apply="store.applyCodeFilter"
      @clear="store.clearCodeFilter"
    />

    <EquipmentTable
      :equipment="store.visibleEquipment"
      :total="store.equipment.length"
      :loading="store.loading"
      :error="store.loadError"
      :code-filter-applied="Boolean(store.validation)"
      @retry="store.loadEquipment"
    />
  </main>
</template>
