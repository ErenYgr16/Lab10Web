(function () {
 'use strict';

 const root = document.getElementById('api-demo');
 if (!root) return;

 const API_URL = root.dataset.apiUrl;
 const CSRF_TOKEN = root.dataset.csrf;
 const LOGGED_IN = root.dataset.login === '1';

 const container = document.getElementById('daftar-artikel');
 const form = document.getElementById('form-artikel');
 const pesan = document.getElementById('pesan-api');
 const tombolSimpan = document.getElementById('tombol-simpan');
 const tombolBatal = document.getElementById('batal-ubah');
 const judulForm = document.getElementById('judul-form');
 const fJudul = document.getElementById('judul');
 const fIsi = document.getElementById('isi');
 const fKategori = document.getElementById('kategori');
 const fStatus = document.getElementById('status');

 let editId = null;
 const cache = new Map();

 function tampilkanPesan(teks, sukses) {
 pesan.textContent = teks;
 pesan.className = sukses ? 'sukses' : 'gagal';
 }

 // Request untuk POST/PUT/PATCH/DELETE: JSON + header CSRF, error menjadi Error.
 async function apiRequest(method, url, payload) {
 const options = {
 method: method,
 credentials: 'same-origin',
 headers: { 'Accept': 'application/json', 'X-CSRF-Token': CSRF_TOKEN }
 };
 if (payload !== undefined) {
 options.headers['Content-Type'] = 'application/json';
 options.body = JSON.stringify(payload);
 }

 let response;
 try {
 response = await fetch(url, options);
 } catch (networkError) {
 throw new Error('Tidak dapat terhubung ke server');
 }

 let result = null;
 try {
 result = await response.json();
 } catch (parseError) {
 // respons bukan JSON
 }

 if (!response.ok) {
 throw new Error((result && result.message) || `HTTP ${response.status}`);
 }
 if (!result || !result.success) {
 throw new Error((result && result.message) || 'Respons tidak valid');
 }
 return result;
 }

 function tombol(label, handler) {
 const b = document.createElement('button');
 b.type = 'button';
 b.textContent = label;
 b.addEventListener('click', handler);
 return b;
 }

 function buatItem(artikel) {
 const item = document.createElement('article');
 item.className = 'artikel-item';

 const judul = document.createElement('h3');
 const meta = document.createElement('p');
 const isi = document.createElement('p');

 // textContent: data pengguna ditampilkan sebagai teks, bukan HTML
 judul.textContent = artikel.judul;
 meta.className = 'meta';
 meta.textContent = 'Kategori: ' + (artikel.kategori || '-') +
 ' | Status: ' + artikel.status +
 ' | Tag: ' + (artikel.tag.length ? artikel.tag.join(', ') : '-');
 isi.textContent = artikel.isi;
 item.append(judul, meta, isi);

 if (LOGGED_IN) {
 const aksi = document.createElement('div');
 aksi.className = 'tombol-aksi';
 aksi.append(
 tombol('Ubah', () => mulaiUbah(artikel.id)),
 tombol(artikel.status === 'publish' ? 'Jadikan Draft' : 'Publish',
 () => ubahStatus(artikel)),
 tombol('Hapus', () => hapusArtikel(artikel))
 );
 item.appendChild(aksi);
 }
 return item;
 }

 async function loadArtikel() {
 container.textContent = 'Memuat data...'; // loading state
 try {
 const response = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
 if (!response.ok) {
 throw new Error(`HTTP ${response.status}`);
 }
 const result = await response.json();
 if (!result.success) {
 throw new Error(result.message || 'Gagal mengambil data');
 }

 cache.clear();
 container.replaceChildren();
 result.data.forEach((artikel) => {
 cache.set(artikel.id, artikel);
 container.appendChild(buatItem(artikel));
 });
 if (result.data.length === 0) {
 container.textContent = 'Belum ada artikel.'; // empty state
 }
 } catch (error) {
 container.textContent = 'Gagal memuat data: ' + error.message; // error state
 console.error(error);
 }
 }

 function resetForm() {
 editId = null;
 form.reset();
 judulForm.textContent = 'Tambah Artikel (tanpa reload)';
 tombolSimpan.textContent = 'Simpan Artikel';
 tombolBatal.hidden = true;
 }

 function mulaiUbah(id) {
 const artikel = cache.get(id);
 if (!artikel) return;
 editId = id;
 fJudul.value = artikel.judul;
 fIsi.value = artikel.isi;
 fKategori.value = artikel.kategori_id === null ? '' : String(artikel.kategori_id);
 fStatus.value = artikel.status;
 judulForm.textContent = 'Ubah Artikel #' + id;
 tombolSimpan.textContent = 'Perbarui Artikel';
 tombolBatal.hidden = false;
 tampilkanPesan('Mengubah artikel #' + id, true);
 if (form.scrollIntoView) form.scrollIntoView({ behavior: 'smooth' });
 }

 async function ubahStatus(artikel) {
 const statusBaru = artikel.status === 'publish' ? 'draft' : 'publish';
 try {
 // PATCH: hanya mengirim field yang berubah
 const result = await apiRequest('PATCH', `${API_URL}?id=${artikel.id}`, { status: statusBaru });
 tampilkanPesan(result.message, true);
 await loadArtikel();
 } catch (error) {
 tampilkanPesan('Gagal: ' + error.message, false);
 }
 }

 async function hapusArtikel(artikel) {
 if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) return;
 try {
 const result = await apiRequest('DELETE', `${API_URL}?id=${artikel.id}`);
 tampilkanPesan(result.message, true);
 if (editId === artikel.id) resetForm();
 await loadArtikel();
 } catch (error) {
 tampilkanPesan('Gagal: ' + error.message, false);
 }
 }

 form.addEventListener('submit', async (event) => {
 event.preventDefault();

 const payload = {
 judul: fJudul.value.trim(),
 isi: fIsi.value.trim(),
 kategori_id: fKategori.value === '' ? null : Number(fKategori.value),
 status: fStatus.value
 };

 tampilkanPesan('Mengirim data...', true);
 tombolSimpan.disabled = true;
 try {
 const result = editId === null
 ? await apiRequest('POST', API_URL, payload)
 : await apiRequest('PUT', `${API_URL}?id=${editId}`, payload);
 tampilkanPesan(result.message, true);
 resetForm();
 await loadArtikel();
 } catch (error) {
 tampilkanPesan('Gagal: ' + error.message, false);
 } finally {
 tombolSimpan.disabled = false;
 }
 });

 tombolBatal.addEventListener('click', () => {
 resetForm();
 tampilkanPesan('Perubahan dibatalkan.', true);
 });

 // Dimuat dengan defer: DOM sudah siap. Pengaman jika dimuat lebih awal.
 if (document.readyState === 'loading') {
 document.addEventListener('DOMContentLoaded', loadArtikel);
 } else {
 loadArtikel();
 }
})();
