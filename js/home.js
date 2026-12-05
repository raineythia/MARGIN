/* home.js : quote acak + tambah quote */
var quotes = loadQuotes();

var cur = 0;
var box = document.getElementById('quoteBox');
var btn = document.getElementById('shuffle');
var qText = document.getElementById('quoteText');
var qSrc = document.getElementById('quoteSrc');

function showQuote(n){
  cur = n;
  btn.classList.add('spin'); box.classList.add('fade');
  setTimeout(function(){
    qText.textContent = quotes[n].t;
    qSrc.textContent = quotes[n].s;
    box.classList.remove('fade'); btn.classList.remove('spin');
  }, 350);
}

// Refresh: tidak menampilkan quote yang sama dua kali berturut-turut
btn.addEventListener('click', function(){
  var n;
  do { n = Math.floor(Math.random() * quotes.length); } while (n === cur && quotes.length > 1);
  showQuote(n);
});

// Tambah quote (teks_kutipan, buku, nomor_halaman)
var dlg = document.getElementById('quoteDialog');
var form = document.getElementById('quoteForm');
document.getElementById('openAdd').addEventListener('click', function(){ dlg.showModal(); document.getElementById('qText').focus(); });
document.getElementById('cancelAdd').addEventListener('click', function(){ form.reset(); dlg.close(); });
dlg.addEventListener('click', function(e){ if (e.target === dlg) dlg.close(); });

form.addEventListener('submit', function(e){
  e.preventDefault();
  var text = document.getElementById('qText').value.trim();
  var book = document.getElementById('qBook').value.trim();
  var page = document.getElementById('qPage').value.trim();
  if (!text || !book) return;
  var item = { t:'\u201C' + text.replace(/^[\u201C"]|[\u201D"]$/g,'') + '\u201D', s: book + (page ? ' \u00B7 p. ' + page : '') };
  quotes.push(item);
  try {
    var saved = JSON.parse(localStorage.getItem('margin_quotes') || '[]');
    saved.push(item);
    localStorage.setItem('margin_quotes', JSON.stringify(saved));
  } catch (err) {}
  form.reset(); dlg.close();
  showQuote(quotes.length - 1);
});