<script setup>
import { computed } from 'vue';

const props = defineProps({
  modelValue: { type: Number, required: true },
  max: { type: Number, default: Infinity },
  unit: { type: String, default: '' }
});

const emit = defineEmits(['update:modelValue']);

const quantity = computed({
  get() {
    return props.modelValue ?? 1;
  },
  set(newValue) {
    emit('update:modelValue', newValue);
  }
});

function decrease() {
  if (quantity.value > 1) {
    quantity.value--;
  }
}

function increase() {
  if (quantity.value < props.max) {
    quantity.value++;
  }
}
</script>

<template>
  <div class="flex items-center justify-between default-border-2 h-10 w-28 shrink-0 ">
    <button
        @click="decrease"
        class="px-3 h-full hover:bg-gray-100 text-gray-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent"
        :disabled="quantity <= 1"
        type="button"
    >-</button>

    <span class="text-sm font-medium text-neutral-900">
      {{ quantity }} <span class="text-gray-500 text-xs">{{ unit }}</span>
    </span>

    <button
        @click="increase"
        class="px-3 h-full hover:bg-gray-100 text-gray-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent"
        :disabled="quantity >= max"
        type="button"
    >+</button>
  </div>
</template>