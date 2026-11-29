/**
 * Возвращает человекочитаемый текст статуса товара
 * @param {string} status - статус из бэкенда (enum: 'active', 'out_of_stock', 'archived')
 * @returns {string}
 */
export function getProductStatusText(status) {
    switch (status) {
        case 'active':
            return 'В наличии';
        case 'out_of_stock':
            return 'Нет в наличии';
        case 'archived':
            return 'Архив';
        default:
            return 'Неизвестно';
    }
}



/**
 * Возвращает человекочитаемый текст наличия товара
 * @returns {string}
 * @param status
 */
export function getProductAvailabilityText(status) {
    switch (status) {
        case 'active':
            return 'В наличии';
        default:
            return 'Нет в наличии';
    }
}

/**
 * Возвращает CSS-классы (Tailwind) для бейджа наличия.
 * Это тоже удобно вынести сюда, чтобы стили были единообразными.
 * @param {string} status
 * @returns {string}
 */
export function getProductAvailabilityClasses(status) {
    switch (status) {
        case 'active':
            return 'bg-blue-50 text-blue-700 border-blue-200';
        default:
            return 'bg-white text-gray-500 border-gray-300';
    }
}