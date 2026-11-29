<script setup>
import { computed, useAttrs } from 'vue';

defineOptions({
  inheritAttrs: false // Отключаем автоматическое наследование атрибутов, чтобы контролировать их
});

const props = defineProps({
  modelValue: {
    type: [String, Number],
    default: ''
  },
  label: {
    type: String,
    default: ''
  },
  type: {
    type: String,
    default: 'text'
  },
  placeholder: {
    type: String,
    default: ''
  }
});

const emit = defineEmits(['update:modelValue']);
const attrs = useAttrs();

const value = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val)
});
</script>

<template>
  <div class="flex flex-col gap-1.5">
    <!-- Лейбл (если передан) -->
    <label v-if="label" class="search-filter--text-small text-[13px] text-neutral-500 font-sans">
      {{ label }}
    </label>

    <!-- Контейнер для инпута (позволяет добавлять иконки внутрь) -->
    <div class="relative w-full">
      <!-- Слот для иконки слева (например, поиск) -->
      <div v-if="$slots.iconLeft" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <slot name="iconLeft" />
      </div>

      <input
          v-model="value"
          :type="type"
          :placeholder="placeholder"
          v-bind="attrs"
          class="w-full border-2 border-neutral-200 search-filter--input pr-3 py-2"
          :class="[
          $slots.iconLeft ? 'pl-10' : 'px-3', // Отступ слева, если есть иконка
          attrs.class // Позволяем добавлять классы снаружи
        ]"
      />
    </div>
  </div>
</template>