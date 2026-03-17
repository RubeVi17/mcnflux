<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { XIcon, ChevronLeftIcon, ChevronRightIcon, DownloadIcon } from 'lucide-vue-next'
import {
    Dialog,
    DialogContent,
    DialogOverlay,
} from '@/components/ui/dialog'

interface Photo {
    id: number
    url: string
    name: string
    type: string
    custom_properties: {
        type: 'before' | 'during' | 'after'
    }
    created_at: string
}

interface Props {
    photos: Photo[]
    initialPhotoId?: number | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
    close: []
}>()

const open = ref(false)
const currentIndex = ref(0)

// Computed para la foto actual
const currentPhoto = computed(() => props.photos[currentIndex.value])

// Computed para verificar si hay navegación
const hasNext = computed(() => currentIndex.value < props.photos.length - 1)
const hasPrev = computed(() => currentIndex.value > 0)

// Navegar entre fotos
const nextPhoto = () => {
    if (hasNext.value) {
        currentIndex.value++
    }
}

const prevPhoto = () => {
    if (hasPrev.value) {
        currentIndex.value--
    }
}

// Manejar teclado
const handleKeydown = (e: KeyboardEvent) => {
    if (!open.value) return
    
    if (e.key === 'ArrowRight') nextPhoto()
    if (e.key === 'ArrowLeft') prevPhoto()
    if (e.key === 'Escape') close()
}

// Abrir modal
const show = (photoId?: number) => {
    if (photoId) {
        const index = props.photos.findIndex(p => p.id === photoId)
        currentIndex.value = index !== -1 ? index : 0
    }
    open.value = true
}

// Cerrar modal
const close = () => {
    open.value = false
    emit('close')
}

// Descargar imagen
const downloadImage = () => {
    const link = document.createElement('a')
    link.href = currentPhoto.value.url
    link.download = currentPhoto.value.name || `foto-${currentPhoto.value.id}.jpg`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
}

// Obtener label del tipo
const getTypeLabel = (type: string) => {
    const labels = {
        before: 'Antes',
        during: 'Durante',
        after: 'Después',
    }
    return labels[type] || type
}

// Watch para el initialPhotoId
watch(() => props.initialPhotoId, (photoId) => {
    if (photoId) {
        show(photoId)
    }
}, { immediate: true })

// Agregar listener de teclado
watch(open, (isOpen) => {
    if (isOpen) {
        window.addEventListener('keydown', handleKeydown)
    } else {
        window.removeEventListener('keydown', handleKeydown)
    }
})

// Exponer el método show para uso externo
defineExpose({
    show,
    close,
})
</script>

<template>
    <Dialog v-model:open="open">
        <DialogOverlay class="bg-black/90" />
        <DialogContent class="max-w-[95vw] max-h-[95vh] w-auto h-auto p-0 border-0 bg-transparent shadow-none items-center justify-center">
            <div class="relative flex items-center justify-center">
                <!-- Cerrar -->
                <button
                    @click="close"
                    class="absolute top-4 right-4 z-50 rounded-full bg-black/50 p-2 text-white transition-colors hover:bg-black/70"
                >
                    <XIcon class="h-6 w-6" />
                </button>

                <!-- Descargar -->
                <button
                    @click="downloadImage"
                    class="absolute top-4 right-16 z-50 rounded-full bg-black/50 p-2 text-white transition-colors hover:bg-black/70"
                >
                    <DownloadIcon class="h-6 w-6" />
                </button>

                <!-- Navegación Izquierda -->
                <button
                    v-if="hasPrev"
                    @click="prevPhoto"
                    class="absolute left-4 z-50 rounded-full bg-black/50 p-3 text-white transition-colors hover:bg-black/70"
                >
                    <ChevronLeftIcon class="h-8 w-8" />
                </button>

                <!-- Imagen -->
                <div class="flex flex-col items-center gap-4 p-8">
                    <img
                        :src="currentPhoto.url"
                        :alt="currentPhoto.name"
                        class="max-h-[80vh] max-w-[90vw] rounded-lg object-contain shadow-2xl"
                    />

                    <!-- Info de la foto -->
                    <div class="rounded-lg bg-black/50 px-6 py-3 text-center backdrop-blur-sm">
                        <div class="text-sm font-medium text-white">
                            <span
                                :class="[
                                    'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                    currentPhoto.custom_properties.type === 'before'
                                        ? 'bg-yellow-100 text-yellow-800'
                                        : currentPhoto.custom_properties.type === 'during'
                                        ? 'bg-blue-100 text-blue-800'
                                        : 'bg-green-100 text-green-800',
                                ]"
                            >
                                {{ getTypeLabel(currentPhoto.custom_properties.type) }}
                            </span>
                        </div>
                        <div class="mt-2 text-xs text-gray-300">
                            Foto {{ currentIndex + 1 }} de {{ photos.length }}
                        </div>
                    </div>
                </div>

                <!-- Navegación Derecha -->
                <button
                    v-if="hasNext"
                    @click="nextPhoto"
                    class="absolute right-4 z-50 rounded-full bg-black/50 p-3 text-white transition-colors hover:bg-black/70"
                >
                    <ChevronRightIcon class="h-8 w-8" />
                </button>
            </div>
        </DialogContent>
    </Dialog>
</template>