<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('reservas.index')" class="text-gray-500 hover:text-gray-800 text-sm">← Volver</Link>
                <h2 class="text-xl font-semibold text-gray-800">Reserva #{{ id }}</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div v-if="cargando" class="text-sm text-gray-500">Cargando...</div>

                <div v-else-if="reserva" class="bg-white shadow rounded-lg p-6 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Estado</span>
                        <span class="px-3 py-1 rounded-full text-sm font-medium capitalize" :class="estadoBadge(reserva.estado)">
                            {{ reserva.estado }}
                        </span>
                    </div>

                    <div class="border-t pt-4 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-800">Paciente</h3>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Nombre</dt>
                                <dd class="font-medium text-gray-900">{{ reserva.nombre }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Teléfono</dt>
                                <dd class="font-medium text-gray-900">{{ reserva.telefono }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-gray-500">Email</dt>
                                <dd class="font-medium text-gray-900">{{ reserva.email }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="border-t pt-4 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-800">Turno</h3>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Horario</dt>
                                <dd class="font-medium text-gray-900">{{ formatTurno(reserva.franja?.inicio, reserva.franja?.fin) }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Servicio solicitado</dt>
                                <dd class="font-medium text-gray-900">{{ reserva.servicio ?? '—' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div v-if="reserva.notas" class="border-t pt-4 space-y-2">
                        <h3 class="text-sm font-semibold text-gray-800">Notas del paciente</h3>
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ reserva.notas }}</p>
                    </div>

                    <div class="border-t pt-4 space-y-2 text-sm text-gray-500">
                        <p>Solicitud: {{ formatFecha(reserva.created_at) }}</p>
                        <p v-if="reserva.confirmada_at">Confirmada: {{ formatFecha(reserva.confirmada_at) }}</p>
                    </div>

                    <div class="border-t pt-4 flex flex-wrap gap-3">
                        <button
                            v-if="reserva.estado === 'pendiente'"
                            type="button"
                            class="px-4 py-2 text-sm bg-green-600 text-white rounded hover:bg-green-700"
                            @click="confirmar"
                        >
                            Confirmar reserva
                        </button>
                        <button
                            v-if="reserva.estado === 'pendiente'"
                            type="button"
                            class="px-4 py-2 text-sm border border-red-200 text-red-600 rounded hover:bg-red-50"
                            @click="rechazar"
                        >
                            Rechazar
                        </button>
                        <button
                            v-if="reserva.estado === 'confirmada'"
                            type="button"
                            class="px-4 py-2 text-sm border border-gray-300 text-gray-700 rounded hover:bg-gray-50"
                            @click="cancelar"
                        >
                            Cancelar reserva
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { useReservaStore } from '@/stores/reserva';
import { formatTurno } from '@/utils/formatTurno';

const props = defineProps<{ id: number }>();
const store = useReservaStore();
const reserva = ref<any>(null);
const cargando = ref(true);

function formatFecha(fecha: string) {
    if (!fecha) return '—';
    const [datePart, timePart] = fecha.split(' ');
    const [y, m, d] = datePart.split('-');
    return `${d}/${m}/${y.slice(-2)} ${timePart?.slice(0, 5) ?? ''}`;
}

function estadoBadge(estado: string) {
    return {
        pendiente: 'bg-amber-100 text-amber-800',
        confirmada: 'bg-green-100 text-green-800',
        rechazada: 'bg-red-100 text-red-800',
        cancelada: 'bg-gray-100 text-gray-600',
    }[estado] ?? 'bg-gray-100 text-gray-600';
}

async function cargar() {
    cargando.value = true;
    try {
        const response = await store.getReserva(props.id);
        reserva.value = response.data.data;
    } finally {
        cargando.value = false;
    }
}

async function confirmar() {
    await store.confirmar(props.id);
    await cargar();
}

async function rechazar() {
    if (!confirm('¿Rechazar esta reserva?')) return;
    await store.rechazar(props.id);
    await cargar();
}

async function cancelar() {
    if (!confirm('¿Cancelar esta reserva confirmada?')) return;
    await store.cancelar(props.id);
    await cargar();
}

onMounted(cargar);
</script>
