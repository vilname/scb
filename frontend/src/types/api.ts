export interface Pagination {
    page: number;
    limit: number;
    total: number;
}

export interface PaginatedResponse<T> {
    data: T[];
    pagination: Pagination;
}

export interface Category {
    id: number;
    name: string;
}

export interface Product {
    id: number;
    sku: string;
    name: string;
    price: number;
    stock: number;
    unit: string;
    status: 'active' | 'out_of_stock' | 'archived';
    category: Category;
}

export interface ActiveFilter {
    type: 'categoryIds' | 'status' | 'price' | 'searchNameOrSku';
    value?: number | string;
    label?: string;
}