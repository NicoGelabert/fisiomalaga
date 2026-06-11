import { defineStore } from 'pinia';
import axios from 'axios';

export const useArticuloStore = defineStore('articulos', {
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
        async getArticulos({ url = '/api/articulos', search = '', per_page = 10, sort_field = 'created_at', sort_direction = 'desc' } = {}) {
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
                if (key === 'imagen_url') continue;
                if (key === 'imagen' && data[key] instanceof File) {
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

        async createArticulo(articulo: any) {
            const form = this.toFormData(articulo);
            return axios.post('/api/articulos', form, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        },

        async updateArticulo(articulo: any) {
            const form = this.toFormData(articulo);
            form.append('_method', 'PUT');
            return axios.post(`/api/articulos/${articulo.id}`, form, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        },

        async deleteArticulo(id: number) {
            return axios.delete(`/api/articulos/${id}`);
        },

        async getArticulo(id: number) {
            return axios.get(`/api/articulos/${id}`);
        },
    }
});
