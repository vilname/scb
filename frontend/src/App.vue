<script setup lang="ts">
import { ref, onMounted } from 'vue';
import ProductCard from './pages/product/ProductCard.vue';
import ProductTable from './pages/product/ProductTable.vue';
import SidebarFilters from './pages/product/SidebarFilters.vue';
import { api } from './api/client';
import type { Product, Pagination, Category } from './types/api';

const products = ref<Product[]>([]);
const pagination = ref<Pagination>({ page: 1, limit: 10, total: 0 });
const categories = ref<Category[]>([]);
const isLoading = ref(true);
const error = ref(null);
const viewMode = ref('grid'); // 'grid' или 'list'

const filters = ref({
  page: 1,
  limit: 12,
  sort: 'p.name',
  order: 'asc',
  searchNameOrSku: '',
  categoryIds: null,
  status: null,
  minPrice: null,
  maxPrice: null,
});

async function loadProducts() {
  isLoading.value = true;
  error.value = null;
  try {
    const response = await api.getProducts(filters.value);
    products.value = response.data;
    pagination.value = response.pagination;
  } catch (err) {
    error.value = err.message;
  } finally {
    isLoading.value = false;
  }
}

async function loadCategories() {
  try {
    categories.value = await api.getCategories();
  } catch (err) {
    console.error('Не удалось загрузить категории:', err);
  }
}

onMounted(() => {
  loadCategories();
  loadProducts()
});

function changePage(newPage) {
  if (newPage < 1) return;
  filters.value.page = newPage;
  loadProducts();
}

function onApplyFilters(newFilters) {
  console.log('Применяем фильтры:', newFilters); // Проверьте в консоли!
  filters.value = { ...filters.value, ...newFilters };
  loadProducts();
}

function onResetFilters() {
  filters.value = {
    ...filters.value,
    categoryIds: null, status: null, minPrice: null, maxPrice: null,
    searchNameOrSku: '',
  };
  loadProducts();
}
</script>

<template>
  <div class="min-h-screen font-sans bg-[#F5F5F5]">
    <main class="container mx-auto px-4 py-6">
      <!-- Заголовок -->
      <div class="mb-6 flex justify-between items-end">
        <div>
          <div class="text-xs text-gray-500 mb-1">Главная / Каталог</div>
          <h1 class="text-3xl font-bold text-gray-900">Каталог металлопроката</h1>
        </div>
        <div class="text-sm text-gray-500 text-h1">{{ totalProducts }} товаров</div>
      </div>

      <div class="flex flex-col md:flex-row justify-end items-center gap-4 mb-6">
        <div class="flex items-center gap-2">
          <span class="text-sm text-gray-500">Сортировка:</span>
          <select v-model="filters.sort" class="border border-gray-300 rounded px-3 py-1.5 text-sm bg-white focus:outline-none">
            <option value="p.name">По названию</option>
            <option value="p.price">По цене</option>
            <option value="p.stock">По остатку</option>
          </select>
          <button
              @click="filters.order = filters.order === 'asc' ? 'desc' : 'asc'"
              class="border border-gray-300 rounded p-1.5 bg-white hover:bg-gray-50"
          >
            <svg v-if="filters.order === 'asc'" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" /></svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4" /></svg>
          </button>
        </div>

        <div class="flex border border-gray-300 rounded overflow-hidden bg-white">
          <button @click="viewMode = 'grid'" :class="['p-2 flex items-center gap-2 text-sm', viewMode === 'grid' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50']">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
            Сетка
          </button>
          <button @click="viewMode = 'list'" :class="['p-2 flex items-center gap-2 text-sm border-l border-gray-300', viewMode === 'list' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50']">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
            Таблица
          </button>
        </div>
      </div>

      <div class="flex flex-col lg:flex-row gap-6 items-start">
        <!-- Фильтры -->
        <SidebarFilters
            v-model:filters="filters"
            :categories="categories"
            @apply:filters="onApplyFilters"
            @reset:filters="onResetFilters"
            class="w-full filter-product flex-shrink-0"
        />

        <!-- Контент -->
        <div class="flex-grow w-full min-w-0">
          <div v-if="isLoading" class="text-center py-20 text-gray-500">Загрузка...</div>
          <div v-else-if="error" class="text-center py-20 text-red-500 bg-white rounded border">{{ error }}</div>
          <div v-else-if="products.length === 0" class="text-center py-20 text-gray-500 bg-white rounded border">Товары не найдены</div>

          <template v-else>
            <div v-if="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4">
              <ProductCard v-for="product in products" :key="product.id" :product="product" />
            </div>

            <ProductTable v-else :products="products" />

            <!-- Пагинация -->
            <div class="flex justify-between items-center mt-8 bg-white p-3 border border-gray-200 rounded">
              <div class="text-sm text-gray-500">
                Показано {{ products.length }} из {{ totalProducts }}
              </div>
              <div class="flex gap-1">
                <button @click="changePage(filters.page - 1)" :disabled="filters.page <= 1" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50">&lt;</button>

                <!-- Здесь можно рендерить номера страниц, но для простоты покажем текущую -->
                <span class="px-3 py-1 border border-primary bg-primary text-white rounded">{{ filters.page }}</span>

                <button @click="changePage(filters.page + 1)" :disabled="products.length < filters.limit" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50">&gt;</button>
              </div>
            </div>
          </template>
        </div>
      </div>
    </main>
  </div>
</template>