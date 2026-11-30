<script setup>
import { computed } from 'vue';

const props = defineProps({
  currentPage: { type: Number, required: true },
  totalPages: { type: Number, required: true },
  limit: { type: Number, required: true },
  totalItems: { type: Number, required: true }
});

const emit = defineEmits(['update:currentPage', 'update:limit']);

const limitOptions = [10, 25, 50, 100];

const pages = computed(() => {
  const total = props.totalPages;
  const current = props.currentPage;

  if (total <= 5) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  let start = Math.max(2, current - 1);
  let end = Math.min(total - 1, current + 1);

  if (current <= 3) {
    start = 2;
    end = 4;
  }
  if (current >= total - 2) {
    start = total - 3;
    end = total - 1;
  }

  const range = [];
  for (let i = start; i <= end; i++) {
    range.push(i);
  }

  const result = [1];
  if (start > 2) result.push('...');
  result.push(...range);
  if (end < total - 1) result.push('...');
  result.push(total);

  return result;
});

function goToPage(page) {
  if (page === '...' || page === props.currentPage) return;
  emit('update:currentPage', page);
}

function changeLimit(event) {
  const newLimit = Number(event.target.value);
  emit('update:limit', newLimit);
}
</script>

<template>
  <!-- Внешний контейнер с рамкой, как на скриншоте -->
  <div class="flex flex-col sm:flex-row justify-between items-center p-2 mt-4 w-full">

    <!-- ЛЕВАЯ ЧАСТЬ: Показывать по... -->
    <div class="flex items-center gap-2 text-sm text-neutral-500 mb-2 sm:mb-0">
      <span>Показывать по</span>
      <select
          :value="limit"
          @change="changeLimit"
          class="px-2 py-1 default-border-2 font-small text-neutral-900 focus:outline-none cursor-pointer text-sm h-8"
      >
        <option v-for="opt in limitOptions" :key="opt" :value="opt">
          {{ opt }}
        </option>
      </select>
    </div>

    <!-- ПРАВАЯ ЧАСТЬ: Кнопки страниц -->
    <div v-if="totalPages > 1" class="flex items-center gap-1">

      <!-- Кнопка "Назад" -->
      <button
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="w-8 h-8 flex items-center justify-center default-border-2 border-gray-300 font-small hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
      </button>

      <template v-for="(page, index) in pages" :key="index">

        <span v-if="page === '...'" class="w-8 h-8 flex items-center justify-center text-gray-500 text-sm">
          ...
        </span>

        <!-- Кнопка страницы -->
        <button
            v-else
            @click="goToPage(page)"
            class="w-8 h-8 flex items-center justify-center default-border-2 text-sm font-medium transition-colors cursor-pointer"
            :class="page === currentPage
              ? 'bg-[#4B6B8B] text-white border-[#4B6B8B]'
              : ' border-gray-300 text-neutral-900 hover:bg-gray-50'"
        >
          {{ page }}
        </button>
      </template>

      <!-- Кнопка "Вперед" -->
      <button
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="w-8 h-8 flex items-center justify-center default-border-2 border-gray-300  hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
        </svg>
      </button>
    </div>
  </div>
</template>