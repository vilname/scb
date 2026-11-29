export const PRODUCT_STATUSES = {
    active: {
        code: 'active',
        label: 'В наличии',
    },
    out_of_stock: {
        code: 'out_of_stock',
        label: 'Нет в наличии',
    },
    archived: {
        code: 'archived',
        label: 'Архив',
    }
};

export const PRODUCT_STATUS_LIST = Object.values(PRODUCT_STATUSES);