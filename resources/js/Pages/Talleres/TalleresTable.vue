<template>
    <div>
        <input v-model="search" type="text" placeholder="Buscar taller..." class="border rounded px-3 py-2 text-sm w-64 mb-4" @input="onSearch" />
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Fecha</th>
                    <th class="px-4 py-2">Lugar</th>
                    <th class="px-4 py-2">Cupo</th>
                    <th class="px-4 py-2">Precio</th>
                    <th class="px-4 py-2">Activo</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="store.loading"><td colspan="7" class="text-center py-4">Cargando...</td></tr>
                <tr v-for="taller in store.data" :key="taller.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ taller.nombre }}</td>
                    <td class="px-4 py-2">{{ taller.fecha }}</td>
                    <td class="px-4 py-2">{{ taller.lugar }}</td>
                    <td class="px-4 py-2">{{ taller.capacidad_maxima ?? '-' }}</td>
                    <td class="px-4 py-2">{{ taller.precio ? taller.precio + '€' : '-' }}</td>
                    <td class="px-4 py-2">{{ taller.activo ? 'Sí' : 'No' }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <Link :href="route('talleres.edit', taller.id)" class="text-blue-600 hover:underline">Editar</Link>
                        <button @click="onDelete(taller.id)" class="text-red-500 hover:underline">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useTallerStore } from '@/stores/taller';

const store = useTallerStore();
const search = ref('');

onMounted(() => store.getTalleres());
function onSearch() { store.getTalleres({ search: search.value }); }

async function onDelete(id: number) {
    if (confirm('¿Seguro que querés eliminar este taller?')) {
        await store.deleteTaller(id);
        store.getTalleres();
    }
}
</script>
