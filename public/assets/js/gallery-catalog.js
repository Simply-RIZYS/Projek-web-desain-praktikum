(() => {
  const page = document.getElementById('page-gallery');
  const detail = document.getElementById('galleryDetail');
  if (!page || !detail) return;

  const STORAGE_KEY = 'als_selected_model';
  const models = JSON.parse(page.getAttribute('data-models') || '[]');
  const bookingUrl = page.getAttribute('data-booking-url') || '/booking';
  const kategoriAwal = page.getAttribute('data-kategori-awal') || 'Laki-laki';
  const modelAwal = page.getAttribute('data-model-awal') || '';

  const filterButtons = Array.from(document.querySelectorAll('#galleryFilters [data-kategori]'));
  const cards = Array.from(document.querySelectorAll('#galleryGrid .model-card'));
  const emptyEl = document.getElementById('galleryEmpty');

  const gdBack = document.getElementById('gdBack');
  const gdPosition = document.getElementById('gdPosition');
  const gdBlurBg = document.getElementById('gdBlurBg');
  const gdMainImg = document.getElementById('gdMainImg');
  const gdKategori = document.getElementById('gdKategori');
  const gdKode = document.getElementById('gdKode');
  const gdNama = document.getElementById('gdNama');
  const gdDeskripsi = document.getElementById('gdDeskripsi');
  const gdBookBtn = document.getElementById('gdBookBtn');
  const gdSelectBtn = document.getElementById('gdSelectBtn');
  const gdPrevBtn = document.getElementById('gdPrevBtn');
  const gdNextBtn = document.getElementById('gdNextBtn');

  let activeKategori = kategoriAwal;
  let activeModel = null;

  const getSelectedModelId = () => {
    try {
      return sessionStorage.getItem(STORAGE_KEY) || '';
    } catch {
      return '';
    }
  };

  const setSelectedModelId = (id) => {
    try {
      if (id) {
        sessionStorage.setItem(STORAGE_KEY, id);
      } else {
        sessionStorage.removeItem(STORAGE_KEY);
      }
    } catch {
      // Abaikan jika sessionStorage tidak tersedia
    }
    syncSelectedBadges();
  };

  const syncSelectedBadges = () => {
    const selectedId = getSelectedModelId();
    cards.forEach((card) => {
      const match = selectedId !== '' && card.getAttribute('data-model-id') === selectedId;
      card.classList.toggle('is-selected', match);
    });

    if (gdSelectBtn && activeModel) {
      const isSelected = selectedId !== '' && activeModel.id === selectedId;
      gdSelectBtn.textContent = isSelected ? '✓ Model Terpilih untuk Booking' : '✅ Pilih Model Ini';
    }
  };

  const setFilter = (kategori) => {
    activeKategori = kategori;
    filterButtons.forEach((btn) => {
      const aktif = btn.getAttribute('data-kategori') === kategori;
      btn.classList.toggle('active', aktif);
      btn.setAttribute('aria-selected', String(aktif));
    });

    let visibleCount = 0;
    cards.forEach((card) => {
      const match = card.getAttribute('data-kategori') === kategori;
      card.classList.toggle('is-hidden', !match);
      if (match) visibleCount += 1;
    });

    if (emptyEl) {
      emptyEl.classList.toggle('is-hidden', visibleCount > 0);
    }
  };

  const openDetail = (modelId) => {
    const model = models.find((m) => m.id === modelId);
    if (!model) return;

    activeModel = model;
    if (model.kategori !== activeKategori) {
      setFilter(model.kategori);
    }

    const catModels = models.filter((m) => m.kategori === model.kategori);
    const idx = Math.max(0, catModels.findIndex((m) => m.id === model.id));

    gdPosition.textContent = `${idx + 1} / ${catModels.length} • ${model.kategori}`;
    gdBlurBg.src = model.fotoUrl || '';
    gdMainImg.src = model.fotoUrl || '';
    gdMainImg.alt = model.nama || 'Model cukuran';
    gdKategori.textContent = model.kategori || '';
    gdKode.textContent = `Model ${model.id}`;
    gdNama.textContent = model.nama || '';
    gdDeskripsi.textContent = model.deskripsi || '';
    gdBookBtn.href = `${bookingUrl}?model=${encodeURIComponent(model.id)}`;

    if (catModels.length <= 1) {
      gdPrevBtn.classList.add('is-hidden');
      gdNextBtn.classList.add('is-hidden');
    } else if (catModels.length === 2) {
      const other = catModels[(idx + 1) % 2];
      gdPrevBtn.classList.add('is-hidden');
      gdNextBtn.classList.remove('is-hidden');
      gdNextBtn.textContent = 'Model Lainnya →';
      gdNextBtn.onclick = () => openDetail(other.id);
    } else {
      const prev = catModels[(idx - 1 + catModels.length) % catModels.length];
      const next = catModels[(idx + 1) % catModels.length];
      gdPrevBtn.classList.remove('is-hidden');
      gdNextBtn.classList.remove('is-hidden');
      gdPrevBtn.textContent = '← Sebelumnya';
      gdNextBtn.textContent = 'Berikutnya →';
      gdPrevBtn.onclick = () => openDetail(prev.id);
      gdNextBtn.onclick = () => openDetail(next.id);
    }

    syncSelectedBadges();
    detail.hidden = false;
    detail.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-terbuka');
  };

  const closeDetail = () => {
    if (detail.hidden) return;
    detail.hidden = true;
    detail.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-terbuka');
  };

  filterButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      setFilter(btn.getAttribute('data-kategori') || 'Laki-laki');
    });
  });

  cards.forEach((card) => {
    card.addEventListener('click', () => {
      openDetail(card.getAttribute('data-model-id') || '');
    });
    card.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openDetail(card.getAttribute('data-model-id') || '');
      }
    });
  });

  if (gdBack) {
    gdBack.addEventListener('click', closeDetail);
  }

  if (gdSelectBtn) {
    gdSelectBtn.addEventListener('click', () => {
      if (!activeModel) return;
      setSelectedModelId(activeModel.id);
    });
  }

  if (gdBookBtn) {
    gdBookBtn.addEventListener('click', () => {
      if (!activeModel) return;
      setSelectedModelId(activeModel.id);
    });
  }

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !detail.hidden) {
      closeDetail();
    }
  });

  setFilter(activeKategori);
  syncSelectedBadges();

  if (modelAwal !== '') {
    openDetail(modelAwal);
  }
})();
