<template>
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Editar Taller</h2></template>
        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <TallerForm v-if="taller" :taller="taller" @submit="onSubmit" />
                    <p v-else class="text-sm text-gray-500">Cargando...</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TallerForm from './TallerForm.vue';
import { useTallerStore } from '@/stores/taller';
import { router } from '@inertiajs/vue3';

const props = defineProps<{ id: number }>();
const store = useTallerStore();
const taller = ref<any>(null);

onMounted(async () => {
    const response = await store.getTaller(props.id);
    taller.value = response.data.data;
});

async function onSubmit(data: any) {
    await store.updateTaller({ id: props.id, ...data });
    router.visit(route('talleres.index'));
}
</script>
