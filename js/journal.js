/* journal.js : daftar jurnal (histori), editor teks + elemen yang bisa digeser, foto, mood, buku */
(function(){
var D = Store.data;
function $(id){ return document.getElementById(id); }
function el(tag, cls, text){ var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
function icon(id){
  var ns = 'http://www.w3.org/2000/svg', s = document.createElementNS(ns, 'svg'), u = document.createElementNS(ns, 'use');
  u.setAttribute('href', '#' + id); s.appendChild(u); return s;
}
function uid(){ return 'i' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6); }
function clamp(v, a, b){ return Math.max(a, Math.min(b, v)); }
function rand(a, b){ return a + Math.random() * (b - a); }
function today(){ return new Date().toLocaleDateString('en-CA'); }
function fmtDate(iso){ return new Date(iso + 'T00:00:00').toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'}); }
function monthLabel(key){ return new Date(key + '-01T00:00:00').toLocaleDateString('en-GB', {month:'long', year:'numeric'}); }
function bookOf(id){ return D.books.filter(function(b){ return b.id === Number(id); })[0]; }
function clone(o){ return JSON.parse(JSON.stringify(o)); }

var MOODS = [{id:'happy', label:'Happy'}, {id:'lovely', label:'Lovely'}, {id:'flat', label:'Flat'}, {id:'sad', label:'Sad'}];
var LEGACY = {calm:'flat', inspired:'lovely', confused:'flat'};
function moodId(m){ return LEGACY[m] || m || ''; }
function moodLabel(id){ var m = MOODS.filter(function(x){ return x.id === id; })[0]; return m ? m.label : ''; }
var TOPICS = ['Reflection', 'Favorite Moment', 'Characters', 'Plot Thoughts', 'Review'];
var PROMPTS = [
  'What line stayed with you today?', 'Which character would you sit beside, and why?',
  'How did this chapter change your mood?', 'What surprised you the most so far?',
  'If this book had a soundtrack, what would it sound like?', 'What would you tell a friend about this book in one sentence?',
  'Which moment would you reread first?', 'What are you hoping happens next?'
];
var stickerById = {}; STICKERS.forEach(function(s){ stickerById[s.id] = s; });

var listView = $('listView'), editView = $('editView');
var draft = null, selId = null, dirty = false, flashId = null, toastTimer = null, afterDiscard = null;

/* ========== DAFTAR JURNAL ========== */
function fillBookFilter(){
  var f = $('bookFilter'); f.textContent = '';
  f.appendChild(new Option('All books', ''));
  D.books.slice().sort(function(a, b){ return a.title.localeCompare(b.title); }).forEach(function(b){ f.appendChild(new Option(b.title, String(b.id))); });
}
function toast(msg){
  var t = $('toast'); t.textContent = msg; clearTimeout(toastTimer);
  toastTimer = setTimeout(function(){ t.textContent = ''; }, 6000);
}
function thumb(j){
  var th = el('div', 'ec-thumb');
  var ph = j.items.filter(function(i){ return i.type === 'photo'; })[0];
  var st = j.items.filter(function(i){ return i.type === 'sticker' && stickerById[i.ref]; })[0];
  if (ph){ var im = el('img'); im.src = ph.src; im.alt = ''; th.appendChild(im); }
  else if (st){ var im2 = el('img'); im2.src = stickerById[st.ref].src; im2.alt = ''; th.appendChild(im2); th.classList.add('is-sticker'); }
  else th.appendChild(icon('i-feather'));
  return th;
}
function card(j){
  var b = bookOf(j.bookId), a = el('article', 'ec' + (j.id === flashId ? ' flash' : ''));
  a.appendChild(thumb(j));
  var body = el('div', 'ec-body'), h = el('h3'), btn = el('button', 'ec-open', j.title || 'Untitled entry');
  btn.type = 'button'; btn.addEventListener('click', function(){ openEditor(j); });
  h.appendChild(btn); body.appendChild(h);
  body.appendChild(el('p', 'ec-meta', fmtDate(j.date) + (b ? ' \u00B7 ' + b.title : '')));
  body.appendChild(el('p', 'ec-snip', j.text.replace(/\s+/g, ' ').trim() || 'A page of stickers and photos.'));
  var foot = el('div', 'ec-foot'), m = moodId(j.mood);
  if (m){ var mb = el('span', 'ec-mood'); mb.appendChild(icon('i-' + m)); mb.appendChild(document.createTextNode(moodLabel(m))); foot.appendChild(mb); }
  if (j.topic) foot.appendChild(el('span', 'chip', j.topic));
  body.appendChild(foot); a.appendChild(body);
  return a;
}
function renderList(){
  var q = $('q').value.trim().toLowerCase(), bf = $('bookFilter').value;
  var list = D.journals.filter(function(j){
    var b = bookOf(j.bookId), hay = ((j.title || '') + ' ' + j.text + ' ' + (b ? b.title : '')).toLowerCase();
    return (!bf || String(j.bookId) === bf) && (!q || hay.indexOf(q) > -1);
  }).sort(function(a, b){ return a.date < b.date ? 1 : a.date > b.date ? -1 : b.id - a.id; });

  var root = $('entries'); root.textContent = '';
  $('count').textContent = list.length + (list.length === 1 ? ' entry' : ' entries');
  var noBooks = D.books.length === 0, none = D.journals.length === 0;
  $('newBtn').hidden = noBooks;
  $('empty').hidden = list.length > 0;
  $('count').hidden = list.length === 0;
  if (!list.length){
    $('emptyText').textContent = noBooks ? 'Add a book first, then write about it.' : none ? 'Your journal is waiting for its first page.' : 'No entries match this view.';
    $('emptySub').textContent = noBooks ? 'Every entry belongs to a book on your shelf.' : none ? 'Write down what a story made you feel before it fades.' : 'Try another book, or clear your search.';
    $('emptyAdd').hidden = !noBooks; $('emptyNew').hidden = noBooks || !none; $('emptyReset').hidden = noBooks || none;
  }
  var lastKey = null, grid = null;
  list.forEach(function(j){
    var k = j.date.slice(0, 7);
    if (k !== lastKey){ root.appendChild(el('h2', 'month', monthLabel(k))); grid = el('div', 'entry-grid'); root.appendChild(grid); lastKey = k; }
    grid.appendChild(card(j));
  });
}
$('q').addEventListener('input', renderList);
$('bookFilter').addEventListener('change', renderList);
$('newBtn').addEventListener('click', function(){ openEditor(null); });
$('emptyNew').addEventListener('click', function(){ openEditor(null); });
$('emptyReset').addEventListener('click', function(){ $('q').value = ''; $('bookFilter').value = ''; renderList(); });

/* ========== EDITOR ========== */
var paper = $('paper'), layer = $('layer');

// pilihan buku
function fillBookSelect(){
  var s = $('eBook'); s.textContent = '';
  D.books.slice().sort(function(a, b){ return a.title.localeCompare(b.title); }).forEach(function(b){ s.appendChild(new Option(b.title, String(b.id))); });
}
// mood (radio)
MOODS.forEach(function(m){
  var lab = el('label', 'mood'), inp = el('input'), face = el('span', 'face');
  inp.type = 'radio'; inp.name = 'jmood'; inp.value = m.id;
  face.appendChild(icon('i-' + m.id)); lab.appendChild(inp); lab.appendChild(face); lab.appendChild(el('span', null, m.label));
  inp.addEventListener('change', function(){ draft.mood = m.id; $('moodErr').classList.remove('show'); markDirty(); });
  $('moods').appendChild(lab);
});
// topik (tombol on/off)
TOPICS.forEach(function(t){
  var b = el('button', 'topic', t); b.type = 'button'; b.setAttribute('aria-pressed', 'false');
  b.addEventListener('click', function(){ draft.topic = draft.topic === t ? '' : t; syncTopics(); markDirty(); });
  $('topics').appendChild(b);
});
function syncTopics(){ document.querySelectorAll('#topics .topic').forEach(function(b){ b.setAttribute('aria-pressed', b.textContent === draft.topic); }); }
// elemen dekorasi
STICKERS.forEach(function(s){
  var b = el('button', 'stk'); b.type = 'button'; b.title = s.name; b.setAttribute('aria-label', 'Add ' + s.name);
  var im = el('img'); im.src = s.src; im.alt = ''; b.appendChild(im);
  b.addEventListener('click', function(){ addSticker(s); });
  $('stkGrid').appendChild(b);
});

function markDirty(){ dirty = true; $('dirtyNote').textContent = 'Unsaved changes'; }
function updateCount(){ var t = draft.text.trim(); $('wc').textContent = (t ? t.split(/\s+/).length : 0) + ' words'; }
function updateBookInfo(){
  var b = bookOf(draft.bookId);
  $('bookSum').textContent = b ? b.author + ' \u00B7 page ' + (b.status === 'completed' ? b.pages : b.last) + ' of ' + b.pages : '';
}
function newPrompt(){ $('promptText').textContent = PROMPTS[Math.floor(Math.random() * PROMPTS.length)]; }
$('promptBtn').addEventListener('click', newPrompt);

function defaultBook(){ var r = D.books.filter(function(b){ return b.status === 'reading'; })[0]; return (r || D.books[0]).id; }
function openEditor(entry, presetBook){
  if (!D.books.length) return;
  draft = entry ? clone(entry) : {id: null, bookId: presetBook || defaultBook(), title: '', topic: '', mood: '', date: today(), text: '', items: []};
  draft.mood = moodId(draft.mood); selId = null; dirty = false;
  $('eTitle').value = draft.title; $('eText').value = draft.text;
  $('eBook').value = String(draft.bookId); $('eDate').value = draft.date; $('eDate').max = today();
  document.querySelectorAll('#moods input').forEach(function(i){ i.checked = i.value === draft.mood; });
  syncTopics(); updateBookInfo(); updateCount(); newPrompt();
  $('edTitle').textContent = entry ? 'Edit Entry' : 'New Entry';
  $('saveLabel').textContent = entry ? 'Save Changes' : 'Save Entry';
  $('delBtn').hidden = !entry;
  $('dirtyNote').textContent = ''; $('saveErr').classList.remove('show'); $('moodErr').classList.remove('show'); $('photoErr').classList.remove('show');
  drawItems(); setSelUI();
  listView.hidden = true; editView.hidden = false; window.scrollTo(0, 0);
  $('eTitle').focus();
}
function closeEditor(){ editView.hidden = true; listView.hidden = false; draft = null; dirty = false; renderList(); window.scrollTo(0, 0); }
function guard(cb){ if (!dirty) return cb(); afterDiscard = cb; $('discardDlg').showModal(); }
$('backBtn').addEventListener('click', function(){ guard(closeEditor); });
$('keepBtn').addEventListener('click', function(){ $('discardDlg').close(); afterDiscard = null; });
$('discardBtn').addEventListener('click', function(){ $('discardDlg').close(); var f = afterDiscard; afterDiscard = null; dirty = false; if (f) f(); });
window.addEventListener('beforeunload', function(e){ if (!editView.hidden && dirty){ e.preventDefault(); e.returnValue = ''; } });

$('eTitle').addEventListener('input', function(){ draft.title = this.value; markDirty(); });
$('eText').addEventListener('input', function(){ draft.text = this.value; updateCount(); markDirty(); });
$('eText').addEventListener('focus', function(){ select(null); });
$('eBook').addEventListener('change', function(){ draft.bookId = Number(this.value); updateBookInfo(); markDirty(); });
$('eDate').addEventListener('change', function(){ if (this.value) { draft.date = this.value; markDirty(); } });

/* ---- Elemen di halaman ---- */
function applyStyle(n, it){
  n.style.left = it.x + '%'; n.style.top = it.y + '%'; n.style.width = it.w + '%'; n.style.zIndex = it.z;
  n.style.transform = 'translate(-50%,-50%) rotate(' + it.rot + 'deg)';
}
function nodeOf(id){ return layer.querySelector('[data-id="' + id + '"]'); }
function itemOf(id){ return draft.items.filter(function(i){ return i.id === id; })[0]; }
function nextZ(){ return draft.items.reduce(function(m, i){ return Math.max(m, i.z || 0); }, 0) + 1; }
function itemName(it){ return it.type === 'photo' ? 'Photo' : (stickerById[it.ref] ? stickerById[it.ref].name : 'Sticker'); }

function drawItems(){
  layer.textContent = '';
  draft.items.forEach(function(it){
    var src = it.type === 'photo' ? it.src : (stickerById[it.ref] || {}).src;
    if (!src) return;                                    // elemen yang filenya sudah dihapus dilewati
    var n = el('div', 'it ' + (it.type === 'photo' ? 'photo' : 'sticker'));
    n.dataset.id = it.id; n.tabIndex = 0; n.setAttribute('role', 'button');
    n.setAttribute('aria-label', itemName(it) + '. Arrow keys move it, Delete removes it.');
    var im = el('img'); im.src = src; im.alt = ''; im.draggable = false; n.appendChild(im);
    applyStyle(n, it);
    n.addEventListener('pointerdown', function(e){ startDrag(e, n, it); });
    n.addEventListener('focus', function(){ select(it.id); });
    n.addEventListener('keydown', function(e){ keyMove(e, n, it); });
    layer.appendChild(n);
  });
  select(selId && itemOf(selId) ? selId : null);
}
function select(id){
  selId = id;
  layer.querySelectorAll('.it').forEach(function(n){ n.classList.toggle('sel', n.dataset.id === id); });
  setSelUI();
}
function setSelUI(){
  var it = selId ? itemOf(selId) : null;
  document.querySelectorAll('#selTools .ic').forEach(function(b){ b.disabled = !it; });
  $('selName').textContent = it ? 'Selected: ' + itemName(it) : 'Tap a sticker or photo to select it';
}
function startDrag(e, n, it){
  if (e.pointerType === 'mouse' && e.button !== 0) return;
  e.preventDefault(); select(it.id);
  n.setPointerCapture(e.pointerId);
  var rect = paper.getBoundingClientRect(), sx = e.clientX, sy = e.clientY, ox = it.x, oy = it.y, moved = false;
  function mv(ev){
    var dx = (ev.clientX - sx) / rect.width * 100, dy = (ev.clientY - sy) / rect.height * 100;
    if (Math.abs(dx) + Math.abs(dy) > .3) moved = true;
    it.x = clamp(ox + dx, 0, 100); it.y = clamp(oy + dy, 0, 100);
    n.style.left = it.x + '%'; n.style.top = it.y + '%';
  }
  function up(){ n.removeEventListener('pointermove', mv); n.removeEventListener('pointerup', up); n.removeEventListener('pointercancel', up); if (moved) markDirty(); }
  n.addEventListener('pointermove', mv); n.addEventListener('pointerup', up); n.addEventListener('pointercancel', up);
}
function keyMove(e, n, it){
  var step = e.shiftKey ? 5 : 1, hit = true;
  if (e.key === 'ArrowLeft') it.x = clamp(it.x - step, 0, 100);
  else if (e.key === 'ArrowRight') it.x = clamp(it.x + step, 0, 100);
  else if (e.key === 'ArrowUp') it.y = clamp(it.y - step, 0, 100);
  else if (e.key === 'ArrowDown') it.y = clamp(it.y + step, 0, 100);
  else if (e.key === 'Delete' || e.key === 'Backspace'){ removeSel(); e.preventDefault(); return; }
  else hit = false;
  if (hit){ e.preventDefault(); applyStyle(n, it); markDirty(); }
}
function addSticker(s){
  var it = {id: uid(), type: 'sticker', ref: s.id, x: 50 + rand(-14, 14), y: 45 + rand(-12, 12), w: s.w || 18, rot: Math.round(rand(-8, 8)), z: nextZ()};
  draft.items.push(it); selId = it.id; drawItems(); markDirty();
}
function removeSel(){
  if (!selId) return;
  draft.items = draft.items.filter(function(i){ return i.id !== selId; });
  selId = null; drawItems(); markDirty();
}
document.querySelectorAll('#selTools .ic').forEach(function(b){
  b.addEventListener('click', function(){
    var it = selId ? itemOf(selId) : null; if (!it) return;
    var a = b.dataset.act;
    if (a === 'remove'){ removeSel(); return; }
    if (a === 'smaller') it.w = clamp(Math.round((it.w * .88) * 10) / 10, 5, 80);
    if (a === 'larger') it.w = clamp(Math.round((it.w * 1.14) * 10) / 10, 5, 80);
    if (a === 'rotl') it.rot -= 12;
    if (a === 'rotr') it.rot += 12;
    if (a === 'front') it.z = nextZ();
    var n = nodeOf(it.id); if (n) applyStyle(n, it);
    markDirty();
  });
});

/* ---- Foto ---- */
$('photoBtn').addEventListener('click', function(){ $('photoFile').click(); });
$('photoFile').addEventListener('change', function(){
  var f = this.files[0]; this.value = '';
  var err = $('photoErr'); err.classList.remove('show');
  if (!f) return;
  if (!f.type || f.type.indexOf('image/') !== 0){ err.textContent = 'Please choose an image file (JPG, PNG, or WEBP).'; err.classList.add('show'); return; }
  if (f.size > 12 * 1024 * 1024){ err.textContent = 'This image is too large. Please pick one under 12 MB.'; err.classList.add('show'); return; }
  shrink(f, 640, function(data){
    if (!data){ err.textContent = 'We could not read that image. Try another one.'; err.classList.add('show'); return; }
    var it = {id: uid(), type: 'photo', src: data, x: 50 + rand(-10, 10), y: 45 + rand(-10, 10), w: 36, rot: Math.round(rand(-5, 5)), z: nextZ()};
    draft.items.push(it); selId = it.id; drawItems(); markDirty();
  });
});
function shrink(file, max, done){   // perkecil supaya muat di penyimpanan browser (nanti diganti upload ke server)
  var img = new Image(), url = URL.createObjectURL(file);
  img.onload = function(){
    var s = Math.min(1, max / Math.max(img.width, img.height)), c = document.createElement('canvas');
    c.width = Math.round(img.width * s); c.height = Math.round(img.height * s);
    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
    URL.revokeObjectURL(url); done(c.toDataURL('image/jpeg', 0.8));
  };
  img.onerror = function(){ URL.revokeObjectURL(url); done(null); };
  img.src = url;
}

/* ---- Simpan & hapus ---- */
function showSaveErr(msg){ var e = $('saveErr'); e.textContent = msg; e.classList.add('show'); e.scrollIntoView({block:'nearest'}); }
$('saveBtn').addEventListener('click', function(){
  $('saveErr').classList.remove('show'); $('moodErr').classList.remove('show');
  if (!draft.bookId){ showSaveErr('Please choose which book this entry is about.'); return; }
  if (!draft.text.trim() && !draft.items.length){ showSaveErr('Write something or add a sticker or photo first.'); $('eText').focus(); return; }
  if (!draft.mood){ $('moodErr').textContent = 'Please pick how you felt.'; $('moodErr').classList.add('show'); showSaveErr('Please pick how you felt.'); return; }

  var entry = clone(draft); entry.title = entry.title.trim();
  var idx = -1, old = null;
  if (entry.id){ D.journals.forEach(function(j, i){ if (j.id === entry.id) idx = i; }); old = D.journals[idx]; D.journals[idx] = entry; }
  else { entry.id = Store.nextId(D.journals); D.journals.push(entry); }
  // Jurnal_Refleksi: isi_refleksi = text, tanggal_tulis = date, id_mood = mood, id_koleksi = bookId
  if (!Store.save()){
    if (old) D.journals[idx] = old; else D.journals.pop();   // batalkan kalau penyimpanan penuh
    showSaveErr('Your browser storage is full. Try removing a photo, then save again.'); return;
  }

  fetch('api_book.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      action: 'save_journal',
      id: entry.id,
      bookId: entry.bookId,
      text: entry.text,
      date: entry.date,
      mood: entry.mood
    })
  });
  
  flashId = entry.id; dirty = false; closeEditor();
  toast('Entry saved.');
  setTimeout(function(){ flashId = null; }, 2600);
});
$('delBtn').addEventListener('click', function(){ $('deleteDlg').showModal(); });
$('delNo').addEventListener('click', function(){ $('deleteDlg').close(); });
$('delYes').addEventListener('click', function(){
  var delId = draft.id, delBook = draft.bookId;
  D.journals = D.journals.filter(function(j){ return j.id !== delId; }); Store.save();
  fetch('api_book.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({action: 'delete_journal', id: delId, bookId: delBook})
  });
  $('deleteDlg').close(); dirty = false; closeEditor(); toast('Entry deleted.');
});
['discardDlg', 'deleteDlg'].forEach(function(id){ var d = $(id); d.addEventListener('click', function(e){ if (e.target === d) d.close(); }); });

/* ---- Mulai ---- */
fillBookFilter(); fillBookSelect(); renderList();
var qs = new URLSearchParams(location.search);
if (qs.get('entry')){ var e0 = D.journals.filter(function(j){ return j.id === Number(qs.get('entry')); })[0]; if (e0) openEditor(e0); }
else if (qs.get('book') && bookOf(qs.get('book'))) openEditor(null, Number(qs.get('book')));
else if (qs.get('new')) openEditor(null);
window.MarginJournal = {add: function(id){ addSticker(stickerById[id]); }};   // untuk pengujian
})();