<script setup>
import { ref, watch } from 'vue';
import BaseInput from "@/components/ui/BaseInput.vue";
import { PRODUCT_STATUS_LIST } from '@/types/productStatus';
import BaseCheckbox from "@/components/ui/BaseCheckbox.vue";

const props = defineProps({
  filters: { type: Object, required: true },
  categories: { type: Array, required: true }
});
const emit = defineEmits(['apply:filters', 'reset:filters']);

const localFilters = ref({ ...props.filters });

watch(() => props.filters, (newVal) => {
  localFilters.value = { ...newVal };
}, { deep: true });

function toggleCategory(id) {
  const currentIds = Array.isArray(localFilters.value.categoryIds)
      ? localFilters.value.categoryIds
      : [];

  let newIds;
  if (currentIds.includes(id)) {
    newIds = currentIds.filter(catId => catId !== id);
  } else {
    newIds = [...currentIds, id];
  }

  localFilters.value.categoryIds = newIds.length > 0 ? newIds : null;
}

function toggleStatus(code) {
  const currentStatuses = Array.isArray(localFilters.value.statuses)
      ? localFilters.value.statuses
      : [];

  const newStatuses = currentStatuses.includes(code)
      ? currentStatuses.filter(s => s !== code)
      : [...currentStatuses, code];

  localFilters.value.statuses = newStatuses.length > 0 ? newStatuses : null;
}

function applyFilters() {
  emit('apply:filters', localFilters.value);
}

function resetFilters() {
  localFilters.value = { ...localFilters.value, categoryIds: null, statuses: null, minPrice: null, maxPrice: null, searchNameOrSku: '' };
  emit('reset:filters');
}
</script>

<template>
  <aside class="p-4 product-filter">
    <h2 class="text-base font-bold mb-4 flex justify-between items-center product-filter--title">
      Фильтры
    </h2>

    <div class="mb-6 search-filter">
      <BaseInput
          id="searchNameOrSku"
          v-model="localFilters.searchNameOrSku"
          label="Поиск по наименованию или артикулу"
          type="text"
          placeholder="Например, А500С или 40×20"
      >
        <template #iconLeft>
          <svg class="h-5 w-5 text-neutral-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </template>
      </BaseInput>

<!--      <label for="searchNameOrSku" class="search-filter&#45;&#45;text-small">Поиск по наименованию или артикулу</label>-->
<!--      <div class="relative w-full">-->
<!--        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">-->
<!--          <svg class="h-5 w-5 text-neutral-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />-->
<!--          </svg>-->
<!--        </div>-->

<!--        <input-->
<!--            id="searchNameOrSku"-->
<!--            v-model="localFilters.searchNameOrSku"-->
<!--            type="text"-->
<!--            placeholder="Например, А500С или 40×20"-->
<!--            class="w-full border-2 border-neutral-200 search-filter&#45;&#45;input pl-10 pr-3 py-2"-->
<!--        />-->
<!--      </div>-->
    </div>

    <!-- Категории -->
    <div class="mb-6">
      <h3 class="search-filter--text-small text-sm mb-3">Категория</h3>
      <div class="space-y-1 max-h-60 overflow-y-auto pr-2">
        <BaseCheckbox
            v-for="cat in categories"
            :key="cat.id"
            :label="cat.name"
            :count="cat.count"
            :model-value="Array.isArray(localFilters.categoryIds) && localFilters.categoryIds.includes(cat.id)"
            @update:model-value="toggleCategory(cat.id)"
        />
      </div>
    </div>

    <div class="mb-6">
      <h3 class="search-filter--text-small text-sm mb-2 ">Цена, ₽ за единицу</h3>
      <div class="flex gap-2 items-center">
        <BaseInput
            v-model="localFilters.minPrice"
            @update:model-value="updateFilter('minPrice', $event ? Number($event) : null)"
            type="number"
            placeholder="от"
            class=""
        />
        <span class="text-gray-400">—</span>

        <BaseInput
            v-model="localFilters.maxPrice"
            @update:model-value="updateFilter('maxPrice', $event ? Number($event) : null)"
            type="number"
            placeholder="до"
            class=""
        />
      </div>
    </div>

    <div class="mb-6">
      <h3 class="search-filter--text-small text-sm mb-3">Статус</h3>
      <div class="space-y-1">

        <BaseCheckbox
            v-for="statusItem in PRODUCT_STATUS_LIST"
            :key="statusItem.code"
            :label="statusItem.label"
            :model-value="Array.isArray(localFilters.statuses) && localFilters.statuses.includes(statusItem.code)"
            @update:model-value="toggleStatus(statusItem.code)"
        />

      </div>
    </div>

    <div class="space-y-2">
      <button @click="applyFilters" class="w-full bg-[#4B6B8B] search-filter--text-body text-white py-2 cursor-pointer transition">Применить</button>
      <button @click="resetFilters('categoryIds', null)" class="w-full py-2 cursor-pointer product-filter--reset search-filter--text-body">Сбросить</button>
    </div>
  </aside>
</template>