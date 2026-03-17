<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { 
    ArrowLeftIcon,
    FileTextIcon,
    UserIcon,
    CarIcon,
    CalendarIcon,
    ClockIcon,
    DollarSignIcon,
    PrinterIcon,
    CheckCircleIcon,
    XCircleIcon,
    AlertCircleIcon,
    DownloadIcon,
    EditIcon,
    MailIcon,
    PhoneIcon,
    PackageIcon,
    WrenchIcon
} from 'lucide-vue-next'
import { computed, ref } from 'vue'
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import PdfModal from './Partials/PdfModal.vue'
import SpinnerModal from '@/components/SpinnerModal.vue'

interface Quotation {
    id: number
    folio: string
    work_order_id: number
    work_order: {
        id: number
        folio: string
    }
    client: {
        id: number
        name: string
        email?: string
        phone?: string
        address?: string
    }
    vehicle: {
        id: number
        brand: string
        model: string
        year: number
        plate: string
        vin?: string
        color?: string
    }
    notes: string | null
    subtotal: number
    tax: number
    discount: number
    total: number
    status: 'pending' | 'approved' | 'rejected' | 'expired'
    valid_until: string
    approved_at: string | null
    created_at: string
    updated_at: string
    created_by: {
        id: number
        name: string
        email: string
    }
    items: Array<{
        id: number
        product_variant_id: number | null
        sku: string
        name: string
        description: string | null
        type: 'service' | 'part'
        quantity: number
        unit_price: number
        subtotal: number
        product_variant: {
            name: string
            sku: string
            is_service: boolean
        }
    }>
}

interface Props {
    quotation: {
        data: Quotation
    },
    flash?: {
        type: string
        title: string
        message: string
    }
}

const props = defineProps<Props>()

const pdfModal = ref(false)
const spinner = ref(false)

const getStatusConfig = (status: string) => {
    const configs = {
        pending: {
            label: 'Pendiente',
            bgClass: 'bg-yellow-100',
            textClass: 'text-yellow-800',
            icon: ClockIcon,
        },
        approved: {
            label: 'Aprobada',
            bgClass: 'bg-green-100',
            textClass: 'text-green-800',
            icon: CheckCircleIcon,
        },
        rejected: {
            label: 'Rechazada',
            bgClass: 'bg-red-100',
            textClass: 'text-red-800',
            icon: XCircleIcon,
        },
        expired: {
            label: 'Expirada',
            bgClass: 'bg-gray-100',
            textClass: 'text-gray-800',
            icon: AlertCircleIcon,
        },
    }
    return configs[status] || configs.pending
}

const isExpired = computed(() => {
    return new Date(props.quotation.valid_until) < new Date()
})

const daysRemaining = computed(() => {
    const validUntil = new Date(props.quotation.valid_until)
    const today = new Date()
    const diff = validUntil.getTime() - today.getTime()
    return Math.ceil(diff / (1000 * 60 * 60 * 24))
})

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(amount)
}

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('es-MX', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    })
}

const formatDateShort = (date: string) => {
    return new Date(date).toLocaleDateString('es-MX', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    })
}

const approve = () => {
    if (confirm('¿Aprobar esta cotización?')) {
        router.post(`/quotations/${props.quotation.data.id}/approve`, {}, {
        onStart: () => spinner.value = true,
        onFinish: () => spinner.value = false
    });
    }
}

const reject = () => {
    if (confirm('¿Rechazar esta cotización?')) {
        router.post(`/quotations/${props.quotation.data.id}/reject`, {}, {
            onStart: () => spinner.value = true,
            onFinish: () => spinner.value = false
        });
    }
}

const downloadPdf = () => {
    window.open(`/quotations/${props.quotation.data.id}/pdf/download`, '_blank')
}

const viewPdf = () => {
    window.open(`/quotations/${props.quotation.data.id}/pdf`, '_blank')
}

const sendEmail = () => {
    if (confirm(`¿Enviar cotización por email a ${props.quotation.data.client.email}?`)) {
        router.post(`/quotations/${props.quotation.data.id}/send-email`)
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Cotizaciones',
        href: '/quotations',
    },
    {
        title: `Cotización ${props.quotation.data.folio}`,
        href: `/quotations/${props.quotation.data.id}`,
    }
]
</script>

<template>
    <Head :title="`Cotización ${quotation.data.folio}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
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
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <Link
                            href="/quotations"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <ArrowLeftIcon class="h-5 w-5" />
                        </Link>
                        <div>
                            <div class="flex items-center gap-3">
                                <h1 class="text-2xl font-bold text-gray-900">
                                    Cotización {{ quotation.data.folio }}
                                </h1>
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold',
                                        getStatusConfig(quotation.data.status).bgClass,
                                        getStatusConfig(quotation.data.status).textClass,
                                    ]"
                                >
                                    <component
                                        :is="getStatusConfig(quotation.data.status).icon"
                                        class="h-4 w-4"
                                    />
                                    {{ getStatusConfig(quotation.data.status).label }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">
                                Creada el {{ formatDateShort(quotation.data.created_at) }}
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-if="quotation.data.status === 'pending'"
                            @click="approve"
                            variant="default"
                            class="cursor-pointer bg-green-600 hover:bg-green-700"
                        >
                            <CheckCircleIcon class="h-4 w-4" />
                            Aprobar
                        </Button>

                        <Button
                            v-if="quotation.data.status === 'pending'"
                            @click="reject"
                            variant="destructive"
                            class="cursor-pointer"
                        >
                            <XCircleIcon class="h-4 w-4" />
                            Rechazar
                        </Button>

                        <Button
                            @click="sendEmail"
                            variant="outline"
                            class="cursor-pointer"
                        >
                            <MailIcon class="h-4 w-4" />
                            Enviar Email
                        </Button>

                        <Button
                            @click="pdfModal = true"
                            variant="outline"
                            class="cursor-pointer"
                        >
                            <FileTextIcon class="h-4 w-4" />
                            Ver PDF
                        </Button>

                        <Button
                            @click="downloadPdf"
                            variant="outline"
                            class="cursor-pointer"
                        >
                            <DownloadIcon class="h-4 w-4" />
                            Descargar
                        </Button>
                    </div>
                </div>

                <!-- Alerta de validez -->
                <div v-if="quotation.data.status === 'pending' && !isExpired && daysRemaining <= 5" class="mb-6">
                    <Alert variant="warning">
                        <AlertCircleIcon class="h-4 w-4" />
                        <AlertTitle>Cotización por vencer</AlertTitle>
                        <AlertDescription>
                            Esta cotización vence en {{ daysRemaining }} día{{ daysRemaining !== 1 ? 's' : '' }} ({{ formatDateShort(quotation.data.valid_until) }})
                        </AlertDescription>
                    </Alert>
                </div>

                <div v-if="isExpired && quotation.data.status === 'pending'" class="mb-6">
                    <Alert variant="destructive">
                        <AlertCircleIcon class="h-4 w-4" />
                        <AlertTitle>Cotización Expirada</AlertTitle>
                        <AlertDescription>
                            Esta cotización venció el {{ formatDateShort(quotation.data.valid_until) }}
                        </AlertDescription>
                    </Alert>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Columna Principal -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Referencia a Orden de Trabajo -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <WrenchIcon class="h-5 w-5 text-blue-600" />
                                    Orden de Trabajo Relacionada
                                </h2>
                            </div>
                            <div class="p-6">
                                <Link
                                    :href="`/work-orders/${quotation.data.work_order.id}`"
                                    class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 hover:underline"
                                >
                                    <FileTextIcon class="h-4 w-4" />
                                    Orden de Trabajo {{ quotation.data.work_order.folio }}
                                </Link>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <PackageIcon class="h-5 w-5 text-blue-600" />
                                    Items Cotizados
                                </h2>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                                Tipo
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                                Descripción
                                            </th>
                                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">
                                                Cantidad
                                            </th>
                                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                                Precio Unit.
                                            </th>
                                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                                Subtotal
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        <tr
                                            v-for="item in quotation.data.items"
                                            :key="item.id"
                                            class="hover:bg-gray-50"
                                        >
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    :class="[
                                                        'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                                        item.product_variant.is_service 
                                                            ? 'bg-blue-100 text-blue-800' 
                                                            : 'bg-green-100 text-green-800',
                                                    ]"
                                                >
                                                    {{ item.product_variant.is_service ? 'Servicio' : 'Repuesto' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ item.product_variant.sku }} - {{ item.product_variant.name }}
                                                </div>
                                                <div v-if="item.description" class="text-xs text-gray-500">
                                                    {{ item.description }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-900">
                                                {{ item.quantity }}
                                            </td>
                                            <td class="px-6 py-4 text-right whitespace-nowrap text-sm text-gray-900">
                                                {{ formatCurrency(item.unit_price) }}
                                            </td>
                                            <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-semibold text-gray-900">
                                                {{ formatCurrency(item.subtotal) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Totales -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="p-6">
                                <div class="space-y-3">
                                    <div class="flex justify-between text-base">
                                        <span class="text-gray-600">Subtotal:</span>
                                        <span class="font-semibold text-gray-900">{{ formatCurrency(quotation.data.total) }}</span>
                                    </div>
                                    <div class="flex justify-between text-base">
                                        <span class="text-gray-600">IVA (16%):</span>
                                        <span class="font-semibold text-gray-900">{{ formatCurrency(quotation.data.total * 0.16) }}</span>
                                    </div>
                                    <div v-if="quotation.data.discount > 0" class="flex justify-between text-base">
                                        <span class="text-gray-600">Descuento:</span>
                                        <span class="font-semibold text-red-600">-{{ formatCurrency(quotation.data.discount) }}</span>
                                    </div>
                                    <div class="border-t border-gray-200 pt-3">
                                        <div class="flex justify-between">
                                            <span class="text-xl font-bold text-gray-900">Total:</span>
                                            <span class="text-3xl font-bold text-blue-600">{{ formatCurrency(quotation.data.total * 1.16) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notas -->
                        <div v-if="quotation.data.notes" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="text-lg font-semibold text-gray-900">Notas</h2>
                            </div>
                            <div class="p-6">
                                <p class="text-sm text-gray-700 whitespace-pre-line">{{ quotation.data.notes }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Lateral -->
                    <div class="space-y-6">
                        <!-- Cliente -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <UserIcon class="h-5 w-5 text-blue-600" />
                                    Cliente
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Nombre</div>
                                        <div class="mt-1 font-medium text-gray-900">
                                            {{ quotation.data.client.name }}
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <PhoneIcon class="h-4 w-4 text-gray-400" />
                                        <a
                                            :href="`tel:${quotation.data.client.phone}`"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            {{ quotation.data.client?.phone }}
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <MailIcon class="h-4 w-4 text-gray-400" />
                                        <a
                                            :href="`mailto:${quotation.data.client.email}`"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            {{ quotation.data.client?.email }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vehículo -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <CarIcon class="h-5 w-5 text-blue-600" />
                                    Vehículo
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-600">Modelo:</span>
                                        <span class="ml-2 text-gray-900">
                                            {{ quotation.data.vehicle?.brand }} {{ quotation.data.vehicle.model }} {{ quotation.data.vehicle.year }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Placas:</span>
                                        <span class="ml-2 text-gray-900">{{ quotation.data.vehicle.plate }}</span>
                                    </div>
                                    <div v-if="quotation.data.vehicle.color">
                                        <span class="font-medium text-gray-600">Color:</span>
                                        <span class="ml-2 text-gray-900">{{ quotation.data.vehicle.color }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fechas -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <CalendarIcon class="h-5 w-5 text-blue-600" />
                                    Fechas
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Creada</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDate(quotation.data.created_at) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Válida Hasta</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDate(quotation.data.valid_until) }}
                                        </div>
                                        <div v-if="!isExpired && daysRemaining > 0" class="mt-1 text-xs text-gray-600">
                                            ({{ daysRemaining }} día{{ daysRemaining !== 1 ? 's' : '' }} restante{{ daysRemaining !== 1 ? 's' : '' }})
                                        </div>
                                    </div>
                                    <div v-if="quotation.data.approved_at">
                                        <div class="text-xs font-medium text-gray-500">Aprobada</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDate(quotation.data.approved_at) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Creado por -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="text-lg font-semibold text-gray-900">Creado Por</h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-2 text-sm">
                                    <div class="font-medium text-gray-900">
                                        {{ quotation.data.created_by.name }}
                                    </div>
                                    <div class="text-gray-600">
                                        {{ quotation.data.created_by.email }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <PdfModal :show="pdfModal" :quotation="quotation.data.id" @close="pdfModal = false" />
        <SpinnerModal :show="spinner" />
    </AppLayout>
</template>