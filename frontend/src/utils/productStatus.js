/**
 * Возвращает человекочитаемый текст статуса товара
 * @param {string} status - статус из бэкенда (enum: 'active', 'out_of_stock', 'archived')
 * @returns {string}
 */
export function getProductStatusText(status) {
    switch (status) {
        case 'out_of_stock':
            return 'Нет в наличии';
        case 'archived':
            return 'Снят с продажи';
        default:
            return 'В наличии';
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
        case 'out_of_stock':
            return 'Нет в наличии';
        default:
            return 'Архив';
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
            return 'bg-blue-50 border-none';
        case 'out_of_stock':
            return 'bg-white text-blue-color border-blue-color';
        default:
            return 'border-gray-200 border-none';
    }
}