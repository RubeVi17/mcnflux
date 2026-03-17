<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CarIcon, UserIcon } from 'lucide-vue-next';
import { ref } from 'vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import NewVehicle from './Partials/NewVehicle.vue';

interface Props {
    client: {
        id: number;
        name: string;
        email: string;
        phone: string;        
        vehicles: Array<{
            id: number;
            brand: string;
            model: string;
            plate: string;
            vin: string;
        }>;
    },
    flash?: {
        type: string;
        title: string;
        message: string;
    },
}

const props = defineProps<Props>();
const newVehicleModal = ref(false);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Clientes',
        href: '/clients',
    },
    {
        title: props.client.name,
        href: `/clients/${props.client.id}`,
    }
]
</script>
<template>
    <Head :title="client.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
         <div class="py-6 lg:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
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

                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <UserIcon class="w-12 h-12 text-gray-500" />
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">{{ client.name }}</h2>
                            <p class="text-sm text-gray-500">{{ client.email }}</p>
                            <p class="text-sm text-gray-500">{{ client.phone }}</p>
                        </div>
                    </div>
                </div>
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">
                            <CarIcon class="mr-2 inline" :size="32" />
                            Vehiculos
                        </h3>
                    </div>
                    <Button
                        @click="newVehicleModal = true"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-blue-700"
                    >
                        ➕ Nuevo Vehiculo
                    </Button>
                </div>        
                <div
                    class="rounded-lg border border-gray-200 bg-white shadow-sm"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b border-gray-200 bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Marca
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Modelo
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Placas / VIN
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr
                                    v-for="vehicle in client.vehicles"
                                    :key="vehicle.id"
                                    class="transition-colors hover:bg-gray-50"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="text-sm font-bold text-gray-900"
                                        >
                                            {{ vehicle.brand }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">
                                            {{ vehicle.model }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">
                                            {{ vehicle.plate }} / {{ vehicle.vin }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <Link
                                            :href="`/vehicles/${vehicle.id}`"
                                            class="text-sm font-medium text-blue-600 hover:text-blue-900"
                                        >
                                            Ver →
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                    
            </div>
        </div>
        <NewVehicle
            v-model:open="newVehicleModal"
            :client-id="client.id"
            :show="newVehicleModal"
            @close="newVehicleModal = false"
        />
    </AppLayout>
</template>
