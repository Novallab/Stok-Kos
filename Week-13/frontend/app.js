/**
 * Week 13 - Task 02 & Task 03: Consume Laravel REST API dengan Fetch + JWT + CORS + FormData
 * Dijalankan dari origin terpisah (mis. http://localhost:3000) menuju http://127.0.0.1:8000/api
 */

let jwtToken = localStorage.getItem('stokkos_live_jwt') || null;

function getApiBase() {
  return document.getElementById('api-base').value.replace(/\/+$/, '');
}

function updateAuthUI() {
  const badge = document.getElementById('auth-badge');
  const btnLogout = document.getElementById('btn-logout');
  if (jwtToken) {
    badge.className = 'px-3 py-1 rounded-full text-xs font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';
    badge.textContent = 'JWT Active';
    btnLogout.classList.remove('hidden');
  } else {
    badge.className = 'px-3 py-1 rounded-full text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-500/30';
    badge.textContent = 'Belum Login';
    btnLogout.classList.add('hidden');
  }
}

// Task: POST /api/login
async function handleLogin(e) {
  e.preventDefault();
  const msg = document.getElementById('login-msg');
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;

  try {
    const res = await fetch(`${getApiBase()}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({ email, password }),
    });
    const json = await res.json();
    if (!res.ok) {
      msg.className = 'text-xs font-mono text-rose-400';
      msg.textContent = `Error ${res.status}: ${json.message || 'Login gagal'}`;
      return;
    }
    jwtToken = json.access_token;
    localStorage.setItem('stokkos_live_jwt', jwtToken);
    updateAuthUI();
    msg.className = 'text-xs font-mono text-emerald-400';
    msg.textContent = '200 OK: JWT diterima dan disimpan.';
    loadBarangs();
  } catch (err) {
    msg.className = 'text-xs font-mono text-rose-400';
    msg.textContent = `Network / CORS Error: ${err.message}. Pastikan Laravel berjalan dan config/cors.php mengizinkan origin ini.`;
  }
}

function handleLogout() {
  jwtToken = null;
  localStorage.removeItem('stokkos_live_jwt');
  updateAuthUI();
  document.getElementById('barang-list').innerHTML =
    '<p class="text-slate-400 text-xs col-span-full">Sudah logout. Silakan login kembali.</p>';
}

// Task 02: GET /api/barangs
async function loadBarangs() {
  const list = document.getElementById('barang-list');
  const base = getApiBase();
  document.getElementById('api-base-label').textContent = base;

  try {
    const res = await fetch(`${base}/barangs`, {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${jwtToken || ''}`,
      },
    });
    const json = await res.json();

    if (!res.ok) {
      list.innerHTML = `<p class="text-rose-400 text-xs font-mono col-span-full">HTTP ${res.status}: ${json.message || 'Gagal memuat data'}</p>`;
      return;
    }

    const items = json.data || [];
    if (!items.length) {
      list.innerHTML = '<p class="text-slate-400 text-xs col-span-full">Belum ada barang di database.</p>';
      return;
    }

    list.innerHTML = items.map(b => `
      <article class="bg-slate-950 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between gap-3">
        <div>
          ${b.image_url ? `<img src="${b.image_url}" alt="${b.nama}" class="w-full h-32 object-cover rounded-xl mb-3 border border-slate-800">` : ''}
          <div class="flex items-center justify-between text-xs mb-1">
            <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">${b.kategori}</span>
            <span class="font-mono font-bold text-emerald-400">${b.stok} ${b.satuan}</span>
          </div>
          <h3 class="font-bold text-white text-sm">${b.nama}</h3>
          <p class="text-xs text-slate-400 mt-1">${b.deskripsi || ''}</p>
        </div>
        <div class="flex gap-2 pt-2 border-t border-slate-800">
          <button onclick='fillEdit(${JSON.stringify(b)})' class="flex-1 py-1.5 rounded-lg bg-blue-600/20 text-blue-300 text-xs font-bold">Edit</button>
          <button onclick="deleteBarang(${b.id})" class="flex-1 py-1.5 rounded-lg bg-rose-600/20 text-rose-300 text-xs font-bold">Hapus</button>
        </div>
      </article>
    `).join('');
  } catch (err) {
    list.innerHTML = `<p class="text-rose-400 text-xs font-mono col-span-full">CORS / Network Error: ${err.message}</p>`;
  }
}

// Task 03: POST / PUT FormData (termasuk upload file gambar)
async function handleSaveBarang(e) {
  e.preventDefault();
  const msg = document.getElementById('crud-msg');
  const id = document.getElementById('barang-id').value;
  const formData = new FormData();

  formData.append('nama', document.getElementById('nama').value.trim());
  formData.append('kategori', document.getElementById('kategori').value);
  formData.append('stok', document.getElementById('stok').value);
  formData.append('satuan', document.getElementById('satuan').value.trim());
  formData.append('deskripsi', document.getElementById('deskripsi').value.trim());

  const file = document.getElementById('image').files[0];
  if (file) {
    formData.append('image', file);
  }
  if (id) {
    formData.append('_method', 'PUT');
  }

  const url = id ? `${getApiBase()}/barangs/${id}` : `${getApiBase()}/barangs`;

  try {
    // Jangan set Content-Type manual saat mengirim FormData; browser mengisi boundary multipart otomatis
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${jwtToken || ''}`,
      },
      body: formData,
    });
    const json = await res.json();
    if (!res.ok) {
      msg.className = 'text-xs font-mono text-rose-400';
      msg.textContent = `HTTP ${res.status}: ${JSON.stringify(json.errors || json.message)}`;
      return;
    }
    msg.className = 'text-xs font-mono text-emerald-400';
    msg.textContent = `HTTP ${res.status}: ${json.message || 'Berhasil disimpan'}`;
    resetForm();
    loadBarangs();
  } catch (err) {
    msg.className = 'text-xs font-mono text-rose-400';
    msg.textContent = `CORS / Network Error: ${err.message}`;
  }
}

function fillEdit(b) {
  document.getElementById('barang-id').value = b.id;
  document.getElementById('nama').value = b.nama;
  document.getElementById('kategori').value = b.kategori;
  document.getElementById('stok').value = b.stok;
  document.getElementById('satuan').value = b.satuan;
  document.getElementById('deskripsi').value = b.deskripsi || '';
  document.getElementById('crud-title').innerHTML = `2. Edit Barang #${b.id} (<code class="text-teal-400">PUT via FormData</code>)`;
}

async function deleteBarang(id) {
  if (!confirm(`Hapus barang #${id}?`)) return;
  try {
    const res = await fetch(`${getApiBase()}/barangs/${id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${jwtToken || ''}`,
      },
    });
    if (res.ok) {
      loadBarangs();
    } else {
      const json = await res.json();
      alert(`HTTP ${res.status}: ${json.message}`);
    }
  } catch (err) {
    alert(`CORS / Network Error: ${err.message}`);
  }
}

function resetForm() {
  document.getElementById('barang-form').reset();
  document.getElementById('barang-id').value = '';
  document.getElementById('crud-title').innerHTML = '2. Tambah Barang via <code class="text-teal-400">FormData</code>';
}

document.addEventListener('DOMContentLoaded', () => {
  updateAuthUI();
  if (jwtToken) loadBarangs();
});
