<template>
    <form @submit.prevent="onSubmit">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input v-model="form.nombre" type="text" required class="mt-1 w-full border rounded px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Descripción breve</label>
                <textarea v-model="form.descripcion" rows="3" maxlength="500" class="mt-1 w-full border rounded px-3 py-2 text-sm" placeholder="Máximo 500 caracteres" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Enlace</label>
                <input v-model="form.link" type="url" class="mt-1 w-full border rounded px-3 py-2 text-sm" placeholder="https://..." />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Orden</label>
                <input v-model.number="form.orden" type="number" min="0" class="mt-1 w-full border rounded px-3 py-2 text-sm" />
                <p class="text-xs text-gray-500 mt-1">Menor número = aparece primero.</p>
            </div>

            <div class="flex items-center gap-2">
                <input v-model="form.activo" type="checkbox" id="activo" class="rounded" />
                <label for="activo" class="text-sm font-medium text-gray-700">Activo (visible en el sitio)</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Imagen</label>
                <div v-if="form.imagen_url" class="mt-2 mb-2">
                    <img :src="form.imagen_url" :alt="form.nombre" class="h-24 w-auto max-w-full object-contain rounded border bg-gray-50 p-2" />
                </div>
                <input type="file" accept="image/*" class="mt-1 w-full text-sm" @change="onImagenChange" />
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <Link :href="route('certificaciones.index')" class="px-4 py-2 text-sm border rounded hover:bg-gray-50">
                Cancelar
            </Link>
            <button type="submit" class="px-4 py-2 text-sm bg-gray-800 text-white rounded hover:bg-gray-700">
                Guardar
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps<{ certificacion: any }>();
const emit = defineEmits(['submit']);
const form = ref({ ...props.certificacion });

function onImagenChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) {
        form.value.imagen = file;
        form.value.imagen_url = URL.createObjectURL(file);
    }
}

function onSubmit() {
    emit('submit', form.value);
}
</script>
