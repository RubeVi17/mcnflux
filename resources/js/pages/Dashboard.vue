<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
    TrendingUpIcon,
    TrendingDownIcon,
    WrenchIcon,
    FileTextIcon,
    UsersIcon,
    CarIcon,
    DollarSignIcon,
    AlertCircleIcon,
    ClockIcon,
    CheckCircleIcon,
} from 'lucide-vue-next'
import AppLayout from '@/layouts/AppLayout.vue'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { BreadcrumbItem } from '@/types'

interface Props {
    metrics: {
        workOrders: {
            total: number
            active: number
            completed: number
            pending: number
        }
        quotations: {
            total: number
            pending: number
            approved: number
            approval_rate: number
        }
        clients: {
            total: number
            new_this_month: number
        }
        vehicles: {
            total: number
        }
        revenue: {
            total: number
            this_month: number
            last_month: number
            growth: number
        }
    }
    charts: {
        workOrdersByStatus: Array<{
            status: string
            count: number
            label: string
        }>
        revenueByDay: Array<{
            date: string
            total: number
        }>
        workOrdersByMonth: Array<{
            month: number
            year: number
            count: number
            label: string
        }>
    }
    lists: {
        topClients: Array<{
            id: number
            name: string
            work_orders_count: number
        }>
        urgentWorkOrders: Array<{
            id: number
            folio: string
            client_name: string
            vehicle_info: string
            status: string
            priority: string
            created_at: string
        }>
        recentPendingQuotations: Array<{
            id: number
            folio: string
            client_name: string
            vehicle_info: string
            total: number
            valid_until: string
            created_at: string
        }>
    }
    filters: {
        period: string
    }
}

const props = defineProps<Props>()

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
    }).format(amount)
}

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('es-MX', {
        day: '2-digit',
        month: 'short',
    })
}

const getStatusColor = (status: string) => {
    const colors = {
        pending: 'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
    }
    return colors[status] || 'bg-gray-100 text-gray-800'
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    }
]
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="py-6 lg:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Vista general de MECHANIFLUX
                    </p>
                </div>

                <!-- Métricas principales -->
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Órdenes Activas -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Órdenes Activas
                            </CardTitle>
                            <WrenchIcon class="h-5 w-5 text-blue-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ metrics.workOrders.active }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                {{ metrics.workOrders.pending }} pendientes
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Cotizaciones Pendientes -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Cotizaciones Pendientes
                            </CardTitle>
                            <FileTextIcon class="h-5 w-5 text-yellow-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ metrics.quotations.pending }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                {{ metrics.quotations.approval_rate }}% tasa de aprobación
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Clientes -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Total Clientes
                            </CardTitle>
                            <UsersIcon class="h-5 w-5 text-green-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ metrics.clients.total }}
                            </div>
                            <p class="mt-1 text-xs text-gray-600">
                                +{{ metrics.clients.new_this_month }} este mes
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Ingresos del mes -->
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-600">
                                Ingresos del Mes
                            </CardTitle>
                            <DollarSignIcon class="h-5 w-5 text-purple-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold text-gray-900">
                                {{ formatCurrency(metrics.revenue.this_month) }}
                            </div>
                            <div class="mt-1 flex items-center text-xs">
                                <TrendingUpIcon
                                    v-if="metrics.revenue.growth > 0"
                                    class="mr-1 h-4 w-4 text-green-600"
                                />
                                <TrendingDownIcon
                                    v-else
                                    class="mr-1 h-4 w-4 text-red-600"
                                />
                                <span
                                    :class="metrics.revenue.growth > 0 ? 'text-green-600' : 'text-red-600'"
                                >
                                    {{ metrics.revenue.growth > 0 ? '+' : '' }}{{ metrics.revenue.growth }}%
                                </span>
                                <span class="ml-1 text-gray-600">vs mes anterior</span>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Contenido principal -->
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <!-- Órdenes Urgentes -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <AlertCircleIcon class="h-5 w-5 text-red-600" />
                                Órdenes Urgentes
                            </CardTitle>
                            <CardDescription>
                                Órdenes pendientes o en progreso con prioridad alta
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="lists.urgentWorkOrders.length === 0" class="py-8 text-center text-sm text-gray-500">
                                No hay órdenes urgentes
                            </div>
                            <div v-else class="space-y-4">
                                <Link
                                    v-for="order in lists.urgentWorkOrders"
                                    :key="order.id"
                                    :href="`/work-orders/${order.id}`"
                                    class="block rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900">
                                                {{ order.folio }}
                                            </div>
                                            <div class="mt-1 text-sm text-gray-600">
                                                {{ order.client_name }} - {{ order.vehicle_info }}
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'rounded-full px-2 py-1 text-xs font-semibold',
                                                getStatusColor(order.status),
                                            ]"
                                        >
                                            {{ order.status }}
                                        </span>
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        {{ formatDate(order.created_at) }}
                                    </div>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Cotizaciones Pendientes Recientes -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <ClockIcon class="h-5 w-5 text-yellow-600" />
                                Cotizaciones Pendientes
                            </CardTitle>
                            <CardDescription>
                                Últimas cotizaciones esperando aprobación
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="lists.recentPendingQuotations.length === 0" class="py-8 text-center text-sm text-gray-500">
                                No hay cotizaciones pendientes
                            </div>
                            <div v-else class="space-y-4">
                                <Link
                                    v-for="quotation in lists.recentPendingQuotations"
                                    :key="quotation.id"
                                    :href="`/quotations/${quotation.id}`"
                                    class="block rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900">
                                                {{ quotation.folio }}
                                            </div>
                                            <div class="mt-1 text-sm text-gray-600">
                                                {{ quotation.client_name }} - {{ quotation.vehicle_info }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-semibold text-blue-600">
                                                {{ formatCurrency(quotation.total) }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                Vence: {{ formatDate(quotation.valid_until) }}
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Top Clientes -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <UsersIcon class="h-5 w-5 text-green-600" />
                                Top Clientes
                            </CardTitle>
                            <CardDescription>
                                Clientes con más órdenes de trabajo
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="lists.topClients.length === 0" class="py-8 text-center text-sm text-gray-500">
                                No hay datos disponibles
                            </div>
                            <div v-else class="space-y-3">
                                <div
                                    v-for="(client, index) in lists.topClients"
                                    :key="client.id"
                                    class="flex items-center justify-between"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">
                                            {{ index + 1 }}
                                        </div>
                                        <div class="font-medium text-gray-900">
                                            {{ client.name }}
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        {{ client.work_orders_count }} órdenes
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Resumen de Órdenes por Estado -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <CheckCircleIcon class="h-5 w-5 text-blue-600" />
                                Órdenes por Estado
                            </CardTitle>
                            <CardDescription>
                                Distribución de órdenes en los últimos {{ filters.period }} días
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-3">
                                <div
                                    v-for="item in charts.workOrdersByStatus"
                                    :key="item.status"
                                    class="flex items-center justify-between"
                                >
                                    <div class="flex items-center gap-3">
                                        <span
                                            :class="[
                                                'inline-block h-3 w-3 rounded-full',
                                                getStatusColor(item.status),
                                            ]"
                                        ></span>
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ item.label }}
                                        </span>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ item.count }}
                                    </span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>