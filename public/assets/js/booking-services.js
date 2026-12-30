(() => {
  const formBooking = document.getElementById('formBooking');
  const serviceList = document.getElementById('bookService');
  if (!formBooking || !serviceList) return;

  const STORAGE_KEY = 'als_selected_model';

  const barberRadios = Array.from(formBooking.querySelectorAll('input[name="barber"]'));
  const checkboxes = Array.from(serviceList.querySelectorAll('input[name="layanan[]"]'));
  const dateInput = document.getElementById('bookDate');
  const slotRadios = Array.from(formBooking.querySelectorAll('input[name="jam"]'));
  const summaryEl = document.getElementById('bookingSummary');
  const confirmBtn = document.getElementById('btnConfirmBooking');

  const modelRadioBox = document.getElementById('modelRadioBox');
  const modelRadios = Array.from(formBooking.querySelectorAll('input[name="model_id"]'));
  const modeRadios = Array.from(formBooking.querySelectorAll('input[name="mode_model"]'));
  const selectedModelCard = document.getElementById('selectedModelCard');
  const emptyModelNotice = document.getElementById('emptyModelNotice');
  const selectedModelThumb = document.getElementById('selectedModelThumb');
  const selectedModelCat = document.getElementById('selectedModelCat');
  const selectedModelName = document.getElementById('selectedModelName');
  const btnPreviewModel = document.getElementById('btnPreviewModel');
  const btnClearModel = document.getElementById('btnClearModel');
  const wrapModelLain = document.getElementById('wrapModelLain');
  const modelLainInput = document.getElementById('modelLainInput');
  const catatanBarberInput = document.getElementById('catatanBarberInput');

  const modalPreviewModel = document.getElementById('modalPreviewModel');
  const pmFoto = document.getElementById('pmFoto');
  const pmKategori = document.getElementById('pmKategori');
  const pmKode = document.getElementById('pmKode');
  const pmNama = document.getElementById('pmNama');
  const pmDeskripsi = document.getElementById('pmDeskripsi');
  const pmGalleryLink = document.getElementById('pmGalleryLink');
  const pmTutup = document.getElementById('pmTutup');
  const pmTutupBtn = document.getElementById('pmTutupBtn');

  const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

  const formatTanggalIndo = (iso) => {
    if (!iso) return '-';
    const parts = iso.split('-').map(Number);
    if (parts.length !== 3) return iso;
    const d = new Date(parts[0], parts[1] - 1, parts[2]);
    if (Number.isNaN(d.getTime())) return iso;
    return `${hariIndo[d.getDay()]}, ${d.getDate()} ${bulanIndo[d.getMonth()]} ${d.getFullYear()}`;
  };

  const formatRupiah = (angka) => `Rp ${Number(angka || 0).toLocaleString('id-ID')}`;

  const getCheckedModelRadio = () => modelRadios.find((r) => r.checked) || null;

  const getModeModel = () => {
    const checked = modeRadios.find((r) => r.checked);
    return checked ? checked.value : 'gallery';
  };

  const setModeModel = (mode) => {
    modeRadios.forEach((r) => {
      r.checked = r.value === mode;
    });
  };

  const saveSessionModel = (id) => {
    try {
      if (id) {
        sessionStorage.setItem(STORAGE_KEY, id);
      } else {
        sessionStorage.removeItem(STORAGE_KEY);
      }
    } catch {
      // Abaikan jika sessionStorage tidak tersedia
    }
  };

  const getSessionModel = () => {
    try {
      return sessionStorage.getItem(STORAGE_KEY) || '';
    } catch {
      return '';
    }
  };

  const scrollModelBoxTo = (radio) => {
    if (!modelRadioBox || !radio) return;
    const item = radio.closest('.model-radio-item');
    if (!item) return;

    const itemTop = item.offsetTop - modelRadioBox.offsetTop;
    const targetTop = Math.max(0, itemTop - (modelRadioBox.clientHeight / 2) + (item.clientHeight / 2));
    modelRadioBox.scrollTop = targetTop;
  };

  const reloadSlots = () => {
    const baseUrl = formBooking.getAttribute('data-booking-url');
    if (!baseUrl) return;
    const selectedBarber = barberRadios.find((r) => r.checked);
    const selectedModel = getCheckedModelRadio();
    const params = new URLSearchParams();
    if (selectedBarber) params.set('barber', selectedBarber.value);
    if (dateInput && dateInput.value) params.set('tanggal', dateInput.value);
    if (selectedModel && getModeModel() === 'gallery') params.set('model', selectedModel.value);
    checkboxes.filter((c) => c.checked).forEach((c) => params.append('layanan[]', c.value));
    window.location.href = `${baseUrl}?${params.toString()}`;
  };

  const updateSummary = () => {
    if (!summaryEl || !confirmBtn) return;

    const selectedBarber = barberRadios.find((r) => r.checked);
    const selectedServices = checkboxes.filter((c) => c.checked);
    const selectedSlot = slotRadios.find((r) => r.checked && !r.disabled);
    const tanggalVal = dateInput ? dateInput.value : '';

    const lengkap = Boolean(selectedBarber && selectedServices.length > 0 && tanggalVal && selectedSlot);
    confirmBtn.disabled = !lengkap;

    if (!lengkap) {
      summaryEl.innerHTML = '<p class="muted">Belum lengkap — silakan tentukan pencukur, layanan, tanggal, dan jam.</p>';
      return;
    }

    let total = 0;
    let adaMulai = false;
    const layananRows = document.createElement('b');

    selectedServices.forEach((input, idx) => {
      if (idx > 0) layananRows.appendChild(document.createElement('br'));
      const nama = input.dataset.name || '';
      const label = input.dataset.priceLabel || '';
      total += Number(input.dataset.price || 0);
      if (input.dataset.mulai === '1') adaMulai = true;
      layananRows.appendChild(document.createTextNode(`${nama} — ${label}`));
    });

    const table = document.createElement('table');
    const addRow = (judul, isiNodeOrText, bold = true) => {
      const tr = document.createElement('tr');
      const td1 = document.createElement('td');
      td1.className = 'muted';
      td1.textContent = judul;
      const td2 = document.createElement('td');
      if (typeof isiNodeOrText === 'string') {
        if (bold) {
          const b = document.createElement('b');
          b.textContent = isiNodeOrText;
          td2.appendChild(b);
        } else {
          td2.textContent = isiNodeOrText;
        }
      } else {
        td2.appendChild(isiNodeOrText);
      }
      tr.appendChild(td1);
      tr.appendChild(td2);
      table.appendChild(tr);
    };

    addRow('Pencukur', selectedBarber.dataset.barberName || '-');

    const modeModel = getModeModel();
    const selectedModel = modeModel === 'gallery' ? getCheckedModelRadio() : null;
    const modelLainText = modelLainInput ? modelLainInput.value.trim() : '';
    const catatanText = catatanBarberInput ? catatanBarberInput.value.trim() : '';

    if (selectedModel) {
      const wrap = document.createElement('div');
      wrap.className = 'summary-model-row';

      const thumb = document.createElement('img');
      thumb.src = selectedModel.dataset.modelFoto || '';
      thumb.alt = selectedModel.dataset.modelNama || '';
      wrap.appendChild(thumb);

      const meta = document.createElement('div');
      const nm = document.createElement('b');
      nm.textContent = selectedModel.dataset.modelNama || '-';
      meta.appendChild(nm);
      meta.appendChild(document.createElement('br'));
      const kt = document.createElement('small');
      kt.className = 'muted';
      kt.textContent = selectedModel.dataset.modelKategori || '';
      meta.appendChild(kt);
      wrap.appendChild(meta);

      addRow('Model Cukuran', wrap);
    } else {
      const noModel = document.createElement('span');
      noModel.className = 'muted';
      noModel.textContent = 'Tidak memilih model Gallery';
      addRow('Model Cukuran', noModel);
    }

    if (modeModel === 'lain' && modelLainText !== '') {
      addRow('Model Lain', modelLainText);
    }

    addRow('Layanan', layananRows);
    addRow('Tanggal', formatTanggalIndo(tanggalVal));
    addRow('Waktu', `${selectedSlot.dataset.jamTampil || selectedSlot.value} (30 menit)`);

    const totalTd = document.createElement('span');
    const totalBold = document.createElement('b');
    totalBold.textContent = `${adaMulai ? 'Mulai ' : ''}${formatRupiah(total)}`;
    totalTd.appendChild(totalBold);
    totalTd.appendChild(document.createTextNode(' (Bayar di tempat)'));
    addRow('Total', totalTd);

    if (catatanText !== '') {
      addRow('Catatan Barber', catatanText, false);
    }

    const statusTd = document.createElement('span');
    const tag = document.createElement('span');
    tag.className = 'tag blue';
    tag.textContent = 'Diterima';
    statusTd.appendChild(tag);
    statusTd.appendChild(document.createTextNode(' (Otomatis)'));
    addRow('Status', statusTd);

    summaryEl.textContent = '';
    summaryEl.appendChild(table);
  };

  const syncModelUI = (shouldScroll = false) => {
    const mode = getModeModel();

    if (mode === 'lain') {
      modelRadios.forEach((r) => {
        r.checked = false;
      });
      saveSessionModel('');
      if (wrapModelLain) wrapModelLain.classList.remove('is-hidden');
      if (selectedModelCard) selectedModelCard.classList.add('is-hidden');
      if (emptyModelNotice) emptyModelNotice.classList.add('is-hidden');
    } else {
      if (wrapModelLain) wrapModelLain.classList.add('is-hidden');
      if (modelLainInput) modelLainInput.value = '';

      const checked = getCheckedModelRadio();
      if (checked) {
        saveSessionModel(checked.value);
        if (selectedModelThumb) {
          selectedModelThumb.src = checked.dataset.modelFoto || '';
          selectedModelThumb.alt = checked.dataset.modelNama || '';
        }
        if (selectedModelCat) selectedModelCat.textContent = checked.dataset.modelKategori || '';
        if (selectedModelName) selectedModelName.textContent = checked.dataset.modelNama || '';
        if (selectedModelCard) selectedModelCard.classList.remove('is-hidden');
        if (emptyModelNotice) emptyModelNotice.classList.add('is-hidden');
        if (shouldScroll) scrollModelBoxTo(checked);
      } else {
        saveSessionModel('');
        if (selectedModelCard) selectedModelCard.classList.add('is-hidden');
        if (emptyModelNotice) emptyModelNotice.classList.remove('is-hidden');
      }
    }

    modelRadios.forEach((r) => {
      const item = r.closest('.model-radio-item');
      if (item) item.classList.toggle('sel', r.checked);
    });

    updateSummary();
  };

  const closePreviewModal = () => {
    if (!modalPreviewModel) return;
    modalPreviewModel.classList.remove('open');
    if (!document.querySelector('.modal.open')) {
      document.body.classList.remove('modal-terbuka');
    }
  };

  if (btnPreviewModel && modalPreviewModel) {
    btnPreviewModel.addEventListener('click', () => {
      const checked = getCheckedModelRadio();
      if (!checked) return;

      const galleryUrl = selectedModelCard ? (selectedModelCard.getAttribute('data-gallery-url') || '/gallery') : '/gallery';
      if (pmFoto) {
        pmFoto.src = checked.dataset.modelFoto || '';
        pmFoto.alt = checked.dataset.modelNama || '';
      }
      if (pmKategori) pmKategori.textContent = checked.dataset.modelKategori || '';
      if (pmKode) pmKode.textContent = `Model ${checked.value}`;
      if (pmNama) pmNama.textContent = checked.dataset.modelNama || '';
      if (pmDeskripsi) pmDeskripsi.textContent = checked.dataset.modelDesc || '';
      if (pmGalleryLink) pmGalleryLink.href = `${galleryUrl}?model=${encodeURIComponent(checked.value)}`;

      modalPreviewModel.classList.add('open');
      document.body.classList.add('modal-terbuka');
    });
  }

  if (modalPreviewModel) {
    modalPreviewModel.addEventListener('click', (event) => {
      if (event.target === modalPreviewModel) closePreviewModal();
    });
  }
  if (pmTutup) pmTutup.addEventListener('click', closePreviewModal);
  if (pmTutupBtn) pmTutupBtn.addEventListener('click', closePreviewModal);
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && modalPreviewModel && modalPreviewModel.classList.contains('open')) {
      closePreviewModal();
    }
  });

  if (btnClearModel) {
    btnClearModel.addEventListener('click', () => {
      modelRadios.forEach((r) => {
        r.checked = false;
      });
      setModeModel('gallery');
      syncModelUI(false);
    });
  }

  modelRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      if (radio.checked) {
        setModeModel('gallery');
        syncModelUI(false);
      }
    });
  });

  modeRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      syncModelUI(false);
    });
  });

  if (modelLainInput) {
    modelLainInput.addEventListener('input', updateSummary);
  }
  if (catatanBarberInput) {
    catatanBarberInput.addEventListener('input', updateSummary);
  }

  const updateOptions = () => {
    const checkedCount = checkboxes.filter((input) => input.checked).length;
    const packages = checkboxes.filter((input) => input.checked && input.dataset.category === 'Paket');
    const hasPackage = packages.length > 0;
    const hasCukurPerawatan = checkboxes.some(
      (input) => input.checked && input.dataset.category === 'Cukur & Perawatan'
    );
    const hasColorService = checkboxes.some(
      (input) => input.checked && input.dataset.category === 'Warna & Styling Rambut'
    );
    const hasKeramas = checkboxes.some((input) => input.checked && input.value === 'L13');
    const hasKeramasStyling = checkboxes.some((input) => input.checked && input.value === 'L14');
    const hasCukurSaja = checkboxes.some((input) => input.checked && input.value === 'L01');
    const hasPermingSmoothing = checkboxes.some(
      (input) => input.checked && ['L05', 'L08'].includes(input.value)
    );

    checkboxes.forEach((input) => {
      const label = input.closest('.svc-item');
      const reason = label.querySelector('.svc-reason');
      let reasonText = '';

      if (!input.checked) {
        if (checkedCount >= 3) {
          reasonText = 'Maksimal 3 layanan dalam satu booking.';
        } else if (input.dataset.category === 'Paket' && hasPackage) {
          reasonText = 'Hanya boleh memilih satu paket.';
        } else if (input.dataset.category === 'Paket' && hasCukurPerawatan) {
          reasonText = 'Paket tidak dapat digabung dengan Cukur & Perawatan.';
        } else if (input.dataset.category === 'Cukur & Perawatan' && hasPackage) {
          reasonText = 'Cukur & Perawatan tidak dapat digabung dengan paket.';
        } else if (input.dataset.category === 'Warna & Styling Rambut' && hasColorService) {
          reasonText = 'Hanya boleh memilih satu layanan dari kategori ini.';
        } else if (input.value === 'L01' && hasPermingSmoothing) {
          reasonText = 'Perming atau Smoothing sudah termasuk cukur gratis.';
        } else if (['L05', 'L08'].includes(input.value) && hasCukurSaja) {
          reasonText = 'Perming atau Smoothing sudah termasuk cukur gratis.';
        } else if (input.value === 'L13' && hasKeramasStyling) {
          reasonText = 'Keramas sudah termasuk dalam Keramas + Styling Produk.';
        } else if (input.value === 'L14' && hasKeramas) {
          reasonText = 'Pilih Keramas atau Keramas + Styling Produk, bukan keduanya.';
        }
      }

      input.disabled = reasonText !== '';
      label.classList.toggle('sel', input.checked);
      label.classList.toggle('locked', input.disabled);
      reason.textContent = reasonText;
    });

    updateSummary();
  };

  barberRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      barberRadios.forEach((r) => {
        const card = r.closest('.barber-pick');
        if (card) card.classList.toggle('sel', r.checked);
      });
      reloadSlots();
    });
  });

  if (dateInput) {
    dateInput.addEventListener('change', reloadSlots);
  }

  slotRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      slotRadios.forEach((r) => {
        const slotEl = r.closest('.slot');
        if (slotEl) slotEl.classList.toggle('sel', r.checked);
      });
      updateSummary();
    });
  });

  // Inisialisasi pilihan model dari query URL atau sessionStorage tanpa menggulir halaman
  if (!getCheckedModelRadio() && getModeModel() === 'gallery') {
    const savedId = getSessionModel();
    if (savedId) {
      const match = modelRadios.find((r) => r.value === savedId);
      if (match) match.checked = true;
    }
  }

  checkboxes.forEach((input) => input.addEventListener('change', updateOptions));
  syncModelUI(Boolean(getCheckedModelRadio()));
  updateOptions();
})();
