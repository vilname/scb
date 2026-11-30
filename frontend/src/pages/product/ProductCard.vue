<script setup lang="ts">
import { computed, ref } from 'vue';
import {
  getProductAvailabilityText,
  getProductAvailabilityClasses,
} from "@/utils/productStatus.js";
import type { Product } from '@/types/api';

const props = defineProps<{
  product: Product;
}>();

const quantity = ref(1);

function decreaseQuantity() {
  if (quantity.value > 1) {
    quantity.value--;
  }
}

function increaseQuantity() {
  if (quantity.value < props.product.stock) {
    quantity.value++;
  }
}

const formattedPrice = computed(() => {
  return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 }).format(props.product.price);
});

const statusText = computed(() => getProductAvailabilityText(props.product.status));
const statusClasses = computed(() => getProductAvailabilityClasses(props.product.status));

const isOutOfStock = computed(() => props.product.status === 'out_of_stock');
const stockText = computed(() => {
  return isOutOfStock.value ? 'нет в наличии' : `остаток ${props.product.stock} ${props.product.unit}`;
});
</script>

<template>
  <article class="bg-white default-border-1 flex flex-col h-full hover:shadow-md transition-shadow">
    <!-- Изображение -->
    <div class="relative h-48 bg-gray-50 flex flex-col items-center justify-center border-b border-gray-200 overflow-hidden">
      <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')]"></div>
      <span
          class="absolute top-2 left-2 border px-2 py-1 rounded text-xs z-10"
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
        <div v-if="!isOutOfStock" class="flex items-center justify-between default-border-2 h-10 w-28 shrink-0 bg-white">
          <button
              @click="decreaseQuantity"
              class="px-3 h-full bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors"
              :disabled="quantity <= 1"
          >-</button>
          <span class="text-sm font-medium">{{ quantity }} <span class="text-gray-500">{{props.product.unit}}</span></span>
          <button
              @click="increaseQuantity"
              class="px-3 h-full bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors"
              :disabled="quantity >= props.product.stock"
          >+</button>
        </div>

        <button
            class="flex-grow text-white h-10 flex items-center justify-center btn-blue hover:opacity-90 transition-opacity font-medium"
            :class="{ 'w-full': isOutOfStock }"
            :disabled="isOutOfStock"
        >
          <span v-if="!isOutOfStock">В заказ</span>
          <span v-else>Нет в наличии</span>
        </button>
      </div>
    </div>
  </article>
</template>