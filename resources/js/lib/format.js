const angka = new Intl.NumberFormat('id-ID');

export function formatNumber(value) {
    return angka.format(value);
}

export function formatDate(value) {
    return new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(value));
}
