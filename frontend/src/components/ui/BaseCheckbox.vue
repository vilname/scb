<script setup>
import { computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  label: {
    type: String,
    default: ''
  },
  count: {
    type: [Number, String],
    default: null
  },
  disabled: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['update:modelValue']);

const isChecked = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val)
});
</script>

<template>
  <!-- label делает всю строку кликабельной -->
  <label
      class="flex items-center justify-between py-2 cursor-pointer group w-full"
      :class="{ 'opacity-50 cursor-not-allowed': disabled }"
  >
    <div class="flex items-center gap-3">
      <!-- Скрытый нативный чекбокс для доступности -->
      <input
          type="checkbox"
          v-model="isChecked"
          :disabled="disabled"
          class="sr-only"
      />

      <!-- Кастомный квадрат -->
      <div
          class="w-5 h-5 flex-shrink-0 border-2 flex items-center justify-center transition-colors"
          :class="[
              isChecked
                  ? 'bg-primary border-primary'
                  : 'bg-surface border-neutral-200 group-hover:border-primary/50',
              disabled ? 'bg-neutral-100' : ''
          ]"
      >
        <!-- Галочка -->
        <svg
            v-if="isChecked"
            class="w-3.5 h-3.5 text-white"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="3"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>

      <!-- Текст -->
      <span
          v-if="label"
          class="search-filter--text-body text-neutral-900 group-hover:text-primary transition-colors"
      >
        {{ label }}
      </span>

      <!-- Слот, если нужен кастомный контент вместо простого текста -->
      <slot name="label" v-else />
    </div>

    <!-- Счетчик (справа) -->
    <span v-if="count !== null" class="search-filter--text-counter text-neutral-500">
      {{ count }}
    </span>
  </label>
</template>