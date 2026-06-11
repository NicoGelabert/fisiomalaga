<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Editar franja de turno</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <FranjaTurnoForm v-if="franja" :franja="franja" @submit="onSubmit" @delete="onDelete" />
                    <p v-else class="text-sm text-gray-500">Cargando...</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FranjaTurnoForm from './FranjaTurnoForm.vue';
import { useFranjaTurnoStore } from '@/stores/franjaTurno';
import { router } from '@inertiajs/vue3';

const props = defineProps<{ id: number }>();
const store = useFranjaTurnoStore();
const franja = ref<any>(null);

onMounted(async () => {
    const response = await store.getFranja(props.id);
    franja.value = response.data.data;
});

async function onSubmit(data: any) {
    await store.updateFranja({ id: props.id, ...data });
    router.visit(route('franjas-turno.index'));
}

async function onDelete() {
    if (!confirm('¿Eliminar este turno?')) return;
    try {
        await store.deleteFranja(props.id);
        router.visit(route('franjas-turno.index'));
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'No se pudo eliminar el turno.');
    }
}
</script>
