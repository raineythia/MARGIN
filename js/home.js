/* home.js : quote acak + tambah quote */
var quotes = (Array.isArray(window.DB_HOME_QUOTES) && window.DB_HOME_QUOTES.length) ? window.DB_HOME_QUOTES : loadQuotes();

var cur = 0;
var box = document.getElementById('quoteBox');
var btn = document.getElementById('shuffle');
var qText = document.getElementById('quoteText');
var qSrc = document.getElementById('quoteSrc');

if (quotes.length){
  qText.textContent = quotes[0].t;
  qSrc.textContent = quotes[0].s;
}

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
  var text = document.getElementById('qText').value.trim().replace(/^[\u201C"]|[\u201D"]+$/g,'');
  var bookTitle = document.getElementById('qBook').value.trim();
  var page = document.getElementById('qPage').value.trim();
  if (!text || !bookTitle) return;

  var item = { t:'\u201C' + text + '\u201D', s: bookTitle + (page ? ' \u00B7 p. ' + page : '') };
  quotes.push(item);

  // Simpan ke database jika judul buku cocok dengan koleksi di rak
  if (Array.isArray(window.DB_SHELF_BOOKS)){
    var found = window.DB_SHELF_BOOKS.filter(function(b){ return b.judul.toLowerCase() === bookTitle.toLowerCase(); })[0];
    if (found){
      fetch('api_book.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'add_quote', bookId: Number(found.id_buku), text: text, page: page ? Number(page) : null})
      });
    }
  }

  form.reset(); dlg.close();
  showQuote(quotes.length - 1);
});