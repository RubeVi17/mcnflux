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
import Label from '@/components/ui/label/Label.vue'
import { Textarea } from '@/components/ui/textarea'

interface Props {
    show: boolean
    workOrderId: number
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const orderForm = useForm({
    diagnosis: '',
})

const handleSubmit = () => {
    orderForm.post(`/work-orders/${props.workOrderId}/diagnosis`, {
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
                        <WrenchIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Agregar Diagnóstico a Orden de Trabajo
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <Label for="diagnosis">Diagnóstico</Label>
                        <Textarea
                            id="diagnosis"
                            v-model="orderForm.diagnosis"
                            placeholder="Describe el diagnóstico del vehículo..."
                            required
                            :error="orderForm.errors.diagnosis"
                        />
                        <p v-if="orderForm.errors.diagnosis" class="text-sm text-red-600">
                            {{ orderForm.errors.diagnosis }}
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
                        <WrenchIcon v-if="!orderForm.processing" class="h-4 w-4" />
                        {{ orderForm.processing ? 'Guardando...' : 'Agregar Diagnóstico' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>