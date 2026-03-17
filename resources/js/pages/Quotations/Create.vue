<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { 
    FileTextIcon, 
    PlusIcon, 
    TrashIcon, 
    SaveIcon,
    ArrowLeftIcon,
    PackageIcon,
    WrenchIcon,
    CalculatorIcon
} from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
import AppLayout from '@/layouts/AppLayout.vue'
import ProductVariantComboboxServerSide from '@/components/ProductVariantComboboxServerSide.vue'

interface Props {
    workOrder: {
        id: number
        folio: string
        description: string
        client: {
            id: number
            name: string
            email: string
            phone: string
        }
        vehicle: {
            id: number
            brand: string
            model: string
            year: number
            plate: string
        }
    }
    initialItems: Array<{
        product_variant_id: number | null
        sku: string
        name: string
        description: string | null
        quantity: number
        unit_price: number
        unity_code: string
        unity_name: string
        subtotal: number
        discount: number
        taxes: number
    }>
    flash?: {
        type: string
        title: string
        message: string
    }
}

const props = defineProps<Props>()

// Formulario
const form = useForm({
    work_order_id: props.workOrder.id,
    client_id: props.workOrder.client.id,
    client_vehicle_id: props.workOrder.vehicle.id,
    notes: '',
    valid_until: new Date(Date.now() + 15 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // 15 días
    discount: 0,
    items: props.initialItems.length > 0 ? props.initialItems : []
})

// Cálculos
const subtotal = computed(() => {
    return form.items.reduce((sum, item) => sum + item.subtotal, 0)
})

const tax = computed(() => {
    return subtotal.value * 0.16 // IVA 16%
})

const total = computed(() => {
    return subtotal.value + tax.value - (form.discount || 0)
})

// Agregar item vacío
const addEmptyItem = () => {
    form.items.push({
        product_variant_id: null,
        sku: '',
        name: '',
        description: '',
        quantity: 1,
        unit_price: 0,
        unity_code: '',
        unity_name: '',
        subtotal: 0,
        discount: 0,
        taxes: 0,
    })
}

// Seleccionar producto
const handleProductSelected = (index: number, product: any) => {
    if (product) {
        form.items[index].product_variant_id = product.id
        form.items[index].unit_price = product.price
        form.items[index].description = product.description
        form.items[index]._product = product
        calculateSubtotal(index)
    }
}

// Calcular subtotal de un item
const calculateSubtotal = (index: number) => {
    const item = form.items[index]
    item.subtotal = item.quantity * item.unit_price
}

// Eliminar item
const removeItem = (index: number) => {
    form.items.splice(index, 1)
}

// Enviar formulario
const handleSubmit = () => {
    if (form.items.length === 0) {
        alert('Debes agregar al menos un item')
        return
    }

    form.post('/quotations/create', {
        preserveScroll: true,
    })
}

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(amount)
}
</script>

<template>
    <Head title="Nueva Cotización" />

    <AppLayout>
        <div class="py-6 lg:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Alert -->
                <Alert
                    v-if="flash"
                    :variant="flash?.type || 'default'"
                    class="mb-6"
                >
                    <AlertTitle>{{ flash?.title }}</AlertTitle>
                    <AlertDescription>{{ flash?.message }}</AlertDescription>
                </Alert>

                <!-- Header -->
                <div class="mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <Button
                            variant="outline"
                            size="icon"
                            @click="router.visit(`/work-orders/${workOrder.id}`)"
                            class="cursor-pointer"
                        >
                            <ArrowLeftIcon class="h-5 w-5" />
                        </Button>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                Nueva Cotización
                            </h1>
                            <p class="text-sm text-gray-600">
                                Basada en orden: {{ workOrder.folio }}
                            </p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <!-- Información del Cliente y Vehículo -->
                    <div class="grid gap-6 lg:grid-cols-2">
                        <!-- Cliente -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 flex items-center gap-2 text-lg font-semibold">
                                <div class="rounded-lg bg-blue-100 p-2">
                                    <FileTextIcon class="h-5 w-5 text-blue-600" />
                                </div>
                                Cliente
                            </h3>
                            <div class="space-y-2 text-sm">
                                <div>
                                    <span class="font-medium text-gray-600">Nombre:</span>
                                    <span class="ml-2 text-gray-900">{{ workOrder.client.name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Email:</span>
                                    <span class="ml-2 text-gray-900">{{ workOrder.client.email }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Teléfono:</span>
                                    <span class="ml-2 text-gray-900">{{ workOrder.client.phone }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Vehículo -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 flex items-center gap-2 text-lg font-semibold">
                                <div class="rounded-lg bg-green-100 p-2">
                                    <WrenchIcon class="h-5 w-5 text-green-600" />
                                </div>
                                Vehículo
                            </h3>
                            <div class="space-y-2 text-sm">
                                <div>
                                    <span class="font-medium text-gray-600">Modelo:</span>
                                    <span class="ml-2 text-gray-900">
                                        {{ workOrder.vehicle.brand }} {{ workOrder.vehicle.model }} {{ workOrder.vehicle.year }}
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Placas:</span>
                                    <span class="ml-2 text-gray-900">{{ workOrder.vehicle.plate }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items de la Cotización -->
                    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <h3 class="flex items-center gap-2 text-lg font-semibold">
                                    <PackageIcon class="h-5 w-5 text-blue-600" />
                                    Items de la Cotización
                                </h3>
                                <Button
                                    type="button"
                                    @click="addEmptyItem"
                                    variant="outline"
                                    size="sm"
                                    class="cursor-pointer"
                                >
                                    <PlusIcon class="mr-2 h-4 w-4" />
                                    Agregar Item
                                </Button>
                            </div>
                        </div>

                        <div class="p-6">
                            <div v-if="form.items.length === 0" class="py-12 text-center">
                                <PackageIcon class="mx-auto h-12 w-12 text-gray-400" />
                                <p class="mt-2 text-sm text-gray-600">
                                    No hay items en la cotización
                                </p>
                                <Button
                                    type="button"
                                    @click="addEmptyItem"
                                    variant="outline"
                                    class="mt-4 cursor-pointer"
                                >
                                    <PlusIcon class="mr-2 h-4 w-4" />
                                    Agregar Primer Item
                                </Button>
                            </div>

                            <div v-else class="space-y-4">
                                <div
                                    v-for="(item, index) in form.items"
                                    :key="index"
                                    class="rounded-lg border border-gray-200 p-4"
                                >
                                    <div class="grid gap-4 md:grid-cols-12">
                                        <!-- Producto -->
                                        <div class="md:col-span-5">
                                            <Label class="text-xs">Producto/Servicio</Label>
                                            <ProductVariantComboboxServerSide
                                                v-model="item.product_variant_id"
                                                :label="''"
                                                :initial-product="{
                                                    id: item.product_variant_id,
                                                    sku: item.sku,
                                                    name: item.name,
                                                    unity_code: item.unity_code,
                                                    unity_name: item.unity_name,
                                                    price: item.unit_price
                                                }"
                                                @selectProduct="handleProductSelected(index, $event)"
                                                placeholder="Buscar producto..."
                                            />
                                        </div>

                                        <!-- Cantidad -->
                                        <div class="md:col-span-2">
                                            <Label class="text-xs">Cantidad</Label>
                                            <Input
                                                v-model.number="item.quantity"
                                                @input="calculateSubtotal(index)"
                                                type="number"
                                                step="0.01"
                                                min="0.01"
                                            />
                                        </div>

                                        <!-- Precio Unitario -->
                                        <div class="md:col-span-2">
                                            <Label class="text-xs">Precio Unit.</Label>
                                            <Input
                                                v-model.number="item.unit_price"
                                                @input="calculateSubtotal(index)"
                                                type="number"
                                                step="0.01"
                                                min="0"
                                            />
                                        </div>

                                        <!-- Subtotal -->
                                        <div class="md:col-span-2">
                                            <Label class="text-xs">Subtotal</Label>
                                            <div class="flex h-10 items-center rounded-lg border border-gray-300 bg-gray-50 px-3 font-semibold">
                                                {{ formatCurrency(item.subtotal) }}
                                            </div>
                                        </div>

                                        <!-- Eliminar -->
                                        <div class="flex md:col-span-1 md:items-end">
                                            <Button
                                                type="button"
                                                @click="removeItem(index)"
                                                variant="destructive"
                                                size="icon"
                                                class="cursor-pointer"
                                            >
                                                <TrashIcon class="h-4 w-4" />
                                            </Button>
                                        </div>

                                        <!-- Descripción -->
                                        <div class="md:col-span-12">
                                            <Textarea
                                                v-model="item.description"
                                                placeholder="Descripción adicional (opcional)..."
                                                rows="2"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Totales y Configuración -->
                    <div class="grid gap-6 lg:grid-cols-2">
                        <!-- Notas y Configuración -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 text-lg font-semibold">Configuración</h3>
                            <div class="space-y-4">
                                <div>
                                    <Label>Válida Hasta</Label>
                                    <Input
                                        v-model="form.valid_until"
                                        type="date"
                                    />
                                </div>
                                <div>
                                    <Label>Descuento</Label>
                                    <Input
                                        v-model.number="form.discount"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="0.00"
                                    />
                                </div>
                                <div>
                                    <Label>Notas</Label>
                                    <Textarea
                                        v-model="form.notes"
                                        placeholder="Notas adicionales para el cliente..."
                                        rows="4"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Totales -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 flex items-center gap-2 text-lg font-semibold">
                                <CalculatorIcon class="h-5 w-5 text-blue-600" />
                                Resumen
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-semibold">{{ formatCurrency(subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">IVA (16%):</span>
                                    <span class="font-semibold">{{ formatCurrency(tax) }}</span>
                                </div>
                                <div v-if="form.discount > 0" class="flex justify-between text-sm">
                                    <span class="text-gray-600">Descuento:</span>
                                    <span class="font-semibold text-red-600">-{{ formatCurrency(form.discount) }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-lg font-bold text-gray-900">Total:</span>
                                        <span class="text-2xl font-bold text-blue-600">{{ formatCurrency(total) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex gap-3">
                                <Button
                                    type="button"
                                    variant="outline"
                                    class="flex-1 cursor-pointer"
                                    @click="router.visit(`/work-orders/${workOrder.id}`)"
                                    :disabled="form.processing"
                                >
                                    Cancelar
                                </Button>
                                <Button
                                    type="submit"
                                    class="flex-1 cursor-pointer bg-blue-600 hover:bg-blue-700"
                                    :disabled="form.processing || form.items.length === 0"
                                >
                                    <SaveIcon v-if="!form.processing" class="mr-2 h-4 w-4" />
                                    {{ form.processing ? 'Guardando...' : 'Crear Cotización' }}
                                </Button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>