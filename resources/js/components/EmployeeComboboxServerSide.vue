<script setup lang="ts">
import { ref, watch } from 'vue'
import { useDebounceFn } from '@vueuse/core'
import { Check, ChevronsUpDown, SearchIcon, UserIcon, Loader2, CarIcon } from 'lucide-vue-next'
import { cn } from '@/lib/utils'
import { Button } from '@/components/ui/button'
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command'
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover'
import { Label } from '@/components/ui/label'

interface Employee {
    id: number
    name: string
}

interface Props {
    modelValue: number | null
    label?: string
    placeholder?: string
    error?: string
    required?: boolean
    disabled?: boolean
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Empleado',
    placeholder: 'Buscar empleado...',
    required: false,
    disabled: false,
})

const emit = defineEmits<{
    'update:modelValue': [value: number | null]
}>()

const open = ref(false)
const searchQuery = ref('')
const searchResults = ref<Employee[]>([])
const isSearching = ref(false)
const selectedEmployee = ref<Employee | null>(null)

const openSearch = () => {
    if(!searchResults.value.length) {
        searchEmployees('')
    }
    open.value = true
}

// Buscar empleados en el servidor
const searchEmployees = useDebounceFn(async (query: string) => {
    isSearching.value = true

    try {
        const response = await fetch(`/employees/search?q=${encodeURIComponent(query)}&limit=50`)
        const data = await response.json()
        searchResults.value = data.employees || []
    } catch (error) {
        console.error('Error searching employees:', error)
        searchResults.value = []
    } finally {
        isSearching.value = false
    }
}, 300)

watch(searchQuery, (newQuery) => {
    searchEmployees(newQuery)
})

const selectEmployee = (employee: any) => {
    emit('update:modelValue', employee.id)
    selectedEmployee.value = employee
    open.value = false
    searchQuery.value = ''
}

const clearSelection = () => {
    emit('update:modelValue', null)
    selectedEmployee.value = null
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
                    <span v-if="selectedEmployee" class="flex items-center gap-2 truncate">
                        <UserIcon class="h-4 w-4 text-gray-500" />
                        <span class="truncate">{{ selectedEmployee.name }}</span>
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
                            No se encontraron empleados
                        </div>

                        <!-- Resultados -->
                        <div v-else class="space-y-1">
                            <div
                                v-for="employee in searchResults"
                                :key="employee.id"
                                @click="selectEmployee(employee)"
                                class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none hover:bg-accent hover:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50"
                            >
                                <Check
                                    :class="cn(
                                        'mr-2 h-4 w-4',
                                        modelValue === employee.id ? 'opacity-100' : 'opacity-0'
                                    )"
                                />
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ employee.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </Command>
            </PopoverContent>
        </Popover>

        <!-- Botón para limpiar -->
        <div v-if="selectedEmployee && !required" class="flex items-center gap-2">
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