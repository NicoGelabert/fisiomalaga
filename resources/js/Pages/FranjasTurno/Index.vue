<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Franjas de turno</h2>
                <Link :href="route('franjas-turno.create')" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 text-sm">+ Nueva franja</Link>
            </div>
        </template>
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex gap-2 mb-6 border-b">
                        <button
                            type="button"
                            @click="vista = 'calendario'"
                            class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition"
                            :class="vista === 'calendario' ? 'border-gray-800 text-gray-800' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            Calendario
                        </button>
                        <button
                            type="button"
                            @click="vista = 'lista'"
                            class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition"
                            :class="vista === 'lista' ? 'border-gray-800 text-gray-800' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            Lista
                        </button>
                    </div>

                    <FranjasTurnoCalendario v-if="vista === 'calendario'" />
                    <FranjasTurnoTable v-else />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import FranjasTurnoCalendario from './FranjasTurnoCalendario.vue';
import FranjasTurnoTable from './FranjasTurnoTable.vue';

const vista = ref<'calendario' | 'lista'>('calendario');
</script>
