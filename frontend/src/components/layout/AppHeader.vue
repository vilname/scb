<script setup>
import { ref, computed } from 'vue';

const isMenuOpen = ref(false);

const props = defineProps({
  orderSummary: { type: Object, default: null }
});

const formattedSum = computed(() => {
  if (!props.orderSummary) return '';

  return new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
    minimumFractionDigits: 0,
    maximumFractionDigits: 1
  }).format(props.orderSummary.total);
});
</script>

<template>
  <header class="w-full default-border-bottom-2">
    <div class="container mx-auto h-16 flex items-center justify-between gap-6">

      <div class="hidden max-lg:flex">
        <button
            @click="isMenuOpen = true"
            class="lg:hidden p-2 -ml-2 mr-2 text-gray-700 hover:text-black focus:outline-none"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <!-- Логотип -->
        <a href="/" class="flex items-center gap-3 pr-4 mr-4">
          <div class="w-10 h-10 default-border-2 flex items-center justify-center font-bold text-lg leading-none">
            МП
          </div>
          <!-- Название компании -->
          <div class="flex flex-col justify-center">
            <span class="font-condensed font-bold text-lg leading-tight uppercase">Металл Профиль</span>
          </div>
        </a>
      </div>

      <!-- Левая часть: Логотип и Навигация -->
      <div class="hidden lg:flex items-center">
        <!-- Логотип -->
        <a href="/" class="flex items-center gap-3 pr-4 mr-4 default-border-right-2">
          <div class="w-10 h-10 default-border-2 flex items-center justify-center font-bold text-lg leading-none">
            МП
          </div>
          <!-- Название компании -->
          <div class="flex flex-col justify-center">
            <span class="font-condensed font-bold text-lg leading-tight uppercase">Металл Профиль</span>
          </div>
        </a>

        <!-- Меню -->
        <nav class="flex items-center gap-6">
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Кабинет дилера</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Каталог</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Заказы</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Документы</a>
        </nav>
      </div>

      <!-- Правая часть: Инфо и Корзина -->
      <div class="flex items-center gap-6">

        <!-- Кнопка Корзины -->
        <button class="flex items-center gap-3 bg-primary hover:bg-primary-hover text-white px-4 py-2 transition-colors cursor-pointer">
          <!-- Иконка тележки -->
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>

          <span v-if="orderSummary">
            <span class="hidden sm:inline">
              <span class="hidden lg:inline-block mr-1">Заказ</span>
              <span class="hidden lg:inline-block">·</span>
            </span>
            {{ orderSummary.itemsCount }}
            <span class="hidden sm:inline">
              <span class="hidden lg:inline-block">поз.</span>
              ·
              {{ formattedSum }}
            </span>
          </span>
          <span v-else class="hidden lg:inline-block">
            Заказ
          </span>
        </button>
      </div>

    </div>
  </header>

  <!-- МОБИЛЬНОЕ МЕНЮ (Выезжает слева) -->
  <div v-if="isMenuOpen" class="fixed inset-0 z-50 flex lg:hidden">
    <!-- Затемнение фона -->
    <div class="fixed inset-0 bg-black/50 transition-opacity" @click="isMenuOpen = false"></div>

    <div class="relative w-[280px] max-w-[85%] bg-white h-full shadow-xl flex flex-col">
      <div class="flex justify-between items-center p-4 border-b border-gray-200">
        <span class="font-bold text-lg">Меню</span>
        <button @click="isMenuOpen = false" class="p-1 text-gray-500 hover:text-black">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <nav class="p-4 flex flex-col gap-4 font-medium text-gray-900">
        <a href="#" class="hover:text-primary">Кабинет дилера</a>
        <a href="#" class="hover:text-primary">Каталог</a>
        <a href="#" class="hover:text-primary">Заказы</a>
        <a href="#" class="hover:text-primary">Документы</a>
      </nav>
    </div>
  </div>
</template>