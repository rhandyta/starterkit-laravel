const BASE_URL = `${window.location.protocol}//${window.location.host}/`;
const SEGMENT_URL = `${BASE_URL}${window.location.pathname}`;
const API_URL = `${BASE_URL}/api/`;

Object.defineProperty(String.prototype, "capitalize", {
    value: function () {
        return this.charAt(0).toUpperCase() + this.slice(1);
    },
    enumerable: false,
});

/**
 * Mengubah nilai tanggal menjadi objek Date yang valid.
 * Mendukung Date, timestamp, ISO string, atau format 'YYYY-MM-DD'.
 */
function parseValidDate(value) {
    if (!value) return null;

    if (value instanceof Date) {
        return Number.isNaN(value.getTime()) ? null : value;
    }

    if (typeof value === 'string') {
        const trimmed = value.trim();
        if (!trimmed) return null;

        // Tangani format 'YYYY-MM-DD' sebagai tanggal lokal agar tidak bergeser hari
        const dateOnlyMatch = /^(\d{4})-(\d{2})-(\d{2})$/.exec(trimmed);
        if (dateOnlyMatch) {
            const year = Number(dateOnlyMatch[1]);
            const month = Number(dateOnlyMatch[2]) - 1;
            const day = Number(dateOnlyMatch[3]);
            const localDate = new Date(year, month, day);
            return Number.isNaN(localDate.getTime()) ? null : localDate;
        }

        // Tangani format 'YYYY-MM-DD HH:mm:ss' (umum dari MySQL/Laravel)
        const normalizedSql = /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/.test(trimmed)
            ? trimmed.replace(' ', 'T')
            : trimmed;

        const parsed = new Date(normalizedSql);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
    }

    const parsed = new Date(value);
    return Number.isNaN(parsed.getTime()) ? null : parsed;
}

/**
 * Format tanggal ke bahasa Indonesia, contoh: "31 Maret 2024"
 * @param {string|number|Date} dateString
 * @param {string} fallback - Nilai pengganti jika input kosong atau tidak valid
 * @param {string} [timeZone] - Opsional, contoh: 'Asia/Jakarta'
 */
function formatDate(dateString, fallback = '-', timeZone = undefined) {
    const date = parseValidDate(dateString);
    if (!date) return fallback;

    const options = {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        ...(timeZone ? { timeZone } : {}),
    };

    return new Intl.DateTimeFormat('id-ID', options).format(date);
}

/**
 * Format tanggal + waktu ke bahasa Indonesia, contoh: "31 Maret 2024 14:30"
 * @param {string|number|Date} dateString
 * @param {string} fallback - Nilai pengganti jika input kosong atau tidak valid
 * @param {object} [opts]
 * @param {string} [opts.timeZone] - Opsional, contoh: 'Asia/Jakarta'
 * @param {string} [opts.separator=' '] - Pemisah antara tanggal dan jam
 * @param {boolean} [opts.colonTime=true] - Gunakan ':' (14:30) alih-alih '.' bawaan id-ID (14.30)
 */
function formatDateTime(dateString, fallback = '-', opts = {}) {
    const date = parseValidDate(dateString);
    if (!date) return fallback;

    const {
        timeZone,
        separator = ' ',
        colonTime = true,
    } = opts;

    const datePart = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        ...(timeZone ? { timeZone } : {}),
    }).format(date);

    let timePart = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
        ...(timeZone ? { timeZone } : {}),
    }).format(date);

    if (colonTime) {
        timePart = timePart.replace('.', ':');
    }

    return `${datePart}${separator}${timePart}`;
}