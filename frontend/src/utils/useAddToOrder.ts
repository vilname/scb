import { ref } from 'vue';
import { api } from '@/api/client';
import type { Product } from '@/types/api';

export function useAddToOrder() {
    const isSubmitting = ref(false);
    const submittingId = ref<number | null>(null);

    async function addToOrder(product: Product, quantity: number): Promise<boolean> {
        if (isSubmitting.value) return false;

        isSubmitting.value = true;
        submittingId.value = product.id;

        try {
            await api.createOrder([
                { productId: product.id, quantity },
            ]);
            return true;
        } catch (err) {
            console.error(err);
            alert('Не удалось добавить товар в заказ');
            return false;
        } finally {
            isSubmitting.value = false;
            submittingId.value = null;
        }
    }

    return { isSubmitting, submittingId, addToOrder };
}