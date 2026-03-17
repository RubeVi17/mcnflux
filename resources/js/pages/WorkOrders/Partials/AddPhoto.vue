<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { 
    ImageIcon, 
    FileTextIcon, 
    CameraIcon, 
    XIcon, 
    UploadIcon,
    Loader2
} from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/components/ui/dialog'
import { Label } from '@/components/ui/label'
import { 
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

interface Props {
    show: boolean
    workOrderId: number
}

const props = defineProps<Props>()
const emit = defineEmits<{
    close: []
}>()

const fileInput = ref<HTMLInputElement>()
const selectedFiles = ref<Array<{
    file: File
    preview: string
    type: 'before' | 'during' | 'after'
}>>([])
const isUploading = ref(false)
const uploadProgress = ref(0)

// Manejar selección de archivos desde input
const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement
    if (target.files) {
        addFiles(target.files)
    }
}

// Manejar drop de archivos
const handleDrop = (event: DragEvent) => {
    event.preventDefault()
    if (event.dataTransfer?.files) {
        addFiles(event.dataTransfer.files)
    }
}

const handleDragOver = (event: DragEvent) => {
    event.preventDefault()
}

// Agregar archivos a la lista
const addFiles = (files: FileList) => {
    Array.from(files).forEach((file) => {
        // Validar que sea imagen y menor a 5MB
        if (file.type.startsWith('image/') && file.size <= 5 * 1024 * 1024) {
            selectedFiles.value.push({
                file,
                preview: URL.createObjectURL(file),
                type: 'before', // Default
            })
        } else if (file.size > 5 * 1024 * 1024) {
            alert(`${file.name} excede el tamaño máximo de 5MB`)
        } else {
            alert(`${file.name} no es una imagen válida`)
        }
    })
}

// Remover archivo de la lista
const removeFile = (index: number) => {
    URL.revokeObjectURL(selectedFiles.value[index].preview)
    selectedFiles.value.splice(index, 1)
}

// Cambiar tipo de foto
const updatePhotoType = (index: number, type: 'before' | 'during' | 'after') => {
    selectedFiles.value[index].type = type
}

// Enviar formulario
const handleSubmit = () => {
    if (selectedFiles.value.length === 0) {
        alert('Selecciona al menos una foto')
        return
    }

    isUploading.value = true

    const formData = new FormData()
    selectedFiles.value.forEach((photo, index) => {
        formData.append(`photos[${index}][file]`, photo.file)
        formData.append(`photos[${index}][type]`, photo.type)
    })

    router.post(
        `/work-orders/${props.workOrderId}/photos`,
        formData,
        {
            onProgress: (progress) => {
                if (progress && typeof progress.loaded === 'number' && typeof progress.total === 'number' && progress.total > 0) {
                    uploadProgress.value = Math.round((progress.loaded / progress.total) * 100)
                }
            },
            onSuccess: () => {
                handleClose()
            },
            onError: (errors) => {
                console.error('Error al subir fotos:', errors)
            },
            onFinish: () => {
                isUploading.value = false
            },
        }
    )
}

// Cerrar modal y limpiar
const handleClose = () => {
    selectedFiles.value.forEach(photo => URL.revokeObjectURL(photo.preview))
    selectedFiles.value = []
    isUploading.value = false
    emit('close')
}

// Abrir selector de archivos
const openFileDialog = () => {
    fileInput.value?.click()
}
</script>

<template>
    <Dialog :open="show" @update:open="(val) => !val && handleClose()">
        <DialogContent class="!max-w-3xl top-[10%] translate-y-0 max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <ImageIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Agregar Fotos
                </DialogTitle>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">    
                <!-- Dropzone -->
                <div 
                    @drop="handleDrop"
                    @dragover="handleDragOver"
                    @click="openFileDialog"
                    class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-500 hover:bg-blue-50/50 transition-all cursor-pointer"
                    :class="{ 'border-blue-500 bg-blue-50': selectedFiles.length > 0 }"
                >
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/*"
                        multiple
                        @change="handleFileSelect"
                        class="hidden"
                    />
                    
                    <div class="flex flex-col items-center gap-3">
                        <div class="rounded-full bg-blue-100 p-4">
                            <CameraIcon class="h-8 w-8 text-blue-600" />
                        </div>
                        <div>
                            <p class="text-base font-medium text-gray-700">
                                Arrastra fotos aquí o haz clic para seleccionar
                            </p>
                            <p class="text-sm text-gray-500 mt-1">
                                PNG, JPG, WebP (máx. 5MB cada una)
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="cursor-pointer mt-2"
                            @click.stop="openFileDialog"
                        >
                            <UploadIcon class="h-4 w-4 mr-2" />
                            Seleccionar Archivos
                        </Button>
                    </div>
                </div>

                <!-- Preview de fotos seleccionadas -->
                <div v-if="selectedFiles.length > 0" class="space-y-4">
                    <div class="flex items-center justify-between">
                        <Label class="text-base font-semibold">
                            Fotos Seleccionadas ({{ selectedFiles.length }})
                        </Label>
                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            @click="selectedFiles = []"
                            class="text-red-600 hover:text-red-700 hover:bg-red-50"
                        >
                            <XIcon class="h-4 w-4 mr-1" />
                            Limpiar Todo
                        </Button>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div
                            v-for="(photo, index) in selectedFiles"
                            :key="index"
                            class="relative group border border-gray-200 rounded-lg overflow-hidden bg-white"
                        >
                            <!-- Imagen Preview -->
                            <div class="aspect-square relative overflow-hidden bg-gray-100">
                                <img
                                    :src="photo.preview"
                                    :alt="`Foto ${index + 1}`"
                                    class="w-full h-full object-cover"
                                />
                                
                                <!-- Botón eliminar -->
                                <button
                                    type="button"
                                    @click="removeFile(index)"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity shadow-lg hover:bg-red-600"
                                >
                                    <XIcon class="h-4 w-4" />
                                </button>

                                <!-- Tamaño del archivo -->
                                <div class="absolute bottom-2 left-2 bg-black/60 text-white text-xs px-2 py-1 rounded">
                                    {{ (photo.file.size / 1024).toFixed(0) }} KB
                                </div>
                            </div>

                            <!-- Selector de tipo -->
                            <div class="p-3 space-y-2">
                                <Label class="text-xs font-medium text-gray-600">
                                    Tipo de Foto
                                </Label>
                                <Select
                                    :model-value="photo.type"
                                    @update:model-value="(value) => updatePhotoType(index, value as 'before' | 'during' | 'after')"
                                >
                                    <SelectTrigger class="w-full">
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="before">
                                            📷 Antes
                                        </SelectItem>
                                        <SelectItem value="during">
                                            🔧 Durante
                                        </SelectItem>
                                        <SelectItem value="after">
                                            ✅ Después
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mensaje si no hay fotos -->
                <div 
                    v-else 
                    class="text-center py-6 text-gray-500 text-sm"
                >
                    No hay fotos seleccionadas
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="handleClose"
                        :disabled="isUploading"
                        class="cursor-pointer"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="submit"
                        :disabled="isUploading || selectedFiles.length === 0"
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                    >
                        <Loader2 v-if="isUploading" class="h-4 w-4 mr-2 animate-spin" />
                        <ImageIcon v-else class="h-4 w-4 mr-2" />
                        {{ isUploading ? 'Subiendo...' : `Subir ${selectedFiles.length} Foto${selectedFiles.length !== 1 ? 's' : ''}` }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>