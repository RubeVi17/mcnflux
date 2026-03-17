<script setup lang="ts">
import { ref } from 'vue'
import { FileTextIcon } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog'

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    workOrderId: {
        type: Number,
        required: true
    }
})

const emit = defineEmits(['close'])

const closeModal = () => {
    emit('close')
}
</script>
<template>
    <Dialog :open="show" @update:open="(val) => !val && closeModal()">
        <DialogContent class="!max-w-4xl top-[5%] translate-y-0 max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <FileTextIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Vista previa de PDF para Orden de Trabajo #{{ workOrderId }}
                </DialogTitle>
            </DialogHeader>

            <iframe
                :src="`/work-orders/${workOrderId}/pdf`"
                class="w-full h-[80vh] border"
            ></iframe>

            <DialogFooter>
                <Button variant="outline" @click="closeModal">Cerrar</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>