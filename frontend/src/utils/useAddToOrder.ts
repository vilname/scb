import { ref } from 'vue';
import type { Product } from '@/types/api';
import {api} from "@/api/client.ts";

export function useAddToOrder() {
    const isSubmitting = ref(false);
    const submittingId = ref<number | null>(null);

    async function addToOrder(product: Product, quantity: number): Promise<{ success: boolean; itemTotal: number }> {
        if (isSubmitting.value) return { success: false, itemTotal: 0 };

        isSubmitting.value = true;
        submittingId.value = product.id;

        try {
            const itemTotal = product.price * quantity;

            await api.createOrder([
                { productId: product.id, quantity },
            ]);

            return { success: true, itemTotal };
        } catch (err) {
            console.error(err);
            alert('Не удалось добавить товар в заказ');

            return { success: false, itemTotal: 0 };
        } finally {
            isSubmitting.value = false;
            submittingId.value = null;
        }
    }

    return { isSubmitting, submittingId, addToOrder };
}