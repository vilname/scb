<script setup>
defineProps({
  products: { type: Array, required: true }
});

function formatPrice(price) {
  return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 }).format(price);
}
</script>

<template>
  <div class="bg-white border border-gray-200 rounded overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
      <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
      <tr>
        <th class="p-3 border-b font-semibold whitespace-nowrap">Артикул ↕</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap">Наименование ↕</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap">Категория</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap">Статус</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap text-right">Остаток</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap text-right">Цена ↕</th>
        <th class="p-3 border-b font-semibold whitespace-nowrap text-center">Количество</th>
        <th class="p-3 border-b font-semibold"></th>
      </tr>
      </thead>
      <tbody class="text-sm">
      <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50 border-b last:border-0 group">
        <td class="p-3 text-gray-500 whitespace-nowrap">{{ product.sku }}</td>
        <td class="p-3 font-medium text-gray-900">{{ product.name }}</td>
        <td class="p-3 text-gray-500 whitespace-nowrap">{{ product.category.name }}</td>
        <td class="p-3">
            <span :class="[
              'px-2 py-1 rounded text-[11px] whitespace-nowrap border',
              product.status === 'active' ? 'bg-blue-50 text-blue-700 border-blue-200' :
              product.status === 'out_of_stock' ? 'bg-white text-gray-500 border-gray-300' :
              'bg-gray-100 text-gray-600 border-gray-200'
            ]">
              {{ product.status === 'active' ? 'В наличии' : product.status === 'out_of_stock' ? 'Нет в наличии' : 'Архив' }}
            </span>
        </td>
        <td class="p-3 text-right text-gray-700 whitespace-nowrap">
          {{ product.stock }} <span class="text-gray-400 text-xs">{{ product.unit }}</span>
        </td>
        <td class="p-3 text-right font-bold text-gray-900 whitespace-nowrap">{{ formatPrice(product.price) }}</td>
        <td class="p-3 text-center">
          <div v-if="product.status !== 'out_of_stock'" class="inline-flex items-center border border-gray-300 rounded h-8">
            <button class="px-2 text-gray-500 hover:bg-gray-100 h-full border-r border-gray-300">-</button>
            <span class="px-3 text-sm w-8 text-center">1</span>
            <button class="px-2 text-gray-500 hover:bg-gray-100 h-full border-l border-gray-300">+</button>
          </div>
          <span v-else class="text-xs text-gray-400">Нет в наличии</span>
        </td>
        <td class="p-3 text-center">
          <button
              class="bg-[#4B6B8B] text-white px-3 py-1.5 rounded text-xs hover:bg-blue-800 transition-colors disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed flex items-center gap-1 mx-auto whitespace-nowrap"
              :disabled="product.status === 'out_of_stock'"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            В корзину
          </button>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>