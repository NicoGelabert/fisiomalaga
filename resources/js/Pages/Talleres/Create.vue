<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Nuevo Taller</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <TallerForm :taller="taller" @submit="onSubmit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TallerForm from './TallerForm.vue';
import { useTallerStore } from '@/stores/taller';
import { router } from '@inertiajs/vue3';

const store = useTallerStore();
const taller = { nombre: '', slug: '', descripcion: '', fecha: '', lugar: '', capacidad_maxima: null, url_inscripcion: '', precio: null, activo: true };

async function onSubmit(data: any) {
    await store.createTaller(data);
    router.visit(route('talleres.index'));
}
</script>
