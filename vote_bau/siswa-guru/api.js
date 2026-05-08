const BASE_URL = `${window.location.protocol}//${window.location.hostname}/API_updated/API/index.php`;

async function apiPost(action, body = {}) {
  const res = await fetch(`${BASE_URL}?action=${action}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(body),
  });

  if (!res.ok) {
    throw new Error(`HTTP ${res.status}`);
  }

  return res.json();
}

async function apiGet(action, params = {}) {
  const qs = new URLSearchParams({
    action,
    ...params
  });

  const res = await fetch(`${BASE_URL}?${qs}`);

  if (!res.ok) {
    throw new Error(`HTTP ${res.status}`);
  }

  return res.json();
}


const Session = {
  set(user) {
    localStorage.setItem('user', JSON.stringify(user));
  },

  get() {
    return JSON.parse(localStorage.getItem('user') || 'null');
  },

  clear() {
    localStorage.removeItem('user');
  },

  require() {
    if (!Session.get()) {
      window.location.href = 'login.html';
    }
  },

  requireAdmin() {
    const user = Session.get();

    if (!user || user.role?.toLowerCase() !== 'admin') {
      window.location.href = 'login.html';
    }
  }
};


async function loginUser(event) {
  event.preventDefault();

  const username = document.querySelector('input[name="username"]')?.value.trim();
  const password = document.querySelector('input[name="password"]')?.value.trim();

  if (!username || !password) {
    showPopup('errorPopup', 'Username dan password harus diisi.');
    return;
  }

  setLoading(true);

  try {
    const data = await apiPost('login', {
      username,
      password
    });

    if (data.status === 'success') {

      Session.set(data.user);

      const role = data.user.role?.toLowerCase();

      if (role === 'admin') {
        window.location.href = 'admin.html';

      } else if (data.user.sudah_voting) {
        window.location.href = 'login.html';

      } else {
        window.location.href = 'dashboard.html';
      }

    } else if (data.status === 'sudah_voting') {

      showPopup(
        'errorPopup',
        data.message || 'Kamu sudah pernah voting.'
      );

    } else {

      showPopup(
        'errorPopup',
        data.message || 'Username atau password salah.'
      );
    }

  } catch (err) {

    console.error('Login error:', err);

    showPopup(
      'errorPopup',
      'Gagal terhubung ke server. Coba lagi.'
    );

  } finally {
    setLoading(false);
  }
}


function fillUserInfo() {
  const user = Session.get();

  if (!user) {
    window.location.href = 'login.html';
    return;
  }

  const nama =
    user.nama ||
    user.username ||
    '-';

  const nipd =
    user.nipd ||
    user.no_induk ||
    user.nis ||
    user.nip ||
    user.nipd_siswa ||
    user.nipd_guru ||
    user.id_siswa ||
    user.id_guru ||
    '-';

  const inisial = nama.charAt(0).toUpperCase();

  const nameEl =
    document.getElementById('user-name') ||
    document.querySelector('.user-info .name');

  const nipEl =
    document.getElementById('user-nipd') ||
    document.querySelector('.user-info .nipd');

  const avatarEl =
    document.getElementById('user-avatar') ||
    document.querySelector('.avatar');

  const greetEl =
    document.getElementById('user-greeting');

  if (nameEl) {
    nameEl.textContent = nama;
  }

  if (nipEl) {
    nipEl.textContent = 'NIPD: ' + nipd;
  }

  if (avatarEl) {
    avatarEl.textContent = inisial;
  }

  if (greetEl) {
    greetEl.textContent = `Halo, ${nama}! 👋`;
  }
}


async function initDashboard() {
  Session.require();

  fillUserInfo();

  const user = Session.get();

  try {
    const kandidatRes = await apiGet('get_kandidat');

    if (!kandidatRes.data || kandidatRes.data.length === 0) {
      console.warn('Tidak ada data kandidat');
      return;
    }

    const id_periode = kandidatRes.data[0].id_periode;

    const res = await apiGet('cek_vote', {
      id_user: user.id_user,
      id_periode
    });

    const sudah = res.sudah;

    const badgeOsis = document.getElementById('badge-osis');
    const badgeMpk = document.getElementById('badge-mpk');

    if (badgeOsis) {
      badgeOsis.textContent =
        sudah ? 'Sudah Voting' : 'Belum Voting';
    }

    if (badgeMpk) {
      badgeMpk.textContent =
        sudah ? 'Sudah Voting' : 'Belum Voting';
    }

  } catch (err) {
    console.error('Gagal cek status voting:', err);
  }
}


async function initVoting() {
  Session.require();

  fillUserInfo();

  const user = Session.get();

  const successStrong =
    document.querySelector('#overlaySuccess .modal p strong');

  if (successStrong) {
    successStrong.textContent =
      user.nama || user.username || 'User';
  }

  const organisasi =
    document.body.dataset.organisasi || null;

  try {
    const res = await apiGet('get_kandidat');

    const filtered = organisasi
      ? res.data.filter(k => k.organisasi === organisasi)
      : res.data;

    renderKandidat(filtered);

  } catch (err) {
    console.error('Gagal load kandidat:', err);
  }
}

function renderKandidat(kandidatList) {
  const grid = document.querySelector('.card-grid');

  if (!grid || !kandidatList || kandidatList.length === 0) {
    if (grid) {
      grid.innerHTML = `
        <p style="text-align:center;color:#6b7280;">
          Data kandidat tidak tersedia.
        </p>
      `;
    }
    return;
  }

  grid.innerHTML = '';

  kandidatList.forEach((k, i) => {

    const nomor = i + 1;

    const nama =
      k.nama_ketua || '-';

    const jabatan =
      k.organisasi || '-';

    const visi =
      k.visi || '-';

    const misi =
      k.misi || '-';

    const idKandidat =
      k.id_kandidat;

    const idPeriode =
      k.id_periode;

    const label =
      `Kandidat ${nomor}`;

    grid.innerHTML += `
      <div class="candidate-card"
        onclick="pilih(${idKandidat}, '${label}', '${nama}', ${idPeriode})">

        <div class="nomor">${nomor}</div>

        <div class="photos">
          <div class="photo">👤</div>
        </div>

        <h3>${label}</h3>

        <div class="roles">
          <strong>${nama}</strong> — ${jabatan}
        </div>

        <hr class="divider-line">

        <div class="visi">
          <strong>Visi:</strong> ${visi}<br>
          <strong>Misi:</strong> ${misi}
        </div>

        <button class="btn-pilih"
          onclick="event.stopPropagation();
          pilih(${idKandidat}, '${label}', '${nama}', ${idPeriode})">

          Pilih ${label}
        </button>
      </div>
    `;
  });
}

function logout() {
  Session.clear();
  window.location.href = 'login.html';
}


let _pilihanIdKandidat = null;
let _pilihanIdPeriode = null;

function pilih(idKandidat, labelKandidat, namaKandidat, idPeriode) {

  _pilihanIdKandidat = idKandidat;
  _pilihanIdPeriode = idPeriode;

  const el = document.getElementById('namaKandidat');

  if (el) {
    el.textContent = `${labelKandidat} – ${namaKandidat}`;
  }

  showOverlay('overlayKonfirmasi');
}

function tutupKonfirmasi() {
  hideOverlay('overlayKonfirmasi');

  _pilihanIdKandidat = null;
  _pilihanIdPeriode = null;
}

async function konfirmasi() {

  Session.require();

  const user = Session.get();

  if (!_pilihanIdKandidat) {
    tutupKonfirmasi();
    return;
  }

  setLoading(true);

  try {

    const data = await apiPost('insert_voting', {
      id_user: user.id_user,
      id_kandidat: _pilihanIdKandidat,
      id_periode: _pilihanIdPeriode,
    });

    tutupKonfirmasi();

    if (data.status === 'success') {

      const el =
        document.getElementById('namaKandidatSuccess');

      if (el) {
        el.textContent =
          document.getElementById('namaKandidat')?.textContent || '';
      }

      showOverlay('overlaySuccess');

    } else {

      alert(data.message || 'Voting gagal. Coba lagi.');
    }

  } catch (err) {

    console.error('Voting error:', err);

    tutupKonfirmasi();

    alert('Gagal terhubung ke server.');

  } finally {

    setLoading(false);
  }
}


function selesai() {

  hideOverlay('overlaySuccess');

  const organisasi =
    document.body.dataset.organisasi || '';

  if (organisasi === 'OSIS') {

    Session.clear();
    window.location.href = 'login.html';

  } else {

    window.location.href = 'vote-osis.html';
  }
}


async function initRiwayat() {
  Session.require();

  const user = Session.get();

  const nameEl =
    document.querySelector('.user-info .name');

  if (nameEl) {
    nameEl.textContent =
      user.nama || user.username || '-';
  }
}


function initProfile() {

  Session.require();

  const user = Session.get();

  const fields = {
    'profile-nama': user.nama,
    'profile-username': user.username,
    'profile-email': user.email,
    'profile-nohp': user.no_hp,
    'profile-role': user.role,
  };

  for (const [id, val] of Object.entries(fields)) {

    const el = document.getElementById(id);

    if (el) {
      el.textContent = val || '-';
    }
  }
}


function showOverlay(id) {
  document.getElementById(id)?.classList.add('show');
}

function hideOverlay(id) {
  document.getElementById(id)?.classList.remove('show');
}

function showPopup(id, pesan) {

  const el = document.getElementById(id);

  if (!el) return;

  const p = el.querySelector('p');

  if (p && pesan) {
    p.textContent = pesan;
  }

  el.classList.add('show');
}

function closePopup(id) {
  document.getElementById(id)?.classList.remove('show');
}

function setLoading(on) {

  const btn =
    document.querySelector('.btn-login, .btn-confirm, .btn-pilih');

  if (!btn) return;

  btn.disabled = on;
  btn.style.opacity = on ? '0.6' : '1';
}