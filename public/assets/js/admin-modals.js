(() => {
  const modalLayanan = document.getElementById('modalLayanan');
  const modalPencukur = document.getElementById('modalPencukur');
  const modalModel = document.getElementById('modalModel');
  const modalDetail = document.getElementById('modalDetailBooking');

  const bukaModal = (modal) => {
    if (!modal) return;
    modal.classList.add('open');
    document.body.classList.add('modal-terbuka');
  };

  const tutupModal = (modal) => {
    if (!modal) return;
    modal.classList.remove('open');
    if (!document.querySelector('.modal.open')) {
      document.body.classList.remove('modal-terbuka');
    }
  };

  document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('click', (event) => {
      if (event.target === modal) {
        tutupModal(modal);
      }
    });

    modal.querySelectorAll('[data-modal-tutup]').forEach((tombol) => {
      tombol.addEventListener('click', () => tutupModal(modal));
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('.modal.open').forEach((modal) => tutupModal(modal));
  });

  if (modalLayanan) {
    const judul = document.getElementById('modalLayananJudul');
    const idInput = document.getElementById('sfId');
    const nameInput = document.getElementById('sfName');
    const categoryInput = document.getElementById('sfCategory');
    const descInput = document.getElementById('sfDesc');
    const priceInput = document.getElementById('sfPrice');
    const labelInput = document.getElementById('sfLabel');
    const activeInput = document.getElementById('sfActive');

    const isiLayanan = (data, modeEdit) => {
      judul.textContent = modeEdit ? 'Edit Layanan' : 'Tambah Layanan';
      idInput.value = modeEdit && data.id ? String(data.id) : '';
      nameInput.value = data.name ? String(data.name) : '';
      if (data.category) {
        categoryInput.value = String(data.category);
      } else if (categoryInput.options.length > 0) {
        categoryInput.selectedIndex = 0;
      }
      descInput.value = data.desc ? String(data.desc) : '';
      priceInput.value = data.price !== undefined && data.price !== null ? String(data.price) : '';
      labelInput.value = data.priceLabel ? String(data.priceLabel) : '';
      activeInput.checked = data.active !== undefined ? Boolean(data.active) : true;
      bukaModal(modalLayanan);
      nameInput.focus();
    };

    document.querySelectorAll('[data-layanan-tambah]').forEach((tombol) => {
      tombol.addEventListener('click', () => isiLayanan({ active: true }, false));
    });

    document.querySelectorAll('[data-layanan-edit]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const data = JSON.parse(tombol.getAttribute('data-layanan-edit') || '{}');
        isiLayanan(data, true);
      });
    });
  }

  if (modalPencukur) {
    const judul = document.getElementById('modalPencukurJudul');
    const idInput = document.getElementById('bfId');
    const nameInput = document.getElementById('bfName');
    const descInput = document.getElementById('bfDesc');
    const onlineInput = document.getElementById('bfOnline');
    const barisJadwal = Array.from(modalPencukur.querySelectorAll('[data-hari]'));

    const formatJam = (jam) => `${String(Number(jam)).padStart(2, '0')}:00`;

    const isiPencukur = (data, modeEdit) => {
      judul.textContent = modeEdit ? 'Edit Pencukur' : 'Tambah Pencukur';
      idInput.value = modeEdit && data.id ? String(data.id) : '';
      nameInput.value = data.name ? String(data.name) : '';
      descInput.value = data.desc ? String(data.desc) : '';
      onlineInput.checked = data.online !== undefined ? Boolean(data.online) : true;

      const schedule = data.schedule && typeof data.schedule === 'object' ? data.schedule : {};

      barisJadwal.forEach((baris) => {
        const hari = baris.getAttribute('data-hari');
        const cek = baris.querySelector('[data-jadwal-buka]');
        const mulai = baris.querySelector('[data-jadwal-mulai]');
        const selesai = baris.querySelector('[data-jadwal-selesai]');

        if (!modeEdit) {
          cek.checked = true;
          mulai.value = '10:00';
          selesai.value = '22:00';
          return;
        }

        const slot = schedule[hari];
        if (Array.isArray(slot) && slot.length >= 2) {
          cek.checked = true;
          mulai.value = formatJam(slot[0]);
          selesai.value = formatJam(slot[1]);
        } else {
          cek.checked = false;
          mulai.value = '';
          selesai.value = '';
        }
      });

      bukaModal(modalPencukur);
      nameInput.focus();
    };

    document.querySelectorAll('[data-pencukur-tambah]').forEach((tombol) => {
      tombol.addEventListener('click', () => isiPencukur({ online: true }, false));
    });

    document.querySelectorAll('[data-pencukur-edit]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const data = JSON.parse(tombol.getAttribute('data-pencukur-edit') || '{}');
        isiPencukur(data, true);
      });
    });
  }

  if (modalModel) {
    const formModel = document.getElementById('formModel');
    const fotoBase = formModel ? (formModel.getAttribute('data-foto-base') || '/assets/Foto/') : '/assets/Foto/';
    const judul = document.getElementById('modalModelJudul');
    const idInput = document.getElementById('mfId');
    const namaInput = document.getElementById('mfNama');
    const kategoriInput = document.getElementById('mfKategori');
    const urutanInput = document.getElementById('mfUrutan');
    const deskripsiInput = document.getElementById('mfDeskripsi');
    const aktifInput = document.getElementById('mfAktif');
    const fotoPilih = document.getElementById('mfFotoPilih');
    const fotoUpload = document.getElementById('mfFotoUpload');
    const fotoUploadData = document.getElementById('mfFotoUploadData');
    const fotoPreviewWrap = document.getElementById('mfFotoPreviewWrap');
    const fotoPreview = document.getElementById('mfFotoPreview');

    const resolveFotoUrl = (foto) => {
      if (!foto) return '';
      if (foto.startsWith('data:image/') || foto.startsWith('http://') || foto.startsWith('https://')) {
        return foto;
      }
      return `${fotoBase}${encodeURIComponent(foto)}`;
    };

    const setPreview = (src) => {
      if (!fotoPreviewWrap || !fotoPreview) return;
      if (src) {
        fotoPreview.src = src;
        fotoPreviewWrap.classList.remove('is-hidden');
      } else {
        fotoPreview.src = '';
        fotoPreviewWrap.classList.add('is-hidden');
      }
    };

    const resizeImageToDataUrl = (file) => new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => {
        const img = new Image();
        img.onload = () => {
          const maxDim = 720;
          let { width, height } = img;
          if (width > maxDim || height > maxDim) {
            if (width >= height) {
              height = Math.round((height * maxDim) / width);
              width = maxDim;
            } else {
              width = Math.round((width * maxDim) / height);
              height = maxDim;
            }
          }
          const canvas = document.createElement('canvas');
          canvas.width = width;
          canvas.height = height;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, width, height);
          resolve(canvas.toDataURL('image/jpeg', 0.85));
        };
        img.onerror = reject;
        img.src = String(reader.result || '');
      };
      reader.onerror = reject;
      reader.readAsDataURL(file);
    });

    if (fotoPilih) {
      fotoPilih.addEventListener('change', () => {
        if (fotoUpload) fotoUpload.value = '';
        if (fotoUploadData) fotoUploadData.value = '';
        setPreview(resolveFotoUrl(fotoPilih.value));
      });
    }

    if (fotoUpload) {
      fotoUpload.addEventListener('change', async () => {
        const file = fotoUpload.files && fotoUpload.files[0];
        if (!file) return;
        try {
          const dataUrl = await resizeImageToDataUrl(file);
          if (fotoUploadData) fotoUploadData.value = dataUrl;
          if (fotoPilih) fotoPilih.value = '';
          setPreview(dataUrl);
        } catch {
          if (fotoUploadData) fotoUploadData.value = '';
        }
      });
    }

    const isiModel = (data, modeEdit) => {
      judul.textContent = modeEdit ? 'Edit Model Cukuran' : 'Tambah Model Cukuran';
      idInput.value = modeEdit && data.id ? String(data.id) : '';
      namaInput.value = data.nama ? String(data.nama) : '';
      kategoriInput.value = data.kategori === 'Perempuan' ? 'Perempuan' : 'Laki-laki';
      urutanInput.value = data.urutan ? String(data.urutan) : '1';
      deskripsiInput.value = data.deskripsi ? String(data.deskripsi) : '';
      aktifInput.checked = data.aktif !== undefined ? Boolean(data.aktif) : true;
      if (fotoUpload) fotoUpload.value = '';
      if (fotoUploadData) fotoUploadData.value = '';

      const rawFoto = data.foto ? String(data.foto) : '';
      if (rawFoto && !rawFoto.startsWith('data:image/')) {
        fotoPilih.value = rawFoto;
      } else {
        fotoPilih.value = '';
      }

      setPreview(data.fotoUrl ? String(data.fotoUrl) : resolveFotoUrl(rawFoto));
      bukaModal(modalModel);
      namaInput.focus();
    };

    document.querySelectorAll('[data-model-tambah]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const totalBaris = document.querySelectorAll('[data-model-edit]').length;
        isiModel({ aktif: true, kategori: 'Laki-laki', urutan: totalBaris + 1 }, false);
      });
    });

    document.querySelectorAll('[data-model-edit]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const data = JSON.parse(tombol.getAttribute('data-model-edit') || '{}');
        isiModel(data, true);
      });
    });
  }

  if (modalDetail) {
    const judul = document.getElementById('modalDetailJudul');
    const pelangganNama = document.getElementById('mdPelangganNama');
    const pelangganTelp = document.getElementById('mdPelangganTelp');
    const pencukur = document.getElementById('mdPencukur');
    const modelWrap = document.getElementById('mdModelWrap');
    const modelFoto = document.getElementById('mdModelFoto');
    const modelKategori = document.getElementById('mdModelKategori');
    const modelNama = document.getElementById('mdModelNama');
    const modelDesc = document.getElementById('mdModelDesc');
    const modelEmpty = document.getElementById('mdModelEmpty');
    const modelLainRow = document.getElementById('mdModelLainRow');
    const modelLain = document.getElementById('mdModelLain');
    const catatanBox = document.getElementById('mdCatatanBox');
    const catatan = document.getElementById('mdCatatan');
    const layanan = document.getElementById('mdLayanan');
    const total = document.getElementById('mdTotal');
    const waktu = document.getElementById('mdWaktu');
    const status = document.getElementById('mdStatus');
    const riwayat = document.getElementById('mdRiwayat');

    document.querySelectorAll('[data-booking-detail]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const data = JSON.parse(tombol.getAttribute('data-booking-detail') || '{}');

        judul.textContent = `Detail Pemesanan ${data.code || ''}`.trim();
        pelangganNama.textContent = data.customerName || '-';
        pelangganTelp.textContent = data.customerPhone ? `(${data.customerPhone})` : '';
        pencukur.textContent = data.barberName || '-';

        if (modelWrap && modelEmpty) {
          if (data.modelName) {
            if (modelFoto) {
              modelFoto.src = data.modelFotoUrl || '';
              modelFoto.alt = data.modelName || '';
            }
            if (modelKategori) modelKategori.textContent = data.modelCategory || '';
            if (modelNama) modelNama.textContent = data.modelId ? `${data.modelName} (${data.modelId})` : data.modelName;
            if (modelDesc) modelDesc.textContent = data.modelDesc || '';
            modelWrap.classList.remove('is-hidden');
            modelEmpty.classList.add('is-hidden');
          } else {
            modelWrap.classList.add('is-hidden');
            modelEmpty.classList.remove('is-hidden');
          }
        }

        if (modelLainRow && modelLain) {
          if (data.modelLain) {
            modelLain.textContent = data.modelLain;
            modelLainRow.classList.remove('is-hidden');
          } else {
            modelLain.textContent = '';
            modelLainRow.classList.add('is-hidden');
          }
        }

        if (catatanBox && catatan) {
          if (data.catatanBarber) {
            catatan.textContent = data.catatanBarber;
            catatanBox.classList.remove('is-hidden');
          } else {
            catatan.textContent = '';
            catatanBox.classList.add('is-hidden');
          }
        }

        layanan.textContent = '';
        const daftarLayanan = Array.isArray(data.services) && data.services.length > 0 ? data.services : ['-'];
        daftarLayanan.forEach((nama, idx) => {
          if (idx > 0) layanan.appendChild(document.createElement('br'));
          layanan.appendChild(document.createTextNode(nama));
        });

        total.textContent = data.total || '-';
        waktu.textContent = data.timeLabel || '-';
        status.className = `tag ${data.statusColor || 'gray'}`;
        status.textContent = data.statusLabel || '-';

        riwayat.textContent = '';
        const history = Array.isArray(data.history) ? data.history : [];
        history.forEach((item) => {
          const baris = document.createElement('div');
          const statusEl = document.createElement('b');
          statusEl.textContent = item.statusLabel || '-';

          baris.appendChild(statusEl);
          baris.appendChild(document.createTextNode(` — oleh ${item.by || '-'}`));
          baris.appendChild(document.createElement('br'));

          const ket = document.createElement('small');
          ket.className = 'muted';
          ket.textContent = item.reason ? `${item.time || '-'} (${item.reason})` : (item.time || '-');
          baris.appendChild(ket);

          riwayat.appendChild(baris);
        });

        bukaModal(modalDetail);
      });
    });
  }
})();
