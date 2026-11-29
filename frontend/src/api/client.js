const BASE_URL = import.meta.env.VITE_API_URL

export const api = {
    async getProducts(params) {
        const query = new URLSearchParams();

        Object.keys(params).forEach(key => {
            if (params[key] !== null && params[key] !== undefined && params[key] !== '') {
                query.append(key, params[key]);
            }
        });

        const response = await fetch(`${BASE_URL}/products?${query.toString()}`);
        if (!response.ok) {
            throw new Error('Ошибка при загрузке товаров');
        }
        return response.json();
    },

    async getCategories() {
        const response = await fetch(`${BASE_URL}/categories`);
        if (!response.ok) {
            throw new Error('Ошибка при загрузке категорий');
        }
        return response.json();
    }
};
