<template>
    <PublicLayout>
        <!-- Hero -->
        <section class="px-4 py-12 sm:py-16 lg:py-20">
            <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="text-center lg:text-left">
                    <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-secondary mb-4">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        Fisioterapia en Málaga
                    </p>
                    <h1 class="font-titulo text-4xl sm:text-5xl lg:text-[3.25rem] font-black text-dark leading-[1.1] mb-5">
                        Recuperá tu bienestar, paso a paso.
                    </h1>
                    <p class="text-gray-600 text-base sm:text-lg leading-relaxed max-w-lg mx-auto lg:mx-0 mb-8">
                        Tratamientos personalizados, talleres grupales y consejos de salud. Reservá tu turno o consultá con nuestro asistente virtual.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                        <Link :href="route('turnos')" class="btn-secondary text-center">
                            Reservar turno
                        </Link>
                        <button type="button" class="btn-outline" @click="abrirAsistente">
                            Hablar con el asistente
                        </button>
                    </div>
                </div>

                <div class="relative hidden sm:block">
                    <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-secondary/20 via-white to-primary/25 border border-white shadow-xl overflow-hidden">
                        <div class="absolute inset-0 flex flex-col justify-center items-center p-8 text-center">
                            <div class="w-20 h-20 rounded-full bg-dark/5 flex items-center justify-center mb-6">
                                <svg class="w-10 h-10 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <p class="font-titulo font-bold text-dark text-xl mb-2">Tu salud, nuestra prioridad</p>
                            <p class="text-sm text-gray-600 max-w-xs">Atención cercana, planes a medida y seguimiento continuo.</p>
                        </div>
                        <div class="absolute -top-6 -right-6 w-32 h-32 rounded-full bg-primary/30 blur-2xl"></div>
                        <div class="absolute -bottom-8 -left-8 w-40 h-40 rounded-full bg-secondary/20 blur-2xl"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Acciones rápidas -->
        <section class="px-4 pb-12 sm:pb-16">
            <div class="max-w-6xl mx-auto">
                <div class="grid sm:grid-cols-3 gap-4">
                    <button type="button" class="home-card group text-left" @click="iniciarServicios">
                        <div class="w-11 h-11 rounded-2xl bg-secondary/15 group-hover:bg-secondary/25 flex items-center justify-center mb-4 transition-colors text-dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        </div>
                        <h3 class="font-titulo font-bold text-dark text-base mb-1 group-hover:text-secondary transition-colors">Servicios</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Conocé tratamientos y terapias adaptadas a vos.</p>
                    </button>
                    <button type="button" class="home-card group text-left" @click="iniciarTalleres">
                        <div class="w-11 h-11 rounded-2xl bg-primary/20 group-hover:bg-primary/30 flex items-center justify-center mb-4 transition-colors text-dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <h3 class="font-titulo font-bold text-dark text-base mb-1 group-hover:text-secondary transition-colors">Talleres</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Clases grupales, fechas y cupos disponibles.</p>
                    </button>
                    <button type="button" class="home-card group text-left" @click="iniciarArticulos">
                        <div class="w-11 h-11 rounded-2xl bg-dark/5 group-hover:bg-dark/10 flex items-center justify-center mb-4 transition-colors text-dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                        <h3 class="font-titulo font-bold text-dark text-base mb-1 group-hover:text-secondary transition-colors">Artículos</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Consejos de salud, prevención y recuperación.</p>
                    </button>
                </div>
            </div>
        </section>

        <!-- Cómo funciona -->
        <section class="px-4 py-12 sm:py-16 bg-white border-y border-gray-100">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="font-titulo text-2xl sm:text-3xl font-bold text-dark mb-2">¿Cómo reservar?</h2>
                    <p class="text-gray-500 text-sm sm:text-base">Tres pasos simples para tu próxima cita</p>
                </div>
                <div class="grid sm:grid-cols-3 gap-6 sm:gap-8">
                    <div v-for="(paso, i) in pasos" :key="paso.titulo" class="relative text-center sm:text-left">
                        <div class="inline-flex sm:flex w-10 h-10 rounded-full bg-dark text-white font-titulo font-bold text-sm items-center justify-center mb-4">
                            {{ i + 1 }}
                        </div>
                        <h3 class="font-titulo font-bold text-dark text-base mb-2">{{ paso.titulo }}</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">{{ paso.descripcion }}</p>
                    </div>
                </div>
                <div class="text-center mt-10">
                    <Link :href="route('turnos')" class="btn-secondary inline-block">
                        Empezar reserva
                    </Link>
                </div>
            </div>
        </section>

        <!-- Chips del chat -->
        <section class="px-4 py-12 sm:py-16">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="font-titulo text-2xl sm:text-3xl font-bold text-dark mb-2">¿Tenés dudas?</h2>
                <p class="text-gray-500 text-sm sm:text-base mb-6">Preguntale al asistente con un solo toque</p>
                <div class="flex flex-wrap gap-2 justify-center max-w-2xl mx-auto">
                    <button
                        v-for="chip in chipsChat"
                        :key="chip"
                        type="button"
                        class="px-4 py-2 rounded-full border border-gray-200 bg-white text-sm text-gray-700 hover:border-secondary hover:text-dark hover:shadow-sm transition-all"
                        @click="chat.enviarMensaje(chip)"
                    >
                        {{ chip }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Servicios destacados -->
        <section v-if="serviciosDestacados.length" class="px-4 py-12 sm:py-16 bg-white border-t border-gray-100">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="font-titulo text-2xl sm:text-3xl font-bold text-dark mb-1">Servicios destacados</h2>
                        <p class="text-gray-500 text-sm">Conocé nuestros tratamientos más consultados</p>
                    </div>
                    <button type="button" class="text-sm font-semibold text-secondary hover:text-dark transition-colors shrink-0" @click="iniciarServicios">
                        Ver todos →
                    </button>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <button
                        v-for="servicio in serviciosDestacados"
                        :key="servicio.id"
                        type="button"
                        class="home-card text-left"
                        @click="consultarServicio(servicio.nombre)"
                    >
                        <h3 class="font-titulo font-bold text-dark text-base mb-2">{{ servicio.nombre }}</h3>
                        <div class="flex flex-wrap gap-3 text-xs text-gray-500">
                            <span v-if="servicio.duracion_minutos">{{ servicio.duracion_minutos }} min</span>
                            <span v-if="servicio.precio">{{ formatPrecio(servicio.precio) }}</span>
                        </div>
                    </button>
                </div>
            </div>
        </section>

        <!-- Próximo taller -->
        <section v-if="proximoTaller" class="px-4 py-12 sm:py-16">
            <div class="max-w-6xl mx-auto">
                <div class="home-card lg:flex lg:items-center lg:justify-between lg:gap-8 !p-6 sm:!p-8 bg-gradient-to-r from-white to-secondary/5">
                    <div class="mb-6 lg:mb-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-secondary mb-2">Próximo taller</p>
                        <h2 class="font-titulo text-xl sm:text-2xl font-bold text-dark mb-3">{{ proximoTaller.nombre }}</h2>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-secondary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                {{ formatFechaTaller(proximoTaller.fecha) }}
                            </span>
                            <span v-if="proximoTaller.lugar" class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-secondary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                {{ proximoTaller.lugar }}
                            </span>
                            <span v-if="proximoTaller.precio">{{ formatPrecio(proximoTaller.precio) }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-secondary shrink-0" @click="iniciarTalleres">
                        Consultar taller
                    </button>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>

<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import { useChatStore } from '@/stores/chat';

interface ServicioDestacado {
    id: number;
    nombre: string;
    duracion_minutos: number | null;
    precio: string | null;
}

interface ProximoTaller {
    id: number;
    nombre: string;
    fecha: string;
    lugar: string | null;
    precio: string | null;
}

defineProps<{
    serviciosDestacados: ServicioDestacado[];
    proximoTaller: ProximoTaller | null;
}>();

const chat = useChatStore();

const chipsChat = [
    'Tengo dolor de espalda',
    '¿Qué talleres hay?',
    'Precios y servicios',
    '¿Cómo reservo un turno?',
];

const pasos = [
    { titulo: 'Elegí servicio y horario', descripcion: 'Seleccioná el tratamiento que necesitás y el turno que mejor te quede.' },
    { titulo: 'Confirmamos tu cita', descripcion: 'Revisamos tu solicitud y te confirmamos a la brevedad por email.' },
    { titulo: 'Te atendemos', descripcion: 'Acercate al centro y recibí atención personalizada de nuestro equipo.' },
];

function abrirAsistente() {
    chat.iniciarConversacion(
        'Hola, necesito ayuda',
        '¡Hola! Soy el asistente de FisioMálaga. ¿Querés reservar un turno, conocer servicios o ver talleres?'
    );
}

function iniciarServicios() {
    chat.iniciarConversacion(
        'Quiero conocer los servicios de fisioterapia',
        '¿Qué tipo de tratamiento o molestia querés consultar?'
    );
}

function iniciarTalleres() {
    chat.enviarMensaje('Mostrá los próximos talleres y clases disponibles');
}

function iniciarArticulos() {
    chat.iniciarConversacion(
        'Busco consejos de salud y prevención',
        '¿Sobre qué tema te gustaría leer? Por ejemplo: postura, deporte, recuperación...'
    );
}

function consultarServicio(nombre: string) {
    chat.enviarMensaje(`Quiero información sobre el servicio: ${nombre}`);
}

function formatPrecio(precio: string | number) {
    const n = Number(precio);
    return isNaN(n) ? precio : `${n.toFixed(2)} €`;
}

function formatFechaTaller(fecha: string) {
    const [datePart, timePart] = fecha.split(' ');
    const [y, m, d] = datePart.split('-');
    return `${d}/${m}/${y} ${timePart?.slice(0, 5) ?? ''}`;
}
</script>
