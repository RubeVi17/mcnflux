<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import {  WrenchIcon, UserIcon, MailIcon, PhoneIcon, BoxesIcon } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Checkbox } from '@/components/ui/checkbox'
import ProductComboboxServerSide from '@/components/ProductComboboxServerSide.vue'

interface Props {
    show: boolean
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const productForm = useForm({
    product_id: 0,
    sku: '',
    name: '',
    description: '',
    unity_code: '',
    price: '',
    cost: '',
    min_stock: '',
    max_stock: '',
    is_service: false,
})

const handleSubmit = () => {
    productForm.post(`/products/create`, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close')
            productForm.reset()
        },
    })
}

const handleClose = () => {
    emit('close')
    productForm.reset()
    productForm.clearErrors()
}
</script>

<template>
    <Dialog :open="show" @update:open="(val) => !val && handleClose()">
        <DialogContent class="!max-w-3xl !top-[40%] max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <BoxesIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Nuevo Producto
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Sección: Información del Vehículo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="product_id" class="block text-sm font-medium text-gray-700">Producto padre</label>                        
                        <ProductComboboxServerSide
                            v-model="productForm.product_id"
                            :label="''"
                            placeholder="Buscar producto..."
                        />
                        <span v-if="productForm.errors.product_id" class="text-red-600 text-sm">{{ productForm.errors.product_id }}</span>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                        <Input
                            id="name"
                            v-model="productForm.name"
                            type="text"
                            placeholder="Nombre del producto"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.name" class="text-red-600 text-sm">{{ productForm.errors.name }}</span>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
                        <Input
                            id="description"
                            v-model="productForm.description"
                            type="text"
                            placeholder="Descripción del producto"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.description" class="text-red-600 text-sm">{{ productForm.errors.description }}</span>
                    </div>

                    <div>
                        <label for="unity_code" class="block text-sm font-medium text-gray-700">Unidad de Medida</label>
                        <Input
                            id="unity_code"
                            v-model="productForm.unity_code"
                            type="text"
                            placeholder="Unidad de medida (ej. kg, unidad, etc.)"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.unity_code" class="text-red-600 text-sm">{{ productForm.errors.unity_code }}</span>
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Precio</label>
                        <Input
                            id="price"
                            v-model="productForm.price"
                            type="number"
                            step="0.01"
                            placeholder="Precio del producto"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.price" class="text-red-600 text-sm">{{ productForm.errors.price }}</span>
                    </div>

                    <div>
                        <label for="cost" class="block text-sm font-medium text-gray-700">Costo</label>
                        <Input
                            id="cost"
                            v-model="productForm.cost"
                            type="number"
                            step="0.01"
                            placeholder="Costo del producto"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.cost" class="text-red-600 text-sm">{{ productForm.errors.cost }}</span>
                    </div>

                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-gray-700">Stock Mínimo</label>
                        <Input
                            id="min_stock"
                            v-model="productForm.min_stock"
                            type="number"
                            placeholder="Cantidad mínima en stock"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.min_stock" class="text-red-600 text-sm">{{ productForm.errors.min_stock }}</span>
                    </div>

                    <div>
                        <label for="max_stock" class="block text-sm font-medium text-gray-700">Stock Máximo</label>
                        <Input
                            id="max_stock"
                            v-model="productForm.max_stock"
                            type="number"
                            placeholder="Cantidad máxima en stock"
                            :disabled="productForm.processing"
                        />
                        <span v-if="productForm.errors.max_stock" class="text-red-600 text-sm">{{ productForm.errors.max_stock }}</span>

                    </div>

                    <div class="flex items-center space-x-2 border p-4 rounded-md">
                        <Checkbox
                            id="is_service"
                            v-model="productForm.is_service"
                            :disabled="productForm.processing"
                        />
                        <label for="is_service" class="text-sm font-medium text-gray-700">¿Es un servicio?</label>

                    </div>

                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        class="cursor-pointer"
                        variant="outline"
                        @click="handleClose"
                        :disabled="productForm.processing"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="submit"
                        :disabled="productForm.processing"
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                    >
                        <WrenchIcon v-if="!productForm.processing" class="h-4 w-4" />
                        {{ productForm.processing ? 'Guardando...' : 'Registrar Producto' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>