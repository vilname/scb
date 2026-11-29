<script setup lang="ts">
import { computed } from 'vue';
import {
  getProductAvailabilityText,
  getProductAvailabilityClasses,
} from "@/utils/productStatus.js";
import type { Product } from '@/types/api';

const props = defineProps<{
  product: Product;
}>();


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
  <article class="bg-white border border-gray-200 rounded flex flex-col h-full hover:shadow-md transition-shadow">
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
    <div class="p-4 flex flex-col flex-grow">
      <div class="text-xs text-gray-500 mb-1">{{ product.sku }}</div>
      <h3 class="text-sm font-medium text-gray-900 leading-tight mb-2">{{ product.name }}</h3>

      <div class="text-xs text-gray-500 mb-4" :class="{ 'text-red-500': isOutOfStock }">
        {{ stockText }}
      </div>

      <!-- Цена и Корзина -->
      <div class="mt-auto pt-4 flex items-end justify-between gap-2">
        <div>
          <div class="text-lg font-bold text-gray-900">{{ formattedPrice }}</div>
          <div class="text-[10px] text-gray-400">в т.ч. НДС 20%</div>
        </div>

        <div class="flex items-center gap-1">
          <div v-if="!isOutOfStock" class="flex items-center border border-gray-300 rounded overflow-hidden h-8">
            <button class="px-2 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r border-gray-300">-</button>
            <span class="px-2 text-sm">1</span>
            <button class="px-2 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l border-gray-300">+</button>
          </div>
          <button
              class="bg-[#4B6B8B] text-white px-3 h-8 rounded text-sm hover:bg-blue-800 transition-colors disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed flex items-center"
              :disabled="isOutOfStock"
          >
             <span v-if="!isOutOfStock" class="flex items-center gap-1">
               <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
               В корзину
             </span>
            <span v-else>Нет в наличии</span>
          </button>
        </div>
      </div>
    </div>
  </article>
</template>