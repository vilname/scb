<script setup>
// В будущем здесь можно принимать пропсы, например, количество товаров в корзине
import { computed } from 'vue';

// Пример данных (пока захардкожено, потом можно брать из Pinia/store)
const cartCount = 4;
const cartSum = 85800;
const companyName = "ООО «СтройКомплект»";
const managerName = "Дилер № 2087";

const formattedCartSum = computed(() => {
  return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 }).format(cartSum);
});
</script>

<template>
  <header class="w-full default-border-bottom-2">
    <div class="container mx-auto px-4 h-16 flex items-center justify-between gap-6">

      <!-- Левая часть: Логотип и Навигация -->
      <div class="flex items-center">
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
        <nav class="hidden md:flex items-center gap-6">
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Кабинет дилера</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Каталог</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Заказы</a>
          <a href="#" class="text-neutral-900 hover:text-primary transition-colors text-sm font-medium">Документы</a>
        </nav>
      </div>

      <!-- Правая часть: Инфо и Корзина -->
      <div class="flex items-center gap-6">
        <!-- Инфо о компании -->
        <div class="hidden lg:flex flex-col items-end justify-center text-right">
          <span class="font-small font-bold">{{ companyName }}</span>
          <span class="font-small">{{ managerName }}</span>
        </div>

        <!-- Кнопка Корзины -->
        <button class="flex items-center gap-3 bg-primary hover:bg-primary-hover text-white px-4 py-2 transition-colors cursor-pointer">
          <!-- Иконка тележки -->
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>

          <div class="flex items-center gap-2 font-condensed text-[15px] font-semibold">
            <span>Заказ · {{ cartCount }} поз · {{ formattedCartSum }}</span>
          </div>
        </button>
      </div>

    </div>
  </header>
</template>