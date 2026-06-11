<template>
    <div class="min-h-screen flex flex-col bg-cream">

        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-50 border-b border-gray-100 bg-cream/95 backdrop-blur-sm">
            <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
                <Link href="/" class="flex items-center shrink-0">
                    <ApplicationLogo class="h-8 w-auto" />
                </Link>

                <nav class="hidden md:flex items-center gap-6">
                    <button type="button" class="text-sm text-gray-600 hover:text-dark transition-colors" @click="abrirChat('Quiero conocer los servicios de fisioterapia', '¿Qué tipo de tratamiento o molestia querés consultar?')">
                        Servicios
                    </button>
                    <button type="button" class="text-sm text-gray-600 hover:text-dark transition-colors" @click="abrirChat('', 'Mostrá los próximos talleres y clases disponibles', true)">
                        Talleres
                    </button>
                    <button type="button" class="text-sm text-gray-600 hover:text-dark transition-colors" @click="abrirChat('Busco consejos de salud y prevención', '¿Sobre qué tema te gustaría leer?')">
                        Artículos
                    </button>
                    <Link :href="route('turnos')" class="btn-secondary !py-2 !px-5 text-xs">
                        Reservar turno
                    </Link>
                </nav>

                <button type="button" class="md:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100" @click="menuAbierto = !menuAbierto">
                    <svg v-if="!menuAbierto" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg v-else class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </header>

        <!-- Menú móvil -->
        <div v-if="menuAbierto" class="fixed top-16 left-0 right-0 z-40 bg-white border-b border-gray-100 shadow-md px-4 py-4 flex flex-col gap-3 md:hidden">
            <Link :href="route('turnos')" class="text-dark font-medium text-sm" @click="menuAbierto = false">Reservar turno</Link>
            <button type="button" class="text-gray-700 hover:text-dark text-sm font-medium text-left" @click="cerrarMenu(); abrirChat('Quiero conocer los servicios', '¿Qué tratamiento te interesa?')">Servicios</button>
            <button type="button" class="text-gray-700 hover:text-dark text-sm font-medium text-left" @click="cerrarMenu(); abrirChat('', 'Mostrá los próximos talleres', true)">Talleres</button>
            <button type="button" class="text-gray-700 hover:text-dark text-sm font-medium text-left" @click="cerrarMenu(); abrirChat('Busco consejos de salud', '¿Sobre qué tema querés leer?')">Artículos</button>
        </div>

        <!-- Contenido -->
        <main class="flex-1 pt-16">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 bg-white px-4 py-12 pb-28">
            <div class="max-w-6xl mx-auto grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <ApplicationLogo class="h-7 w-auto mb-3" />
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Fisioterapia personalizada en Málaga. Recuperá tu bienestar con tratamientos, talleres y acompañamiento profesional.
                    </p>
                </div>
                <div>
                    <h3 class="font-titulo font-bold text-dark text-sm mb-3">Explorar</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><Link :href="route('turnos')" class="hover:text-dark transition-colors">Reservar turno</Link></li>
                        <li><button type="button" class="hover:text-dark transition-colors" @click="abrirChat('Servicios', '¿Qué tratamiento te interesa?')">Servicios</button></li>
                        <li><button type="button" class="hover:text-dark transition-colors" @click="abrirChat('', 'Mostrá los talleres', true)">Talleres</button></li>
                        <li><button type="button" class="hover:text-dark transition-colors" @click="abrirChat('Artículos', '¿Sobre qué tema querés leer?')">Artículos</button></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-titulo font-bold text-dark text-sm mb-3">¿Listo para empezar?</h3>
                    <p class="text-sm text-gray-500 mb-4">Reservá tu turno online en pocos pasos.</p>
                    <Link :href="route('turnos')" class="btn-secondary inline-block !py-2.5 !px-5 text-xs">
                        Reservar turno
                    </Link>
                </div>
            </div>
            <p class="text-center text-xs text-gray-400 mt-10">© {{ anio }} FisioMálaga · Málaga, España</p>
        </footer>

        <!-- Chat pantalla completa -->
        <transition name="slide-up">
            <div v-if="chat.abierto" class="fixed inset-0 z-40 bg-cream flex flex-col pt-16 pb-20">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <span class="font-titulo font-bold text-dark text-sm">FisioMálaga</span>
                    <button type="button" class="text-gray-400 hover:text-dark" @click="chat.abierto = false">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-4 py-4 flex flex-col gap-3">
                    <div
                        v-for="(mensaje, index) in chat.mensajes"
                        :key="index"
                        :class="mensaje.rol === 'usuario' ? 'items-start' : 'items-end'"
                        class="flex flex-col"
                    >
                        <div
                            :class="mensaje.rol === 'usuario'
                                ? 'bg-white text-dark border border-gray-100 rounded-tl-2xl rounded-tr-2xl rounded-br-2xl'
                                : 'bg-dark text-white rounded-tl-2xl rounded-tr-2xl rounded-bl-2xl'"
                            class="max-w-xs px-4 py-3 text-sm shadow-sm"
                        >
                            {{ mensaje.contenido }}
                        </div>
                    </div>

                    <div v-if="chat.cargando" class="flex flex-col items-end">
                        <div class="bg-dark text-white rounded-2xl px-4 py-3 text-sm shadow-sm">
                            Escribiendo...
                        </div>
                    </div>
                </div>
            </div>
        </transition>

        <!-- Chat input fijo -->
        <div class="fixed bottom-0 left-0 right-0 z-50 border-t border-gray-100 bg-cream/95 backdrop-blur-sm px-4 py-3">
            <div class="max-w-2xl mx-auto flex gap-2 items-center">
                <input
                    v-model="pregunta"
                    type="text"
                    placeholder="¿En qué te puedo ayudar?"
                    class="flex-1 border border-gray-300 rounded-full px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/30"
                    @keydown.enter="enviarPregunta"
                />
                <button type="button" class="btn-send shrink-0" @click="enviarPregunta">
                    Enviar
                </button>
            </div>
        </div>

    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import { useChatStore } from '@/stores/chat';

const menuAbierto = ref(false);
const chat = useChatStore();
const pregunta = ref('');
const anio = new Date().getFullYear();

function cerrarMenu() {
    menuAbierto.value = false;
}

function abrirChat(pregunta: string, respuesta: string, enviarDirecto = false) {
    if (enviarDirecto && !pregunta) {
        chat.enviarMensaje(respuesta);
        return;
    }
    chat.iniciarConversacion(pregunta, respuesta);
}

function enviarPregunta() {
    if (!pregunta.value.trim()) return;
    chat.enviarMensaje(pregunta.value);
    pregunta.value = '';
}
</script>
