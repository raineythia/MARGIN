/* profile.js : mode lihat/edit, foto profil, ganti password, quote otomatis */
var MAX_MB = 5;
var grid = document.getElementById('profileGrid');
var viewPanel = document.getElementById('viewPanel');
var form = document.getElementById('profileForm');
var statusEl = document.getElementById('status');
var nameInput = document.getElementById('name');
var emailInput = document.getElementById('email');

// Data tersimpan (nanti dari tabel Pengguna)
var saved = { name: nameInput.value, email: emailInput.value };

/* ---- Foto profil (draft sampai Save ditekan) ---- */
var photoFile = document.getElementById('photoFile');
var photoImg = document.getElementById('photoImg');
var initial = document.getElementById('initial');
var removeBtn = document.getElementById('removePhoto');
var photoErr = document.getElementById('photoErr');
var existingSrc = photoImg.getAttribute('src') || null;
var savedPhoto = { src: existingSrc, file: null };
var draft = { src: existingSrc, file: null };

function showPhoto(src){
  if (src){ photoImg.src = src; photoImg.hidden = false; initial.hidden = true; }
  else { photoImg.removeAttribute('src'); photoImg.hidden = true; initial.hidden = false; }
  removeBtn.hidden = !src;
}
function dropDraftURL(){
  if (draft.src && draft.src !== savedPhoto.src) URL.revokeObjectURL(draft.src);
}
function setPhoto(file){
  photoErr.classList.remove('show');
  if (!file) return;
  if (!file.type || file.type.indexOf('image/') !== 0){
    photoErr.textContent = 'Please choose an image file (JPG, PNG, or WEBP).';
    photoErr.classList.add('show'); return;
  }
  if (file.size > MAX_MB * 1024 * 1024){
    photoErr.textContent = 'This image is too large. Maximum size is ' + MAX_MB + ' MB.';
    photoErr.classList.add('show'); return;
  }
  dropDraftURL();
  draft = { src: URL.createObjectURL(file), file: file };
  showPhoto(draft.src);
}
['changePhoto','editPhoto'].forEach(function(id){
  document.getElementById(id).addEventListener('click', function(){ photoFile.click(); });
});
photoFile.addEventListener('change', function(){ setPhoto(photoFile.files[0]); photoFile.value = ''; });
removeBtn.addEventListener('click', function(){
  dropDraftURL(); draft = { src: null, file: null }; showPhoto(null); photoErr.classList.remove('show');
});

/* ---- Ganti password ---- */
var pwToggle = document.getElementById('pwToggle');
var pwPanel = document.getElementById('pwPanel');
var pwLabel = document.getElementById('pwLabel');
var pwFields = pwPanel.querySelectorAll('input');
var pwNew = document.getElementById('pwNew');
var pwConfirm = document.getElementById('pwConfirm');

function setPanel(open){
  pwPanel.hidden = !open;
  pwToggle.setAttribute('aria-expanded', open);
  pwLabel.textContent = open ? 'Cancel' : 'Change Password';
  pwFields.forEach(function(f){
    f.disabled = !open;           // field yang disabled tidak ikut divalidasi
    if (!open){ f.value = ''; f.setCustomValidity(''); var w = f.closest('.field'); w.classList.remove('invalid'); w.querySelector('.err').textContent = ''; }
  });
  if (open) pwFields[0].focus();
}
pwToggle.addEventListener('click', function(){ setPanel(pwPanel.hidden); });

/* ---- Validasi ---- */
function message(el){
  if (el.validity.valueMissing) return 'Please fill this in.';
  return el.dataset.msg || 'Please check this value.';
}
function check(el){
  if (el === pwConfirm) el.setCustomValidity(el.value && el.value !== pwNew.value ? 'mismatch' : '');
  var wrap = el.closest('.field'), err = wrap.querySelector('.err');
  if (el.checkValidity()){ wrap.classList.remove('invalid'); err.textContent = ''; return true; }
  wrap.classList.add('invalid'); err.textContent = message(el); return false;
}
var inputs = form.querySelectorAll('.field input:not([readonly])');
inputs.forEach(function(el){
  el.addEventListener('blur', function(){ if (el.value !== '') check(el); });
  el.addEventListener('input', function(){
    if (el.closest('.field').classList.contains('invalid')) check(el);
    if (el === pwNew && pwConfirm.value) check(pwConfirm);
  });
});

/* ---- Mode lihat <-> edit ---- */
function clearErrors(){
  inputs.forEach(function(el){ var w = el.closest('.field'); w.classList.remove('invalid'); w.querySelector('.err').textContent = ''; });
  photoErr.classList.remove('show');
}
function enterEdit(){
  nameInput.value = saved.name; emailInput.value = saved.email;
  draft = { src: savedPhoto.src, file: savedPhoto.file };
  clearErrors(); statusEl.textContent = '';
  grid.classList.add('editing');
  viewPanel.hidden = true; form.hidden = false;
  nameInput.focus();
}
function leaveEdit(){
  setPanel(false); clearErrors();
  grid.classList.remove('editing');
  form.hidden = true; viewPanel.hidden = false;
  document.getElementById('editBtn').focus();
}
document.getElementById('editBtn').addEventListener('click', enterEdit);
document.getElementById('cancelEdit').addEventListener('click', function(){
  dropDraftURL(); draft = { src: savedPhoto.src, file: savedPhoto.file }; showPhoto(savedPhoto.src);
  leaveEdit();
});

form.addEventListener('submit', function(e){
  e.preventDefault();
  var firstBad = null;
  inputs.forEach(function(el){ if (!el.disabled && !check(el) && !firstBad) firstBad = el; });
  if (firstBad){ firstBad.focus(); return; }

  var payload = {
    action: 'update_profile',
    name: nameInput.value.trim(),
    email: emailInput.value.trim(),
    current_password: pwPanel.hidden ? '' : document.getElementById('pwCurrent').value,
    new_password: pwPanel.hidden ? '' : pwNew.value
  };

  fetch('api_book.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(payload)
  })
  .then(function(r){ return r.json(); })
  .then(function(res){
    if (!res.ok){
      var curEl = document.getElementById('pwCurrent');
      var wrap = curEl.closest('.field');
      wrap.classList.add('invalid');
      wrap.querySelector('.err').textContent = res.msg || 'Failed to update profile.';
      curEl.focus();
      return;
    }

    var hasPhotoChange = Boolean(draft.file) || (!draft.src && Boolean(savedPhoto.src));
    var finishSave = function(finalSrc){
      saved.name = payload.name;
      saved.email = payload.email;
      if (savedPhoto.src && savedPhoto.src !== finalSrc && savedPhoto.src.indexOf('blob:') === 0) URL.revokeObjectURL(savedPhoto.src);
      savedPhoto = { src: finalSrc, file: null };
      draft = { src: finalSrc, file: null };
      showPhoto(finalSrc);

      document.getElementById('vName').textContent = saved.name;
      document.getElementById('vEmail').textContent = saved.email;
      document.getElementById('shownName').textContent = saved.name;
      document.getElementById('shownEmail').textContent = saved.email;
      initial.textContent = saved.name.charAt(0).toUpperCase();
      leaveEdit();
      statusEl.textContent = 'Your changes have been saved.';
    };

    if (hasPhotoChange){
      var fd = new FormData();
      fd.append('action', 'upload_avatar');
      if (draft.file) fd.append('photo', draft.file);
      if (!draft.src && savedPhoto.src) fd.append('remove_photo', '1');
      fetch('api_book.php', { method: 'POST', body: fd })
        .then(function(r){ return r.json(); })
        .then(function(up){ finishSave(up.ok ? up.src : savedPhoto.src); });
    } else {
      finishSave(savedPhoto.src);
    }
  });
});

/* ---- Quote otomatis berganti (data sama dengan Home) ---- */
var quotes = (Array.isArray(window.DB_HOME_QUOTES) && window.DB_HOME_QUOTES.length) ? window.DB_HOME_QUOTES : loadQuotes();
var closing = document.getElementById('closing');
var pQuote = document.getElementById('pQuote');
var pSrc = document.getElementById('pSrc');
var cur = Math.floor(Math.random() * quotes.length);
var paused = false;
var INTERVAL = 7000;

function render(n){ pQuote.textContent = quotes[n].t; pSrc.textContent = quotes[n].s; }
function nextQuote(){
  if (paused || document.hidden || quotes.length < 2) return;
  var n; do { n = Math.floor(Math.random() * quotes.length); } while (n === cur);
  cur = n;
  closing.classList.add('fade');
  setTimeout(function(){ render(n); closing.classList.remove('fade'); }, 400);
}
render(cur);
closing.addEventListener('mouseenter', function(){ paused = true; });   // berhenti saat kursor di atas quote
closing.addEventListener('mouseleave', function(){ paused = false; });
setInterval(nextQuote, INTERVAL);