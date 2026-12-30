/* ==========================================================================
   E-Agenda Naskah Dinas — Client Interactions (100% Offline Vanilla JS)
   ========================================================================== */
(function () {
  'use strict';

  var CFG = window.EAGENDA_CONFIG || { baseUrl: '/', csrfName: 'csrf_test_name', csrfHash: '' };

  // ------------------------------------------------------------------------
  // 1. TOAST NOTIFICATIONS
  // ------------------------------------------------------------------------
  function showToast(message, type) {
    var stack = document.getElementById('toast-stack');
    if (!stack) return;
    var item = document.createElement('div');
    item.className = 'toast-item ' + (type || 'info');
    item.innerHTML = '<span>' + escapeHtml(message) + '</span>' +
      '<button type="button" class="toast-close" aria-label="Tutup">&times;</button>';
    item.querySelector('.toast-close').addEventListener('click', function () { item.remove(); });
    stack.appendChild(item);
    setTimeout(function () { if (item.parentNode) item.remove(); }, 4200);
  }
  window.showToast = showToast;

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  // ------------------------------------------------------------------------
  // 2. THEME MODE (LIGHT / DARK) & FONT SCALE (A / A+ / A++)
  // ------------------------------------------------------------------------
  function applyPrefs() {
    var theme = localStorage.getItem('eagenda_theme') || 'light';
    var scale = localStorage.getItem('eagenda_font_scale') || 'normal';
    document.documentElement.setAttribute('data-theme', theme);
    document.documentElement.setAttribute('data-font-scale', scale);

    document.querySelectorAll('[data-scale-btn]').forEach(function (btn) {
      btn.classList.toggle('active', btn.getAttribute('data-scale-btn') === scale);
    });
    var sunEl = document.getElementById('icon-theme-sun');
    var moonEl = document.getElementById('icon-theme-moon');
    if (sunEl && moonEl) {
      sunEl.style.display = theme === 'dark' ? 'inline-block' : 'none';
      moonEl.style.display = theme === 'dark' ? 'none' : 'inline-block';
    }
  }

  window.setFontScale = function (scale) {
    localStorage.setItem('eagenda_font_scale', scale);
    applyPrefs();
    var labels = { normal: 'Standar (100%)', lg: 'Besar (112%)', xl: 'Sangat Besar (125%)' };
    showToast('Ukuran tulisan: ' + (labels[scale] || scale), 'info');
  };

  window.toggleThemeMode = function () {
    var cur = localStorage.getItem('eagenda_theme') || 'light';
    var next = cur === 'dark' ? 'light' : 'dark';
    localStorage.setItem('eagenda_theme', next);
    applyPrefs();
    showToast(next === 'dark' ? 'Tema Gelap diaktifkan.' : 'Tema Terang diaktifkan.', 'info');
  };

  // ------------------------------------------------------------------------
  // 3. DROPDOWNS, NOTIFIKASI LIVE MYSQL & MOBILE MENU
  // ------------------------------------------------------------------------
  function syncCsrfToken(token) {
    if (!token) return;
    CFG.csrfHash = token;
    document.querySelectorAll('input[name="' + CFG.csrfName + '"]').forEach(function (inp) {
      inp.value = token;
    });
  }

  function closeAllPopovers() {
    document.querySelectorAll('.popover-menu.open').forEach(function (el) {
      el.classList.remove('open');
    });
    document.querySelectorAll('[data-popover-toggle]').forEach(function (btn) {
      btn.setAttribute('aria-expanded', 'false');
    });
  }

  function renderAdminNotifications(unread, items) {
    var badge = document.getElementById('notif-badge-count');
    var title = document.getElementById('notif-head-title');
    var readAllForm = document.getElementById('form-notif-read-all');
    var listEl = document.getElementById('notif-list-body');

    var count = Number(unread || 0);
    if (badge) {
      badge.textContent = String(count);
      badge.style.display = count > 0 ? 'inline-flex' : 'none';
    }
    if (title) {
      title.textContent = 'Notifikasi Masuk (' + count + ' baru)';
    }
    if (readAllForm) {
      readAllForm.style.display = count > 0 ? 'block' : 'none';
    }
    if (!listEl) return;

    if (!items || !items.length) {
      listEl.innerHTML = '<div style="padding:1.5rem;text-align:center;color:var(--text-muted);font-size:0.78rem;">Tidak ada pemberitahuan saat ini.</div>';
      return;
    }

    var html = '';
    items.forEach(function (n) {
      var isUnread = Number(n.is_read || 0) === 0;
      var waktu = n.created_at ? String(n.created_at).slice(0, 16) : '';
      var nomorHtml = n.surat_keluar_id
        ? '<button type="button" class="link-btn blue font-mono" style="font-size:0.72rem;font-weight:700;text-align:left;" onclick="openSuratKeluarDetail(' + Number(n.surat_keluar_id) + ')">' + escapeHtml(n.nomor_surat || '-') + '</button>'
        : '<span class="font-mono" style="font-size:0.72rem;font-weight:700;color:var(--blue-act);">' + escapeHtml(n.nomor_surat || '-') + '</span>';

      html +=
        '<div class="notif-item ' + (isUnread ? 'unread' : '') + '" data-notif-id="' + Number(n.id) + '">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">' +
            '<strong style="color:var(--text-main);">' + escapeHtml(n.judul) + '</strong>' +
            '<span class="notif-status-pill ' + (isUnread ? 'is-unread' : 'is-read') + '">' + (isUnread ? 'Belum dibaca' : 'Sudah dibaca') + '</span>' +
          '</div>' +
          '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-top:3px;">' +
            nomorHtml +
            '<span style="font-size:0.65rem;color:var(--text-muted);white-space:nowrap;">' + escapeHtml(waktu) + '</span>' +
          '</div>' +
          '<div style="color:var(--text-muted);margin-top:3px;">' + escapeHtml(n.pesan) + '</div>' +
          '<div class="notif-actions">' +
            (isUnread ? '<button type="button" class="link-btn green" data-notif-action="read" data-notif-id="' + Number(n.id) + '">Tandai dibaca</button>' : '') +
            '<button type="button" class="link-btn red" data-notif-action="delete" data-notif-id="' + Number(n.id) + '">Hapus</button>' +
          '</div>' +
        '</div>';
    });
    listEl.innerHTML = html;
  }

  function refreshAdminNotifications() {
    if (!document.getElementById('popover-notif')) return;
    fetch(CFG.baseUrl + 'admin/notifikasi', {
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res || !res.ok) return;
        syncCsrfToken(res.csrf_token);
        renderAdminNotifications(res.unread, res.items);
      })
      .catch(function () { /* Tetap tampilkan notifikasi server-rendered jika gagal */ });
  }

  function runNotifAction(action, id) {
    var url = '';
    if (action === 'read-all') {
      url = CFG.baseUrl + 'admin/notifikasi/read-all';
    } else if (action === 'read' && id) {
      url = CFG.baseUrl + 'admin/notifikasi/read/' + id;
    } else if (action === 'delete' && id) {
      url = CFG.baseUrl + 'admin/notifikasi/delete/' + id;
    }
    if (!url) return;

    var fd = new FormData();
    fd.append(CFG.csrfName, CFG.csrfHash);

    fetch(url, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin',
      body: fd
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res || !res.ok) return;
        syncCsrfToken(res.csrf_token);
        renderAdminNotifications(res.unread, res.items);
        if (action === 'read-all') showToast('Semua notifikasi ditandai sudah dibaca.', 'info');
        else if (action === 'read') showToast('Notifikasi ditandai sudah dibaca.', 'info');
        else if (action === 'delete') showToast('Notifikasi dihapus.', 'info');
      })
      .catch(function () {
        showToast('Gagal memperbarui status notifikasi.', 'error');
      });
  }

  window.togglePopover = function (id, ev) {
    if (ev) {
      ev.preventDefault();
      ev.stopPropagation();
    }
    var target = document.getElementById(id);
    if (!target) return;
    var wasOpen = target.classList.contains('open');
    closeAllPopovers();
    if (!wasOpen) {
      target.classList.add('open');
      var trigger = document.querySelector('[data-popover-toggle="' + id + '"]');
      if (trigger) trigger.setAttribute('aria-expanded', 'true');
      if (id === 'popover-notif') {
        refreshAdminNotifications();
      }
    }
  };

  window.toggleMobileDrawer = function () {
    var d = document.getElementById('mobile-drawer');
    if (d) d.classList.toggle('open');
  };

  document.addEventListener('click', function (e) {
    var notifBtn = e.target.closest('[data-notif-action]');
    if (notifBtn) {
      e.preventDefault();
      e.stopPropagation();
      runNotifAction(notifBtn.getAttribute('data-notif-action'), notifBtn.getAttribute('data-notif-id'));
      return;
    }

    var toggleBtn = e.target.closest('[data-popover-toggle]');
    if (toggleBtn) {
      e.preventDefault();
      e.stopPropagation();
      window.togglePopover(toggleBtn.getAttribute('data-popover-toggle'));
      return;
    }

    if (e.target.closest('.popover-menu')) {
      return;
    }

    closeAllPopovers();
  });

  // ------------------------------------------------------------------------
  // 4. MODAL ENGINE
  // ------------------------------------------------------------------------
  window.openModalById = function (id) {
    closeAllPopovers();
    var m = document.getElementById(id);
    if (m) m.classList.add('open');
  };

  window.closeModalById = function (id) {
    var m = document.getElementById(id);
    if (m) m.classList.remove('open');
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAllPopovers();
      document.querySelectorAll('.modal-backdrop.open').forEach(function (m) {
        m.classList.remove('open');
      });
    }
  });

  // ------------------------------------------------------------------------
  // 5. LOGIN PASSWORD EYE TOGGLE & PROFILE SEGMENTED TABS
  // ------------------------------------------------------------------------
  window.switchProfileTab = function (tab) {
    var isPass = tab === 'password';
    var btnBio = document.getElementById('tab-btn-biodata');
    var btnPwd = document.getElementById('tab-btn-password');
    var pnlBio = document.getElementById('tab-panel-biodata');
    var pnlPwd = document.getElementById('tab-panel-password');
    if (!btnBio || !btnPwd || !pnlBio || !pnlPwd) return;

    btnBio.classList.toggle('active', !isPass);
    btnPwd.classList.toggle('active', isPass);
    btnBio.setAttribute('aria-selected', !isPass ? 'true' : 'false');
    btnPwd.setAttribute('aria-selected', isPass ? 'true' : 'false');
    pnlBio.style.display = isPass ? 'none' : '';
    pnlPwd.style.display = isPass ? '' : 'none';

    if (window.history && window.history.replaceState) {
      var nextUrl = isPass ? '?tab=password' : window.location.pathname;
      window.history.replaceState(null, '', nextUrl);
    }
  };

  window.togglePasswordField = function (inputId, btnEl) {
    var inp = document.getElementById(inputId);
    if (!inp) return;
    var showing = inp.type === 'text';
    inp.type = showing ? 'password' : 'text';
    if (btnEl) {
      var eye = btnEl.querySelector('.eye-show');
      var off = btnEl.querySelector('.eye-hide');
      if (eye && off) {
        eye.style.display = showing ? 'inline-block' : 'none';
        off.style.display = showing ? 'none' : 'inline-block';
      }
    }
  };

  // ------------------------------------------------------------------------
  // 6. DETAIL MODALS (AJAX JSON) & DELETE CONFIRMATION
  // ------------------------------------------------------------------------
  window.openSuratKeluarDetail = function (id) {
    var body = document.getElementById('detail-keluar-body');
    if (!body) return;
    body.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:1.5rem 0;">Memuat detail naskah dinas...</p>';
    openModalById('modal-detail-keluar');

    fetch(CFG.baseUrl + 'api/surat-keluar/' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok || !res.data) {
          body.innerHTML = '<p style="color:var(--red);">Gagal memuat data surat keluar.</p>';
          return;
        }
        var d = res.data;
        var nomor = d.nomor_naskah_jadi || '— Disposisi (Tanpa Nomor) —';
        var urut = d.nomor_urut != null ? d.nomor_urut : 'Kosong';
        body.innerHTML =
          '<div class="detail-banner">' +
            '<div><div class="live-preview-label">Nomor Naskah Dinas</div>' +
            '<div class="font-mono" style="font-size:1.1rem;font-weight:800;margin-top:2px;">' + escapeHtml(nomor) + '</div></div>' +
            '<span class="live-preview-urut">Urut: ' + escapeHtml(urut) + '</span>' +
          '</div>' +
          '<div class="detail-grid">' +
            '<div class="detail-item"><small>Tanggal &amp; Tahun Surat</small><strong>' + escapeHtml(d.tanggal_surat) + ' (' + escapeHtml(d.tahun) + ')</strong></div>' +
            '<div class="detail-item"><small>Kelompok &amp; Jenis Naskah</small><strong>' + escapeHtml(d.kelompok) + ' — ' + escapeHtml(d.jenis_naskah) + '</strong></div>' +
            '<div class="detail-item"><small>Klasifikasi &amp; Keamanan</small><strong class="font-mono">' + escapeHtml(d.kode_unit) + ' • ' + escapeHtml(d.kode_klasifikasi) + '.' + escapeHtml(d.nomor_klasifikasi) + '.' + escapeHtml(d.subnomor) + ' (' + escapeHtml(d.keamanan) + ')</strong></div>' +
            '<div class="detail-item"><small>Pegawai Pengambil Nomor</small><strong>' + escapeHtml(d.pemohon_nama || '-') + '</strong></div>' +
            '<div class="detail-item full"><small>Perihal Naskah Dinas</small><strong>' + escapeHtml(d.perihal) + '</strong></div>' +
            '<div class="detail-item"><small>Tujuan / Kepada</small><strong>' + escapeHtml(d.tujuan) + '</strong></div>' +
            '<div class="detail-item"><small>Pejabat Penandatangan</small><strong>' + escapeHtml(d.penandatangan) + '</strong></div>' +
            '<div class="detail-item full"><small>Keterangan Tambahan</small><strong>' + escapeHtml(d.keterangan || '-') + '</strong></div>' +
          '</div>';
      })
      .catch(function () {
        body.innerHTML = '<p style="color:var(--red);">Terjadi kesalahan koneksi lokal.</p>';
      });
  };

  window.openSuratMasukDetail = function (id) {
    var body = document.getElementById('detail-masuk-body');
    if (!body) return;
    body.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:1.5rem 0;">Memuat detail 14 kolom...</p>';
    openModalById('modal-detail-masuk');

    fetch(CFG.baseUrl + 'api/surat-masuk/' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok || !res.data) {
          body.innerHTML = '<p style="color:var(--red);">Gagal memuat data surat masuk.</p>';
          return;
        }
        var m = res.data;
        body.innerHTML =
          '<div class="detail-grid">' +
            '<div class="detail-item"><small>Nomor Surat Asli</small><strong class="font-mono">' + escapeHtml(m.nomor_surat_asli) + '</strong></div>' +
            '<div class="detail-item"><small>Tanggal Terima / Tanggal Surat</small><strong>' + escapeHtml(m.tanggal_terima) + ' / ' + escapeHtml(m.tanggal_surat) + '</strong></div>' +
            '<div class="detail-item"><small>Kelompok &amp; Jenis Naskah</small><strong>' + escapeHtml(m.kelompok) + ' — ' + escapeHtml(m.jenis_naskah) + '</strong></div>' +
            '<div class="detail-item"><small>Klasifikasi &amp; Keamanan</small><strong class="font-mono">' + escapeHtml(m.kode_klasifikasi) + ' (' + escapeHtml(m.keamanan) + ')</strong></div>' +
            '<div class="detail-item full"><small>Instansi Pengirim</small><strong>' + escapeHtml(m.pengirim) + '</strong></div>' +
            '<div class="detail-item full"><small>Perihal Surat Masuk</small><strong>' + escapeHtml(m.perihal) + '</strong></div>' +
            '<div class="detail-item"><small>Disposisi Kepada</small><strong>' + escapeHtml(m.disposisi_kepada || '-') + '</strong></div>' +
            '<div class="detail-item"><small>Status Disposisi</small><strong>' + escapeHtml(m.status_disposisi) + '</strong></div>' +
            '<div class="detail-item full"><small>Arahan / Tindak Lanjut</small><strong>' + escapeHtml(m.tindak_lanjut || '-') + '</strong></div>' +
            '<div class="detail-item"><small>Tautan / File Dokumen</small><strong>' + escapeHtml(m.tautan_dokumen || '-') + '</strong></div>' +
            '<div class="detail-item"><small>Keterangan</small><strong>' + escapeHtml(m.keterangan || '-') + '</strong></div>' +
          '</div>';
      });
  };

  function populateJenisOptions(selectEl, kelompok, selectedVal) {
    if (!selectEl) return;
    var map = window.EAGENDA_JENIS_MAP || {};
    var list = map[kelompok] || [];
    if (!list.length) {
      selectEl.innerHTML = '<option value="">-- Pilih Kelompok Dahulu --</option>';
      return;
    }
    var opts = '<option value="">-- Pilih Jenis Naskah --</option>';
    var matched = false;
    list.forEach(function (jn) {
      var isSel = selectedVal && jn === selectedVal;
      if (isSel) matched = true;
      opts += '<option value="' + escapeHtml(jn) + '"' + (isSel ? ' selected' : '') + '>' + escapeHtml(jn) + '</option>';
    });
    if (selectedVal && !matched) {
      opts += '<option value="' + escapeHtml(selectedVal) + '" selected>' + escapeHtml(selectedVal) + '</option>';
    }
    selectEl.innerHTML = opts;
    if (!selectedVal && list.length > 0) {
      selectEl.value = list[0];
    }
  }

  function initSuratMasukCascading() {
    document.querySelectorAll('[data-cascade-jenis]').forEach(function (kelEl) {
      var targetSel = kelEl.getAttribute('data-cascade-jenis');
      var jenisEl = document.querySelector(targetSel);
      if (!jenisEl) return;
      kelEl.addEventListener('change', function () {
        populateJenisOptions(jenisEl, kelEl.value, '');
      });
    });
  }

  window.openEditSuratMasuk = function (id) {
    fetch(CFG.baseUrl + 'api/surat-masuk/' + id, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok || !res.data) return;
        var m = res.data;
        var form = document.getElementById('form-edit-masuk');
        if (!form) return;
        form.action = CFG.baseUrl + 'admin/surat-masuk/update/' + m.id;
        document.getElementById('em-tgl-terima').value = m.tanggal_terima || '';
        var kelVal = m.kelompok || 'Korespondensi';
        document.getElementById('em-kelompok').value = kelVal;
        populateJenisOptions(document.getElementById('em-jenis'), kelVal, m.jenis_naskah || 'Surat Dinas');
        document.getElementById('em-pengirim').value = m.pengirim || '';
        document.getElementById('em-no-asli').value = m.nomor_surat_asli || '';
        document.getElementById('em-tgl-surat').value = m.tanggal_surat || '';
        document.getElementById('em-klas').value = m.kode_klasifikasi || 'UM.01';
        document.getElementById('em-keamanan').value = m.keamanan || 'B';
        document.getElementById('em-perihal').value = m.perihal || '';
        document.getElementById('em-disposisi').value = m.disposisi_kepada || '';
        document.getElementById('em-tindak').value = m.tindak_lanjut || '';
        document.getElementById('em-status').value = m.status_disposisi || 'Belum Didisposisi';
        var elTautan = document.getElementById('em-tautan');
        if (elTautan) elTautan.value = m.tautan_dokumen || '';
        var elKet = document.getElementById('em-keterangan');
        if (elKet) elKet.value = m.keterangan || '';
        openModalById('modal-edit-masuk');
      });
  };

  window.openEditUserModal = function (btn) {
    var form = document.getElementById('form-edit-user');
    if (!form) return;
    form.action = CFG.baseUrl + 'admin/kelola-user/update/' + btn.dataset.id;
    document.getElementById('eu-nama').value = btn.dataset.nama || '';
    document.getElementById('eu-nip').value = btn.dataset.nip || '';
    document.getElementById('eu-jabatan').value = btn.dataset.jabatan || '';
    document.getElementById('eu-username').value = btn.dataset.username || '';
    document.getElementById('eu-password').value = '';
    document.getElementById('eu-role').value = btn.dataset.role || 'umum';
    openModalById('modal-edit-user');
  };

  window.confirmDeleteAction = function (actionUrl, label) {
    var form = document.getElementById('form-global-delete');
    var msg = document.getElementById('global-delete-msg');
    if (form) form.action = actionUrl;
    if (msg) msg.textContent = label || 'Apakah Anda yakin ingin menghapus data ini?';
    openModalById('modal-global-delete');
  };

  // ------------------------------------------------------------------------
  // 7. LIVE SEARCH INSTAN (REAL-TIME FILTERING 1 KARAKTER TANPA ENTER/RELOAD)
  // ------------------------------------------------------------------------
  function initLiveSearch() {
    document.querySelectorAll('[data-live-search]').forEach(function (input) {
      var tableSelector = input.getAttribute('data-live-search');
      var countSelector = input.getAttribute('data-live-count');
      var table = document.querySelector(tableSelector);
      if (!table) return;
      var tbody = table.querySelector('tbody');
      if (!tbody) return;
      var countEl = countSelector ? document.querySelector(countSelector) : null;
      var colSpan = table.querySelectorAll('thead th').length || 5;

      function applyFilter() {
        var rawQuery = (input.value || '').trim().toLowerCase();
        var tokens = rawQuery === '' ? [] : rawQuery.split(/\s+/);
        var rows = tbody.querySelectorAll('tr[data-search-row]');
        var visibleCount = 0;

        rows.forEach(function (row) {
          var haystack = (row.textContent || '').toLowerCase();
          var matched = true;
          for (var i = 0; i < tokens.length; i++) {
            if (haystack.indexOf(tokens[i]) === -1) {
              matched = false;
              break;
            }
          }
          row.style.display = matched ? '' : 'none';
          if (matched) visibleCount++;
        });

        if (countEl) {
          countEl.textContent = String(visibleCount);
        }

        var emptyRow = tbody.querySelector('tr.live-search-empty');
        if (rows.length > 0 && visibleCount === 0) {
          if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.className = 'live-search-empty';
            tbody.appendChild(emptyRow);
          }
          emptyRow.innerHTML =
            '<td colspan="' + colSpan + '" style="text-align:center;padding:2rem;color:var(--text-muted);">' +
            'Tidak ada data yang cocok dengan pencarian <strong>&ldquo;' + escapeHtml(input.value.trim()) + '&rdquo;</strong>.' +
            '</td>';
        } else if (emptyRow) {
          emptyRow.remove();
        }
      }

      input.addEventListener('input', applyFilter);
      input.addEventListener('keyup', applyFilter);
      input.addEventListener('search', applyFilter);
      if (input.form) {
        input.form.addEventListener('submit', function (ev) {
          ev.preventDefault();
          applyFilter();
        });
      }
      if ((input.value || '').trim() !== '') {
        applyFilter();
      }
    });
  }

  // ------------------------------------------------------------------------
  // 8. 3-TIER CASCADING DROPDOWNS + LIVE PREVIEW 8 PARAMETER (PEGAWAI)
  // ------------------------------------------------------------------------
  function initAmbilNomorForm() {
    var form = document.getElementById('form-ambil-nomor');
    if (!form) return;

    var elTgl = document.getElementById('fn-tanggal');
    var elKel = document.getElementById('fn-kelompok');
    var elJen = document.getElementById('fn-jenis');
    var elUnit = document.getElementById('fn-unit');
    var elKode = document.getElementById('fn-kode-klas');
    var elNom = document.getElementById('fn-nomor-klas');
    var elSub = document.getElementById('fn-subnomor');
    var elKea = document.getElementById('fn-keamanan');
    var pvBox = document.getElementById('live-preview-box');
    var previewSeq = 0;

    function countFilled(p) {
      var n = 0;
      ['tanggal_surat', 'kelompok', 'jenis_naskah', 'kode_unit', 'kode_klasifikasi', 'nomor_klasifikasi', 'subnomor', 'keamanan']
        .forEach(function (k) { if (p[k] && String(p[k]).trim() !== '') n++; });
      return n;
    }

    function refreshPreview() {
      var payload = {
        tanggal_surat: (elTgl.value || '').trim(),
        kelompok: (elKel.value || '').trim(),
        jenis_naskah: (elJen.value || '').trim(),
        kode_unit: (elUnit.value || '').trim(),
        kode_klasifikasi: (elKode.value || '').trim(),
        nomor_klasifikasi: (elNom.value || '').trim(),
        subnomor: (elSub.value || '').trim(),
        keamanan: (elKea.value || '').trim()
      };

      // Aturan khusus Disposisi langsung tampil meskipun sebagian parameter klasifikasi belum dipilih
      if (payload.jenis_naskah && payload.jenis_naskah.toLowerCase() === 'disposisi') {
        pvBox.className = 'live-preview-box disposisi';
        pvBox.innerHTML = '<strong>Aturan Khusus Jenis Disposisi:</strong> Disposisi tidak menggunakan penomoran otomatis sesuai ketentuan Tata Naskah Dinas. Anda dapat melanjutkan mengisi Bagian B untuk mencatat agenda disposisi.';
        return;
      }

      var filled = countFilled(payload);
      if (filled < 8) {
        pvBox.className = 'live-preview-box';
        pvBox.innerHTML =
          '<span>Lengkapi seluruh <strong>8 parameter</strong> di atas (<strong>' + filled + ' / 8 terisi</strong>) untuk menampilkan nomor urut otomatis dan pratinjau nomor naskah dinas.</span>';
        return;
      }

      var seq = ++previewSeq;
      pvBox.className = 'live-preview-box';
      pvBox.innerHTML = '<span>Menghitung nomor urut otomatis (<code>MAX(nomor_urut) + 1</code>)...</span>';

      var fd = new FormData();
      Object.keys(payload).forEach(function (k) { fd.append(k, payload[k]); });
      fd.append(CFG.csrfName, CFG.csrfHash);

      fetch(CFG.baseUrl + 'api/preview-nomor', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
        body: fd
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (seq !== previewSeq) return;
          if (res && res.csrf_token) {
            syncCsrfToken(res.csrf_token);
          }
          if (!res || !res.ok || !res.result) {
            pvBox.className = 'live-preview-box disposisi';
            pvBox.innerHTML = '<strong>Pratinjau tidak tersedia:</strong> ' + escapeHtml((res && res.error) || 'Periksa kembali parameter yang dipilih.');
            return;
          }
          var r = res.result;
          if (r.is_disposisi) {
            pvBox.className = 'live-preview-box disposisi';
            pvBox.innerHTML = '<strong>Aturan Khusus Jenis Disposisi:</strong> Disposisi tidak menggunakan penomoran otomatis sesuai ketentuan Tata Naskah Dinas.';
          } else if (r.ready) {
            var polaTxt = r.pola_label ? ' • Pola: ' + escapeHtml(r.pola_label) : '';
            pvBox.className = 'live-preview-box ready';
            pvBox.innerHTML =
              '<div>' +
                '<div class="live-preview-label">Pratinjau Nomor Naskah Dinas Otomatis (Belum Disimpan' + polaTxt + ')</div>' +
                '<div class="live-preview-number">' + escapeHtml(r.nomor_naskah_jadi) + '</div>' +
                '<div style="font-size:0.72rem;color:#CBD5E1;margin-top:4px;">Lanjutkan mengisi Bagian B lalu klik <strong>Simpan &amp; Terbitkan Nomor</strong> untuk menerbitkan resmi ke Riwayat Pengajuan.</div>' +
              '</div>' +
              '<div class="live-preview-urut">Urut #' + String(r.nomor_urut).padStart(2, '0') + ' / ' + escapeHtml(r.tahun) + '</div>';
          }
        })
        .catch(function () {
          if (seq !== previewSeq) return;
          pvBox.className = 'live-preview-box disposisi';
          pvBox.innerHTML = '<strong>Gagal memuat pratinjau nomor.</strong> Pastikan server lokal aktif lalu pilih ulang salah satu parameter.';
        });
    }

    elKel.addEventListener('change', function () {
      var val = elKel.value;
      elJen.innerHTML = '<option value="">-- Memuat Jenis... --</option>';
      elJen.disabled = true;
      if (!val) {
        elJen.innerHTML = '<option value="">-- Pilih Jenis Naskah --</option>';
        refreshPreview();
        return;
      }
      fetch(CFG.baseUrl + 'api/cascading/jenis?kelompok=' + encodeURIComponent(val), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          var opts = '<option value="">-- Pilih Jenis Naskah --</option>';
          (res.data || []).forEach(function (item) {
            opts += '<option value="' + escapeHtml(item.jenis_naskah) + '">' + escapeHtml(item.jenis_naskah) + '</option>';
          });
          elJen.innerHTML = opts;
          elJen.disabled = false;
          refreshPreview();
        });
    });

    elKode.addEventListener('change', function () {
      var kode = elKode.value;
      elNom.innerHTML = '<option value="">-- Pilih Nomor --</option>';
      elNom.disabled = true;
      elSub.innerHTML = '<option value="">-- Pilih Subnomor --</option>';
      elSub.disabled = true;
      if (!kode) { refreshPreview(); return; }
      fetch(CFG.baseUrl + 'api/cascading/nomor?kode=' + encodeURIComponent(kode), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          var opts = '<option value="">-- Pilih Nomor Klasifikasi --</option>';
          (res.data || []).forEach(function (item) {
            opts += '<option value="' + escapeHtml(item.nomor_klasifikasi) + '">' +
              escapeHtml(kode + ' ' + item.nomor_klasifikasi) + ' — ' + escapeHtml(item.nama_nomor) + '</option>';
          });
          elNom.innerHTML = opts;
          elNom.disabled = false;
          refreshPreview();
        });
    });

    elNom.addEventListener('change', function () {
      var kode = elKode.value;
      var nomor = elNom.value;
      elSub.innerHTML = '<option value="">-- Pilih Subnomor --</option>';
      elSub.disabled = true;
      if (!kode || !nomor) { refreshPreview(); return; }
      fetch(CFG.baseUrl + 'api/cascading/subnomor?kode=' + encodeURIComponent(kode) + '&nomor=' + encodeURIComponent(nomor), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          var list = res.data || [];
          var opts = '<option value="">-- Pilih Subnomor Klasifikasi --</option>';
          if (!list.length) {
            opts += '<option value="-" selected>- — Tanpa Subnomor</option>';
          } else {
            list.forEach(function (item) {
              var isSingleEmpty = list.length === 1 && item.subnomor === '-';
              var label = item.subnomor === '-' ? '- — Tanpa Subnomor' : (item.subnomor + ' — ' + item.uraian);
              opts += '<option value="' + escapeHtml(item.subnomor) + '"' + (isSingleEmpty ? ' selected' : '') + '>' +
                escapeHtml(label) + '</option>';
            });
          }
          elSub.innerHTML = opts;
          elSub.disabled = false;
          refreshPreview();
        });
    });

    [elTgl, elJen, elUnit, elSub, elKea].forEach(function (el) {
      el.addEventListener('change', refreshPreview);
      if (el.tagName === 'INPUT') el.addEventListener('input', refreshPreview);
    });

    refreshPreview();
  }

  // Init on DOMContentLoaded
  document.addEventListener('DOMContentLoaded', function () {
    applyPrefs();
    initLiveSearch();
    initSuratMasukCascading();
    initAmbilNomorForm();
    // Auto dismiss server-rendered flash toasts
    document.querySelectorAll('#toast-stack .toast-item').forEach(function (t) {
      setTimeout(function () { if (t.parentNode) t.remove(); }, 4500);
    });
  });
})();
