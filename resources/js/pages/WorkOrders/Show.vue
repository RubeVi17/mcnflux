<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { 
    ArrowLeftIcon, 
    CarIcon, 
    UserIcon, 
    CalendarIcon, 
    ClockIcon,
    WrenchIcon,
    PhoneIcon,
    MailIcon,
    MapPinIcon,
    PackageIcon,
    AlertCircleIcon,
    CheckCircleIcon,
    XCircleIcon,
    PlayIcon,
    CheckIcon,
    PrinterIcon,
    FileTextIcon,
    ImageIcon,
    PlusIcon,
    SettingsIcon,
    PenIcon
} from 'lucide-vue-next';
import { ref, computed } from 'vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import AddEmployee from './Partials/AddEmployee.vue';
import AddItem from './Partials/AddItem.vue';
import AddPhoto from './Partials/AddPhoto.vue';
import PhotoPreview from './Partials/PhotoPreview.vue';
import PdfModal from './Partials/PdfModal.vue';
import AddDiagnosis from './Partials/AddDiagnosis.vue';
import SpinnerModal from '@/components/SpinnerModal.vue';
import UpdatePriority from './Partials/UpdatePriority.vue';

interface Props {
    workOrder: {
        id: number;
        folio: string;
        client_id: number;
        client: {
            id: number;
            name: string;
            email: string;
            phone: string;
            address: string;
        };
        vehicle_id: number;
        vehicle: {
            id: number;
            brand: string;
            model: string;
            year: number;
            plate: string;
            vin: string;
            color: string;
            mileage: number;
        };
        mileage: number;
        description: string;
        notes: string | null;
        status: 'pending' | 'in_progress' | 'completed' | 'cancelled';
        priority: 'low' | 'normal' | 'high' | 'urgent';
        employee_id: number | null;
        employee: {
            id: number;
            name: string;
            phone: string;
        } | null;
        estimated_completion_date: string | null;
        started_at: string | null;
        finished_at: string | null;
        created_at: string;
        updated_at: string;
        diagnosis: string | null;
        full_description: string | null;
        items: Array<{
            id: number;
            type: string;
            name: string;
            description: string | null;
            quantity: number;
            unit_price: number;
            unit_cost: number;
            subtotal: number;
            product_variant: {
                id: number;
                sku: string;
                name: string;
                cost: number;
                price: number;
            };
        }>;
        timeline: Array<{
            id: number;
            action: string;
            description: string;
            user: string;
            created_at: string;
        }>;
    };
    photos: {
        data: Array<{
            id: number;
            url: string;
            type: 'before' | 'during' | 'after';
            thumb: string;
            preview: string;
            download: string;
            custom_properties: {
                type: string
            }
        }>
    };
    flash?: {
        type: string;
        title: string;
        message: string;
    };
}

const props = defineProps<Props>();
const addEmployeeModal = ref(false);
const addPhotoModal = ref(false);
const addItemModal = ref(false);
const addDiagnosisModal = ref(false);
const updatePriorityModal = ref(false);
const photoModalRef = ref()
const pdfModal = ref(false);
const spinner = ref(false);

const previewPhoto = (photo: any) => {
    photoModalRef.value?.show(photo.id)
}

const getStatusConfig = (status: string) => {
    const configs = {
        pending: {
            label: 'Pendiente',
            color: 'yellow',
            bgClass: 'bg-yellow-100',
            textClass: 'text-yellow-800',
            icon: ClockIcon,
        },
        in_progress: {
            label: 'En Progreso',
            color: 'blue',
            bgClass: 'bg-blue-100',
            textClass: 'text-blue-800',
            icon: SettingsIcon,
        },
        completed: {
            label: 'Completada',
            color: 'green',
            bgClass: 'bg-green-100',
            textClass: 'text-green-800',
            icon: CheckCircleIcon,
        },
        cancelled: {
            label: 'Cancelada',
            color: 'red',
            bgClass: 'bg-red-100',
            textClass: 'text-red-800',
            icon: XCircleIcon,
        },
    };
    return configs[status] || configs.pending;
};

const getPriorityConfig = (priority: string) => {
    const configs = {
        low: {
            label: 'Baja',
            bgClass: 'bg-gray-100',
            textClass: 'text-gray-800',
        },
        normal: {
            label: 'Normal',
            bgClass: 'bg-blue-100',
            textClass: 'text-blue-800',
        },
        high: {
            label: 'Alta',
            bgClass: 'bg-red-100',
            textClass: 'text-red-800',
        },
        urgent: {
            label: 'Urgente',
            bgClass: 'bg-red-200',
            textClass: 'text-red-900',
        }
    };
    return configs[priority] || configs.low;
};

const totalAmount = computed(() => {
    return props.workOrder.items.reduce((sum, item) => sum + (item.quantity * item.unit_cost), 0);
});

const servicesTotal = computed(() => {
    return props.workOrder.items
        .filter(item => item.type === 'service')
        .reduce((sum, item) => sum + (item.quantity * item.unit_cost), 0);
});

const partsTotal = computed(() => {
    return props.workOrder.items
        .filter(item => item.type === 'part')
        .reduce((sum, item) => sum + (item.quantity * item.unit_cost), 0);
});

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(amount);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('es-MX', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatDateShort = (date: string) => {
    return new Date(date).toLocaleDateString('es-MX', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};


const startWork = () => {
    router.post(`/work-orders/${props.workOrder.id}/start`, {}, {
        onStart: () => spinner.value = true,
        onFinish: () => spinner.value = false
    });
};

const completeWork = () => {
    router.post(`/work-orders/${props.workOrder.id}/finish`, {}, {
        onStart: () => spinner.value = true,
        onFinish: () => spinner.value = false
    });
};

const cancelWork = () => {
    router.post(`/work-orders/${props.workOrder.id}/cancel`, {}, {
        onStart: () => spinner.value = true,
        onFinish: () => spinner.value = false
    });
};



const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Órdenes de Trabajo',
        href: '/work-orders',
    },
    {
        title: `Orden #${props.workOrder.folio}`,
        href: `/work-orders/${props.workOrder.id}`,
    }
];
</script>

<template>
    <Head :title="`Orden de Trabajo #${workOrder.folio}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="py-6 lg:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Alert de Flash Messages -->
                <Alert
                    v-if="flash"
                    :variant="flash?.type || 'default'"
                    class="mb-6"
                >
                    <AlertTitle>{{ flash?.title }}</AlertTitle>
                    <AlertDescription>
                        {{ flash?.message }}
                    </AlertDescription>
                </Alert>

                <!-- Header -->
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <Link
                            href="/work-orders"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <ArrowLeftIcon class="h-5 w-5" />
                        </Link>
                        <div>
                            <div class="flex items-center gap-3">
                                <h1 class="text-2xl font-bold text-gray-900">
                                    Orden de Trabajo #{{ workOrder.folio }}
                                </h1>
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold',
                                        getStatusConfig(workOrder.status).bgClass,
                                        getStatusConfig(workOrder.status).textClass,
                                    ]"
                                >
                                    <component
                                        :is="getStatusConfig(workOrder.status).icon"
                                        class="h-4 w-4"
                                    />
                                    {{ getStatusConfig(workOrder.status).label }}
                                </span>
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold cursor-pointer',
                                        getPriorityConfig(workOrder.priority).bgClass,
                                        getPriorityConfig(workOrder.priority).textClass,
                                    ]"
                                    @click="updatePriorityModal = true"
                                >
                                    Prioridad {{ getPriorityConfig(workOrder.priority).label }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">
                                Creada el {{ formatDateShort(workOrder.created_at) }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-if="workOrder.status === 'pending' && workOrder.employee_id"
                            @click="startWork"
                            variant="default"
                            class="cursor-pointer bg-blue-600 hover:bg-blue-700"
                        >
                            <PlayIcon class="h-4 w-4" />
                            Iniciar Trabajo
                        </Button>

                        <Button
                            v-if="workOrder.status === 'in_progress'"
                            @click="completeWork"
                            variant="default"
                            class="cursor-pointer bg-green-600 hover:bg-green-700"
                        >
                            <CheckIcon class="h-4 w-4" />
                            Completar
                        </Button>

                        <Button
                            variant="outline"
                            class="cursor-pointer"
                            @click="pdfModal = true"
                        >
                            <PrinterIcon class="h-4 w-4" />
                            Imprimir
                        </Button>

                        <Button
                            v-if="workOrder.status === 'pending' || workOrder.status === 'in_progress'"
                            @click="cancelWork"
                            variant="destructive"
                            class="cursor-pointer"
                        >
                            <XCircleIcon class="h-4 w-4" />
                            Cancelar
                        </Button>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="space-y-6 lg:col-span-2">
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <CarIcon class="h-5 w-5 text-blue-600" />
                                    Información del Vehículo
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Marca y Modelo</div>
                                        <div class="mt-1 text-sm font-semibold text-gray-900">
                                            {{ workOrder.vehicle.brand }} {{ workOrder.vehicle.model }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Año</div>
                                        <div class="mt-1 text-sm font-semibold text-gray-900">
                                            {{ workOrder.vehicle.year }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Placas</div>
                                        <div class="mt-1 text-sm font-semibold text-gray-900">
                                            {{ workOrder.vehicle.plate }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Color</div>
                                        <div class="mt-1 text-sm font-semibold text-gray-900">
                                            {{ workOrder.vehicle.color }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">VIN</div>
                                        <div class="mt-1 text-sm font-mono text-gray-900">
                                            {{ workOrder.vehicle.vin }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Kilometraje de Entrada</div>
                                        <div class="mt-1 text-sm font-semibold text-gray-900">
                                            {{ workOrder.mileage?.toLocaleString('es-MX') }} km
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <div class="flex items-center justify-between">

                                    <!-- Título -->
                                    <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                        <FileTextIcon class="h-5 w-5 text-blue-600" />
                                        Descripción y Diagnóstico
                                    </h2>

                                    <!-- Botones -->
                                    <div class="flex items-center gap-2">
                                        <Button
                                            v-if="workOrder.status !== 'cancelled'"
                                            variant="outline"
                                            size="sm"
                                            class="cursor-pointer bg-yellow-600 hover:bg-yellow-700 text-white hover:text-white"
                                            @click="addDiagnosisModal = true"
                                        >
                                            <WrenchIcon class="h-4 w-4" />
                                            Diagnosticar
                                        </Button>
                                    </div>

                                </div>
                            </div>
                            <div class="p-6">
                                <div class="mb-4">
                                    <div class="text-xs font-medium text-gray-500">Solicitud del Cliente</div>
                                    <div class="mt-2 text-sm text-gray-900">
                                        {{ workOrder.description == 'Otro' && workOrder.full_description ? workOrder.full_description : workOrder.description }}
                                    </div>
                                </div>

                                <div v-if="workOrder.diagnosis" class="mb-4">
                                    <div class="text-xs font-medium text-gray-500">Diagnóstico</div>
                                    <div class="mt-2 text-sm text-gray-900">
                                        {{ workOrder.diagnosis }}
                                    </div>
                                </div>

                                <div v-if="workOrder.notes">
                                    <div class="text-xs font-medium text-gray-500">Notas Adicionales</div>
                                    <div class="mt-2 text-sm text-gray-900">
                                        {{ workOrder.notes }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <div class="flex items-center justify-between">

                                    <!-- Título -->
                                    <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                        <PackageIcon class="h-5 w-5 text-blue-600" />
                                        Costo de Servicios y Repuestos
                                    </h2>

                                    <!-- Botones -->
                                    <div class="flex items-center gap-2">
                                        <Button
                                            v-if="workOrder.status !== 'cancelled'"
                                            variant="outline"
                                            size="sm"
                                            class="cursor-pointer"
                                        >
                                            <FileTextIcon class="h-4 w-4" />
                                            <Link
                                                :href="`/quotations/create?work_order_id=${workOrder.id}`"
                                                class="flex items-center gap-1">
                                                Cotización                                                
                                            </Link>
                                        </Button>

                                        <Button
                                            v-if="workOrder.status !== 'cancelled'"
                                            variant="outline"
                                            size="sm"
                                            class="cursor-pointer"
                                            @click="addItemModal = true"
                                        >
                                            <PlusIcon class="h-4 w-4" />
                                            Agregar
                                        </Button>
                                    </div>

                                </div>
                            </div>

                            <div class="p-6">
                                <div v-if="workOrder.items.length === 0" class="py-8 text-center">
                                    <PackageIcon class="mx-auto h-12 w-12 text-gray-400" />
                                    <p class="mt-2 text-sm text-gray-600">
                                        No hay servicios o repuestos agregados
                                    </p>
                                </div>
 
                                <div v-else class="space-y-4">
                                    <div
                                        v-for="item in workOrder.items"
                                        :key="item.id"
                                        class="flex items-start justify-between rounded-lg border border-gray-200 p-4"
                                    >
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    :class="[
                                                        'inline-flex rounded-full px-2 py-0.5 text-xs font-medium',
                                                        item.type === 'service' 
                                                            ? 'bg-blue-100 text-blue-800' 
                                                            : 'bg-green-100 text-green-800',
                                                    ]"
                                                >
                                                    {{ item.type === 'service' ? 'Servicio' : 'Repuesto' }}
                                                </span>
                                                <h4 class="font-medium text-gray-900">{{ item.product_variant.name }}</h4>
                                            </div>
                                            <p v-if="item.description" class="mt-1 text-sm text-gray-600">
                                                {{ item.description }}
                                            </p>
                                            <div class="mt-2 text-sm text-gray-600">
                                                Cantidad: {{ item.quantity }} × {{ formatCurrency(item.unit_cost || 0) }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-lg font-bold text-gray-900">
                                                {{ formatCurrency(item.quantity * item.unit_cost) }}
                                            </div>
                                            <div class="text-sm font-bold text-gray-400">
                                                Precio de venta: {{ formatCurrency(item.quantity * item.unit_price) }}
                                            </div>
                                        </div>
                                    </div>
 
                                    <!-- Totales -->
                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="space-y-2">
                                            <div class="flex justify-between text-sm">
                                                <span class="text-gray-600">Servicios:</span>
                                                <span class="font-medium text-gray-900">
                                                    {{ formatCurrency(servicesTotal) }}
                                                </span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <span class="text-gray-600">Repuestos:</span>
                                                <span class="font-medium text-gray-900">
                                                    {{ formatCurrency(partsTotal) }}
                                                </span>
                                            </div>
                                            <div class="flex justify-between border-t border-gray-200 pt-2 text-base">
                                                <span class="font-semibold text-gray-900">Total:</span>
                                                <span class="text-xl font-bold text-blue-600">
                                                    {{ formatCurrency(totalAmount) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fotografías -->
                         <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <div class="flex items-center justify-between">

                                    <!-- Título -->
                                    <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                        <ImageIcon class="h-5 w-5 text-blue-600" />
                                         Fotografías y Evidencias
                                    </h2>

                                    <!-- Botones -->
                                    <div class="flex items-center gap-2">
                                        <Button
                                            v-if="workOrder.status !== 'cancelled'"
                                            variant="outline"
                                            size="sm"
                                            class="cursor-pointer"
                                            @click="addPhotoModal = true"
                                        >
                                            <PlusIcon class="h-4 w-4" />
                                            Agregar
                                        </Button>
                                    </div>

                                </div>
                            </div>

                            <div class="p-6">
                                <div v-if="photos.data.length === 0" class="py-8 text-center">
                                    <ImageIcon class="mx-auto h-12 w-12 text-gray-400" />
                                    <p class="mt-2 text-sm text-gray-600">
                                        No hay fotografías agregadas
                                    </p>
                                </div>
 
                                <div v-else class="space-y-4">
                                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                        <div
                                            v-for="photo in photos.data"
                                            :key="photo.id"
                                            class="group relative aspect-square overflow-hidden rounded-lg bg-gray-100 cursor-pointer"
                                            @click="previewPhoto(photo)"
                                        >
                                            <img
                                                :src="photo.url"
                                                :alt="`Foto ${photo.type}`"
                                                class="h-full w-full object-cover transition-transform group-hover:scale-110"
                                            />
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 transition-opacity group-hover:opacity-100">
                                                <div class="absolute bottom-2 left-2 text-xs font-medium text-white">
                                                    {{ photo.custom_properties.type === 'before' ? 'Antes' : photo.custom_properties.type === 'during' ? 'Durante' : 'Después' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Información del Cliente -->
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
                                            {{ workOrder.client.name }}
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <PhoneIcon class="h-4 w-4 text-gray-400" />
                                        <a
                                            :href="`tel:${workOrder.client.phone}`"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            {{ workOrder.client.phone }}
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <MailIcon class="h-4 w-4 text-gray-400" />
                                        <a
                                            :href="`mailto:${workOrder.client.email}`"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            {{ workOrder.client.email }}
                                        </a>
                                    </div>
                                    <div v-if="workOrder.client.address" class="flex items-start gap-2">
                                        <MapPinIcon class="h-4 w-4 text-gray-400 mt-0.5" />
                                        <div class="text-sm text-gray-600">
                                            {{ workOrder.client.address }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mecánico Asignado -->
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <WrenchIcon class="h-5 w-5 text-blue-600" />
                                    Mecánico Asignado
                                </h2>
                            </div>
                            <div class="p-6">
                                <div v-if="workOrder.employee" class="space-y-2">
                                    <div class="font-medium text-gray-900">
                                        {{ workOrder.employee.name }}
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        {{ workOrder.employee.phone }}
                                    </div>
                                </div>
                                <div v-else class="text-center py-4">
                                    <AlertCircleIcon class="mx-auto h-8 w-8 text-gray-400" />
                                    <p class="mt-2 text-sm text-gray-600">
                                        Sin mecánico asignado
                                    </p>
                                    <Button
                                        v-if="workOrder.status === 'pending'"
                                        variant="outline"
                                        size="sm"
                                        class="mt-3 cursor-pointer"
                                        @click="addEmployeeModal = true"
                                    >
                                        Asignar Mecánico
                                    </Button>
                                </div>
                            </div>
                        </div>

                        <!-- Fechas Importantes -->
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
                                            {{ formatDateShort(workOrder.created_at) }}
                                        </div>
                                    </div>
                                    <div v-if="workOrder.estimated_completion_date">
                                        <div class="text-xs font-medium text-gray-500">Entrega Estimada</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDateShort(workOrder.estimated_completion_date) }}
                                        </div>
                                    </div>
                                    <div v-if="workOrder.started_at">
                                        <div class="text-xs font-medium text-gray-500">Iniciada</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDate(workOrder.started_at) }}
                                        </div>
                                    </div>
                                    <div v-if="workOrder.finished_at">
                                        <div class="text-xs font-medium text-gray-500">Finalizada</div>
                                        <div class="mt-1 text-gray-900">
                                            {{ formatDate(workOrder.finished_at) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline de Actividad -->
                        <div v-if="workOrder.timeline && workOrder.timeline.length > 0" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                                    <ClockIcon class="h-5 w-5 text-blue-600" />
                                    Historial
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div
                                        v-for="event in workOrder.timeline"
                                        :key="event.id"
                                        class="relative flex gap-3 pb-4 last:pb-0"
                                    >
                                        <div class="absolute left-2 top-8 h-full w-px bg-gray-200 last:hidden"></div>
                                        <div class="relative flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-blue-100">
                                            <div class="h-2 w-2 rounded-full bg-blue-600"></div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ event.action }}
                                            </div>
                                            <div class="mt-0.5 text-xs text-gray-600">
                                                {{ event.description }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ event.user }} · {{ formatDateShort(event.created_at) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <PdfModal
            :show="pdfModal"
            :workOrderId="workOrder.id"
            @close="pdfModal = false"
        />

        <PhotoPreview
            ref="photoModalRef"
            :photos="photos.data"
        />

        <AddPhoto
            v-model:open="addPhotoModal"
            :workOrderId="workOrder.id"
            :show="addPhotoModal"
            @close="addPhotoModal = false"
        />

        <AddItem
            v-model:open="addItemModal"
            :workOrderId="workOrder.id"
            :show="addItemModal"
            @close="addItemModal = false"
        />
        <AddEmployee 
            v-model:open="addEmployeeModal"
            :workOrderId="workOrder.id"
            :show="addEmployeeModal"
            @close="addEmployeeModal = false"       
        />
        <AddDiagnosis
            v-model:open="addDiagnosisModal"
            :workOrderId="workOrder.id"
            :show="addDiagnosisModal"
            @close="addDiagnosisModal = false"
        />
        <UpdatePriority
            v-model:open="updatePriorityModal"
            :workOrderId="workOrder.id"
            :show="updatePriorityModal"
            @close="updatePriorityModal = false"
        />

        <SpinnerModal :show="spinner" />

    </AppLayout>
</template>