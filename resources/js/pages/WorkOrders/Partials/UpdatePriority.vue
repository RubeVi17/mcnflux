<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { FileTextIcon, TriangleAlertIcon } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import Label from '@/components/ui/label/Label.vue'

interface Props {
    show: boolean
    workOrderId: number
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const orderForm = useForm({
    priority: 'low'
})

const handleSubmit = () => {
    orderForm.post(`/work-orders/${props.workOrderId}/priority`, {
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
        <DialogContent class="!max-w-md top-[10%] translate-y-0 max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <TriangleAlertIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Asignar prioridad
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">    
                <div class="overflow-x-auto">
                    <Label for="priority" class="mb-2">
                        Nivel
                    </Label>
                    <Select
                        v-model="orderForm.priority"
                        id="priority"
                        class="w-full cursor-pointer"
                    >
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select a fruit" />
                        </SelectTrigger>
                        <SelectContent>
                        <SelectGroup>
                            <SelectItem value="low" class="cursor-pointer">
                                Baja
                            </SelectItem>
                            <SelectItem value="normal" class="cursor-pointer">
                                Normal
                            </SelectItem>
                            <SelectItem value="high" class="cursor-pointer">
                                Alta
                            </SelectItem>
                            <SelectItem value="urgent" class="cursor-pointer">
                                Urgente
                            </SelectItem>
                        </SelectGroup>
                        </SelectContent>
                    </Select>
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
                        <FileTextIcon v-if="!orderForm.processing" class="h-4 w-4" />
                        {{ orderForm.processing ? 'Guardando...' : 'Guardar' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>