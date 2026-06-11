export function formatTurno(
    inicio?: string | null,
    fin?: string | null,
    options?: { fullYear?: boolean },
): string {
    if (!inicio || !fin) return '—';

    const [fecha, horaInicio] = inicio.split(' ');
    const [, horaFin] = fin.split(' ');
    const [anio, mes, dia] = fecha.split('-');
    const anioFmt = options?.fullYear ? anio : anio.slice(-2);

    return `${dia}/${mes}/${anioFmt} ${horaInicio} – ${horaFin}`;
}
