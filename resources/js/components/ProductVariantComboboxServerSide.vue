<script setup lang="ts">
import { useDebounceFn } from '@vueuse/core'
import { Check, ChevronsUpDown, SearchIcon, Loader2 } from 'lucide-vue-next'
import { ref, watch, onMounted } from 'vue'
import { Button } from '@/components/ui/button'
import {
    Command
} from '@/components/ui/command'
import { Label } from '@/components/ui/label'
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover'
import { cn } from '@/lib/utils'

interface Product {
    id: number
    sku: string
    name: string
    unity_code: string
    unity_name: string
    price: number
    description: string
}

interface Props {
    modelValue: number | null
    initialProduct?: Product | null 
    label?: string
    placeholder?: string
    error?: string
    required?: boolean
    disabled?: boolean
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Producto',
    placeholder: 'Buscar producto...',
    initialProduct: null,
    required: false,
    disabled: false,
})

const emit = defineEmits<{
    'update:modelValue': [value: number | null]
    'selectProduct': [product: Product | null]
}>()

const open = ref(false)
const searchQuery = ref('')
const searchResults = ref<Product[]>([])
const isSearching = ref(false)
const selectedProduct = ref<Product | null>(null)

onMounted(() => {
    if (props.initialProduct) {
        selectedProduct.value = props.initialProduct
        emit('update:modelValue', props.initialProduct.id)
    }
})


const openSearch = () => {
    if(!searchResults.value.length) {
        searchProducts('')
    }
    open.value = true
}

// Buscar productos en el servidor
const searchProducts = useDebounceFn(async (query: string) => {
    isSearching.value = true

    try {
        const response = await fetch(`/products/search?q=${encodeURIComponent(query)}&limit=50`)
        const data = await response.json()
        searchResults.value = data.productVariants || []
    } catch (error) {
        console.error('Error searching products:', error)
        searchResults.value = []
    } finally {
        isSearching.value = false
    }
}, 300)

watch(searchQuery, (newQuery) => {
    searchProducts(newQuery)
})

const selectProduct = (product: any) => {
    emit('update:modelValue', product.id)
    emit('selectProduct', product)
    selectedProduct.value = product
    open.value = false
    searchQuery.value = ''
}

const clearSelection = () => {
    emit('update:modelValue', null)
    emit('selectProduct', null)
    selectedProduct.value = null
}
</script>

<template>
    <div class="space-y-2">
        <Label v-if="label">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </Label>

        <Popover v-model:open="open">
            <PopoverTrigger as-child>
                <Button
                    variant="outline"
                    role="combobox"
                    :aria-expanded="open"
                    :disabled="disabled"
                    class="w-full justify-between"
                    :class="{ 'border-red-500': error }"
                    @click="openSearch"
                >
                    <span v-if="selectedProduct" class="flex items-center gap-2 truncate">
                        <span class="truncate">{{ selectedProduct.sku }} - {{ selectedProduct.name }}</span>
                    </span>
                    <span v-else class="text-gray-500">
                        {{ placeholder }}
                    </span>
                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                </Button>
            </PopoverTrigger>

            <PopoverContent class="w-[400px] p-0">
                <Command should-filter={false}>
                    <div class="flex items-center border-b px-3">
                        <SearchIcon class="mr-2 h-4 w-4 shrink-0 opacity-50" />
                        <input
                            v-model="searchQuery"
                            placeholder="Buscar por nombre, email o teléfono..."
                            class="flex h-10 w-full rounded-md bg-transparent py-3 text-sm outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50"
                        />
                    </div>
                    
                    <div class="max-h-[300px] overflow-y-auto p-1">
                        <!-- Loading -->
                        <div v-if="isSearching" class="flex items-center justify-center p-4">
                            <Loader2 class="h-4 w-4 animate-spin mr-2" />
                            <span class="text-sm text-gray-500">Buscando...</span>
                        </div>

                        <!-- Empty - sin resultados -->
                        <div v-else-if="searchResults.length === 0" class="p-4 text-center text-sm text-gray-500">
                            No se encontraron productos
                        </div>

                        <!-- Resultados -->
                        <div v-else class="space-y-1">
                            <div
                                v-for="product in searchResults"
                                :key="product.id"
                                @click="selectProduct(product)"
                                class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none hover:bg-accent hover:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50"
                            >
                                <Check
                                    :class="cn(
                                        'mr-2 h-4 w-4',
                                        modelValue === product.id ? 'opacity-100' : 'opacity-0'
                                    )"
                                />
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ product.sku }} - {{ product.name }}</span>
                                    <span class="text-xs text-gray-500">{{ product.unity_code }} - {{ product.unity_name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </Command>
            </PopoverContent>
        </Popover>

        <!-- Botón para limpiar -->
        <div v-if="selectedProduct && !required" class="flex items-center gap-2">
            <button
                type="button"
                @click="clearSelection"
                class="text-xs text-gray-500 hover:text-gray-700 underline"
            >
                Limpiar selección
            </button>
        </div>

        <!-- Error -->
        <p v-if="error" class="text-sm text-red-600">
            {{ error }}
        </p>
    </div>
</template>