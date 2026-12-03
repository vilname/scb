<script setup lang="ts">
import { computed, ref } from 'vue';
import QuantityInput from '@/components/ui/QuantityInput.vue';
import {
  getProductAvailabilityText,
  getProductAvailabilityClasses,
} from "@/utils/productStatus.js";
import { useAddToOrder } from '@/utils/useAddToOrder';
import type { Product } from '@/types/api';

const props = defineProps<{
  product: Product;
}>();
const emit = defineEmits<{ (e: 'order-created', payload: { itemsCount: number; total: number }): void }>();

const quantity = ref(1);
const { isSubmitting, addToOrder } = useAddToOrder();

const formattedPrice = computed(() => {
  return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 }).format(props.product.price);
});

const statusText = computed(() => getProductAvailabilityText(props.product.status));
const statusClasses = computed(() => getProductAvailabilityClasses(props.product.status));

const isOutOfStock = computed(() => props.product.status === 'out_of_stock');
const stockText = computed(() => {
  return isOutOfStock.value ? 'нет в наличии' : `остаток ${props.product.stock} ${props.product.unit}`;
});

async function handleAddToOrder() {
  if (isOutOfStock.value) return;

  const qty = quantity.value;
  const result = await addToOrder(props.product, qty);

  console.log('qty', qty)
  console.log('result', result)

  if (result.success) {
    emit('order-created', {
      itemsCount: qty,
      total: result.itemTotal
    });

    console.log('Событие order-created отправлено!');
  }
}
</script>

<template>
  <article class="default-border-1 flex flex-col h-full hover:shadow-md transition-shadow">
    <!-- Изображение -->
    <div class="relative h-48 bg-gray-50 flex flex-col items-center justify-center border-b border-gray-200 overflow-hidden">
      <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')]"></div>
      <span
          class="absolute top-2 left-2 border px-2 py-1 text-xs z-10"
          :class="statusClasses"
      >
        {{ statusText }}
      </span>
      <div class="text-gray-400 text-sm z-10">нет фото товара</div>
    </div>

    <!-- Контент -->
    <div class="p-4 flex flex-col flex-grow default-border-2">
      <div class="text-gray-500 mb-1 font-body ">{{ product.sku }}</div>
      <h3 class="text-gray-900 leading-tight mb-2 font-title">{{ product.name }}</h3>

      <div class="text-xs text-gray-500 mb-4 font-small" :class="{ 'text-red-500': isOutOfStock }">
        {{ stockText }}
      </div>

      <div class="mt-auto pt-4 flex items-end justify-between gap-2">
        <div class="font-price font-bold text-gray-900">{{ formattedPrice }}</div>
        <div class="flex items-center gap-1 font-small text-gray-500">Остаток {{props.product.stock}} {{props.product.unit}}</div>
      </div>

      <div class="mt-auto pt-4 flex items-end justify-between gap-2">
        <QuantityInput
            v-if="product.status === 'active'"
            v-model="quantity"
            :max="Number(props.product.stock)"
            :unit="props.product.unit"
            :step="product.unit === 'т' ? 0.1 : 1"
        />

        <button
            class="flex-grow text-white h-10 flex items-center justify-center btn-blue hover:opacity-90 transition-opacity font-medium disabled:opacity-50"
            :class="{ 'w-full': product.status !== 'active' }"
            :disabled="product.status !== 'active' || isSubmitting"
            @click="handleAddToOrder"
        >
          <span v-if="product.status === 'active'">В заказ</span>
          <span v-else-if="isSubmitting">Отправка...</span>
          <span v-else>Нет в наличии </span>
        </button>
      </div>
    </div>
  </article>
</template>