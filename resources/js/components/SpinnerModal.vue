<script setup lang="ts">
defineProps({
    show: Boolean
})
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
    >
        <div class="flex flex-col items-center gap-4 rounded-lg bg-white px-8 py-6 shadow-xl">

            <!-- spinner -->
            <div class="h-10 w-10 animate-spin rounded-full border-4 border-blue-200 border-t-blue-600"></div>

            <p class="text-sm font-medium text-gray-700">
                Procesando...
            </p>

        </div>
    </div>
</template>