<template>
    <PublicLayout>
        <section class="min-h-screen pt-24 pb-32 px-4 max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Reservar turno</h1>
            <p class="text-gray-500 mb-8">Elegí el servicio, una fecha y un horario disponible. Te confirmaremos la cita a la brevedad.</p>

            <div v-if="cargando" class="text-sm text-gray-500">Cargando...</div>

            <form v-else @submit.prevent="enviar" class="space-y-6">
                <div>
                    <label for="servicio-turno" class="block text-sm font-medium text-gray-700 mb-2">Servicio</label>
                    <select
                        id="servicio-turno"
                        v-model="form.servicio_id"
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm bg-white"
                        :disabled="servicios.length === 0"
                        @change="onCambioServicio"
                    >
                        <option :value="null">
                            {{ servicios.length === 0 ? 'No hay servicios configurados' : 'Elegí un servicio' }}
                        </option>
                        <option v-for="servicio in servicios" :key="servicio.id" :value="servicio.id">
                            {{ servicio.nombre }}
                        </option>
                    </select>
                    <p v-if="servicios.length === 0" class="text-xs text-gray-500 mt-1.5">
                        Podés reservar igualmente; cuando agreguemos servicios aparecerán aquí.
                    </p>
                </div>

                <div v-if="!puedeElegirHorario" class="text-sm text-gray-500">
                    Elegí un servicio para ver los horarios disponibles.
                </div>

                <template v-else-if="franjas.length === 0">
                    <p class="text-sm text-gray-500">
                        No hay turnos disponibles{{ form.servicio_id ? ' para este servicio' : '' }} por el momento. Volvé a consultar más tarde.
                    </p>
                </template>

                <template v-else>
                    <div>
                        <label for="fecha-turno" class="block text-sm font-medium text-gray-700 mb-2">Fecha</label>

                        <select
                            id="fecha-turno"
                            v-model="fechaSeleccionada"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm bg-white mb-3 sm:hidden"
                            @change="onCambioFecha"
                        >
                            <option v-for="grupo in franjasPorDia" :key="grupo.fecha" :value="grupo.fecha">
                                {{ etiquetaFecha(grupo.fecha) }} · {{ grupo.franjas.length }} {{ grupo.franjas.length === 1 ? 'horario' : 'horarios' }}
                            </option>
                        </select>

                        <div class="hidden sm:flex gap-2 overflow-x-auto pb-1 -mx-1 px-1">
                            <button
                                v-for="grupo in franjasPorDia"
                                :key="grupo.fecha"
                                type="button"
                                class="flex flex-col items-center min-w-[4.25rem] px-3 py-2.5 rounded-lg border text-sm shrink-0 transition"
                                :class="fechaSeleccionada === grupo.fecha
                                    ? 'border-gray-800 bg-gray-800 text-white shadow-sm'
                                    : 'border-gray-200 bg-white text-gray-700 hover:border-gray-400 hover:bg-gray-50'"
                                @click="seleccionarFecha(grupo.fecha)"
                            >
                                <span class="text-[10px] uppercase tracking-wide" :class="fechaSeleccionada === grupo.fecha ? 'text-gray-300' : 'text-gray-400'">
                                    {{ diaSemana(grupo.fecha) }}
                                </span>
                                <span class="font-semibold leading-tight mt-0.5">{{ diaNumero(grupo.fecha) }}</span>
                                <span class="text-[10px] mt-0.5" :class="fechaSeleccionada === grupo.fecha ? 'text-gray-300' : 'text-gray-500'">
                                    {{ mesCorto(grupo.fecha) }}
                                </span>
                                <span
                                    v-if="esHoy(grupo.fecha)"
                                    class="text-[9px] uppercase tracking-wide mt-1 px-1.5 py-px rounded"
                                    :class="fechaSeleccionada === grupo.fecha ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-700'"
                                >
                                    Hoy
                                </span>
                            </button>
                        </div>

                        <p v-if="fechaSeleccionada" class="text-xs text-gray-500 mt-2 hidden sm:block">
                            {{ etiquetaFecha(fechaSeleccionada) }}
                            <span v-if="franjasDelDia.length"> · {{ franjasDelDia.length }} {{ franjasDelDia.length === 1 ? 'horario disponible' : 'horarios disponibles' }}</span>
                        </p>
                    </div>

                    <div v-if="fechaSeleccionada">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Horario</label>

                        <div v-if="franjasDelDia.length === 0" class="text-sm text-gray-500">
                            No hay horarios para esta fecha.
                        </div>

                        <div v-else class="flex flex-wrap gap-2">
                            <label
                                v-for="franja in franjasDelDia"
                                :key="franja.id"
                                class="inline-flex flex-col border rounded-lg px-3 py-2 cursor-pointer hover:bg-gray-50 text-sm shrink-0 transition"
                                :class="form.franja_turno_id === franja.id ? 'border-gray-800 bg-gray-50 ring-1 ring-gray-800' : 'border-gray-200'"
                                :title="formatTurno(franja.inicio, franja.fin, { fullYear: true })"
                            >
                                <span class="inline-flex items-center gap-2">
                                    <input v-model="form.franja_turno_id" type="radio" :value="franja.id" class="rounded-full" />
                                    <span class="font-medium whitespace-nowrap">{{ horaRango(franja.inicio, franja.fin) }}</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre completo</label>
                        <input v-model="form.nombre" type="text" required class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input v-model="form.email" type="email" required class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input v-model="form.telefono" type="tel" required class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Notas (opcional)</label>
                        <textarea v-model="form.notas" rows="3" class="mt-1 w-full border rounded px-3 py-2 text-sm" placeholder="Motivo de consulta, molestias, etc." />
                    </div>
                </div>

                <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
                <p v-if="exito" class="text-sm text-green-600">{{ exito }}</p>

                <button
                    type="submit"
                    :disabled="enviando || !puedeEnviar"
                    class="w-full bg-gray-800 text-white py-3 rounded-lg text-sm font-medium hover:bg-gray-700 disabled:opacity-50"
                >
                    {{ enviando ? 'Enviando...' : 'Solicitar turno' }}
                </button>
            </form>
        </section>
    </PublicLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { useFranjaTurnoStore } from '@/stores/franjaTurno';
import { useReservaStore } from '@/stores/reserva';
import { useServicioStore } from '@/stores/servicio';
import { formatTurno } from '@/utils/formatTurno';

const franjaStore = useFranjaTurnoStore();
const reservaStore = useReservaStore();
const servicioStore = useServicioStore();

const servicios = ref<any[]>([]);
const franjas = ref<any[]>([]);
const cargando = ref(true);
const enviando = ref(false);
const error = ref('');
const exito = ref('');
const fechaSeleccionada = ref<string | null>(null);

const form = ref({
    servicio_id: null as number | null,
    franja_turno_id: null as number | null,
    nombre: '',
    email: '',
    telefono: '',
    notas: '',
});

const hoy = new Date().toISOString().slice(0, 10);

const requiereServicio = computed(() => servicios.value.length > 0);

const puedeElegirHorario = computed(() => !requiereServicio.value || form.value.servicio_id !== null);

const puedeEnviar = computed(() => {
    if (!form.value.franja_turno_id) return false;
    if (requiereServicio.value && !form.value.servicio_id) return false;
    return true;
});

const franjasPorDia = computed(() => {
    const grupos = new Map<string, any[]>();

    for (const franja of franjas.value) {
        const fecha = franja.inicio.split(' ')[0];
        if (!grupos.has(fecha)) grupos.set(fecha, []);
        grupos.get(fecha)!.push(franja);
    }

    return [...grupos.entries()].map(([fecha, items]) => ({ fecha, franjas: items }));
});

const franjasDelDia = computed(() => {
    if (!fechaSeleccionada.value) return [];
    return franjasPorDia.value.find((g) => g.fecha === fechaSeleccionada.value)?.franjas ?? [];
});

function parseFecha(fecha: string) {
    return new Date(`${fecha}T12:00:00`);
}

function esHoy(fecha: string) {
    return fecha === hoy;
}

function diaSemana(fecha: string) {
    return parseFecha(fecha).toLocaleDateString('es-ES', { weekday: 'short' }).replace('.', '');
}

function diaNumero(fecha: string) {
    return parseFecha(fecha).getDate();
}

function mesCorto(fecha: string) {
    return parseFecha(fecha).toLocaleDateString('es-ES', { month: 'short' }).replace('.', '');
}

function etiquetaFecha(fecha: string) {
    const d = parseFecha(fecha);
    const manana = new Date();
    manana.setDate(manana.getDate() + 1);
    const mananaStr = manana.toISOString().slice(0, 10);

    if (fecha === hoy) return 'Hoy';
    if (fecha === mananaStr) return 'Mañana';

    return d.toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' });
}

function horaRango(inicio: string, fin: string) {
    return `${inicio.slice(11, 16)} – ${fin.slice(11, 16)}`;
}

function seleccionarFecha(fecha: string) {
    fechaSeleccionada.value = fecha;
    onCambioFecha();
}

function onCambioFecha() {
    const idsDelDia = franjasDelDia.value.map((f) => f.id);
    if (form.value.franja_turno_id && !idsDelDia.includes(form.value.franja_turno_id)) {
        form.value.franja_turno_id = null;
    }
}

function inicializarFecha() {
    fechaSeleccionada.value = franjasPorDia.value[0]?.fecha ?? null;
    form.value.franja_turno_id = null;
}

async function cargarFranjas() {
    if (!puedeElegirHorario.value) {
        franjas.value = [];
        fechaSeleccionada.value = null;
        form.value.franja_turno_id = null;
        return;
    }

    franjas.value = await franjaStore.getDisponibles(form.value.servicio_id);
    inicializarFecha();
}

async function onCambioServicio() {
    form.value.franja_turno_id = null;
    await cargarFranjas();
}

onMounted(async () => {
    servicios.value = await servicioStore.getServiciosActivos();
    await cargarFranjas();
    cargando.value = false;
});

async function enviar() {
    error.value = '';
    exito.value = '';
    enviando.value = true;

    const payload = {
        franja_turno_id: form.value.franja_turno_id,
        nombre: form.value.nombre,
        email: form.value.email,
        telefono: form.value.telefono,
        notas: form.value.notas,
        ...(form.value.servicio_id ? { servicio_id: form.value.servicio_id } : {}),
    };

    try {
        const response = await reservaStore.createReserva(payload);
        exito.value = response.data.message ?? 'Tu solicitud fue enviada. Te confirmaremos el turno a la brevedad.';
        form.value = {
            servicio_id: requiereServicio.value ? null : form.value.servicio_id,
            franja_turno_id: null,
            nombre: '',
            email: '',
            telefono: '',
            notas: '',
        };
        await cargarFranjas();
    } catch (e: any) {
        const errors = e.response?.data?.errors;
        error.value = errors
            ? Object.values(errors).flat().join(' ')
            : (e.response?.data?.message ?? 'No se pudo enviar la reserva.');
    } finally {
        enviando.value = false;
    }
}
</script>
