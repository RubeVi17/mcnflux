<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core'
import { SearchIcon, UserIcon, XIcon } from 'lucide-vue-next';
import { watch, ref } from 'vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import NewClient from './Partials/NewClient.vue';

interface Props {
    clients: {
        data: Array<{
            id: number;
            name: string;
            email: string;
            phone: string;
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
const newClientModal = ref(false);

const performSearch = useDebounceFn((query: string) => {
    router.get('/clients', 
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

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Clientes',
        href: '/clients',
    }
]
</script>
<template>
    <Head title="Clientes" />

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
                            <UserIcon class="mr-2 inline" :size="32" />
                            Clientes
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Visualiza y gestiona los clientes
                        </p>
                    </div>
                    <Button
                        @click="newClientModal = true"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-blue-700"
                    >
                        ➕ Nuevo Cliente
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
                        {{ clients.total }} resultado{{ clients.total !== 1 ? 's' : '' }}
                    </div>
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
                                        ID
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Nombre
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Correo electrónico
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Telefono
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">                                
                                <tr v-if="!clients.data || clients.data.length === 0">
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="text-gray-500">
                                            <SearchIcon class="mx-auto h-12 w-12 text-gray-400 mb-3" />
                                            <p class="text-sm font-medium">
                                                {{ searchQuery ? 'No se encontraron clientes' : 'No hay clientes registrados' }}
                                            </p>
                                            <p v-if="searchQuery" class="text-xs mt-1">
                                                Intenta con otros términos de búsqueda
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="client in clients.data"
                                    :key="client.id"
                                    class="transition-colors hover:bg-gray-50"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="text-sm font-bold text-gray-900"
                                        >
                                            {{ client.id }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">
                                            {{ client.name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">
                                            {{ client.email }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">
                                            {{ client.phone }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <Link
                                            :href="`/clients/${client.id}`"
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
                <div
                    v-if="clients?.links && clients.links.length > 0"
                    class="flex items-center justify-between border-t border-gray-200 pt-4"
                >
                    <div class="text-sm text-gray-600">
                        Mostrando {{ clients.from }} a {{ clients.to }} de
                        {{ clients.total }} sesiones
                    </div>

                    <div class="flex gap-2">
                        <template
                            v-for="link in clients.links.slice(1, -1)"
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
        <NewClient
            v-model:open="newClientModal"
            :show="newClientModal"
            @close="newClientModal = false"
        />
    </AppLayout>
</template>