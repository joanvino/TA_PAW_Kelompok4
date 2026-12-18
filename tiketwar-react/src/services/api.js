const API_URL = import.meta.env.VITE_API_URL;

export class ApiError extends Error {
    constructor(status, pesan, errors = {}) {
        super(pesan);
        this.status = status;
        this.errors = errors;
    }
}

async function request(path, options = {}) {
    let response;

    try {
        response = await fetch(`${API_URL}${path}`, {
            ...options,
            headers: {
                Accept: 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...options.headers,
            },
        });
    } catch {
        throw new ApiError(
            0,
            'Tidak dapat terhubung ke server. Periksa php artisan serve dan CORS.',
        );
    }

    const body = await response.json().catch(() => null);

    if (!response.ok) {
        throw new ApiError(
            response.status,
            body?.message ?? 'Terjadi kesalahan pada server.',
            body?.errors ?? {},
        );
    }

    return body;
}

// Mengambil daftar konser
export function getDaftarKonser() {
    return request('/konser').then((body) => body.data);
}

// Mengambil detail konser
export function getKonser(id) {
    return request(`/konser/${id}`).then((body) => body.data);
}

// Membuat pesanan tiket
export function buatPesanan(konserId, data) {
    return request(`/konser/${konserId}/pesanan`, {
        method: 'POST',
        body: JSON.stringify(data),
    }).then((body) => body.data);
}

// Mengambil daftar ulasan konser
export function getUlasan(konserId) {
    return request(`/konser/${konserId}/ulasan`);
}

// Mengirim ulasan konser
export function buatUlasan(data) {
    return request('/ulasan', {
        method: 'POST',
        body: JSON.stringify(data),
    });
}
