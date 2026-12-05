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
function clearCover(){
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
  var data = new FormData(form);
  console.log('Book ready to save:', Object.fromEntries(data));

  statusEl.textContent = '\u201C' + document.getElementById('title').value.trim() + '\u201D is now on your shelf.';
  form.reset(); clearCover();
});