/* recap.js : statistik dari Sesi_Baca + Koleksi_Rak, grafik, mood, recap, quote otomatis */
(function(){
var D = Store.data;
var QUOTE_SECONDS = 8;     // quote berganti sendiri tiap berapa detik (ubah angka ini)
function $(id){ return document.getElementById(id); }
function el(tag, cls, text){ var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
function icon(id){
  var ns = 'http://www.w3.org/2000/svg', s = document.createElementNS(ns, 'svg'), u = document.createElementNS(ns, 'use');
  u.setAttribute('href', '#' + id); s.appendChild(u); return s;
}

var MOODS = [
  {id:'happy', label:'Happy'}, {id:'lovely', label:'Lovely'}, {id:'flat', label:'Flat'}, {id:'sad', label:'Sad'}
];
var LEGACY = {calm:'flat', inspired:'lovely', confused:'flat'};   // mood lama -> mood baru
function normMood(m){ return LEGACY[m] || m; }

var PERIODS = {
  week:  {title: 'This Week\u2019s Recap',  word: 'this week'},
  month: {title: 'This Month\u2019s Recap', word: 'this month'},
  year:  {title: 'This Year\u2019s Recap',  word: 'this year'},
  all:   {title: 'Your Recap So Far',       word: 'so far'}
};
var period = 'week';

/* ---- Tanggal ---- */
function dt(iso){ return new Date(iso + 'T00:00:00'); }
function today(){ var t = new Date(); t.setHours(0, 0, 0, 0); return t; }
function addDays(d, n){ var x = new Date(d); x.setDate(x.getDate() + n); return x; }
function fmt(d, o){ return d.toLocaleDateString('en-GB', o); }
function range(p){
  var t = today();
  if (p === 'week'){ var from = addDays(t, -((t.getDay() + 6) % 7)); return {from: from, to: addDays(from, 6)}; }   // Senin - Minggu
  if (p === 'month') return {from: new Date(t.getFullYear(), t.getMonth(), 1), to: new Date(t.getFullYear(), t.getMonth() + 1, 0)};
  if (p === 'year') return {from: new Date(t.getFullYear(), 0, 1), to: new Date(t.getFullYear(), 11, 31)};
  return {from: null, to: null};
}
function sessionsIn(r){
  return D.sessions.filter(function(s){ var x = dt(s.date); return (!r.from || x >= r.from) && (!r.to || x <= r.to); });
}
function pagesOf(s){ return Math.max(0, s.end - s.start + 1); }
function fmtDur(min){ var h = Math.floor(min / 60), m = min % 60; return h ? h + 'h ' + String(m).padStart(2, '0') + 'm' : m + 'm'; }
function bookOf(id){ return D.books.filter(function(b){ return b.id === id; })[0]; }

/* ---- Bucket grafik ---- */
function buckets(list, p, r){
  var out = [], i;
  if (p === 'week'){
    var names = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
    for (i = 0; i < 7; i++) out.push({label: names[i], tip: fmt(addDays(r.from, i), {weekday:'short', day:'numeric', month:'short'}), min: 0});
    list.forEach(function(s){ out[(dt(s.date).getDay() + 6) % 7].min += s.minutes; });
  } else if (p === 'month'){
    var n = r.to.getDate();
    for (i = 0; i < n; i++) out.push({label: (i === 0 || (i + 1) % 5 === 0) ? String(i + 1) : '', tip: fmt(new Date(r.from.getFullYear(), r.from.getMonth(), i + 1), {day:'numeric', month:'short'}), min: 0});
    list.forEach(function(s){ out[dt(s.date).getDate() - 1].min += s.minutes; });
  } else if (p === 'year'){
    for (i = 0; i < 12; i++){ var md = new Date(r.from.getFullYear(), i, 1); out.push({label: fmt(md, {month:'short'}), tip: fmt(md, {month:'long', year:'numeric'}), min: 0}); }
    list.forEach(function(s){ out[dt(s.date).getMonth()].min += s.minutes; });
  } else if (list.length){
    var first = list.reduce(function(m, s){ var x = dt(s.date); return x < m ? x : m; }, dt(list[0].date)), now = today();
    var span = (now.getFullYear() - first.getFullYear()) * 12 + now.getMonth() - first.getMonth() + 1;
    if (span > 24){
      for (i = first.getFullYear(); i <= now.getFullYear(); i++) out.push({label: String(i), tip: String(i), min: 0, key: i});
      list.forEach(function(s){ out[dt(s.date).getFullYear() - first.getFullYear()].min += s.minutes; });
    } else {
      for (i = 0; i < span; i++){
        var d0 = new Date(first.getFullYear(), first.getMonth() + i, 1);
        out.push({label: fmt(d0, {month:'short'}) + (span > 12 ? ' \u2019' + String(d0.getFullYear()).slice(2) : ''), tip: fmt(d0, {month:'long', year:'numeric'}), min: 0});
      }
      list.forEach(function(s){ var x = dt(s.date); out[(x.getFullYear() - first.getFullYear()) * 12 + x.getMonth() - first.getMonth()].min += s.minutes; });
    }
  }
  return out;
}

/* ---- Gambar grafik ---- */
function drawChart(list, p, r){
  var data = buckets(list, p, r), max = data.reduce(function(m, b){ return Math.max(m, b.min); }, 0);
  var chart = $('chart'), empty = !list.length;
  chart.classList.toggle('is-empty', empty);
  $('actEmpty').hidden = !empty; $('actCap').textContent = '';
  if (empty) return;

  var hours = max >= 90, top, midLabel, topLabel;
  if (hours){
    var h = Math.ceil(max / 60); if (h > 2 && h % 2) h++;
    top = h * 60; midLabel = (h / 2) + 'h'; topLabel = h + 'h';
  } else {
    var m = Math.max(20, Math.ceil(max / 20) * 20);
    top = m; midLabel = (m / 2) + 'm'; topLabel = m + 'm';
  }
  var y = $('yaxis'); y.textContent = '';
  [['0', 0], [midLabel, 50], [topLabel, 100]].forEach(function(t){ var s = el('span', null, t[0]); s.style.bottom = t[1] + '%'; y.appendChild(s); });

  var gap = data.length > 20 ? 3 : data.length > 12 ? 6 : 10;
  chart.style.setProperty('--gap', gap + 'px');
  var bars = $('bars'), xl = $('xlabels'), sr = $('chartList');
  bars.textContent = ''; xl.textContent = ''; sr.textContent = '';
  data.forEach(function(b){
    var col = el('div', 'col'), bar = el('div', 'bar' + (b.min && b.min === max ? ' top' : ''));
    bar.style.height = b.min ? Math.max(1.5, b.min / top * 100) + '%' : '0';
    col.title = b.tip + ': ' + (b.min ? fmtDur(b.min) : 'no reading');
    col.appendChild(bar); bars.appendChild(col);
    xl.appendChild(el('span', null, b.label));
    sr.appendChild(el('li', null, b.tip + ': ' + (b.min ? fmtDur(b.min) : 'no reading')));
  });
  var best = data.filter(function(b){ return b.min === max; })[0];
  $('actCap').textContent = 'Most active: ' + best.tip + ' (' + fmtDur(max) + ')';
}

/* ---- Breakdown rak ---- */
var SHELF = [
  {k:'completed', label:'Completed'}, {k:'reading', label:'In Progress'}, {k:'hold', label:'On Hold'}, {k:'want', label:'Want to Read'}
];
function drawBreakdown(){
  var total = D.books.length, svg = $('donut'), C = 2 * Math.PI * 48, acc = 0, GAP = 2.5;
  svg.querySelectorAll('.seg').forEach(function(n){ n.remove(); });
  var legend = $('legend'); legend.textContent = '';
  SHELF.forEach(function(s){
    var n = D.books.filter(function(b){ return b.status === s.k; }).length, frac = total ? n / total : 0;
    if (n){
      var seg = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      seg.setAttribute('class', 'seg s-' + s.k); seg.setAttribute('cx', 60); seg.setAttribute('cy', 60); seg.setAttribute('r', 48);
      var len = Math.max(0.5, frac * C - (frac < 1 ? GAP : 0));
      seg.setAttribute('stroke-dasharray', len + ' ' + (C - len)); seg.setAttribute('stroke-dashoffset', -acc);
      svg.appendChild(seg);
    }
    acc += frac * C;
    var li = el('li'), dot = el('i', 'd-' + s.k);
    li.appendChild(dot); li.appendChild(el('span', 'lab', s.label)); li.appendChild(el('b', null, n)); li.appendChild(el('small', null, Math.round(frac * 100) + '%'));
    legend.appendChild(li);
  });
  var done = D.books.filter(function(b){ return b.status === 'completed'; }).length;
  $('dPct').textContent = (total ? Math.round(done / total * 100) : 0) + '%';
}

/* ---- Mood ---- */
function drawMood(list){
  var counts = {}; MOODS.forEach(function(m){ counts[m.id] = 0; });
  list.forEach(function(s){ var m = normMood(s.mood); if (m && counts[m] != null) counts[m]++; });
  var max = Math.max.apply(null, MOODS.map(function(m){ return counts[m.id]; }));
  var rows = $('moodRows'); rows.textContent = '';
  $('moodEmpty').hidden = max > 0; $('topMood').hidden = max === 0;
  if (!max) return;
  var tops = MOODS.filter(function(m){ return counts[m.id] === max; });
  $('tmLabel').textContent = tops.map(function(m){ return m.label; }).join(' & ');
  $('tmUse').setAttribute('href', '#i-' + tops[0].id);
  MOODS.forEach(function(m){
    var li = el('li', counts[m.id] === max ? 'is-top' : '');
    li.appendChild(icon('i-' + m.id)); li.appendChild(el('span', 'm-lab', m.label));
    var tr = el('div', 'm-track'), f = el('i'); f.style.width = counts[m.id] / max * 100 + '%'; tr.appendChild(f);
    li.appendChild(tr); li.appendChild(el('span', 'm-count', counts[m.id]));
    rows.appendChild(li);
  });
}

/* ---- Recap ---- */
function drawRecap(list, p){
  var info = PERIODS[p];
  $('rcTitle').textContent = info.title;
  var pages = list.reduce(function(s, x){ return s + pagesOf(x); }, 0);
  var mins = list.reduce(function(s, x){ return s + x.minutes; }, 0);
  var perBook = {}; list.forEach(function(s){ perBook[s.bookId] = (perBook[s.bookId] || 0) + s.minutes; });
  var ids = Object.keys(perBook);
  var empty = !list.length;
  $('rcCta').hidden = !empty; $('rcBook').hidden = true;
  if (empty){
    $('rcSentence').textContent = 'No reading sessions ' + info.word + ' yet.';
    $('rcCheer').textContent = 'Your next story is waiting.';
    return;
  }
  $('rcSentence').textContent = 'You spent ' + fmtDur(mins) + ' reading ' + info.word + ', across ' + ids.length + (ids.length === 1 ? ' book' : ' books') + ' and ' + pages.toLocaleString('en-US') + ' pages.';
  $('rcCheer').textContent = 'Keep reading, you\u2019re doing great!';
  var topId = ids.sort(function(a, b){ return perBook[b] - perBook[a]; })[0], b = bookOf(Number(topId));
  if (b){
    $('rcBook').hidden = false;
    var cv = $('rcCover'); cv.className = 'rc-cover c' + (b.id % 3); cv.textContent = '';
    if (b.cover){ var im = el('img'); im.src = b.cover; im.alt = ''; cv.appendChild(im); } else cv.textContent = b.title;
    $('rcTitleBook').textContent = b.title; $('rcAuthor').textContent = b.author;
  }
}

/* ---- Render ---- */
function render(){
  var r = range(period), list = sessionsIn(r);
  $('rangeText').textContent = period === 'all' ? 'Everything you have read so far'
    : period === 'week' ? fmt(r.from, {day:'numeric', month:'short'}) + ' \u2013 ' + fmt(r.to, {day:'numeric', month:'short', year:'numeric'})
    : period === 'month' ? fmt(r.from, {month:'long', year:'numeric'}) : String(r.from.getFullYear());
  var ids = {}; list.forEach(function(s){ ids[s.bookId] = 1; });
  $('kBooks').textContent = Object.keys(ids).length;
  $('kTime').textContent = fmtDur(list.reduce(function(s, x){ return s + x.minutes; }, 0));
  $('kPages').textContent = list.reduce(function(s, x){ return s + pagesOf(x); }, 0).toLocaleString('en-US');
  $('kSess').textContent = list.length;
  drawChart(list, period, r); drawMood(list); drawRecap(list, period);
}
document.querySelectorAll('.tab').forEach(function(t){
  t.addEventListener('click', function(){
    period = t.dataset.period;
    document.querySelectorAll('.tab').forEach(function(x){ x.setAttribute('aria-pressed', x === t); });
    render();
  });
});
drawBreakdown(); render();

/* ---- Quote otomatis berganti (data sama dengan Home) ---- */
var quotes = (Array.isArray(window.DB_HOME_QUOTES) && window.DB_HOME_QUOTES.length) ? window.DB_HOME_QUOTES : loadQuotes(), closing = $('closing'), cur = Math.floor(Math.random() * quotes.length), paused = false;
function renderQuote(n){ $('pQuote').textContent = quotes[n].t; $('pSrc').textContent = quotes[n].s; }
function nextQuote(){
  if (paused || document.hidden || quotes.length < 2) return;
  var n; do { n = Math.floor(Math.random() * quotes.length); } while (n === cur);
  cur = n; closing.classList.add('fade');
  setTimeout(function(){ renderQuote(n); closing.classList.remove('fade'); }, 400);
}
closing.addEventListener('mouseenter', function(){ paused = true; });
closing.addEventListener('mouseleave', function(){ paused = false; });
renderQuote(cur); setInterval(nextQuote, QUOTE_SECONDS * 1000);
})();