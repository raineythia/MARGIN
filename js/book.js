/* book.js : detail buku, sesi baca (timer / sepuasnya), kutipan, progres */
(function(){
var D = Store.data;
function $(id){ return document.getElementById(id); }
function el(tag, cls, text){ var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }

var MOODS = [
  {id:'happy', label:'Happy'}, {id:'lovely', label:'Lovely'}, {id:'flat', label:'Flat'}, {id:'sad', label:'Sad'}
];
var LEGACY = {calm:'flat', inspired:'lovely', confused:'flat'};   // mood lama -> mood baru
function moodLabel(id){ id = LEGACY[id] || id; var m = MOODS.filter(function(x){ return x.id === id; })[0]; return m ? m.label : ''; }

/* ---- Cari buku dari ?id= ---- */
var rawId = new URLSearchParams(location.search).get('id');
var book = rawId
  ? D.books.filter(function(b){ return b.id === Number(rawId); })[0]
  : (D.books.filter(function(b){ return b.status === 'reading'; })[0] || D.books[0]);
if (!book){ $('bookView').hidden = true; $('notFound').hidden = false; return; }

/* ---- Helper ---- */
function today(){ return new Date().toLocaleDateString('en-CA'); }   // YYYY-MM-DD (waktu lokal)
function fmtDate(iso){ return new Date(iso + 'T00:00:00').toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'}); }
function fmtDur(min){ var h = Math.floor(min / 60), m = min % 60; return h ? h + 'h ' + String(m).padStart(2, '0') + 'm' : m + ' min'; }
function clock(sec){
  var h = Math.floor(sec / 3600), m = Math.floor(sec % 3600 / 60), s = sec % 60, p = function(n){ return String(n).padStart(2, '0'); };
  return h ? h + ':' + p(m) + ':' + p(s) : p(m) + ':' + p(s);
}
function pct(){ return book.status === 'completed' ? 100 : (book.pages ? Math.min(100, Math.round(book.last / book.pages * 100)) : 0); }
function mySessions(){
  return D.sessions.filter(function(s){ return s.bookId === book.id; })
    .sort(function(a, b){ return a.date < b.date ? 1 : a.date > b.date ? -1 : b.id - a.id; });
}
function persist(){ Store.save(); }

function syncDB(payload){
  payload.bookId = book.id;
  fetch('api_book.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(payload)
  });
}

var toastTimer = null;
function toast(msg){
  var t = $('toast'); t.textContent = msg; clearTimeout(toastTimer);
  toastTimer = setTimeout(function(){ t.textContent = ''; }, 8000);
}
function fillCover(node, big){
  node.textContent = '';
  if (book.cover){ var img = el('img'); img.src = book.cover; img.alt = 'Cover of ' + book.title; node.appendChild(img); }
  else node.textContent = book.title;
}

/* ---- Tampilan ---- */
function render(){
  document.title = book.title + ' · MARGIN : Between The Lines';
  $('t-book').textContent = book.title;
  $('bkAuthor').textContent = book.author;
  var c = $('bkCover'); c.className = 'bk-cover c' + (book.id % 3); fillCover(c);
  $('mPages').textContent = book.pages;
  $('mYear').textContent = book.year || '–';
  $('mPub').textContent = book.publisher || '–';
  $('statusSel').value = book.status;
  $('reflectLink').href = 'journal.php?book=' + book.id;

  var p = pct();
  $('topFill').style.width = p + '%'; $('topPct').textContent = p + '%'; $('topBar').setAttribute('aria-valuenow', p);
  var ss = mySessions();
  $('lastRead').textContent = ss.length ? 'Last read: ' + fmtDate(ss[0].date) : (book.started ? 'Started: ' + fmtDate(book.started) : 'Not started yet');

  // sesi baca
  if (ss.length){
    $('lastSess').textContent = fmtDate(ss[0].date) + ' \u2022 ' + ss[0].minutes + ' min';
    $('lastPages').textContent = 'pp. ' + ss[0].start + '\u2013' + ss[0].end;
    var total = ss.reduce(function(s, x){ return s + x.minutes; }, 0);
    $('totalTime').textContent = fmtDur(total);
    $('totalCount').textContent = 'Across ' + ss.length + (ss.length === 1 ? ' session' : ' sessions');
  } else {
    $('lastSess').textContent = 'No sessions yet'; $('lastPages').textContent = '';
    $('totalTime').textContent = '0 min'; $('totalCount').textContent = '';
  }
  $('historyBtn').disabled = !ss.length;

  // mulai membaca (dimatikan kalau sudah selesai)
  var done = book.status === 'completed';
  ['startFree', 'startTimer'].forEach(function(id){ $(id).disabled = done; });
  $('doneNote').hidden = !done;

  // progres
  var C = 2 * Math.PI * 42, ring = $('ringFg');
  ring.style.strokeDasharray = C; ring.style.strokeDashoffset = C * (1 - p / 100);
  $('ringPct').textContent = p + '%';
  $('pgPages').textContent = (done ? book.pages : book.last) + ' / ' + book.pages;

  // kutipan buku ini
  var list = $('qList'); list.textContent = '';
  var qs = D.quotes.filter(function(q){ return q.bookId === book.id; });
  if (!qs.length){ list.appendChild(el('li', 'q-empty', 'No quotes from this book yet. Found a line worth keeping?')); }
  qs.forEach(function(q){
    var li = el('li'); li.appendChild(el('blockquote', null, '\u201C' + q.text + '\u201D'));
    if (q.page) li.appendChild(el('small', null, 'p. ' + q.page));
    list.appendChild(li);
  });
}

/* ---- Status ---- */
$('statusSel').addEventListener('change', function(){
  var prev = book.status, next = this.value;
  book.status = next;
  if (next === 'completed') book.last = book.pages;
  else if (prev === 'completed') book.last = 0;      // membaca ulang dari awal
  if (next === 'reading' && !book.started) book.started = today();
  persist(); render();
  syncDB({action: 'update_progress', status: book.status, last: book.last, started: book.started});
  toast(next === 'completed' ? 'Marked as completed. Well done!' : 'Status updated.');
});

/* ---- Dialog umum ---- */
document.querySelectorAll('dialog [data-close]').forEach(function(b){
  b.addEventListener('click', function(){ b.closest('dialog').close(); });
});
['quoteDialog', 'pageDialog', 'historyDialog'].forEach(function(id){
  var d = $(id); d.addEventListener('click', function(e){ if (e.target === d) d.close(); });
});
function setErr(field, msg){
  var w = field.closest('.field'), err = w.querySelector('.err');
  if (msg){ w.classList.add('invalid'); err.textContent = msg; } else { w.classList.remove('invalid'); err.textContent = ''; }
}

/* ---- Tambah kutipan (tabel Kutipan) ---- */
var quoteForm = $('quoteForm');
$('addQuoteBtn').addEventListener('click', function(){
  quoteForm.reset(); setErr($('qText'), ''); setErr($('qPage'), ''); $('quoteDialog').showModal(); $('qText').focus();
});
quoteForm.addEventListener('submit', function(e){
  e.preventDefault();
  var text = $('qText').value.trim().replace(/^[\u201C"]+|[\u201D"]+$/g, '').trim();
  var page = parseInt($('qPage').value, 10);
  if (!text){ setErr($('qText'), 'Please fill this in.'); $('qText').focus(); return; }
  if ($('qPage').value && !(page >= 1)){ setErr($('qPage'), 'Enter a valid page number.'); return; }
  D.quotes.push({id: Store.nextId(D.quotes), bookId: book.id, text: text, page: page >= 1 ? page : null});
  // ikut masuk ke putaran quote di Home
  try {
    var pool = JSON.parse(localStorage.getItem('margin_quotes') || '[]');
    pool.push({t: '\u201C' + text + '\u201D', s: book.title + (page >= 1 ? ' \u00B7 p. ' + page : '')});
    localStorage.setItem('margin_quotes', JSON.stringify(pool));
  } catch (err) {}
  persist(); $('quoteDialog').close(); render(); toast('Quote saved.');
  syncDB({action: 'add_quote', text: text, page: page >= 1 ? page : null});
});

/* ---- Update halaman manual ---- */
var pageForm = $('pageForm');
$('editPageBtn').addEventListener('click', function(){
  pageForm.reset(); setErr($('pageNum'), '');
  $('pageNum').max = book.pages; $('pageNum').value = book.status === 'completed' ? book.pages : book.last;
  $('pageDialog').showModal(); $('pageNum').select();
});
pageForm.addEventListener('submit', function(e){
  e.preventDefault();
  var n = parseInt($('pageNum').value, 10);
  if (!(n >= 0 && n <= book.pages)){ setErr($('pageNum'), 'Enter a page between 0 and ' + book.pages + '.'); return; }
  book.last = n;
  if (n >= book.pages) book.status = 'completed';
  else { if (book.status === 'completed') book.status = 'reading'; if (n > 0 && book.status === 'want') book.status = 'reading'; if (n > 0 && !book.started) book.started = today(); }
  persist(); $('pageDialog').close(); render(); toast(n >= book.pages ? 'You reached the last page. Completed!' : 'Page updated.');
  syncDB({action: 'update_progress', status: book.status, last: book.last, started: book.started});
});

/* ---- Riwayat sesi ---- */
$('historyBtn').addEventListener('click', function(){
  var ul = $('histList'); ul.textContent = '';
  var ss = mySessions();
  if (!ss.length) ul.appendChild(el('li', 'hist-empty', 'No sessions yet.'));
  ss.forEach(function(s){
    var li = el('li'), l = el('div'), r = el('div', 'h-r');
    l.appendChild(el('b', null, fmtDate(s.date)));
    l.appendChild(el('small', null, 'pp. ' + s.start + '\u2013' + s.end + ' (' + (s.end - s.start + 1) + ' pages)'));
    r.appendChild(el('b', null, s.minutes + ' min'));
    r.appendChild(el('small', null, s.mood ? moodLabel(s.mood) : ''));
    li.appendChild(l); li.appendChild(r); ul.appendChild(li);
  });
  $('historyDialog').showModal();
});

/* ---- Sesi baca ---- */
var sdlg = $('sessionDialog'), run = null, tick = null, startPage = 1, lastSec = 0;

// moods (radio)
MOODS.forEach(function(m){
  var lab = el('label', 'mood'), inp = el('input'), face = el('span', 'face');
  inp.type = 'radio'; inp.name = 'mood'; inp.value = m.id;
  var ns = 'http://www.w3.org/2000/svg', s = document.createElementNS(ns, 'svg'), u = document.createElementNS(ns, 'use');
  u.setAttribute('href', '#i-' + m.id); s.appendChild(u); face.appendChild(s);
  lab.appendChild(inp); lab.appendChild(face); lab.appendChild(el('span', null, m.label));
  $('moods').appendChild(lab);
});

function stage(name){ $('stTimer').hidden = name !== 'timer'; $('stDone').hidden = name !== 'done'; }
function elapsedMs(){ return run.acc + (run.paused ? 0 : Date.now() - run.t0); }
function update(){
  var ms = elapsedMs();
  if (run.mode === 'timer'){
    var rem = Math.max(0, run.target * 1000 - ms);
    $('tTime').textContent = clock(Math.ceil(rem / 1000));
    if (rem <= 0) finish(true);
  } else {
    $('tTime').textContent = clock(Math.floor(ms / 1000));
  }
}
function start(mode, minutes){
  if (run || book.status === 'completed') return;
  startPage = Math.min(book.pages, book.last + 1);
  run = {mode: mode, target: mode === 'timer' ? Math.round(minutes * 60) : 0, acc: 0, t0: Date.now(), paused: false};
  $('tBook').textContent = book.title;
  var tc = $('tCover'); tc.className = 't-cover c' + (book.id % 3); fillCover(tc);
  $('tLabel').textContent = mode === 'timer' ? 'Time remaining' : 'Time elapsed';
  $('tTarget').textContent = mode === 'timer' ? 'Target: ' + minutes + (minutes === 1 ? ' minute' : ' minutes') : 'No time limit';
  $('tChip').textContent = 'Reading in progress';
  $('pauseLabel').textContent = 'Pause'; $('pauseIcon').firstElementChild.setAttribute('href', '#i-pause');
  stage('timer'); sdlg.showModal();
  tick = setInterval(update, 200); update();
  $('pauseBtn').focus();
}
$('startFree').addEventListener('click', function(){ start('free'); });
$('startTimer').addEventListener('click', function(){ start('timer', Number($('mins').value)); });

$('pauseBtn').addEventListener('click', function(){
  if (!run) return;
  if (run.paused){ run.t0 = Date.now(); run.paused = false; }
  else { run.acc += Date.now() - run.t0; run.paused = true; }
  $('tChip').textContent = run.paused ? 'Paused' : 'Reading in progress';
  $('pauseLabel').textContent = run.paused ? 'Resume' : 'Pause';
  $('pauseIcon').firstElementChild.setAttribute('href', run.paused ? '#i-play' : '#i-pause');
});
$('finishBtn').addEventListener('click', function(){ finish(false); });

function finish(auto){
  if (!run) return;
  lastSec = auto ? run.target : Math.floor(elapsedMs() / 1000);
  clearInterval(tick); run = null;
  var minutes = Math.max(1, Math.round(lastSec / 60));
  $('dMin').textContent = minutes; $('dMin').dataset.v = minutes;
  $('dNote').hidden = !auto;
  $('endPage').value = ''; $('endPage').min = startPage; $('endPage').max = book.pages;
  $('endPage').placeholder = 'Started on page ' + startPage;
  setErr($('endPage'), ''); updateStats();
  document.querySelectorAll('#moods input').forEach(function(i){ i.checked = false; });
  $('discardBtn').textContent = "Don't save this session"; $('discardBtn').dataset.sure = '';
  stage('done'); $('endPage').focus();
}
function endValue(){ var n = parseInt($('endPage').value, 10); return (n >= startPage && n <= book.pages) ? n : null; }
function updateStats(){
  var n = endValue();
  $('dPages').textContent = n ? n - startPage + 1 : '\u2013';
  $('dRange').textContent = n ? (n === startPage ? startPage : startPage + '\u2013' + n) : '\u2013';
}
$('endPage').addEventListener('input', function(){ updateStats(); if (endValue()) setErr($('endPage'), ''); });

// Esc tidak boleh menutup sesi yang sedang berjalan
sdlg.addEventListener('cancel', function(e){ e.preventDefault(); });
window.addEventListener('beforeunload', function(e){ if (run){ e.preventDefault(); e.returnValue = ''; } });

$('discardBtn').addEventListener('click', function(){
  if (this.dataset.sure !== '1'){ this.dataset.sure = '1'; this.textContent = 'Tap again to discard'; return; }
  sdlg.close(); toast('Session discarded.');
});

$('stDone').addEventListener('submit', function(e){
  e.preventDefault();
  var n = endValue();
  if (!n){ setErr($('endPage'), 'Enter a page between ' + startPage + ' and ' + book.pages + '.'); $('endPage').focus(); return; }
  var picked = document.querySelector('#moods input:checked');
  // Sesi_Baca: tanggal_sesi, halaman_awal, halaman_akhir, durasi_menit (+ usulan id_mood)
  D.sessions.push({
    id: Store.nextId(D.sessions), bookId: book.id, date: today(),
    start: startPage, end: n, minutes: Number($('dMin').dataset.v), mood: picked ? picked.value : null
  });
  book.last = n;
  if (!book.started) book.started = today();
  var finished = n >= book.pages;
  book.status = finished ? 'completed' : 'reading';
  persist(); sdlg.close(); render();
  syncDB({action: 'add_session', date: today(), start: startPage, end: n, minutes: Number($('dMin').dataset.v), mood: picked ? picked.value : null, status: book.status, started: book.started});
  toast(finished ? 'Session saved. You finished the book!' : 'Session saved. You are on page ' + n + ' of ' + book.pages + '.');
});

/* ---- Quote otomatis berganti (data sama dengan Home) ---- */
var quotes = loadQuotes(), closing = $('closing'), cur = Math.floor(Math.random() * quotes.length), paused = false;
function renderQuote(n){ $('pQuote').textContent = quotes[n].t; $('pSrc').textContent = quotes[n].s; }
function nextQuote(){
  if (paused || document.hidden || quotes.length < 2) return;
  var n; do { n = Math.floor(Math.random() * quotes.length); } while (n === cur);
  cur = n; closing.classList.add('fade');
  setTimeout(function(){ renderQuote(n); closing.classList.remove('fade'); }, 400);
}
closing.addEventListener('mouseenter', function(){ paused = true; });
closing.addEventListener('mouseleave', function(){ paused = false; });
setInterval(nextQuote, 7000);

render(); renderQuote(cur);
window.MarginBook = {start: start};   // untuk pengujian
})();