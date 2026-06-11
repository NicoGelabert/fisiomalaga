<template>
    <div>
        <div class="flex gap-3 mb-4">
            <input v-model="search" type="text" placeholder="Buscar por nombre, email..." class="border rounded px-3 py-2 text-sm w-64" @input="onSearch" />
            <select v-model="estado" class="border rounded pl-3 pr-10 py-2 text-sm min-w-[11rem] w-52 appearance-none bg-white bg-[length:1rem] bg-[right_0.75rem_center] bg-no-repeat" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 fill=%27none%27 viewBox=%270 0 20 20%27%3E%3Cpath stroke=%27%236b7280%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27 stroke-width=%271.5%27 d=%27M6 8l4 4 4-4%27/%3E%3C/svg%3E')" @change="onSearch">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="confirmada">Confirmada</option>
                <option value="rechazada">Rechazada</option>
                <option value="cancelada">Cancelada</option>
            </select>
        </div>

        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Paciente</th>
                    <th class="px-4 py-2">Contacto</th>
                    <th class="px-4 py-2">Turno</th>
                    <th class="px-4 py-2">Servicio solicitado</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="store.loading"><td colspan="6" class="text-center py-4">Cargando...</td></tr>
                <tr v-for="reserva in store.data" :key="reserva.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 align-middle">
                        <Link :href="route('reservas.show', reserva.id)" class="font-medium text-gray-900 hover:text-gray-600 hover:underline">
                            {{ reserva.nombre }}
                        </Link>
                    </td>
                    <td class="px-4 py-2 align-middle">
                        <div>{{ reserva.email }}</div>
                        <div class="text-gray-500">{{ reserva.telefono }}</div>
                    </td>
                    <td class="px-4 py-2 align-middle whitespace-nowrap">{{ formatTurno(reserva.inicio, reserva.fin) }}</td>
                    <td class="px-4 py-2 align-middle">{{ reserva.servicio ?? '—' }}</td>
                    <td class="px-4 py-2 align-middle">
                        <span :class="estadoClass(reserva.estado)">{{ reserva.estado }}</span>
                    </td>
                    <td class="px-4 py-2 align-middle">
                        <div class="inline-flex items-center gap-3 flex-wrap">
                            <Link :href="route('reservas.show', reserva.id)" class="text-blue-600 hover:underline">Ver</Link>
                            <button v-if="reserva.estado === 'pendiente'" type="button" @click="confirmar(reserva.id)" class="text-green-600 hover:underline">Confirmar</button>
                            <button v-if="reserva.estado === 'pendiente'" type="button" @click="rechazar(reserva.id)" class="text-red-500 hover:underline">Rechazar</button>
                            <button v-if="reserva.estado === 'confirmada'" type="button" @click="cancelar(reserva.id)" class="text-gray-600 hover:underline">Cancelar</button>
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
import { useReservaStore } from '@/stores/reserva';
import { formatTurno } from '@/utils/formatTurno';

const store = useReservaStore();
const search = ref('');
const estado = ref('');

onMounted(() => store.getReservas());

function onSearch() {
    store.getReservas({ search: search.value, estado: estado.value });
}

function estadoClass(estado: string) {
    return {
        pendiente: 'text-amber-600 capitalize',
        confirmada: 'text-green-600 capitalize',
        rechazada: 'text-red-500 capitalize',
        cancelada: 'text-gray-500 capitalize',
    }[estado] ?? 'capitalize';
}

async function confirmar(id: number) {
    await store.confirmar(id);
    store.getReservas({ search: search.value, estado: estado.value });
}

async function rechazar(id: number) {
    if (!confirm('¿Rechazar esta reserva?')) return;
    await store.rechazar(id);
    store.getReservas({ search: search.value, estado: estado.value });
}

async function cancelar(id: number) {
    if (!confirm('¿Cancelar esta reserva confirmada?')) return;
    await store.cancelar(id);
    store.getReservas({ search: search.value, estado: estado.value });
}
</script>
