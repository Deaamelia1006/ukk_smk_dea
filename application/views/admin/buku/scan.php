<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">Scan ISBN/Barcode</h2>
        <p class="text-muted">Gunakan kamera untuk memindai ISBN (EAN-13). Jika gagal, isi manual di form di bawah.</p>
        <div class="row">
            <div class="col-md-6">
                <div id="reader" style="width:100%;min-height:320px;border:1px dashed #cbd5e1;border-radius:8px;"></div>
                <div class="mt-3">
                    <div class="input-group">
                        <input id="manual-isbn" type="text" class="form-control" placeholder="Masukkan ISBN secara manual">
                        <div class="input-group-append">
                            <button id="fetch-manual" class="btn btn-secondary">Ambil Data</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="<?= base_url('admin/tambah_buku') ?>">
                            <div class="form-group">
                                <label>Judul Buku</label>
                                <input id="f-judul" type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>ISBN</label>
                                <input id="f-isbn" type="text" name="isbn" class="form-control" placeholder="978XXXXXXXXXX">
                            </div>
                            <div class="form-group">
                                <label>Pengarang</label>
                                <input id="f-pengarang" type="text" name="pengarang" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Penerbit</label>
                                <input id="f-penerbit" type="text" name="penerbit" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tahun Terbit</label>
                                        <input id="f-tahun" type="number" name="tahun_terbit" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Stok</label>
                                        <input type="number" name="stok" class="form-control" value="1" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>URL File PDF (opsional)</label>
                                <input type="url" name="pdf_url" class="form-control" placeholder="https://.../file.pdf">
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" name="segera_hadir" id="f-segera" class="form-check-input">
                                <label class="form-check-label" for="f-segera">Tandai sebagai Segera Hadir</label>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Buku</button>
                            <a href="<?= base_url('admin/buku') ?>" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
  async function fillFormFromIsbn(isbn) {
    try {
      const r = await fetch(`https://openlibrary.org/isbn/${isbn}.json`);
      if (!r.ok) throw new Error('Tidak ditemukan');
      const b = await r.json();
      document.getElementById('f-isbn').value = isbn;
      document.getElementById('f-judul').value = b.title || '';
      // Authors
      let authorNames = [];
      if (Array.isArray(b.authors)) {
        for (const a of b.authors) {
          if (a && a.key) {
            const ar = await fetch(`https://openlibrary.org${a.key}.json`);
            if (ar.ok) {
              const aj = await ar.json();
              if (aj && aj.name) authorNames.push(aj.name);
            }
          }
        }
      }
      document.getElementById('f-pengarang').value = authorNames.join(', ');
      // Publisher
      document.getElementById('f-penerbit').value = (b.publishers && b.publishers[0]) ? b.publishers[0] : '';
      // Year
      const pd = b.publish_date || '';
      const yr = (pd.match(/\d{4}/) || [null])[0];
      document.getElementById('f-tahun').value = yr || '';
    } catch(e) {
      alert('Gagal mengambil data dari ISBN. Silakan isi manual.');
    }
  }

  function onScanSuccess(decodedText, decodedResult) {
    const isbn = decodedText.replace(/[^0-9Xx]/g,'');
    fillFormFromIsbn(isbn);
  }
  function onScanFailure(error) {}
  const html5QrCode = new Html5Qrcode("reader");
  Html5Qrcode.getCameras().then(devices => {
    if (devices && devices.length) {
      const cameraId = devices[0].id;
      html5QrCode.start(
        cameraId,
        { fps: 10, qrbox: 250 },
        onScanSuccess,
        onScanFailure
      );
    }
  });

  document.getElementById('fetch-manual').addEventListener('click', function(){
    const isbn = document.getElementById('manual-isbn').value.trim();
    if (!isbn) return alert('Masukkan ISBN terlebih dahulu');
    fillFormFromIsbn(isbn);
  });
</script>
