<script setup>
defineProps({
  shownItems: { type: Number, required: true },
  totalItems: { type: Number, required: true },
  limit: { type: Number, required: true }
});

const emit = defineEmits(['show-more']);
</script>

<template>
  <div class="flex flex-col gap-3 mt-6 pb-8">
    <!-- Кнопка "Показать еще" -->
    <button
        @click="emit('show-more')"
        class="w-full py-3 border-2 border-neutral-200 font-bold text-neutral-900 hover:bg-gray-50 transition-colors text-[15px]"
    >
      Показать ещё {{ limit }}
    </button>

    <!-- Текст о прогрессе -->
    <div class="text-center text-[13px] text-gray-500 font-sans">
      Показано {{ shownItems }} из {{ totalItems }}
    </div>
  </div>
</template>