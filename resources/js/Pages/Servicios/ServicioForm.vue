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
                <label class="block text-sm font-medium text-gray-700">Especialidad</label>
                <select v-model="form.especialidad_id" class="mt-1 w-full border rounded px-3 py-2 text-sm">
                    <option value="">Seleccioná una especialidad</option>
                    <option v-for="esp in especialidades" :key="esp.id" :value="esp.id">
                        {{ esp.nombre }}
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea v-model="form.descripcion" rows="3" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Duración (minutos)</label>
                    <input v-model="form.duracion_minutos" type="number" min="1" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Precio (€)</label>
                    <input v-model="form.precio" type="number" step="0.01" min="0" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                </div>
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
                <label class="block text-sm font-medium text-gray-700">Galería de imágenes</label>
                <div v-if="form.imagenes && form.imagenes.length" class="flex gap-2 mt-2 mb-2 flex-wrap">
                    <div v-for="img in form.imagenes" :key="img.id" class="relative">
                        <img :src="img.url" alt="Imagen" class="h-20 w-20 object-cover rounded" />
                    </div>
                </div>
                <input type="file" accept="image/*" multiple class="mt-1 w-full text-sm" @change="onImagenesChange" />
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6">
            <Link :href="route('servicios.index')" class="px-4 py-2 text-sm border rounded hover:bg-gray-50">
                Cancelar
            </Link>
            <button type="submit" class="px-4 py-2 text-sm bg-gray-800 text-white rounded hover:bg-gray-700">
                Guardar
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps<{ servicio: any }>();
const emit = defineEmits(['submit']);

const form = ref({ ...props.servicio });
const especialidades = ref<{ id: number; nombre: string }[]>([]);

onMounted(async () => {
    const response = await axios.get('/api/especialidades');
    especialidades.value = response.data.data;
});

function generateSlug() {
    form.value.slug = form.value.nombre
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-');
}

function onImagenChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) {
        form.value.imagen = file;
        form.value.imagen_url = URL.createObjectURL(file);
    }
}

function onImagenesChange(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (files) {
        form.value.nuevasImagenes = Array.from(files);
    }
}

function onSubmit() {
    emit('submit', form.value);
}
</script>
