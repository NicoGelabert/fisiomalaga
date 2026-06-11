import { defineStore } from 'pinia';
import axios from 'axios';

export const useReservaStore = defineStore('reservas', {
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
        async getReservas({ url = '/api/reservas', search = '', estado = '', per_page = 10, sort_field = 'created_at', sort_direction = 'desc' } = {}) {
            this.loading = true;
            try {
                const response = await axios.get(url, {
                    params: { search, estado, per_page, sort_field, sort_direction }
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

        async getReserva(id: number) {
            return axios.get(`/api/reservas/${id}`);
        },

        async createReserva(data: any) {
            return axios.post('/api/reservas', data);
        },

        async confirmar(id: number) {
            return axios.patch(`/api/reservas/${id}/confirmar`);
        },

        async rechazar(id: number) {
            return axios.patch(`/api/reservas/${id}/rechazar`);
        },

        async cancelar(id: number) {
            return axios.patch(`/api/reservas/${id}/cancelar`);
        },
    }
});
