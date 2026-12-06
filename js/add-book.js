/* add-book.js : upload cover + validasi form */
var form = document.getElementById('bookForm');
var drop = document.getElementById('drop');
var fileInput = document.getElementById('cover');
var preview = document.getElementById('preview');
var removeBtn = document.getElementById('removeBtn');
var coverErr = document.getElementById('coverErr');
var statusEl = document.getElementById('status');
var MAX_MB = 5;
var previewURL = null;

// Tahun terbit tidak boleh lebih dari tahun depan
document.getElementById('year').max = new Date().getFullYear() + 1;

/* ---- Cover ---- */
function setCover(file){
  coverErr.classList.remove('show');
  if (!file) return;
  if (!file.type || file.type.indexOf('image/') !== 0){
    coverErr.textContent = 'Please choose an image file (JPG, PNG, or WEBP).';
    coverErr.classList.add('show'); return;
  }
  if (file.size > MAX_MB * 1024 * 1024){
    coverErr.textContent = 'This image is too large. Maximum size is ' + MAX_MB + ' MB.';
    coverErr.classList.add('show'); return;
  }
  // masukkan file ke input supaya ikut terkirim saat form disubmit
  var dt = new DataTransfer(); dt.items.add(file); fileInput.files = dt.files;
  if (previewURL) URL.revokeObjectURL(previewURL);
  previewURL = URL.createObjectURL(file);
  preview.src = previewURL;
  preview.hidden = false; removeBtn.hidden = false;
  drop.classList.add('has-img');
}
var existingCover = null;   // sampul lama saat mode edit
function clearCover(){
  existingCover = null;
  if (previewURL) URL.revokeObjectURL(previewURL);
  previewURL = null; fileInput.value = '';
  preview.removeAttribute('src'); preview.hidden = true; removeBtn.hidden = true;
  drop.classList.remove('has-img'); coverErr.classList.remove('show');
}

document.getElementById('chooseBtn').addEventListener('click', function(e){ e.stopPropagation(); fileInput.click(); });
drop.addEventListener('click', function(e){
  if (e.target.closest('#removeBtn') || drop.classList.contains('has-img')) return;
  fileInput.click();
});
fileInput.addEventListener('change', function(){ setCover(fileInput.files[0]); });
removeBtn.addEventListener('click', function(e){ e.stopPropagation(); clearCover(); });

['dragenter','dragover'].forEach(function(ev){
  drop.addEventListener(ev, function(e){ e.preventDefault(); drop.classList.add('over'); });
});
['dragleave','drop'].forEach(function(ev){
  drop.addEventListener(ev, function(e){ e.preventDefault(); drop.classList.remove('over'); });
});
drop.addEventListener('drop', function(e){ setCover(e.dataTransfer.files[0]); });

/* ---- Validasi ---- */
function message(el){
  if (el.validity.valueMissing) return el.tagName === 'SELECT' ? 'Please choose an option.' : 'Please fill this in.';
  return el.dataset.msg || 'Please check this value.';
}
function check(el){
  var wrap = el.closest('.field'), err = wrap.querySelector('.err');
  if (el.checkValidity()){ wrap.classList.remove('invalid'); err.textContent = ''; return true; }
  wrap.classList.add('invalid'); err.textContent = message(el); return false;
}
var inputs = form.querySelectorAll('.field input, .field select');
inputs.forEach(function(el){
  el.addEventListener('blur', function(){ if (el.value !== '') check(el); });
  el.addEventListener('input', function(){ if (el.closest('.field').classList.contains('invalid')) check(el); });
});

form.addEventListener('submit', function(e){
  e.preventDefault();
  var firstBad = null;
  inputs.forEach(function(el){ if (!check(el) && !firstBad) firstBad = el; });
  if (firstBad){ firstBad.focus(); statusEl.textContent = ''; return; }

  // Data siap dikirim ke backend (tabel Buku): new FormData(form) sudah berisi file cover
  var pubSel = document.getElementById('publisher');
  var fields = {
    title: document.getElementById('title').value.trim(),
    author: document.getElementById('author').value.trim(),
    isbn: document.getElementById('isbn').value.trim(),
    pages: Number(document.getElementById('pages').value),
    year: Number(document.getElementById('year').value),
    publisher: pubSel.options[pubSel.selectedIndex].text
  };
  document.querySelector('#bookForm button[type=submit]').disabled = true;

  function finishSave(coverData){
    var msg;
    if (editing){
      for (var k in fields) editing[k] = fields[k];
      editing.cover = coverData;
      msg = '\u201C' + fields.title + '\u201D has been updated.';
    } else {
      var b = {id: Store.nextId(Store.data.books), status: 'want', last: 0, started: null, cover: coverData};
      for (var k2 in fields) b[k2] = fields[k2];
      Store.data.books.push(b);
      msg = '\u201C' + fields.title + '\u201D is now on your shelf.';
    }
    Store.save();
    statusEl.textContent = msg;
    setTimeout(function(){ location.href = 'bookshelf.html'; }, 900);
  }
  if (fileInput.files[0]) shrinkImage(fileInput.files[0], finishSave);
  else finishSave(existingCover);
});

/* Perkecil gambar supaya muat di penyimpanan browser (nanti diganti upload ke server) */
function shrinkImage(file, done){
  var img = new Image(), url = URL.createObjectURL(file);
  img.onload = function(){
    var H = 480, scale = Math.min(1, H / img.height);
    var c = document.createElement('canvas'); c.width = Math.round(img.width * scale); c.height = Math.round(img.height * scale);
    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
    URL.revokeObjectURL(url); done(c.toDataURL('image/jpeg', 0.82));
  };
  img.onerror = function(){ URL.revokeObjectURL(url); done(null); };
  img.src = url;
}

/* ---- Mode edit: /add-book.html?edit=ID ---- */
var editId = new URLSearchParams(location.search).get('edit');
var editing = editId ? Store.data.books.filter(function(b){ return b.id === Number(editId); })[0] : null;
if (editing){
  document.title = 'Edit Book \u00B7 MARGIN : Between The Lines';
  document.getElementById('pageTitle').textContent = 'Edit Book';
  document.getElementById('pageSub').textContent = 'A small touch-up for a story you love.';
  document.getElementById('submitLabel').textContent = 'Save Changes';
  document.getElementById('title').value = editing.title;
  document.getElementById('author').value = editing.author || '';
  document.getElementById('isbn').value = editing.isbn || '';
  document.getElementById('pages').value = editing.pages;
  document.getElementById('year').value = editing.year || '';
  var sel = document.getElementById('publisher'), found = false;
  for (var i = 0; i < sel.options.length; i++){ if (sel.options[i].text === editing.publisher){ sel.selectedIndex = i; found = true; } }
  if (!found && editing.publisher){ sel.add(new Option(editing.publisher, 'x')); sel.selectedIndex = sel.options.length - 1; }
  if (editing.cover){
    existingCover = editing.cover;
    preview.src = editing.cover; preview.hidden = false; removeBtn.hidden = false; drop.classList.add('has-img');
  }
} else if (editId){
  statusEl.textContent = 'We could not find that book, so this form will add a new one.';
}