<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Nuevo Artículo</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <ArticuloForm :articulo="articulo" @submit="onSubmit" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ArticuloForm from './ArticuloForm.vue';
import { useArticuloStore } from '@/stores/articulo';
import { router } from '@inertiajs/vue3';

const store = useArticuloStore();
const articulo = { titulo: '', slug: '', contenido: '', area: 'general', orden: 0, activo: true };

async function onSubmit(data: any) {
    await store.createArticulo(data);
    router.visit(route('articulos.index'));
}
</script>
