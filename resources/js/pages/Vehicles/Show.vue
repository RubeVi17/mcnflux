<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
    ArrowLeftIcon,
    CarIcon,
    UserIcon,
    WrenchIcon,
    FileTextIcon,
    CalendarIcon,
    GaugeIcon,
    FuelIcon,
    CogIcon,
    AlertCircleIcon,
    EditIcon,
    PlusIcon,
    TrendingUpIcon,
    DollarSignIcon,
    ClockIcon,
} from 'lucide-vue-next'
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import AppLayout from '@/layouts/AppLayout.vue'

interface Props {
    vehicle: {
        id: number
        brand: string
        model: string
        year: number
        plate: string
        vin?: string
        color?: string
        mileage?: number
        engine?: string
        transmission?: string
        fuel_type?: string
        notes?: string
        status: string
        created_at: string
        updated_at: string
        client: {
            id: number
            name: string
            email: string
            phone: string
        }
    }
    stats: {
        total_work_orders: number
        pending_work_orders: number
        completed_work_orders: number
        total_spent: number
        last_service_date: string | null
    }
    workOrdersHistory: Array<{
        id: number
        folio: string
        description: string
        status: string
        priority: string
        started_at: string | null
        finished_at: string | null
        created_at: string
        assigned_to: {
            id: number
            name: string
        } | null
        items_count: number
    }>
    flash?: {
        type: string
        title: string
        message: string
    }
}

const props = defineProps<Props>()

const fullVehicleName = computed(() => {
    return `${props.vehicle.brand} ${props.vehicle.model} ${props.vehicle.year}`
})

const getStatusConfig = (status: string) => {
    const configs = {
        pending: {
            label: 'Pendiente',
            variant: 'warning' as const,
        },
        in_progress: {
            label: 'En Progreso',
            variant: 'default' as const,
        },
        completed: {
            label: 'Completado',
            variant: 'success' as const,
        },
        cancelled: {
            label: 'Cancelado',
            variant: 'destructive' as const,
        },
    }
    return configs[status] || configs.pending
}

const getPriorityConfig = (priority: string) => {
    const configs = {
        low: {
            label: 'Baja',
            class: 'bg-green-100 text-green-800',
        },
        medium: {
            label: 'Media',
            class: 'bg-yellow-100 text-yellow-800',
        },
        high: {
            label: 'Alta',
            class: 'bg-red-100 text-red-800',
        },
    }
    return configs[priority] || configs.medium
}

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
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const createWorkOrder = () => {
    router.visit(`/work-orders/create?client_id=${props.vehicle.client.id}&vehicle_id=${props.vehicle.id}`)
}

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Vehículos', href: '/vehicles' },
    { title: fullVehicleName.value, href: `/vehicles/${props.vehicle.id}` },
]
</script>

<template>
    <Head :title="fullVehicleName" />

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
                            href="/vehicles"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <ArrowLeftIcon class="h-5 w-5" />
                        </Link>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ fullVehicleName }}
                            </h1>
                            <p class="mt-1 text-sm text-gray-600">
                                Placas: {{ vehicle.plate }}
                                <span v-if="vehicle.vin" class="ml-3">VIN: {{ vehicle.vin }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-2">
                        <Button
                            @click="createWorkOrder"
                            class="cursor-pointer bg-blue-600 hover:bg-blue-700"
                        >
                            <PlusIcon class="mr-2 h-4 w-4" />
                            Nueva Orden
                        </Button>

                        <Link
                            :href="`/vehicles/${vehicle.id}/edit`"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <EditIcon class="h-4 w-4" />
                            Editar
                        </Link>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="mb-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Órdenes -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Total Órdenes
                            </CardTitle>
                            <WrenchIcon class="h-5 w-5 text-blue-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ stats.total_work_orders }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                {{ stats.pending_work_orders }} pendientes
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Órdenes Completadas -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Completadas
                            </CardTitle>
                            <FileTextIcon class="h-5 w-5 text-green-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ stats.completed_work_orders }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                Servicios realizados
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Total Gastado -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Total Gastado
                            </CardTitle>
                            <DollarSignIcon class="h-5 w-5 text-purple-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ formatCurrency(stats.total_spent) }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                En servicios aprobados
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Último Servicio -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Último Servicio
                            </CardTitle>
                            <ClockIcon class="h-5 w-5 text-orange-600" />
                        </CardHeader>
                        <CardContent>
                            <div v-if="stats.last_service_date" class="text-sm font-bold text-gray-900">
                                {{ formatDateShort(stats.last_service_date) }}
                            </div>
                            <div v-else class="text-sm text-gray-500">
                                Sin servicios
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Columna Principal -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Información del Vehículo -->
                        <Card>
                            <CardHeader>
                                <CardTitle class="flex items-center gap-2">
                                    <CarIcon class="h-5 w-5 text-blue-600" />
                                    Información del Vehículo
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Marca</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.brand }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Modelo</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.model }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Año</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.year }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Placas</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.plate }}</div>
                                    </div>
                                    <div v-if="vehicle.vin">
                                        <div class="text-xs font-medium text-gray-500">VIN</div>
                                        <div class="mt-1 font-mono text-sm font-semibold text-gray-900">{{ vehicle.vin }}</div>
                                    </div>
                                    <div v-if="vehicle.color">
                                        <div class="text-xs font-medium text-gray-500">Color</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.color }}</div>
                                    </div>
                                    <div v-if="vehicle.mileage">
                                        <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                                            <GaugeIcon class="h-4 w-4" />
                                            Kilometraje
                                        </div>
                                        <div class="mt-1 font-semibold text-gray-900">
                                            {{ Number(vehicle.mileage).toLocaleString('es-MX') }} km
                                        </div>
                                    </div>
                                    <div v-if="vehicle.engine">
                                        <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                                            <CogIcon class="h-4 w-4" />
                                            Motor
                                        </div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.engine }}</div>
                                    </div>
                                    <div v-if="vehicle.transmission">
                                        <div class="text-xs font-medium text-gray-500">Transmisión</div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.transmission }}</div>
                                    </div>
                                    <div v-if="vehicle.fuel_type">
                                        <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                                            <FuelIcon class="h-4 w-4" />
                                            Combustible
                                        </div>
                                        <div class="mt-1 font-semibold text-gray-900">{{ vehicle.fuel_type }}</div>
                                    </div>
                                </div>

                                <div v-if="vehicle.notes" class="mt-6 rounded-lg bg-gray-50 p-4">
                                    <div class="mb-2 text-xs font-medium text-gray-500">Notas</div>
                                    <div class="text-sm text-gray-700">{{ vehicle.notes }}</div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Historial de Servicios -->
                        <Card>
                            <CardHeader>
                                <CardTitle class="flex items-center gap-2">
                                    <WrenchIcon class="h-5 w-5 text-blue-600" />
                                    Historial de Servicios
                                </CardTitle>
                                <CardDescription>
                                    Últimas 10 órdenes de trabajo
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div v-if="workOrdersHistory.length === 0" class="py-12 text-center">
                                    <WrenchIcon class="mx-auto h-12 w-12 text-gray-400" />
                                    <p class="mt-2 text-sm text-gray-600">
                                        No hay servicios registrados
                                    </p>
                                    <Button
                                        @click="createWorkOrder"
                                        variant="outline"
                                        class="mt-4 cursor-pointer"
                                    >
                                        <PlusIcon class="mr-2 h-4 w-4" />
                                        Crear Primera Orden
                                    </Button>
                                </div>

                                <div v-else class="space-y-4">
                                    <Link
                                        v-for="order in workOrdersHistory"
                                        :key="order.id"
                                        :href="`/work-orders/${order.id}`"
                                        class="block rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50"
                                    >
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2">
                                                    <div class="font-semibold text-gray-900">
                                                        {{ order.folio }}
                                                    </div>
                                                    <Badge :variant="getStatusConfig(order.status).variant">
                                                        {{ getStatusConfig(order.status).label }}
                                                    </Badge>
                                                    <span
                                                        :class="[
                                                            'rounded-full px-2 py-0.5 text-xs font-semibold',
                                                            getPriorityConfig(order.priority).class,
                                                        ]"
                                                    >
                                                        {{ getPriorityConfig(order.priority).label }}
                                                    </span>
                                                </div>
                                                <div class="mt-2 text-sm text-gray-600">
                                                    {{ order.description }}
                                                </div>
                                                <div class="mt-2 flex items-center gap-4 text-xs text-gray-500">
                                                    <div v-if="order.assigned_to" class="flex items-center gap-1">
                                                        <UserIcon class="h-3 w-3" />
                                                        {{ order.assigned_to.name }}
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <CalendarIcon class="h-3 w-3" />
                                                        {{ formatDateShort(order.created_at) }}
                                                    </div>
                                                    <div v-if="order.items_count > 0" class="flex items-center gap-1">
                                                        <FileTextIcon class="h-3 w-3" />
                                                        {{ order.items_count }} items
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </Link>
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    <!-- Columna Lateral -->
                    <div class="space-y-6">
                        <!-- Propietario -->
                        <Card>
                            <CardHeader>
                                <CardTitle class="flex items-center gap-2">
                                    <UserIcon class="h-5 w-5 text-blue-600" />
                                    Propietario
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-3">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Nombre</div>
                                        <Link
                                            :href="`/clients/${vehicle.client.id}`"
                                            class="mt-1 font-semibold text-blue-600 hover:underline"
                                        >
                                            {{ vehicle.client.name }}
                                        </Link>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Email</div>
                                        <a
                                            :href="`mailto:${vehicle.client.email}`"
                                            class="mt-1 text-sm text-gray-900 hover:underline"
                                        >
                                            {{ vehicle.client.email }}
                                        </a>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Teléfono</div>
                                        <a
                                            :href="`tel:${vehicle.client.phone}`"
                                            class="mt-1 text-sm text-gray-900 hover:underline"
                                        >
                                            {{ vehicle.client.phone }}
                                        </a>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Fechas -->
                        <Card>
                            <CardHeader>
                                <CardTitle class="flex items-center gap-2">
                                    <CalendarIcon class="h-5 w-5 text-blue-600" />
                                    Fechas
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-3">
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Registrado</div>
                                        <div class="mt-1 text-sm text-gray-900">
                                            {{ formatDate(vehicle.created_at) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium text-gray-500">Última Actualización</div>
                                        <div class="mt-1 text-sm text-gray-900">
                                            {{ formatDate(vehicle.updated_at) }}
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>