import { defineStore } from 'pinia';
import axios from 'axios';

export const useServicioStore = defineStore('servicios', {
    state: () => ({
        loading: false,
        data: [] as any[],
        total: 0,
        page: 1,
        limit: 10,
        from: null as number | null,
        to: null as number | null,
        links: [] as any[],
    }),

    actions: {
        async getServicios({ url = '/api/servicios', search = '', per_page = 10, sort_field = 'created_at', sort_direction = 'desc' } = {}) {
            this.loading = true;
            try {
                const response = await axios.get(url, {
                    params: { search, per_page, sort_field, sort_direction }
                });
                const { data, meta } = response.data;
                this.data = data;
                this.total = meta.total;
                this.page = meta.current_page;
                this.limit = meta.per_page;
                this.from = meta.from;
                this.to = meta.to;
                this.links = meta.links;
            } finally {
                this.loading = false;
            }
        },

        toFormData(data: any): FormData {
            const form = new FormData();
            for (const key in data) {
                if (data[key] === null || data[key] === undefined) continue;
                if (key === 'nuevasImagenes' && Array.isArray(data[key])) {
                    data[key].forEach((file: File) => form.append('imagenes[]', file));
                } else if (key === 'imagenes' || key === 'imagen_url') {
                    continue;
                } else if (key === 'imagen' && data[key] instanceof File) {
                    form.append('imagen', data[key]);
                } else if (key === 'imagen') {
                    continue;
                } else if (typeof data[key] === 'boolean') {
                    form.append(key, data[key] ? '1' : '0');
                } else {
                    form.append(key, data[key]);
                }
            }
            return form;
        },

        async createServicio(servicio: any) {
            const form = this.toFormData(servicio);
            return axios.post('/api/servicios', form, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        },

        async updateServicio(servicio: any) {
            const form = this.toFormData(servicio);
            form.append('_method', 'PUT');
            return axios.post(`/api/servicios/${servicio.id}`, form, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        },

        async deleteServicio(id: number) {
            return axios.delete(`/api/servicios/${id}`);
        },

        async getServicio(id: number) {
            return axios.get(`/api/servicios/${id}`);
        },

        async getServiciosActivos() {
            const response = await axios.get('/api/servicios', {
                params: { activo: 1, per_page: 100, sort_field: 'nombre', sort_direction: 'asc' },
            });
            return response.data.data as any[];
        },
    }
});
