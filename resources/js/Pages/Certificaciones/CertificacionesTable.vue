<template>
    <div>
        <input v-model="search" type="text" placeholder="Buscar certificación..." class="border rounded px-3 py-2 text-sm w-64 mb-4" @input="onSearch" />
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Imagen</th>
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Descripción</th>
                    <th class="px-4 py-2">Enlace</th>
                    <th class="px-4 py-2">Orden</th>
                    <th class="px-4 py-2">Activo</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="store.loading"><td colspan="7" class="text-center py-4">Cargando...</td></tr>
                <tr v-for="cert in store.data" :key="cert.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 align-middle">
                        <img
                            v-if="cert.imagen_url"
                            :src="cert.imagen_url"
                            :alt="cert.nombre"
                            class="h-12 w-12 object-contain rounded border bg-white p-1"
                        />
                        <span v-else class="text-gray-400">—</span>
                    </td>
                    <td class="px-4 py-2 align-middle font-medium">{{ cert.nombre }}</td>
                    <td class="px-4 py-2 align-middle text-gray-600 max-w-xs truncate">{{ cert.descripcion ?? '—' }}</td>
                    <td class="px-4 py-2 align-middle">
                        <a v-if="cert.link" :href="cert.link" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline truncate block max-w-[10rem]">
                            {{ cert.link }}
                        </a>
                        <span v-else class="text-gray-400">—</span>
                    </td>
                    <td class="px-4 py-2 align-middle">{{ cert.orden }}</td>
                    <td class="px-4 py-2 align-middle">{{ cert.activo ? 'Sí' : 'No' }}</td>
                    <td class="px-4 py-2 align-middle">
                        <div class="inline-flex items-center gap-3">
                            <Link :href="route('certificaciones.edit', cert.id)" class="text-blue-600 hover:underline">Editar</Link>
                            <button type="button" class="text-red-500 hover:underline" @click="onDelete(cert.id)">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useCertificacionStore } from '@/stores/certificacion';

const store = useCertificacionStore();
const search = ref('');

onMounted(() => store.getCertificaciones());

function onSearch() {
    store.getCertificaciones({ search: search.value });
}

async function onDelete(id: number) {
    if (!confirm('¿Seguro que querés eliminar esta certificación?')) return;
    await store.deleteCertificacion(id);
    store.getCertificaciones({ search: search.value });
}
</script>
