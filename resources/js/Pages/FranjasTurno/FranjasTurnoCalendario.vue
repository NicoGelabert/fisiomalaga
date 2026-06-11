<template>
    <div>
        <!-- Cabecera del mes -->
        <div class="flex items-center justify-between mb-6">
            <button type="button" @click="mesAnterior" class="p-2 rounded hover:bg-gray-100 text-gray-600" aria-label="Mes anterior">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <h3 class="text-lg font-semibold text-gray-800 capitalize">{{ tituloMes }}</h3>
            <button type="button" @click="mesSiguiente" class="p-2 rounded hover:bg-gray-100 text-gray-600" aria-label="Mes siguiente">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </button>
        </div>

        <!-- Leyenda -->
        <div class="flex flex-wrap gap-4 mb-4 text-xs text-gray-600">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-100 border border-blue-300"></span> Disponible</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-100 border border-amber-300"></span> Reserva pendiente</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-green-100 border border-green-300"></span> Confirmada</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-gray-100 border border-gray-300"></span> Ocupado / inactivo</span>
        </div>

        <div v-if="cargando" class="text-sm text-gray-500 py-8 text-center">Cargando calendario...</div>

        <div v-else class="border rounded-lg overflow-hidden">
            <!-- Días de la semana -->
            <div class="grid grid-cols-7 bg-gray-50 border-b">
                <div v-for="dia in diasSemana" :key="dia" class="py-2 text-center text-xs font-medium text-gray-500 uppercase">{{ dia }}</div>
            </div>

            <!-- Celdas del mes -->
            <div class="grid grid-cols-7">
                <div
                    v-for="(celda, idx) in celdas"
                    :key="idx"
                    class="min-h-20 border-b border-r p-1.5"
                    :class="[
                        celda.fueraMes ? 'bg-gray-50/50' : 'bg-white',
                        celda.esHoy ? 'ring-2 ring-inset ring-gray-800' : '',
                    ]"
                >
                    <div class="flex items-center justify-between mb-1">
                        <span
                            class="text-xs font-medium w-6 h-6 flex items-center justify-center rounded-full"
                            :class="celda.fueraMes ? 'text-gray-300' : celda.esHoy ? 'bg-gray-800 text-white' : 'text-gray-700'"
                        >{{ celda.dia }}</span>
                        <Link
                            v-if="!celda.fueraMes && celda.fecha >= hoy"
                            :href="route('franjas-turno.create', { fecha: celda.fecha + 'T09:00' })"
                            class="text-gray-400 hover:text-gray-800 text-lg leading-none"
                            title="Nueva franja"
                        >+</Link>
                    </div>

                    <div class="flex flex-wrap gap-0.5">
                        <div
                            v-for="franja in celda.franjas.slice(0, 8)"
                            :key="franja.id"
                            class="inline-flex items-center max-w-full text-[10px] leading-tight rounded border shrink-0"
                            :class="claseFranja(franja)"
                        >
                            <Link
                                :href="route('franjas-turno.edit', franja.id)"
                                class="truncate px-1 py-px hover:underline whitespace-nowrap"
                                :title="tituloFranja(franja)"
                            >
                                {{ horaRango(franja.inicio, franja.fin) }}
                            </Link>
                            <button
                                type="button"
                                class="shrink-0 px-0.5 py-px text-red-500 hover:text-red-700 hover:bg-red-50 rounded-r leading-none"
                                title="Eliminar turno"
                                @click="onDelete(franja.id)"
                            >×</button>
                        </div>
                        <span v-if="celda.franjas.length > 8" class="text-[10px] text-gray-400 px-0.5 self-center">+{{ celda.franjas.length - 8 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useFranjaTurnoStore } from '@/stores/franjaTurno';
import { formatTurno } from '@/utils/formatTurno';

const store = useFranjaTurnoStore();
const diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

const fechaActual = ref(new Date());
const franjas = ref<any[]>([]);
const cargando = ref(false);

const hoy = new Date().toISOString().slice(0, 10);

const tituloMes = computed(() =>
    fechaActual.value.toLocaleDateString('es-ES', { month: 'long', year: 'numeric' })
);

function inicioMes(d: Date) {
    return new Date(d.getFullYear(), d.getMonth(), 1);
}

function finMes(d: Date) {
    return new Date(d.getFullYear(), d.getMonth() + 1, 0);
}

function formatoFecha(d: Date) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

const celdas = computed(() => {
    const inicio = inicioMes(fechaActual.value);
    const fin = finMes(fechaActual.value);

    // Lunes = 0 en nuestra grilla (ISO: getDay() domingo=0)
    let primerDia = inicio.getDay() - 1;
    if (primerDia < 0) primerDia = 6;

    const resultado: { dia: number; fecha: string; fueraMes: boolean; esHoy: boolean; franjas: any[] }[] = [];

    const cursor = new Date(inicio);
    cursor.setDate(cursor.getDate() - primerDia);

    for (let i = 0; i < 42; i++) {
        const fecha = formatoFecha(cursor);
        const fueraMes = cursor.getMonth() !== fechaActual.value.getMonth();
        resultado.push({
            dia: cursor.getDate(),
            fecha,
            fueraMes,
            esHoy: fecha === hoy,
            franjas: franjas.value.filter((f) => f.inicio.startsWith(fecha)),
        });
        cursor.setDate(cursor.getDate() + 1);
    }

    return resultado;
});

function horaRango(inicio: string, fin: string) {
    return `${inicio.slice(11, 16)}–${fin.slice(11, 16)}`;
}

function claseFranja(franja: any) {
    if (franja.estado_reserva === 'pendiente') return 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100';
    if (franja.estado_reserva === 'confirmada') return 'bg-green-50 border-green-200 text-green-800 hover:bg-green-100';
    if (franja.disponible) return 'bg-blue-50 border-blue-200 text-blue-800 hover:bg-blue-100';
    return 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100';
}

function tituloFranja(franja: any) {
    const partes = [formatTurno(franja.inicio, franja.fin, { fullYear: true })];
    if (franja.servicio) partes.push(franja.servicio);
    if (franja.paciente) partes.push(franja.paciente);
    return partes.join(' · ');
}

async function cargarMes() {
    cargando.value = true;
    try {
        const inicio = inicioMes(fechaActual.value);
        const fin = finMes(fechaActual.value);
        franjas.value = await store.getCalendario(formatoFecha(inicio), formatoFecha(fin));
    } finally {
        cargando.value = false;
    }
}

function mesAnterior() {
    fechaActual.value = new Date(fechaActual.value.getFullYear(), fechaActual.value.getMonth() - 1, 1);
}

function mesSiguiente() {
    fechaActual.value = new Date(fechaActual.value.getFullYear(), fechaActual.value.getMonth() + 1, 1);
}

async function onDelete(id: number) {
    if (!confirm('¿Eliminar este turno?')) return;
    try {
        await store.deleteFranja(id);
        await cargarMes();
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'No se pudo eliminar el turno.');
    }
}

watch(fechaActual, cargarMes);
onMounted(cargarMes);
</script>
