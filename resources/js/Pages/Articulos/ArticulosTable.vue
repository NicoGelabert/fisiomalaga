<template>
    <div>
        <input v-model="search" type="text" placeholder="Buscar artículo..." class="border rounded px-3 py-2 text-sm w-64 mb-4" @input="onSearch" />
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 cursor-pointer" @click="sortBy('titulo')">Título</th>
                    <th class="px-4 py-2">Área</th>
                    <th class="px-4 py-2">Orden</th>
                    <th class="px-4 py-2">Activo</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="store.loading"><td colspan="5" class="text-center py-4">Cargando...</td></tr>
                <tr v-for="articulo in store.data" :key="articulo.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ articulo.titulo }}</td>
                    <td class="px-4 py-2">{{ articulo.area }}</td>
                    <td class="px-4 py-2">{{ articulo.orden }}</td>
                    <td class="px-4 py-2">{{ articulo.activo ? 'Sí' : 'No' }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <Link :href="route('articulos.edit', articulo.id)" class="text-blue-600 hover:underline">Editar</Link>
                        <button @click="onDelete(articulo.id)" class="text-red-500 hover:underline">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useArticuloStore } from '@/stores/articulo';

const store = useArticuloStore();
const search = ref('');
const sortField = ref('created_at');
const sortDirection = ref('desc');

onMounted(() => store.getArticulos());

function onSearch() { store.getArticulos({ search: search.value }); }

function sortBy(field: string) {
    sortDirection.value = sortField.value === field && sortDirection.value === 'asc' ? 'desc' : 'asc';
    sortField.value = field;
    store.getArticulos({ sort_field: sortField.value, sort_direction: sortDirection.value });
}

async function onDelete(id: number) {
    if (confirm('¿Seguro que querés eliminar este artículo?')) {
        await store.deleteArticulo(id);
        store.getArticulos();
    }
}
</script>
