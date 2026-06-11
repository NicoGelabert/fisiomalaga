<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Nueva certificación</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <CertificacionForm :certificacion="certificacion" @submit="onSubmit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CertificacionForm from './CertificacionForm.vue';
import { useCertificacionStore } from '@/stores/certificacion';
import { router } from '@inertiajs/vue3';

const store = useCertificacionStore();
const certificacion = {
    nombre: '',
    descripcion: '',
    link: '',
    orden: 0,
    activo: true,
};

async function onSubmit(data: any) {
    await store.createCertificacion(data);
    router.visit(route('certificaciones.index'));
}
</script>
