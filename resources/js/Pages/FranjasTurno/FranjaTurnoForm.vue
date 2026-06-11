<template>
    <form @submit.prevent="onSubmit">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Inicio del turno</label>
                <input v-model="form.inicio" type="datetime-local" class="mt-1 w-full border rounded px-3 py-2 text-sm" required />
                <p class="text-xs text-gray-400 mt-1">Duración fija: 1 hora</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Servicio (opcional)</label>
                <select v-model="form.servicio_id" class="mt-1 w-full border rounded px-3 py-2 text-sm">
                    <option :value="null">Sin servicio específico</option>
                    <option v-for="s in servicios" :key="s.id" :value="s.id">{{ s.nombre }}</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input v-model="form.activo" type="checkbox" id="activo" class="rounded" />
                <label for="activo" class="text-sm font-medium text-gray-700">Activo</label>
            </div>
        </div>

        <div class="flex justify-between gap-3 mt-6">
            <button
                v-if="form.id"
                type="button"
                class="px-4 py-2 text-sm text-red-600 border border-red-200 rounded hover:bg-red-50"
                @click="emit('delete')"
            >
                Eliminar turno
            </button>
            <div v-else></div>
            <div class="flex gap-3">
                <Link :href="route('franjas-turno.index')" class="px-4 py-2 text-sm border rounded hover:bg-gray-50">Cancelar</Link>
                <button type="submit" class="px-4 py-2 text-sm bg-gray-800 text-white rounded hover:bg-gray-700">Guardar</button>
            </div>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps<{ franja: any }>();
const emit = defineEmits(['submit', 'delete']);

const form = ref({ ...props.franja });
const servicios = ref<{ id: number; nombre: string }[]>([]);

onMounted(async () => {
    const response = await axios.get('/api/servicios', { params: { per_page: 100, sort_field: 'nombre', sort_direction: 'asc' } });
    servicios.value = response.data.data;
});

function onSubmit() {
    emit('submit', form.value);
}
</script>
