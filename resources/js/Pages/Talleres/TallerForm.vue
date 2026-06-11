<template>
    <form @submit.prevent="onSubmit">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input v-model="form.nombre" type="text" class="mt-1 w-full border rounded px-3 py-2 text-sm" @input="generateSlug" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input v-model="form.slug" type="text" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea v-model="form.descripcion" rows="3" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha y hora</label>
                <input v-model="form.fecha" type="datetime-local" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Lugar</label>
                <input v-model="form.lugar" type="text" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Cupo máximo</label>
                    <input v-model="form.capacidad_maxima" type="number" min="1" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Precio (€)</label>
                    <input v-model="form.precio" type="number" step="0.01" min="0" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">URL de inscripción</label>
                <input v-model="form.url_inscripcion" type="url" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div class="flex items-center gap-2">
                <input v-model="form.activo" type="checkbox" id="activo" class="rounded" />
                <label for="activo" class="text-sm font-medium text-gray-700">Activo</label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Imagen principal</label>
                <div v-if="form.imagen_url" class="mt-2 mb-2">
                    <img :src="form.imagen_url" alt="Imagen actual" class="h-20 w-20 object-cover rounded" />
                </div>
                <input type="file" accept="image/*" class="mt-1 w-full text-sm" @change="onImagenChange" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Galería</label>
                <input type="file" accept="image/*" multiple class="mt-1 w-full text-sm" @change="onImagenesChange" />
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <Link :href="route('talleres.index')" class="px-4 py-2 text-sm border rounded hover:bg-gray-50">Cancelar</Link>
            <button type="submit" class="px-4 py-2 text-sm bg-gray-800 text-white rounded hover:bg-gray-700">Guardar</button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps<{ taller: any }>();
const emit = defineEmits(['submit']);
const form = ref({ ...props.taller });

function generateSlug() {
    form.value.slug = form.value.nombre.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
}

function onImagenChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) { form.value.imagen = file; form.value.imagen_url = URL.createObjectURL(file); }
}

function onImagenesChange(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (files) form.value.nuevasImagenes = Array.from(files);
}

function onSubmit() { emit('submit', form.value); }
</script>
