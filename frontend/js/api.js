// Penghubung ke backend (CodeIgniter 4). Website tetap jalan tanpa backend (misalnya di GitHub Pages):
// rasa memakai data bawaan dan pilihan favorit disimpan di perangkat ini saja.
const DASAR = (window.COCA_API || 'api').replace(/\/$/, '');
const BATAS_WAKTU = 6000;

async function minta(jalur, opsi = {}) {
  const ctrl = new AbortController();
  const timer = setTimeout(() => ctrl.abort(), BATAS_WAKTU);
  try {
    const res = await fetch(`${DASAR}/${jalur}`, {
      ...opsi,
      signal: ctrl.signal,
      credentials: 'omit',
      headers: { Accept: 'application/json', ...(opsi.body ? { 'Content-Type': 'application/json' } : {}) },
    });
    const teks = await res.text();
    let isi = null;
    try { isi = teks ? JSON.parse(teks) : null; } catch { isi = null; }
    return { ok: res.ok, status: res.status, isi };
  } finally {
    clearTimeout(timer);
  }
}

let statusBackend = null;
export async function backendAktif() {
  if (statusBackend !== null) return statusBackend;
  try {
    const r = await minta('health');
    statusBackend = r.ok && r.isi && r.isi.status === 'ok';
  } catch {
    statusBackend = false;
  }
  return statusBackend;
}

export async function ambilRasa() {
  const r = await minta('rasa');
  return r.ok && Array.isArray(r.isi && r.isi.data) ? r.isi.data : null;
}

export async function ambilFavorit() {
  const r = await minta('favorit');
  return r.ok && r.isi ? r.isi.data : null;
}

export async function ambilKesan() {
  const r = await minta('kesan');
  return r.ok && Array.isArray(r.isi && r.isi.data) ? r.isi.data : [];
}

export async function kirimKesan(data) {
  return minta('kesan', { method: 'POST', body: JSON.stringify(data) });
}
