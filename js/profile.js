/* profile.js : foto profil, ganti password, validasi, simpan */
var form = document.getElementById('profileForm');
var status = document.getElementById('status');
var MAX_MB = 5;

/* ---- Foto profil ---- */
var photoFile = document.getElementById('photoFile');
var photoImg = document.getElementById('photoImg');
var initial = document.getElementById('initial');
var removeBtn = document.getElementById('removePhoto');
var photoErr = document.getElementById('photoErr');
var photoURL = null;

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
  if (photoURL) URL.revokeObjectURL(photoURL);
  photoURL = URL.createObjectURL(file);
  photoImg.src = photoURL; photoImg.hidden = false;
  initial.hidden = true; removeBtn.hidden = false;
}
function clearPhoto(){
  if (photoURL) URL.revokeObjectURL(photoURL);
  photoURL = null; photoFile.value = '';
  photoImg.removeAttribute('src'); photoImg.hidden = true;
  initial.hidden = false; removeBtn.hidden = true; photoErr.classList.remove('show');
}
['changePhoto','editPhoto'].forEach(function(id){
  document.getElementById(id).addEventListener('click', function(){ photoFile.click(); });
});
photoFile.addEventListener('change', function(){ setPhoto(photoFile.files[0]); });
removeBtn.addEventListener('click', clearPhoto);

/* ---- Ganti password (panel buka/tutup) ---- */
var pwToggle = document.getElementById('pwToggle');
var pwPanel = document.getElementById('pwPanel');
var pwLabel = document.getElementById('pwLabel');
var pwFields = pwPanel.querySelectorAll('input');

function setPanel(open){
  pwPanel.hidden = !open;
  pwToggle.setAttribute('aria-expanded', open);
  pwLabel.textContent = open ? 'Cancel' : 'Change Password';
  pwFields.forEach(function(f){
    f.disabled = !open;           // field yang disabled tidak ikut divalidasi
    if (!open){ f.value = ''; var w = f.closest('.field'); w.classList.remove('invalid'); w.querySelector('.err').textContent = ''; }
  });
  if (open) pwFields[0].focus();
}
pwToggle.addEventListener('click', function(){ setPanel(pwPanel.hidden); });

/* ---- Validasi ---- */
var pwNew = document.getElementById('pwNew');
var pwConfirm = document.getElementById('pwConfirm');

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
    status.textContent = '';
    if (el.closest('.field').classList.contains('invalid')) check(el);
    if (el === pwNew && pwConfirm.value) check(pwConfirm);
  });
});

form.addEventListener('submit', function(e){
  e.preventDefault();
  var firstBad = null;
  inputs.forEach(function(el){ if (!el.disabled && !check(el) && !firstBad) firstBad = el; });
  if (firstBad){ firstBad.focus(); status.textContent = ''; return; }

  // Data siap dikirim ke backend (tabel Pengguna): nama, email, dan (jika diisi) password baru
  var data = new FormData(form);
  if (photoFile.files[0]) data.append('photo', photoFile.files[0]);
  console.log('Profile ready to save:', Object.fromEntries(data));

  var name = document.getElementById('name').value.trim();
  document.getElementById('shownName').textContent = name;
  document.getElementById('shownEmail').textContent = document.getElementById('email').value.trim();
  initial.textContent = name.charAt(0).toUpperCase();
  if (!pwPanel.hidden) setPanel(false);
  status.textContent = 'Your changes have been saved.';
});