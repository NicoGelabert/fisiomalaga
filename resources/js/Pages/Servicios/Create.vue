<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Nuevo Servicio</h2>
        </template>

        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <ServicioForm :servicio="servicio" @submit="onSubmit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ServicioForm from './ServicioForm.vue';
import { useServicioStore } from '@/stores/servicio';
import { router } from '@inertiajs/vue3';

const store = useServicioStore();

const servicio = {
    nombre: '',
    slug: '',
    descripcion: '',
    duracion_minutos: null,
    precio: null,
    activo: true,
    especialidad_id: null,
};

async function onSubmit(data: any) {
    await store.createServicio(data);
    router.visit(route('servicios.index'));
}
</script>
