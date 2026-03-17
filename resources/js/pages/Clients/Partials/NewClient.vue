<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { Check, ChevronsUpDown, XIcon, CarIcon, PaletteIcon, GaugeIcon, WrenchIcon, UserIcon, MailIcon, PhoneIcon } from 'lucide-vue-next'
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

const clientForm = useForm({
    name: '',
    email: '',
    phone: '',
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
const openYear = ref(false)

const handleSubmit = () => {
    clientForm.post(`/clients/create`, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close')
            clientForm.reset()
        },
    })
}

const handleClose = () => {
    emit('close')
    clientForm.reset()
    clientForm.clearErrors()
}
</script>

<template>
    <Dialog :open="show" @update:open="(val) => !val && handleClose()">
        <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <UserIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Nuevo Cliente
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Sección: Información del Vehículo -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="name" class="flex items-center gap-2">
                            <UserIcon class="h-4 w-4" />
                            Nombre Completo *
                        </label>
                        <Input
                            id="name"
                            v-model="clientForm.name"
                            type="text"
                            placeholder="Ingresa el nombre completo del cliente"
                            required
                            autocomplete="false"
                            :class="{ 'border-red-500': clientForm.errors.name }"
                        />
                    </div>

                    <!-- Modelo -->
                    <div class="space-y-2">
                        <label for="email" class="flex items-center gap-2">
                            <MailIcon class="h-4 w-4" />
                            Correo Electrónico
                        </label>
                        <Input
                            id="email"
                            v-model="clientForm.email"
                            type="email"
                            autocomplete="false"
                            placeholder="Ingresa el correo electrónico del cliente"
                            :class="{ 'border-red-500': clientForm.errors.email }"
                        />
                    </div>

                    <!-- Año -->
                    <div class="space-y-2">
                        <label for="phone" class="flex items-center gap-2">
                            <PhoneIcon class="h-4 w-4" />
                            Teléfono
                        </label>
                        <Input
                            id="phone"
                            v-model="clientForm.phone"
                            type="text"
                            autocomplete="false"
                            placeholder="Ingresa el número de teléfono del cliente"
                            :class="{ 'border-red-500': clientForm.errors.phone }"
                        />
                        <p v-if="clientForm.errors.phone" class="text-sm text-red-600">
                            {{ clientForm.errors.phone }}
                        </p>
                    </div>
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        class="cursor-pointer"
                        variant="outline"
                        @click="handleClose"
                        :disabled="clientForm.processing"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="submit"
                        :disabled="clientForm.processing"
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                    >
                        <WrenchIcon v-if="!clientForm.processing" class="h-4 w-4" />
                        {{ clientForm.processing ? 'Guardando...' : 'Registrar Cliente' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>