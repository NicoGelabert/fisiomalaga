<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Nueva franja de turno</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <FranjaTurnoForm :franja="franja" @submit="onSubmit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FranjaTurnoForm from './FranjaTurnoForm.vue';
import { useFranjaTurnoStore } from '@/stores/franjaTurno';
import { router } from '@inertiajs/vue3';

const store = useFranjaTurnoStore();
const params = new URLSearchParams(window.location.search);
const franja = { inicio: params.get('fecha') ?? '', servicio_id: null, activo: true };

async function onSubmit(data: any) {
    await store.createFranja(data);
    router.visit(route('franjas-turno.index'));
}
</script>
