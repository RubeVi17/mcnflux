<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { FileTextIcon } from 'lucide-vue-next'
import ProductVariantComboboxServerSide from '@/components/ProductVariantComboboxServerSide.vue'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import Input from '@/components/ui/input/Input.vue'

interface Props {
    show: boolean
    workOrderId: number
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const orderForm = useForm({
    product_variant_id: 0,
    quantity: 0,
    unit_cost: 0,
})

const handleSubmit = () => {
    orderForm.post(`/work-orders/${props.workOrderId}/items/add`, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close')
            orderForm.reset()
        },
    })
}

const handleClose = () => {
    emit('close')
    orderForm.reset()
    orderForm.clearErrors()
}


</script>

<template>
    <Dialog :open="show" @update:open="(val) => !val && handleClose()">
        <DialogContent class="!max-w-4xl top-[10%] translate-y-0 max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <FileTextIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Agregar item a Orden de Trabajo
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">    
                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse">
                        <thead>
                            <tr>
                                <th class="border-b px-4 py-2 text-left text-sm font-semibold text-gray-900">Producto o Servicio</th>
                                <th class="border-b px-4 py-2 text-left text-sm font-semibold text-gray-900 w-32">Cantidad</th>
                                <th class="border-b px-4 py-2 text-left text-sm font-semibold text-gray-900 w-32">Precio Unitario</th>
                                <th class="border-b px-4 py-2 text-left text-sm font-semibold text-gray-900 w-32">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border-b px-4 py-2">                                    
                                <ProductVariantComboboxServerSide
                                    v-model="orderForm.product_variant_id"
                                    :label="''"
                                    :placeholder="'Selecciona un producto...'"
                                    :required="true"
                                />
                                </td>
                                <td class="border-b px-2 py-2">                                    
                                    <Input
                                        id="quantity"
                                        type="number"
                                        min="0"
                                        step="1"
                                        placeholder="0"
                                        v-model="orderForm.quantity"
                                    />
                                </td>
                                <td class="border-b px-2 py-2">
                                    
                                    <Input
                                        id="unit_cost"
                                        type="number"
                                        min="0"
                                        step="0.0001"
                                        placeholder="0"
                                        v-model="orderForm.unit_cost"
                                    />
                                </td>
                                <td class="border-b px-4 py-2">
                                    <span class="font-semibold">
                                        {{ (orderForm.quantity * orderForm.unit_cost).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="border-t px-4 py-2 text-right font-semibold">Total:</td>
                                <td class="border-t px-4 py-2 font-semibold">
                                    {{ (orderForm.quantity * orderForm.unit_cost).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <DialogFooter>
                    <Button
                        type="button"
                        class="cursor-pointer"
                        variant="outline"
                        @click="handleClose"
                        :disabled="orderForm.processing"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="submit"
                        :disabled="orderForm.processing"
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                    >
                        <FileTextIcon v-if="!orderForm.processing" class="h-4 w-4" />
                        {{ orderForm.processing ? 'Guardando...' : 'Agregar Item' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>