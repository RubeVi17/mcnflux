<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core'
import { ArrowRightIcon, PlusIcon, SearchIcon, WrenchIcon, XIcon, ClockIcon, LoaderIcon, CheckIcon, CarIcon, UserCircleIcon, SettingsIcon } from 'lucide-vue-next';
import { watch, ref } from 'vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import NewOrder from './Partials/NewOrder.vue';

interface Props {
    workOrders: {
        data: Array<{
            id: number;
            folio: string;
            client_name: string;
            employee_name: string | null;
            vehicle_info: string;
            description: string;
            priority: 'low' | 'normal' | 'high' | 'urgent';
            started_at: string;
            finished_at: string;
            status: string;
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
        from: number;
        to: number;
        total: number;
    },
    flash?: {
        type: string;
        title: string;
        message: string;
    },
    filters?: {
        search?: string;
    }
}

const props = defineProps<Props>();
const searchQuery = ref(props.filters?.search || '')
const newOrderModal = ref(false);

const performSearch = useDebounceFn((query: string) => {
    router.get('/work-orders', 
        { search: query },
        { 
            preserveState: true,
            preserveScroll: true,
            replace: true, // Reemplaza en historial en lugar de agregar entrada
        }
    )
}, 300) // Espera 300ms después de que el usuario deje de escribir

watch(searchQuery, (newValue) => {
    performSearch(newValue);
});

const clearSearch = () => {
    searchQuery.value = '';
};

const getWorkOrderStatus = (workOrder: any) => {
    if (workOrder.status === 'pending') {
        return {
            label: 'Pendiente',
            color: 'yellow',
            icon: ClockIcon,
        };
    }
    if (workOrder.status === 'in_progress') {
        return {
            label: 'En Progreso',
            color: 'blue',
            icon: LoaderIcon,
        };
    }
    if (workOrder.status === 'completed') {
        return {
            label: 'Completada',
            color: 'green',
            icon: CheckIcon,
        };
    }
    if (workOrder.status === 'cancelled') {
        return {
            label: 'Cancelada',
            color: 'gray',
            icon: XIcon,
        };
    }
    return {
        label: 'Desconocido',
        color: 'gray',
        icon: XIcon,    
    };
};

const getWorkOrderPriority = (priority: string) => {
    const configs: Record<string, { label: string; bgClass: string; textClass: string }> = {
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

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Órdenes de Trabajo',
        href: '/work-orders',
    }
]
</script>
<template>
    <Head title="Órdenes de Trabajo" />

    <AppLayout :breadcrumbs="breadcrumbs">
         <div class="py-6 lg:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <Alert
                    v-if="props.flash"
                    :variant="props.flash?.type || 'default'"
                    class="mb-6"
                >
                    <AlertTitle>{{ props.flash?.title }}</AlertTitle>
                    <AlertDescription>
                        {{ props.flash?.message }}
                    </AlertDescription>
                </Alert>
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            <WrenchIcon class="mr-2 inline" :size="32" />
                            Órdenes de Trabajo
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Visualiza y gestiona las órdenes de trabajo
                        </p>
                    </div>
                    <Button
                        @click="newOrderModal = true"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-blue-700"
                    >
                        ➕ Nueva Orden de Trabajo
                    </Button>
                </div>
                <div class="mb-4 flex items-center gap-4">
                    <div class="relative">
                        <SearchIcon 
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" 
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Buscar por nombre, email, teléfono o ID..."
                            class="w-full rounded-lg border border-gray-300 py-2 pl-10 pr-10 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 max-w-md"
                        />
                        <button
                            v-if="searchQuery"
                            @click="clearSearch"
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <XIcon class="h-4 w-4" />
                        </button>
                    </div>
                    
                    <!-- Contador de resultados -->
                    <div v-if="searchQuery" class="text-sm text-gray-600 whitespace-nowrap">
                        {{ workOrders.total }} resultado{{ workOrders.total !== 1 ? 's' : '' }}
                    </div>
                </div>
                <div
                    v-if="!workOrders.data || workOrders.data.length === 0"
                    class="rounded-xl border-2 border-dashed border-gray-300 bg-white p-12 text-center"
                >
                    <div class="mx-auto max-w-md">
                        <div
                            class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-100"
                        >
                            <WrenchIcon class="h-8 w-8 text-gray-400" />
                        </div>
                        <h3 class="mb-2 text-lg font-semibold text-gray-900">
                            No hay órdenes de trabajo registradas
                        </h3>
                        <p class="mb-6 text-gray-600">
                            Crea tu primera orden de trabajo para comenzar a
                            gestionar tu producción
                        </p>
                        <Button 
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                        @click="newOrderModal = true"
                        >
                            <PlusIcon class="mr-2 h-4 w-4" />
                            Crear Primera Orden
                        </Button>
                    </div>
                </div>

                <!-- Grid de Órdenes de Trabajo -->
                <div
                    v-else
                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <div
                        v-for="workOrder in workOrders.data"
                        :key="workOrder.id"
                        class="group relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg"
                    >
                        <!-- Status Badge -->
                        <div class="absolute top-4 right-4 z-10">
                            <div
                                :class="[
                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold',
                                    getWorkOrderStatus(workOrder).color === 'yellow' ? 'bg-yellow-100 text-yellow-800' :
                                    getWorkOrderStatus(workOrder).color === 'blue' ? 'bg-blue-100 text-blue-800' :
                                    getWorkOrderStatus(workOrder).color === 'green' ? 'bg-green-100 text-green-800' :
                                    'bg-gray-100 text-gray-800',
                                ]"
                            >
                                <component
                                    :is="getWorkOrderStatus(workOrder).icon"
                                    class="h-3 w-3"
                                />
                                {{ getWorkOrderStatus(workOrder).label }}
                            </div>
                        </div>
                        <!-- Priority Badge -->
                        <div class="absolute top-10 right-4 z-10">
                            <div
                                :class="[
                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold',
                                    getWorkOrderPriority(workOrder.priority).bgClass + ' ' + getWorkOrderPriority(workOrder.priority).textClass,
                                ]"
                            >
                                {{ getWorkOrderPriority(workOrder.priority).label }}
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6">
                            <!-- Icon & ID -->
                            <div class="mb-4 flex items-center gap-3">
                                <div
                                    :class="[
                                        'flex h-12 w-12 items-center justify-center rounded-lg',
                                        workOrder.status === 'pending' ? 'bg-yellow-100 text-yellow-500' :
                                        workOrder.status === 'in_progress' ? 'bg-blue-100 text-blue-600' :
                                        workOrder.status === 'completed' ? 'bg-green-100 text-green-600' :
                                        'bg-gray-100 text-gray-500',
                                    ]"
                                >
                                    <CarIcon
                                        :class="[
                                            'h-6 w-6',
                                            workOrder.status === 'pending' ? 'text-yellow-500' :
                                            workOrder.status === 'in_progress' ? 'text-blue-600' :
                                            workOrder.status === 'completed' ? 'text-green-600' :
                                            'text-gray-500',
                                        ]"
                                    />
                                </div>
                                <div>
                                    <div
                                        class="text-xs font-medium text-gray-500"
                                    >
                                        Orden
                                    </div>
                                    <div
                                        class="text-sm font-semibold text-gray-900"
                                    >
                                        {{ workOrder.folio }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nombre -->
                            <h3 class="mb-4 text-lg font-bold text-gray-900">
                                {{ workOrder.vehicle_info }}
                            </h3>

                            <!-- Info -->
                            <div
                                class="space-y-3 border-t border-gray-100 pt-4"
                            >
                                <!-- Sesión -->
                                <div class="flex items-center gap-2">
                                    <SettingsIcon
                                        class="h-4 w-4 text-gray-400"
                                    />
                                    <div class="flex-1">
                                        <div class="text-xs text-gray-500">
                                            Trabajo a realizar
                                        </div>
                                        <div
                                            v-if="workOrder.description"
                                            class="text-sm font-medium text-gray-900"
                                        >
                                            {{ workOrder.description }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Contador -->
                                <div class="flex items-center gap-2">
                                    <WrenchIcon class="h-4 w-4 text-gray-400" />
                                    <div class="flex-1">
                                        <div class="text-xs text-gray-500">
                                            Mecanico asignado
                                        </div>
                                        <div
                                            :class="[
                                                'text-sm font-medium',
                                                workOrder.employee_name
                                                    ? 'text-gray-900'
                                                    : 'text-gray-400',
                                            ]"
                                        >
                                            {{
                                                workOrder.employee_name ||
                                                'Sin asignar'
                                            }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <Link
                                :href="`/work-orders/${workOrder.id}`"
                                class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-gray-50 px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors group-hover:bg-blue-50 group-hover:text-blue-600 hover:bg-gray-100"
                            >
                                <span>Ver Detalles</span>
                                <ArrowRightIcon
                                    class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                />
                            </Link>
                        </div>
                    </div>
                </div>
                <div
                    v-if="workOrders?.links && workOrders.links.length > 0"
                    class="flex items-center justify-between border-t border-gray-200 pt-4"
                >
                    <div class="text-sm text-gray-600">
                        Mostrando {{ workOrders.from }} a {{ workOrders.to }} de
                        {{ workOrders.total }} órdenes de trabajo
                    </div>

                    <div class="flex gap-2">
                        <template
                            v-for="link in workOrders.links.slice(1, -1)"
                            :key="link.label"
                        >
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                :class="[
                                    'rounded-lg px-3 py-1 text-sm transition-colors',
                                    link.active
                                        ? 'bg-blue-600 text-white'
                                        : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-100',
                                ]"
                                v-html="link.label"
                                preserve-scroll
                            />

                            <span
                                v-else
                                class="cursor-not-allowed rounded-lg bg-gray-100 px-3 py-1 text-sm text-gray-400"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>        
        <NewOrder
            v-model:open="newOrderModal"
            :show="newOrderModal"
            @close="newOrderModal = false"
        />
    </AppLayout>
</template>