<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { Check, ChevronsUpDown, XIcon, CarIcon, PaletteIcon, GaugeIcon, WrenchIcon, UserIcon } from 'lucide-vue-next'
import { ref, computed } from 'vue'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover'
import { cn } from '@/lib/utils'
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command'
import ClientComboboxServerSide from '@/components/ClientComboboxServerSide.vue'
import ClientVehicleComboboxServerSide from '@/components/ClientVehicleComboboxServerSide.vue'

interface Props {
    show: boolean
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const orderForm = useForm({
    client_id: 0,
    client_vehicle_id: 0,
    description: '',
    mileage: 0,
    descriptionFull: '',
})

// Trabajos
const orderJobs = [
    { id: 1, name: 'Revisión General' },
    { id: 2, name: 'Cambio de Aceite' },
    { id: 3, name: 'Cambio de Filtros' },
    { id: 4, name: 'Inspección de Frenos' },
    { id: 5, name: 'Alineación y Balanceo' },
    { id: 6, name: 'Reemplazo de Neumáticos' },
    { id: 7, name: 'Otro' }
]

// Estados para los comboboxes
const openModel = ref(false)
const openYear = ref(false)
const searchModel = ref('')

const handleSubmit = () => {
    orderForm.post(`/work-orders/create`, {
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
        <DialogContent class="max-w-2xl max-h-[90vh] translate-y-0 top-[10%] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <WrenchIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Nueva Orden de Trabajo
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Sección: Información del Vehículo -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2 border-b pb-2">
                        <UserIcon class="h-4 w-4 text-gray-600" />
                        Información del Cliente y Vehículo
                    </h3>

                    <!-- Marca -->
                    <div class="space-y-2">
                        <ClientComboboxServerSide
                            v-model="orderForm.client_id"
                            placeholder="Selecciona un cliente..."
                            required
                            :error="orderForm.errors.client_id"
                        />
                        <p v-if="orderForm.errors.client_id" class="text-sm text-red-600">
                            {{ orderForm.errors.client_id }}
                        </p>
                    </div>

                    <!-- Modelo -->
                    <div class="space-y-2">
                        <ClientVehicleComboboxServerSide
                            v-model="orderForm.client_vehicle_id"
                            :clientId="orderForm.client_id"
                            placeholder="Selecciona un vehículo..."
                            :disabled="!orderForm.client_id"
                            required
                            :error="orderForm.errors.client_vehicle_id"
                        />
                        <p v-if="orderForm.errors.client_id" class="text-sm text-red-600">
                            {{ orderForm.errors.client_id }}
                        </p>
                        <p v-if="orderForm.errors.client_vehicle_id" class="text-sm text-red-600">
                            {{ orderForm.errors.client_vehicle_id }}
                        </p>
                    </div>

                    <!-- Año -->
                    <div class="space-y-2">
                        <Label for="year">Trabajo a realizar</Label>
                        <Popover v-model:open="openYear" :disabled="!orderForm.client_vehicle_id">
                            <PopoverTrigger as-child>
                                <Button
                                    variant="outline"
                                    role="combobox"
                                    :aria-expanded="openYear"
                                    :disabled="!orderForm.client_vehicle_id"
                                    class="w-full justify-between"
                                    :class="{ 'border-red-500': orderForm.errors.description }"
                                >
                                    {{ orderForm.description || 'Selecciona un trabajo' }}
                                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-full p-0">
                                <Command>
                                    <CommandList class="max-h-[200px]">
                                        <CommandGroup>
                                            <CommandItem
                                                v-for="job in orderJobs"
                                                :key="job.id"
                                                :value="job.name.toString()"
                                                @select="() => { orderForm.description = job.name; openYear = false;  }"
                                            >
                                                <Check
                                                    :class="cn(
                                                        'mr-2 h-4 w-4',
                                                        orderForm.description === job.name ? 'opacity-100' : 'opacity-0'
                                                    )"
                                                />
                                                {{ job.name }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <p v-if="orderForm.errors.description" class="text-sm text-red-600">
                            {{ orderForm.errors.description }}
                        </p>
                    </div>
                    <div class="space-y-2" ref="descriptionField" v-show="orderForm.description === 'Otro'">
                        <Input
                            id="description"
                            v-model="orderForm.descriptionFull"
                            type="text"
                            placeholder="Descripción del trabajo a realizar"
                            class="pr-12"
                        />
                    </div>
                    <div class="space-y-2">
                        <Label for="mileage" class="flex items-center gap-2">
                            <GaugeIcon class="h-4 w-4" />
                            Kilometraje *
                        </Label>
                        <div class="relative">
                            <Input
                                id="mileage"
                                v-model.number="orderForm.mileage"
                                type="number"
                                min="0"
                                step="1"
                                placeholder="0"
                                class="pr-12"
                            />
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                                km
                            </span>
                        </div>
                        <p v-if="orderForm.errors.mileage" class="text-sm text-red-600">
                            {{ orderForm.errors.mileage }}
                        </p>
                    </div>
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
                        <WrenchIcon v-if="!orderForm.processing" class="mr-2 h-4 w-4" />
                        {{ orderForm.processing ? 'Guardando...' : 'Registrar Orden' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>