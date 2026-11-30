<script setup>
import { computed } from 'vue';

const props = defineProps({
  filters: { type: Object, required: true },
  categories: { type: Array, default: () => [] } // Нужны, чтобы найти название категории по ID
});

const emit = defineEmits(['remove-filter', 'reset-all']);

// Формируем список активных фильтров для отображения
const activeFiltersList = computed(() => {
  const list = [];

  // 1. Категории
  if (Array.isArray(props.filters.categoryIds) && props.filters.categoryIds.length > 0) {
    props.filters.categoryIds.forEach(id => {
      const cat = props.categories.find(c => c.id === id);
      if (cat) {
        list.push({
          key: `cat-${id}`,
          type: 'categoryIds',
          value: id,
          label: cat.name
        });
      }
    });
  }

  // 2. Статусы
  if (Array.isArray(props.filters.status) && props.filters.status.length > 0) {
    const statusMap = { active: 'В наличии', out_of_stock: 'Нет в наличии', archived: 'Архив' };
    props.filters.status.forEach(code => {
      list.push({
        key: `status-${code}`,
        type: 'status',
        value: code,
        label: statusMap[code] || code
      });
    });
  }

  // 3. Цена
  if (props.filters.minPrice || props.filters.maxPrice) {
    let priceLabel = '';
    if (props.filters.minPrice && props.filters.maxPrice) {
      priceLabel = `от ${props.filters.minPrice} до ${props.filters.maxPrice} ₽`;
    } else if (props.filters.minPrice) {
      priceLabel = `от ${props.filters.minPrice} ₽`;
    } else {
      priceLabel = `до ${props.filters.maxPrice} ₽`;
    }
    list.push({
      key: 'price',
      type: 'price',
      value: null,
      label: priceLabel
    });
  }

  // 4. Поиск
  if (props.filters.searchNameOrSku) {
    list.push({
      key: 'search',
      type: 'searchNameOrSku',
      value: null,
      label: `Поиск: ${props.filters.searchNameOrSku}`
    });
  }

  return list;
});

// Функция удаления конкретного фильтра
function removeFilter(filter) {
  emit('remove-filter', filter);
}
</script>

<template>
  <div v-if="activeFiltersList.length > 0" class="flex flex-wrap items-center gap-2 active-filter">
    <!-- Список плашек -->
    <div
        v-for="filter in activeFiltersList"
        :key="filter.key"
        class="flex items-center gap-1 bg-white active-filter--item px-3 py-1 text-[13px] font-sans text-neutral-900"
    >
      <span>{{ filter.label }}</span>
      <button
          @click="removeFilter(filter)"
          class="text-neutral-500 hover:text-neutral-900 transition-colors ml-1"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
      </button>
    </div>

    <!-- Кнопка "Сбросить всё" -->
    <button
        @click="$emit('reset-all')"
        class="text-[13px] text-primary hover:underline ml-2"
    >
      Сбросить все
    </button>
  </div>
</template>