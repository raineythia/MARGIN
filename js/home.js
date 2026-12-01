/* home.js : sapaan + quote acak */
// Sapaan sesuai jam
(function(){
  var h = new Date().getHours();
  var s = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam';
  document.getElementById('greeting').textContent = s + ', Pembaca!';
})();

// Quote berulang: klik tombol acak, urutannya tidak mengulang kutipan yang sama berturut-turut
var quotes = [
  {t:'“Be selfish,” he whispered. “Be brave.”', s:'Babel, or the Necessity of Violence · R.F. Kuang'},
  {t:'“A reader lives a thousand lives before he dies.”', s:'A Dance with Dragons · George R.R. Martin'},
  {t:'“Books are a uniquely portable magic.”', s:'On Writing · Stephen King'},
  {t:'“I have always imagined that Paradise will be a kind of library.”', s:'Jorge Luis Borges'},
  {t:'“So many books, so little time.”', s:'Frank Zappa'}
];
var cur = 0, box = document.getElementById('quoteBox'), btn = document.getElementById('shuffle');
btn.addEventListener('click', function(){
  var n; do { n = Math.floor(Math.random()*quotes.length); } while(n === cur);
  cur = n;
  btn.classList.add('spin'); box.classList.add('fade');
  setTimeout(function(){
    document.getElementById('quoteText').textContent = quotes[n].t;
    document.getElementById('quoteSrc').textContent = quotes[n].s;
    box.classList.remove('fade'); btn.classList.remove('spin');
  }, 350);
});
