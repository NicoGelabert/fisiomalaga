<template>
    <div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Turno</th>
                    <th class="px-4 py-2">Servicio</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="store.loading"><td colspan="4" class="text-center py-4">Cargando...</td></tr>
                <tr v-for="franja in store.data" :key="franja.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 align-middle whitespace-nowrap">{{ formatTurno(franja.inicio, franja.fin, { fullYear: true }) }}</td>
                    <td class="px-4 py-2 align-middle">{{ franja.servicio ?? '—' }}</td>
                    <td class="px-4 py-2 align-middle">
                        <span v-if="franja.estado_reserva === 'pendiente'" class="text-amber-600">Reserva pendiente</span>
                        <span v-else-if="franja.estado_reserva === 'confirmada'" class="text-green-600">Confirmada</span>
                        <span v-else-if="franja.disponible" class="text-blue-600">Disponible</span>
                        <span v-else class="text-gray-500">No disponible</span>
                    </td>
                    <td class="px-4 py-2 align-middle">
                        <div class="inline-flex items-center gap-3">
                            <Link :href="route('franjas-turno.edit', franja.id)" class="text-blue-600 hover:underline">Editar</Link>
                            <button type="button" @click="onDelete(franja.id)" class="text-red-500 hover:underline">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useFranjaTurnoStore } from '@/stores/franjaTurno';
import { formatTurno } from '@/utils/formatTurno';

const store = useFranjaTurnoStore();

onMounted(() => store.getFranjas());

async function onDelete(id: number) {
    if (!confirm('¿Eliminar esta franja de turno?')) return;
    try {
        await store.deleteFranja(id);
        store.getFranjas();
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'No se pudo eliminar la franja.');
    }
}
</script>
