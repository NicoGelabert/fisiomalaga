import { defineStore } from 'pinia';
import axios from 'axios';

export const useFranjaTurnoStore = defineStore('franjas-turno', {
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
        async getFranjas({ url = '/api/franjas-turno', search = '', per_page = 10, sort_field = 'inicio', sort_direction = 'asc', disponibles = false } = {}) {
            this.loading = true;
            try {
                const response = await axios.get(url, {
                    params: { search, per_page, sort_field, sort_direction, disponibles: disponibles ? 1 : 0 }
                });
                const { data, meta } = response.data;
                this.data = data;
                this.total = meta?.total ?? data.length;
                this.page = meta?.current_page ?? 1;
                this.limit = meta?.per_page ?? data.length;
                this.from = meta?.from ?? null;
                this.to = meta?.to ?? null;
                this.links = meta?.links ?? [];
            } finally {
                this.loading = false;
            }
        },

        async getCalendario(desde: string, hasta: string) {
            const response = await axios.get('/api/franjas-turno/calendario', { params: { desde, hasta } });
            return response.data.data as any[];
        },

        async getDisponibles(servicioId?: number | null) {
            const params: Record<string, number> = {};
            if (servicioId) params.servicio_id = servicioId;
            const response = await axios.get('/api/franjas-turno/disponibles', { params });
            return response.data.data;
        },

        async getFranja(id: number) {
            return axios.get(`/api/franjas-turno/${id}`);
        },

        async createFranja(data: any) {
            return axios.post('/api/franjas-turno', data);
        },

        async updateFranja(data: any) {
            return axios.put(`/api/franjas-turno/${data.id}`, data);
        },

        async deleteFranja(id: number) {
            return axios.delete(`/api/franjas-turno/${id}`);
        },
    }
});
