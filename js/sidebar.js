/* sidebar.js : buka/tutup sidebar (dipakai semua halaman) */
// Sidebar: tombol ikon untuk buka/tutup
var tg = document.getElementById('toggle');
tg.addEventListener('click', function(){
  var small = window.matchMedia('(max-width:760px)').matches;
  if(small){ document.body.classList.toggle('open'); }
  else { document.body.classList.toggle('mini'); }
  tg.setAttribute('aria-expanded', small ? document.body.classList.contains('open') : !document.body.classList.contains('mini'));
});
