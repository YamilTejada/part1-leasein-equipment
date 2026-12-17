<script setup>
import { ref, watch } from 'vue'
import Button from 'primevue/button'
import Column from 'primevue/column'
import DataTable from 'primevue/datatable'
import InputText from 'primevue/inputtext'

const props = defineProps({
  equipment: {
    type: /** @type {import('vue').PropType<import('../../domain/equipment.entity.js').Equipment[]>} */ (Array),
    required: true,
  },
  total: { type: Number, required: true },
  loading: { type: Boolean, required: true },
  error: { type: String, default: '' },
  codeFilterApplied: { type: Boolean, default: false },
})

defineEmits(['retry'])

const columns = [
  { field: 'code', header: 'Código', placeholder: 'Ej. EQ' },
  { field: 'customer', header: 'Cliente', placeholder: 'Ej. Andes' },
  { field: 'type', header: 'Tipo', placeholder: 'Ej. Laptop' },
  { field: 'status', header: 'Estado', placeholder: 'Ej. Disponible' },
  { field: 'deliveryDate', header: 'Fecha de entrega', placeholder: 'AAAA-MM-DD' },
]

function blankFilters() {
  return Object.fromEntries(columns.map(({ field }) => [
    field, { value: null, matchMode: 'contains' },
  ]))
}

const filters = ref(blankFilters())
const first = ref(0)

// A new row set may have fewer pages. Reset pagination while retaining the column filters.
watch(() => props.equipment, () => { first.value = 0 })

function clearFilters() {
  filters.value = blankFilters()
  first.value = 0
}

const statusClasses = {
  'En alquiler': 'status--rented',
  Disponible: 'status--available',
  Mantenimiento: 'status--maintenance',
  Devuelto: 'status--returned',
}
</script>

<template>
  <section class="panel table-panel" aria-labelledby="table-heading">
    <div class="table-heading">
      <div class="panel-heading">
        <h2 id="table-heading">Inventario</h2>
        <p v-if="!loading && !error">
          {{ total }} equipos registrados<span v-if="codeFilterApplied">
            · {{ equipment.length }} coinciden con los códigos pegados
          </span>
        </p>
      </div>
      <Button
        v-if="!error"
        label="Limpiar filtros de tabla"
        severity="secondary"
        text
        @click="clearFilters"
      />
    </div>

    <div v-if="error" class="table-error">
      <p class="feedback feedback--error" role="alert">{{ error }}</p>
      <Button label="Reintentar" severity="secondary" outlined @click="$emit('retry')" />
    </div>

    <DataTable
      v-if="!error || total > 0"
      v-model:filters="filters"
      v-model:first="first"
      :value="equipment"
      :loading="loading"
      data-key="id"
      filter-display="row"
      :rows="8"
      :paginator="true"
      :always-show-paginator="false"
      scrollable
      table-style="min-width: 49rem"
      :table-props="{ 'aria-label': 'Inventario de equipos' }"
    >
      <template #empty>
        <span role="status">No hay equipos que coincidan con los filtros.</span>
      </template>
      <Column
        v-for="column in columns"
        :key="column.field"
        :field="column.field"
        :header="column.header"
        :show-filter-menu="false"
        :show-clear-button="false"
        sortable
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            class="column-input"
            :aria-label="`Filtrar por ${column.header.toLowerCase()}`"
            :placeholder="column.placeholder"
            @input="filterCallback()"
          />
        </template>
        <template #body="{ data }">
          <span v-if="column.field === 'status'" class="status" :class="statusClasses[data.status]">
            {{ data.status }}
          </span>
          <code v-else-if="column.field === 'code'" class="equipment-code">{{ data.code }}</code>
          <time v-else-if="column.field === 'deliveryDate'" :datetime="data.deliveryDate">{{ data.deliveryDate }}</time>
          <span v-else>{{ data[column.field] }}</span>
        </template>
      </Column>
    </DataTable>
  </section>
</template>
