/* bookshelf.js : filter, cari, urut, hapus, statistik, quote otomatis */

var books = Store.data.books;   // data bersama, lihat js/store.js

var STATUS = {
  want:      {badge:'Want to Read', icon:'i-bookmark'},
  reading:   {badge:'Reading',      icon:'i-book'},
  completed: {badge:'Completed',    icon:'i-check'},
  hold:      {badge:'On Hold',      icon:'i-pause'}
};
var state = {filter:'all', sort:'recent', q:''};

function el(tag, cls, text){ var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
function icon(id){
  var ns = 'http://www.w3.org/2000/svg', s = document.createElementNS(ns,'svg'), u = document.createElementNS(ns,'use');
  u.setAttribute('href', '#' + id); s.appendChild(u); return s;
}
function pct(b){ if (b.status === 'completed') return 100; return b.pages ? Math.min(100, Math.round(b.last / b.pages * 100)) : 0; }
function pagesRead(b){ return b.status === 'completed' ? b.pages : b.last; }
function fmtDate(iso){ return new Date(iso + 'T00:00:00').toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'}); }
function fmtNum(n){ return n.toLocaleString('en-US'); }

function card(b){
  var a = el('article', 'book');
  var badge = el('span', 'badge'); badge.appendChild(icon(STATUS[b.status].icon)); badge.appendChild(document.createTextNode(STATUS[b.status].badge));
  a.appendChild(badge);

  var cover = el('div', 'b-cover c' + (b.id % 3));
  if (b.cover){ var img = el('img'); img.src = b.cover; img.alt = 'Cover of ' + b.title; cover.appendChild(img); }
  else cover.textContent = b.title;
  a.appendChild(cover);

  var h3 = el('h3'); var tl = el('a', null, b.title); tl.href = 'book.html?id=' + b.id; h3.appendChild(tl); a.appendChild(h3);
  a.appendChild(el('p', 'author', b.author));

  var meta = el('div', 'meta');
  if (b.status === 'reading' || b.status === 'hold'){
    var p = pct(b), bar = el('div', 'pbar');
    var prog = el('div', 'progress'); prog.setAttribute('role','progressbar');
    prog.setAttribute('aria-valuenow', p); prog.setAttribute('aria-valuemin', 0); prog.setAttribute('aria-valuemax', 100);
    prog.setAttribute('aria-label', 'Progress for ' + b.title);
    var fill = el('i'); fill.style.width = p + '%'; prog.appendChild(fill);
    bar.appendChild(prog); bar.appendChild(el('span', null, p + '%')); meta.appendChild(bar);
    meta.appendChild(el('small', null, 'Page ' + b.last + ' of ' + b.pages));
  } else if (b.status === 'completed'){
    meta.appendChild(el('small', null, b.pages + ' pages' + (b.started ? ' \u00B7 Started ' + fmtDate(b.started) : '')));
  } else {
    meta.appendChild(el('small', null, b.pages + ' pages'));
  }
  a.appendChild(meta);

  var act = el('div', 'b-actions');
  var read = el('a', 'ic'); read.href = 'book.html?id=' + b.id; read.title = 'Reading session'; read.setAttribute('aria-label', 'Open ' + b.title + ' and start a reading session'); read.appendChild(icon('i-play'));
  var edit = el('a', 'ic'); edit.href = 'add-book.html?edit=' + b.id; edit.title = 'Edit book'; edit.setAttribute('aria-label', 'Edit ' + b.title); edit.appendChild(icon('i-pencil'));
  var del = el('button', 'ic'); del.type = 'button'; del.title = 'Remove from shelf'; del.setAttribute('aria-label', 'Remove ' + b.title + ' from shelf'); del.appendChild(icon('i-trash'));
  del.addEventListener('click', function(){ askRemove(b); });
  act.appendChild(read); act.appendChild(edit); act.appendChild(del);
  a.appendChild(act);
  return a;
}

function visible(){
  var q = state.q.trim().toLowerCase();
  var list = books.filter(function(b){
    return (state.filter === 'all' || b.status === state.filter) &&
           (!q || b.title.toLowerCase().indexOf(q) > -1 || b.author.toLowerCase().indexOf(q) > -1);
  });
  list.sort(function(x, y){
    if (state.sort === 'title') return x.title.localeCompare(y.title);
    if (state.sort === 'author') return x.author.localeCompare(y.author);
    if (state.sort === 'progress') return pct(y) - pct(x);
    return y.id - x.id;   // recently added
  });
  return list;
}

function render(){
  var list = visible(), grid = document.getElementById('grid');
  grid.textContent = '';
  list.forEach(function(b){ grid.appendChild(card(b)); });

  var empty = document.getElementById('empty');
  empty.hidden = list.length > 0;
  var none = books.length === 0;
  document.getElementById('emptyText').textContent = none ? 'Your shelf is waiting for its first story.' : 'No books match this view.';
  document.getElementById('emptySub').textContent = none ? 'Add your first book and start collecting the stories you love.' : 'Try another status, or clear your search.';
  document.getElementById('emptyAdd').hidden = !none;
  document.getElementById('emptyReset').hidden = none;
  document.getElementById('count').textContent = list.length + (list.length === 1 ? ' book' : ' books');

  // jumlah di tiap tab
  document.querySelectorAll('.tab').forEach(function(t){
    var f = t.dataset.filter;
    t.querySelector('small').textContent = f === 'all' ? books.length : books.filter(function(b){ return b.status === f; }).length;
  });

  // statistik rak
  document.getElementById('sTotal').textContent = fmtNum(books.length);
  document.getElementById('sDone').textContent = fmtNum(books.filter(function(b){ return b.status === 'completed'; }).length);
  document.getElementById('sNow').textContent = fmtNum(books.filter(function(b){ return b.status === 'reading'; }).length);
  document.getElementById('sPages').textContent = fmtNum(books.reduce(function(s, b){ return s + pagesRead(b); }, 0));
}

/* ---- Kontrol ---- */
document.querySelectorAll('.tab').forEach(function(t){
  t.addEventListener('click', function(){
    state.filter = t.dataset.filter;
    document.querySelectorAll('.tab').forEach(function(x){ x.setAttribute('aria-pressed', x === t); });
    render();
  });
});
document.getElementById('q').addEventListener('input', function(e){ state.q = e.target.value; render(); });
document.getElementById('sort').addEventListener('change', function(e){ state.sort = e.target.value; render(); });

document.getElementById('emptyReset').addEventListener('click', function(){
  state.filter = 'all'; state.q = ''; document.getElementById('q').value = '';
  document.querySelectorAll('.tab').forEach(function(x){ x.setAttribute('aria-pressed', x.dataset.filter === 'all'); });
  render();
});

/* ---- Hapus buku (konfirmasi dulu) ---- */
var dlg = document.getElementById('confirmDialog'), pending = null;
function askRemove(b){
  pending = b;
  document.getElementById('confirmText').textContent = '\u201C' + b.title + '\u201D will be taken off your shelf.';
  dlg.showModal();
}
document.getElementById('confirmNo').addEventListener('click', function(){ dlg.close(); });
dlg.addEventListener('click', function(e){ if (e.target === dlg) dlg.close(); });
document.getElementById('confirmYes').addEventListener('click', function(){
  if (pending){ Store.removeBook(pending.id); books = Store.data.books; pending = null; }  // nanti: hapus dari database
  dlg.close(); render();
});

render();

/* ---- Quote otomatis berganti (data sama dengan Home) ---- */
var quotes = loadQuotes();
var closing = document.getElementById('closing');
var pQuote = document.getElementById('pQuote');
var pSrc = document.getElementById('pSrc');
var cur = Math.floor(Math.random() * quotes.length);
var paused = false;

function renderQuote(n){ pQuote.textContent = quotes[n].t; pSrc.textContent = quotes[n].s; }
function nextQuote(){
  if (paused || document.hidden || quotes.length < 2) return;
  var n; do { n = Math.floor(Math.random() * quotes.length); } while (n === cur);
  cur = n;
  closing.classList.add('fade');
  setTimeout(function(){ renderQuote(n); closing.classList.remove('fade'); }, 400);
}
renderQuote(cur);
closing.addEventListener('mouseenter', function(){ paused = true; });
closing.addEventListener('mouseleave', function(){ paused = false; });
setInterval(nextQuote, 7000);