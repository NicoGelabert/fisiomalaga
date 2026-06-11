<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Editar certificación</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <CertificacionForm v-if="certificacion" :certificacion="certificacion" @submit="onSubmit" />
                    <p v-else class="text-sm text-gray-500">Cargando...</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CertificacionForm from './CertificacionForm.vue';
import { useCertificacionStore } from '@/stores/certificacion';
import { router } from '@inertiajs/vue3';

const props = defineProps<{ id: number }>();
const store = useCertificacionStore();
const certificacion = ref<any>(null);

onMounted(async () => {
    const response = await store.getCertificacion(props.id);
    certificacion.value = response.data.data;
});

async function onSubmit(data: any) {
    await store.updateCertificacion({ id: props.id, ...data });
    router.visit(route('certificaciones.index'));
}
</script>
