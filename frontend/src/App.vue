<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import ProductCard from './pages/product/ProductCard.vue';
import ProductTable from './pages/product/ProductTable.vue';
import SidebarFilters from './pages/product/SidebarFilters.vue';
import ActiveFilters from './pages/product/ActiveFilters.vue';
import AppHeader from './components/layout/AppHeader.vue';
import BasePagination from './components/ui/BasePagination.vue';
import { api } from './api/client.ts';
import type { Product, Pagination, Category, ActiveFilter } from './types/api';
import BaseInput from "@/components/ui/BaseInput.vue";
import MobilePagination from "@/components/ui/MobilePagination.vue";

const products = ref<Product[]>([]);
const pagination = ref<Pagination>({ page: 1, limit: 10, total: 0 });
const categories = ref<Category[]>([]);
const isLoading = ref(true);
const error = ref(null);
const viewMode = ref('grid'); // 'grid' или 'list'
const isMobileFiltersOpen = ref(false);

const filters = ref<{
  page: number;
  limit: number;
  sort: string;
  searchNameOrSku: string;
  categoryIds: number[];
  status: string[];
  minPrice: number | null;
  maxPrice: number | null;
}>({
  page: 1,
  limit: 10,
  sort: 'p.name:asc',
  searchNameOrSku: '',
  categoryIds: [],
  status: [],
  minPrice: null,
  maxPrice: null,
});

const sortValue = computed({
  get() {

    return `${filters.value.sort}`;
  },
  set(newValue: string) {

    filters.value.sort = newValue;

    filters.value.page = 1;
    loadProducts();
  }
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

function changePage(newPage :number) {
  if (newPage < 1) return;
  filters.value.page = newPage;
  loadProducts();
}

function onRemoveFilter(filter) {
  if (filter.type === 'categoryIds') {
    // Удаляем конкретную категорию из массива
    filters.value.categoryIds = filters.value.categoryIds.filter(id => id !== filter.value);
    if (filters.value.categoryIds.length === 0) filters.value.categoryIds = null;
  }
  else if (filter.type === 'status') {
    // Удаляем конкретный статус из массива
    filters.value.status = filters.value.status.filter(s => s !== filter.value);
    if (filters.value.status.length === 0) filters.value.status = null;
  }
  else if (filter.type === 'price') {
    filters.value.minPrice = null;
    filters.value.maxPrice = null;
  }
  else if (filter.type === 'searchNameOrSku') {
    filters.value.searchNameOrSku = '';
  }

  // Не забываем сбросить страницу на 1 и обновить данные
  filters.value.page = 1;
  loadProducts();
}

function onApplyFilters(newFilters :string) {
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

function changeLimit(newLimit: number) {
  filters.value.limit = newLimit;
  filters.value.page = 1;
  loadProducts();
}

function onSortChange(newSort: string) {
  filters.value.sort = newSort;
  filters.value.page = 1;
  loadProducts();
}

const lastOrderSummary = ref<{ itemsCount: number; total: number } | null>(null);

function handleOrderCreated(payload: { itemsCount: number; total: number }) {
  if (!lastOrderSummary.value) {
    lastOrderSummary.value = { itemsCount: 0, total: 0 };
  }

  console.log('itemsCount', lastOrderSummary)

  lastOrderSummary.value.itemsCount += payload.itemsCount;
  lastOrderSummary.value.total += payload.total;
}

function onSearchInput() {
  filters.value.page = 1;
  loadProducts();
}

// пагинация на мобилке
async function loadMore() {
  isLoading.value = true;
  try {
    // Запрашиваем следующую страницу
    const nextPage = pagination.value.page + 1;
    const response = await api.getProducts({ ...filters.value, page: nextPage });

    // Добавляем новые товары к существующим, а не заменяем их
    products.value = [...products.value, ...response.data];
    pagination.value = response.pagination;
  } catch (err) {
    error.value = err.message;
  } finally {
    isLoading.value = false;
  }
}
</script>

<template>
  <div class="min-h-screen font-sans body-container">

    <main class="container mx-auto px-8 py-6 product">
      <AppHeader :order-summary="lastOrderSummary" />

      <div class="mb-6 mt-8 flex  items-end">
        <h1 class="text-h1-mobile md:text-h1-tablet lg:text-h1 font-condensed font-bold text-neutral-900">
          Каталог металлопроката
        </h1>
        <span class="text-neutral-500 font-body ml-4 mb-1.5 md:mb-2 lg:mb-3 leading-normal">
          {{ pagination.total }} <span class="hidden lg:inline-flex">товара</span>
        </span>
      </div>

      <!-- Основной контейнер: Сайдбар слева, Контент справа -->
      <div class="flex flex-col lg:flex-row gap-4 items-start">

        <SidebarFilters
            v-model:filters="filters"
            :categories="categories"
            @apply:filters="onApplyFilters"
            @reset:filters="onResetFilters"
            class="hidden lg:block w-full lg:w-1/4 flex-shrink-0"
        />

        <div class="flex-grow w-full min-w-0 flex flex-col gap-4">
          <div class="block lg:hidden mb-2">
            <BaseInput
                v-model="filters.searchNameOrSku"
                @keyup.enter="onSearchInput"
                type="text"
                placeholder="Наименование или артикул"
            >
              <template #iconLeft>
                <svg class="h-5 w-5 text-neutral-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </template>
            </BaseInput>
          </div>

          <!-- ВЕРХНЯЯ ПАНЕЛЬ: Активные фильтры + Сортировка + Вид -->
          <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">

            <!-- 1. Активные фильтры (тот самый блок) -->
            <ActiveFilters
                :filters="filters"
                :categories="categories"
                @remove-filter="onRemoveFilter"
                @reset-all="onResetFilters"
                class="flex-grow"
            />

            <div class="flex flex-wrap items-center gap-4 lg:ml-auto navigation-panel max-lg:w-full max-lg:justify-between">

              <div class="flex items-center gap-2">
                <button
                    @click="isMobileFiltersOpen = true"
                    class="lg:hidden flex items-center gap-2 px-4 py-2 border-2 border-neutral-200  text-sm font-medium whitespace-nowrap hover:bg-gray-50 transition-colors"
                >
                  <svg width="15" height="15" viewBox="0 0 5 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.57032 0.670361H2.86407M1.88907 0.670361H0.182816M4.57032 2.62036H2.37657M1.40157 2.62036H0.182816M4.57032 4.57036H3.35157M2.37657 4.57036H0.182816M2.86407 0.182861V1.15786M1.40157 2.13286V3.10786M3.35157 4.08286V5.05786" stroke-width="0.365625" stroke-linecap="round" stroke="#1D1F20"/>
                  </svg>

                  Фильтры
                  <!-- Счётчик активных фильтров -->
                  <span v-if="(Array.isArray(filters.categoryIds) ? filters.categoryIds.length : 0) + (Array.isArray(filters.status) ? filters.status.length : 0) + (filters.minPrice || filters.maxPrice ? 1 : 0) > 0" class="selected-lines text-xs px-1.5 py-0.5 rounded-sm ml-1">
                  {{ (Array.isArray(filters.categoryIds) ? filters.categoryIds.length : 0) + (Array.isArray(filters.status) ? filters.status.length : 0) + (filters.minPrice || filters.maxPrice ? 1 : 0) }}
                </span>
                </button>

                <div class="lg:hidden flex items-center gap-2">

                  <!-- Выбор поля (sort) -->
                  <select
                      v-model="sortValue"
                      class="text-sm bg-transparent font-medium text-neutral-900 focus:outline-none cursor-pointer px-4 py-2 default-border-2"
                  >
                    <option value="p.price:asc">Сначала дешевле</option>
                    <option value="p.price:desc">Сначала дороже</option>
                    <option value="p.name:asc">По названию (А-Я)</option>
                    <option value="p.name:desc">По названию (Я-А)</option>
                    <option value="p.stock:asc">По наименьшему остатку</option>
                    <option value="p.stock:desc">По наибольшему остатку</option>
                    <option value="category.name:asc">По названию каталога (А-Я)</option>
                    <option value="category.name:desc">По названию каталога (Я-А)</option>
                  </select>
                </div>
              </div>

              <div class="hidden lg:flex items-center gap-2">
                <span class="hidden lg:block text-sm text-gray-500">Сортировка:</span>


                <select
                    v-model="sortValue"
                    class="text-sm bg-transparent font-medium text-neutral-900 focus:outline-none cursor-pointer px-4 py-2 default-border-2"
                >
                  <option value="p.price:asc">Сначала дешевле</option>
                  <option value="p.price:desc">Сначала дороже</option>
                  <option value="p.name:asc">По названию (А-Я)</option>
                  <option value="p.name:desc">По названию (Я-А)</option>
                  <option value="p.stock:asc">По наименьшему остатку</option>
                  <option value="p.stock:desc">По наибольшему остатку</option>
                  <option value="category.name:asc">По названию каталога (А-Я)</option>
                  <option value="category.name:desc">По названию каталога (Я-А)</option>
                </select>
              </div>

              <div class="flex border border-gray-300 overflow-hidden hidden sm:flex">

                <button
                    @click="viewMode = 'grid'"
                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium transition-colors cursor-pointer"
                    :class="viewMode === 'grid'
        ? 'btn-blue text-white'
        : 'text-gray-700 hover:bg-gray-50'"
                >
                  <!-- Иконка сетки -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                  </svg>
                  <span class="hidden lg:block">Карточки</span>
                </button>

                <div class="w-px bg-gray-300"></div>

                <button
                    @click="viewMode = 'list'"
                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium transition-colors cursor-pointer"
                    :class="viewMode === 'list'
        ? 'bg-[#4A7AB5] text-white'
        : 'text-gray-700 hover:bg-gray-50'"
                >
                  <!-- Иконка списка -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                  </svg>
                  <span class="hidden lg:block">Таблица</span>
                </button>
              </div>
            </div>

          </div>

          <div v-if="isLoading" class="text-center py-20 text-gray-500">Загрузка...</div>
          <div v-else-if="error" class="text-center py-20 text-red-500 bg-white border">{{ error }}</div>
          <div v-else-if="products.length === 0" class="text-center py-20 text-gray-500 bg-white border">Товары не найдены</div>

          <template v-else>
            <div v-if="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
              <ProductCard
                  v-for="product in products"
                  :key="product.id"
                  :product="product"
                  @order-created="handleOrderCreated"
              />
            </div>

            <ProductTable
                v-else
                :products="products"
                :sort="filters.sort"
                @update:sort="onSortChange"
                @order-created="handleOrderCreated"
            />

            <!-- ПАГИНАЦИЯ (Десктоп) -->
            <div class="hidden md:block">
              <BasePagination
                  :current-page="filters.page"
                  :total-pages="Math.ceil(pagination.total / pagination.limit)"
                  :limit="filters.limit"
                  :total-items="pagination.total"
                  @update:current-page="changePage"
                  @update:limit="changeLimit"
                  @order-created="handleOrderCreated"
              />
            </div>

            <!-- ПАГИНАЦИЯ (Мобилки и Планшеты) -->
            <div class="block md:hidden">
              <MobilePagination
                  :shown-items="products.length"
                  :total-items="pagination.total"
                  :limit="pagination.limit"
                  @show-more="loadMore"
              />
            </div>
          </template>
        </div>
      </div>

      <!-- МОБИЛЬНАЯ ШТОРКА С ФИЛЬТРАМИ -->
      <div v-if="isMobileFiltersOpen" class="fixed inset-0 z-50 flex lg:hidden">
        <!-- Затемнение фона -->
        <div class="fixed inset-0 bg-black/50 transition-opacity" @click="isMobileFiltersOpen = false"></div>

        <div class="relative w-[320px] max-w-[85%] bg-white h-full overflow-y-auto shadow-xl flex flex-col">
          <!-- Шапка шторки с крестиком -->

          <div class="p-4 flex-grow">
            <div class="flex justify-end items-center pl-4 pb-4 border-b border-gray-200">
              <button @click="isMobileFiltersOpen = false" class="p-1 text-gray-500 hover:text-black transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            <SidebarFilters
                v-model:filters="filters"
                :categories="categories"
                @apply:filters="(f) => { onApplyFilters(f); isMobileFiltersOpen = false; }"
                @reset:filters="() => { onResetFilters(); isMobileFiltersOpen = false; }"
                class="border-none p-0 shadow-none"
            />
          </div>
        </div>
      </div>
    </main>
  </div>
</template>