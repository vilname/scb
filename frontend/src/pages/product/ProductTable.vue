<script setup>
import {reactive} from 'vue';
import {
  getProductAvailabilityClasses,
  getProductAvailabilityText,
  getProductStatusText
} from "@/utils/productStatus.js";
import QuantityInput from "@/components/ui/QuantityInput.vue";
import { useAddToOrder } from '@/utils/useAddToOrder';

const props = defineProps({
  products: { type: Array, required: true },
  sort: { type: String, default: '' } // <-- 1. Принимаем текущую сортировку
});

const emit = defineEmits(['update:sort', 'order-created']);

const { submittingId, addToOrder } = useAddToOrder();

function formatPrice(price) {
  return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 }).format(price);
}

function toggleSort(field) {
  const currentSort = props.sort;

  const isSameField = currentSort.startsWith(field);
  const newDirection = isSameField && currentSort.endsWith(':asc') ? 'desc' : 'asc';

  emit('update:sort', `${field}:${newDirection}`);
}

function getSortIcon(field) {
  if (!props.sort.startsWith(field)) return '↕';
  return props.sort.endsWith(':asc') ? '↑' : '↓';
}

const productQuantities = reactive({});

async function handleAddToOrder(product) {
  const qty = productQuantities[product.id] ?? 1;
  const result = await addToOrder(product, qty);

  if (result.success) {
    productQuantities[product.id] = 1;
    emit('order-created', {
      itemsCount: qty,
      total: result.itemTotal
    });
  }
}
</script>

<template>
  <div class="default-border-2 px-4 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
      <thead class="text-gray-500">
      <tr>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap">Артикул</th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap ">
          <button
              @click="toggleSort('p.name')"
              class="flex items-center gap-1 hover:text-neutral-900 transition-colors cursor-pointer font-body"
              :class="{ 'text-neutral-900 font-bold': sort.startsWith('p.name') }"
          >
            Наименование {{ getSortIcon('p.name') }}
          </button>
        </th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap">Категория</th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap">Статус</th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap text-right">Остаток</th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap ">
          <button
              @click="toggleSort('p.price')"
              class="flex items-center gap-1 hover:text-neutral-900 transition-colors cursor-pointer font-body"
              :class="{ 'text-neutral-900 font-bold': sort.startsWith('p.price') }"
          >
            Цена {{ getSortIcon('p.price') }}
          </button>
        </th>
        <th class="p-3 default-border-bottom-2 font-body whitespace-nowrap text-center">Количество</th>
        <th class="p-3 default-border-bottom-2 font-semibold"></th>
      </tr>
      </thead>
      <tbody class="font-body">
      <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50 default-border-bottom-2 last:border-0 group">
        <td class="p-3 text-gray-500 whitespace-nowrap">{{ product.sku }}</td>
        <td class="p-3 font-bold text-gray-900">{{ product.name }}</td>
        <td class="p-3 text-gray-500 whitespace-nowrap">{{ product.category.name }}</td>
        <td class="p-3">
          <span
              class="border px-2 py-1 font-body z-10 whitespace-nowrap"
              :class="getProductAvailabilityClasses(product.status)"
          >
            {{ getProductAvailabilityText(product.status) }}
          </span>
        </td>
        <td class="p-3 text-right text-gray-700 whitespace-nowrap">
          {{ product.stock }} <span class="text-gray-400 font-body">{{ product.unit }}</span>
        </td>
        <td class="p-3 text-right font-bold text-gray-900 whitespace-nowrap">{{ formatPrice(product.price) }}</td>
        <td class="p-3 text-center">
          <QuantityInput
              v-if="product.status === 'active'"
              v-model="productQuantities[product.id]"
              :max="product.stock"
              :unit="product.unit"
              :step="product.unit === 'т' ? 0.1 : 1"
          />

        </td>
        <td class="p-3 text-center">
          <button
              v-if="product.status === 'active'"
              @click="handleAddToOrder(product)"
              :disabled="submittingId === product.id"
              class="bg-[#4B6B8B] text-white px-4 py-1.5 font-body transition-colors flex items-center hover:opacity-90 justify-center mx-auto whitespace-nowrap w-full disabled:opacity-50"
          >
            {{ submittingId === product.id ? '...' : 'В заказ' }}
          </button>

          <span
              v-else
              class="text-gray-500 font-body block text-center py-1.5"
          >
            {{ getProductStatusText(product.status) }}
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>