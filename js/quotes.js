/* quotes.js : data quote bersama (dipakai Home dan Profile) */
var BASE_QUOTES = [
  {t:'\u201CBe selfish,\u201D he whispered. \u201CBe brave.\u201D', s:'Babel, or the Necessity of Violence \u00B7 R.F. Kuang'},
  {t:'\u201CA reader lives a thousand lives before he dies.\u201D', s:'A Dance with Dragons \u00B7 George R.R. Martin'},
  {t:'\u201CBooks are a uniquely portable magic.\u201D', s:'On Writing \u00B7 Stephen King'},
  {t:'\u201CI have always imagined that Paradise will be a kind of library.\u201D', s:'Jorge Luis Borges'},
  {t:'\u201CSo many books, so little time.\u201D', s:'Frank Zappa'}
];

// Quote bawaan + quote yang ditambahkan pengguna (sementara disimpan di browser, nanti dari tabel Kutipan)
function loadQuotes(){
  var list = BASE_QUOTES.slice();
  try { list = list.concat(JSON.parse(localStorage.getItem('margin_quotes') || '[]')); } catch (e) {}
  return list;
}
