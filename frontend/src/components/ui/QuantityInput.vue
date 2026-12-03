<script setup>
import { computed } from 'vue';

const props = defineProps({
  modelValue: { type: Number, required: true },
  max: { type: Number, default: Infinity },
  unit: { type: String, default: '' },
  step: { type: Number, default: 1 }
});

const emit = defineEmits(['update:modelValue']);

const formatQty = (val) => {
  return Number(val.toFixed(1));
};

const quantity = computed({
  get() {
    return props.modelValue ?? 1;
  },
  set(newValue) {
    emit('update:modelValue', formatQty(newValue));
  }
});

const minValue = computed(() => props.step < 1 ? props.step : 1);

function decrease() {
  if (quantity.value > minValue.value) {
    quantity.value = formatQty(quantity.value - props.step);
  }
}

function increase() {
  if (quantity.value < props.max) {
    quantity.value = formatQty(quantity.value + props.step);
  }
}
</script>

<template>
  <div class="flex items-center justify-between default-border-2 h-10 w-28 shrink-0 ">
    <button
        @click="decrease"
        class="px-3 h-full hover:bg-gray-100 text-gray-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent"
        :disabled="quantity <= minValue"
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