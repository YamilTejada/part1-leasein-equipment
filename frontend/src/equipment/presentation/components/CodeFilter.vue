<script setup>
import { computed, ref, useId } from 'vue'
import Button from 'primevue/button'
import Textarea from 'primevue/textarea'
import { MAX_CODES, splitEquipmentCodes } from '../../domain/equipment-code.js'

const props = defineProps({
  validating: { type: Boolean, default: false },
  validation: {
    type: /** @type {import('vue').PropType<import('../../infrastructure/equipment-api.js').CodeValidationResult>} */ (Object),
    default: null,
  },
  error: { type: String, default: '' },
  disabled: { type: Boolean, default: false },
})

// The input owns the draft. The parent receives raw text on apply and resets the applied filter on clear.
const emit = defineEmits(['apply', 'clear'])
const pastedText = ref('')
const lineCount = computed(() => splitEquipmentCodes(pastedText.value).length)
const inputId = useId()

function apply() {
  if (!props.disabled && !props.validating) emit('apply', pastedText.value)
}

function clear() {
  pastedText.value = ''
  emit('clear')
}
</script>

<template>
  <section class="panel batch-panel" aria-labelledby="batch-heading">
    <div class="panel-heading">
      <h2 id="batch-heading">Filtrar desde Excel</h2>
      <p id="batch-help">Pega un código por línea. Puedes usar una parte del código.</p>
    </div>

    <form class="batch-form" @submit.prevent="apply">
      <label :for="inputId">Códigos de equipos</label>
      <Textarea
        :id="inputId"
        v-model="pastedText"
        class="code-input"
        rows="4"
        placeholder="EQ001&#10;EQ-A12&#10;EQ999"
        :disabled="validating"
        :aria-invalid="error ? 'true' : undefined"
        :aria-describedby="error ? 'batch-help batch-error' : 'batch-help'"
        spellcheck="false"
        autocomplete="off"
      />
      <div class="batch-footer">
        <span class="input-count">{{ lineCount }} / {{ MAX_CODES }} códigos</span>
        <div class="batch-actions">
          <Button
            type="button"
            label="Limpiar"
            severity="secondary"
            text
            :disabled="validating || (!pastedText && !validation && !error)"
            @click="clear"
          />
          <Button
            type="submit"
            class="apply-button"
            label="Filtrar por códigos pegados"
            :loading="validating"
            :disabled="disabled"
          />
        </div>
      </div>
      <p v-if="error" id="batch-error" class="feedback feedback--error" role="alert">{{ error }}</p>
    </form>

    <div v-if="validation" class="batch-result">
      <p class="input-count" role="status">
        {{ validation.found.length }} con coincidencia · {{ validation.missing.length }} sin coincidencia
      </p>
      <div v-if="validation.missing.length" class="feedback feedback--warning" role="alert">
        <strong>Códigos no encontrados</strong>
        <ul class="missing-codes" aria-label="Códigos no encontrados">
          <li v-for="(code, index) in validation.missing" :key="index"><code>{{ code }}</code></li>
        </ul>
      </div>
    </div>
  </section>
</template>
