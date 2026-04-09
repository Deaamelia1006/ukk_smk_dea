<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0"><?= $buku ? $buku->judul : 'Baca Buku' ?></h2>
            <?php if (!empty($pdf_url)): ?>
                <div class="btn-group">
                    <button id="fullscreen-btn" class="btn btn-sm btn-outline-secondary" title="Fullscreen">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button id="download-btn" class="btn btn-sm btn-outline-primary" title="Download" onclick="window.open('<?= $pdf_url ?>', '_blank')">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($pdf_url)): ?>
            <!-- Reading Progress Bar -->
            <div class="progress mb-3" style="height: 4px;">
                <div id="reading-progress" class="progress-bar" role="progressbar" style="width: 0%;"></div>
            </div>
            
            <!-- Reader Controls -->
            <div class="card mb-3">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Halaman</span>
                                </div>
                                <input type="number" id="page-input" class="form-control" min="1" value="1">
                                <div class="input-group-append">
                                    <span class="input-group-text">/ <span id="page-count">-</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Zoom</span>
                                </div>
                                <select id="zoom-select" class="form-control">
                                    <option value="0.5">50%</option>
                                    <option value="0.75">75%</option>
                                    <option value="1" selected>100%</option>
                                    <option value="1.25">125%</option>
                                    <option value="1.5">150%</option>
                                    <option value="2">200%</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="btn-group">
                                <button id="prev-page" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <button id="next-page" class="btn btn-sm btn-secondary">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                                <button id="bookmark-btn" class="btn btn-sm btn-outline-warning" title="Bookmark">
                                    <i class="fas fa-bookmark"></i> Bookmark
                                </button>
                                <button id="search-btn" class="btn btn-sm btn-outline-info" title="Search">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- PDF Viewer -->
            <div id="pdf-viewer" style="height:70vh;border:1px solid #e5e7eb;border-radius:8px;position:relative;overflow:auto;background:#f8f9fa;">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat dokumen...</p>
                    </div>
                </div>
            </div>
            
            <!-- Bookmarks Panel -->
            <div id="bookmarks-panel" class="card mt-3" style="display:none;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Bookmark</h6>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleBookmarks()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div id="bookmarks-list"></div>
                </div>
            </div>
            
            <!-- Search Panel -->
            <div id="search-panel" class="card mt-3" style="display:none;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Pencarian dalam Dokumen</h6>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleSearch()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="input-group mb-2">
                        <input type="text" id="search-input" class="form-control" placeholder="Cari teks dalam dokumen...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" onclick="searchInDocument()">Cari</button>
                        </div>
                    </div>
                    <div id="search-results"></div>
                </div>
            </div>
            
            <!-- Reading Stats -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Statistik Membaca</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted">Waktu Membaca</small>
                            <p class="mb-0"><strong id="reading-time">0 menit</strong></p>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Halaman Dibaca</small>
                            <p class="mb-0"><strong id="pages-read">0</strong></p>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Progress</small>
                            <p class="mb-0"><strong id="reading-percentage">0%</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                Versi digital belum tersedia untuk buku ini.
                <div class="mt-2">
                    <small class="text-muted">Hubungi administrator untuk menambahkan versi digital buku ini.</small>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if (!empty($pdf_url)): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
<script>
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js';
  
  let pdfDoc = null, pageNum = 1, pageRendering = false, pageNumPending = null;
  let scale = 1.0, bookmarks = [], readingStartTime = Date.now();
  const url = "<?php echo $pdf_url; ?>";
  const container = document.getElementById('pdf-viewer');
  
  // Initialize canvas
  const canvas = document.createElement('canvas');
  const ctx = canvas.getContext('2d');
  container.appendChild(canvas);
  
  // Render page function
  function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(function(page) {
      const viewport = page.getViewport({scale: scale});
      canvas.height = viewport.height;
      canvas.width = viewport.width;
      
      const renderContext = {
        canvasContext: ctx,
        viewport: viewport
      };
      
      const renderTask = page.render(renderContext);
      renderTask.promise.then(function() {
        pageRendering = false;
        updateStats();
        if (pageNumPending !== null) {
          renderPage(pageNumPending);
          pageNumPending = null;
        }
      });
    });
    
    // Update page info
    document.getElementById('page-input').value = num;
    document.getElementById('page-count').textContent = pdfDoc.numPages;
    updateProgress();
  }
  
  // Queue render page function
  function queueRenderPage(num) {
    if (pageRendering) {
      pageNumPending = num;
    } else {
      renderPage(num);
    }
  }
  
  // Previous page
  function onPrevPage() {
    if (pageNum <= 1) return;
    pageNum--;
    queueRenderPage(pageNum);
  }
  
  // Next page
  function onNextPage() {
    if (!pdfDoc || pageNum >= pdfDoc.numPages) return;
    pageNum++;
    queueRenderPage(pageNum);
  }
  
  // Jump to page
  function onJumpToPage() {
    const pageInput = document.getElementById('page-input');
    const targetPage = parseInt(pageInput.value);
    if (targetPage >= 1 && targetPage <= pdfDoc.numPages) {
      pageNum = targetPage;
      queueRenderPage(pageNum);
    }
  }
  
  // Zoom functions
  function onZoomChange() {
    const zoomSelect = document.getElementById('zoom-select');
    scale = parseFloat(zoomSelect.value);
    queueRenderPage(pageNum);
  }
  
  // Update progress
  function updateProgress() {
    const progress = (pageNum / pdfDoc.numPages) * 100;
    document.getElementById('reading-progress').style.width = progress + '%';
    document.getElementById('reading-percentage').textContent = Math.round(progress) + '%';
  }
  
  // Update reading statistics
  function updateStats() {
    const currentTime = Date.now();
    const readingTime = Math.floor((currentTime - readingStartTime) / 60000); // minutes
    document.getElementById('reading-time').textContent = readingTime + ' menit';
    document.getElementById('pages-read').textContent = pageNum;
  }
  
  // Bookmark functions
  function toggleBookmarks() {
    const panel = document.getElementById('bookmarks-panel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
  }
  
  function addBookmark() {
    const bookmark = {
      page: pageNum,
      text: `Halaman ${pageNum}`,
      timestamp: new Date().toLocaleString()
    };
    bookmarks.push(bookmark);
    updateBookmarksList();
    saveBookmarks();
  }
  
  function updateBookmarksList() {
    const list = document.getElementById('bookmarks-list');
    list.innerHTML = bookmarks.map((bookmark, index) => `
      <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
        <div>
          <small class="text-muted">${bookmark.timestamp}</small><br>
          <a href="#" onclick="goToBookmark(${bookmark.page})">${bookmark.text}</a>
        </div>
        <button class="btn btn-sm btn-outline-danger" onclick="removeBookmark(${index})">
          <i class="fas fa-trash"></i>
        </button>
      </div>
    `).join('');
  }
  
  function goToBookmark(page) {
    pageNum = page;
    queueRenderPage(pageNum);
  }
  
  function removeBookmark(index) {
    bookmarks.splice(index, 1);
    updateBookmarksList();
    saveBookmarks();
  }
  
  function saveBookmarks() {
    localStorage.setItem('bookmarks_<?php echo $buku->id_buku; ?>', JSON.stringify(bookmarks));
  }
  
  function loadBookmarks() {
    const saved = localStorage.getItem('bookmarks_<?php echo $buku->id_buku; ?>');
    if (saved) {
      bookmarks = JSON.parse(saved);
      updateBookmarksList();
    }
  }
  
  // Search functions
  function toggleSearch() {
    const panel = document.getElementById('search-panel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
  }
  
  function searchInDocument() {
    const query = document.getElementById('search-input').value.toLowerCase();
    if (!query) return;
    
    const results = [];
    for (let i = 1; i <= pdfDoc.numPages; i++) {
      pdfDoc.getPage(i).then(page => {
        page.getTextContent().then(textContent => {
          const text = textContent.items.map(item => item.str).join(' ').toLowerCase();
          if (text.includes(query)) {
            results.push({page: i, text: text.substring(0, 100) + '...'});
          }
          
          if (i === pdfDoc.numPages) {
            displaySearchResults(results);
          }
        });
      });
    }
  }
  
  function displaySearchResults(results) {
    const resultsDiv = document.getElementById('search-results');
    if (results.length === 0) {
      resultsDiv.innerHTML = '<p class="text-muted">Tidak ada hasil ditemukan.</p>';
    } else {
      resultsDiv.innerHTML = results.map(result => `
        <div class="p-2 mb-2 border rounded">
          <a href="#" onclick="goToBookmark(${result.page})" class="font-weight-bold">
            Halaman ${result.page}
          </a>
          <p class="mb-0 text-muted small">${result.text}</p>
        </div>
      `).join('');
    }
  }
  
  // Fullscreen function
  function toggleFullscreen() {
    const viewer = document.getElementById('pdf-viewer');
    if (!document.fullscreenElement) {
      viewer.requestFullscreen().catch(err => {
        console.log('Error attempting to enable fullscreen:', err);
      });
    } else {
      document.exitFullscreen();
    }
  }
  
  // Load PDF
  console.log('Loading PDF from:', url);
  pdfjsLib.getDocument(url).promise.then(function(pdf) {
    console.log('PDF loaded successfully, pages:', pdf.numPages);
    pdfDoc = pdf;
    document.getElementById('page-count').textContent = pdf.numPages;
    renderPage(pageNum);
    loadBookmarks();
  }).catch(function(error) {
    console.error('Error loading PDF:', error);
    // Fallback to iframe
    console.log('Falling back to iframe');
    const iframe = document.createElement('iframe');
    iframe.src = url;
    iframe.style.width = '100%';
    iframe.style.height = '100%';
    iframe.style.border = '0';
    container.innerHTML = '';
    container.appendChild(iframe);
  });
  
  // Event listeners
  document.getElementById('prev-page').addEventListener('click', onPrevPage);
  document.getElementById('next-page').addEventListener('click', onNextPage);
  document.getElementById('page-input').addEventListener('change', onJumpToPage);
  document.getElementById('zoom-select').addEventListener('change', onZoomChange);
  document.getElementById('bookmark-btn').addEventListener('click', addBookmark);
  document.getElementById('search-btn').addEventListener('click', toggleSearch);
  document.getElementById('fullscreen-btn').addEventListener('click', toggleFullscreen);
  
  // Search input event
  document.getElementById('search-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      searchInDocument();
    }
  });
  
  // Keyboard shortcuts
  document.addEventListener('keydown', function(e) {
    if (e.target.tagName === 'INPUT') return;
    
    switch(e.key) {
      case 'ArrowLeft':
        onPrevPage();
        break;
      case 'ArrowRight':
        onNextPage();
        break;
      case 'f':
        if (e.ctrlKey || e.metaKey) {
          e.preventDefault();
          toggleSearch();
        }
        break;
      case 'b':
        if (e.ctrlKey || e.metaKey) {
          e.preventDefault();
          addBookmark();
        }
        break;
    }
  });
</script>
<?php endif; ?>
