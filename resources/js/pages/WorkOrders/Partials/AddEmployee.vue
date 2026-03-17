<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { WrenchIcon, UserPlusIcon } from 'lucide-vue-next'
import EmployeeComboboxServerSide from '@/components/EmployeeComboboxServerSide.vue'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'

interface Props {
    show: boolean
    workOrderId: number
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const orderForm = useForm({
    employee_id: 0,
})

const handleSubmit = () => {
    orderForm.post(`/work-orders/${props.workOrderId}/employees/add`, {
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
        <DialogContent class="max-w-2xl top-[10%] translate-y-0 max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <UserPlusIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Agregar Empleado a Orden de Trabajo
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <EmployeeComboboxServerSide
                            v-model="orderForm.employee_id"
                            placeholder="Selecciona un empleado..."
                            required
                            :error="orderForm.errors.employee_id"
                        />
                        <p v-if="orderForm.errors.employee_id" class="text-sm text-red-600">
                            {{ orderForm.errors.employee_id }}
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
                        {{ orderForm.processing ? 'Guardando...' : 'Agregar Empleado' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>