/* store.js : data contoh + penyimpanan sementara di browser.
   Nanti diganti database (Buku, Penulis, Penerbit, Koleksi_Rak, Sesi_Baca, Kutipan).
   Untuk reset ke data contoh: localStorage.removeItem('margin_data_v2') di Console browser. */
var Store = (function(){
  var KEY = 'margin_data_v2';
  // status: want | reading | completed | hold   (status_baca)
  // last = halaman_terakhir, started = tanggal_mulai, cover = path gambar upload (null = sampul polos)
  var seed = {
    books: [
      {id:1, title:'A Little Book of Memories', author:'Tania K.', publisher:'Bentang Pustaka', year:2021, isbn:'', pages:320, status:'reading', last:208, started:'2026-11-20', cover:null},
      {id:2, title:'The Seven Husbands of Evelyn Hugo', author:'Taylor Jenkins Reid', publisher:'Atria Books', year:2017, isbn:'', pages:400, status:'reading', last:160, started:'2026-12-01', cover:null},
      {id:3, title:'Little Women', author:'Louisa May Alcott', publisher:'Penguin Books', year:2012, isbn:'', pages:759, status:'completed', last:759, started:'2026-09-02', cover:null},
      {id:4, title:'Atomic Habits', author:'James Clear', publisher:'Avery', year:2018, isbn:'', pages:320, status:'want', last:0, started:null, cover:null},
      {id:5, title:'Before the Coffee Gets Cold', author:'Toshikazu Kawaguchi', publisher:'Picador', year:2019, isbn:'', pages:213, status:'hold', last:90, started:'2026-10-11', cover:null},
      {id:6, title:'Babel, or the Necessity of Violence', author:'R.F. Kuang', publisher:'Harper Voyager', year:2022, isbn:'', pages:545, status:'completed', last:545, started:'2026-07-15', cover:null}
    ],
    // Sesi_Baca: start = halaman_awal, end = halaman_akhir, minutes = durasi_menit, mood = (usulan) id_mood
    sessions: [
      {id:1,  bookId:2, date:'2026-12-01', start:1,   end:62,  minutes:45,  mood:'lovely'},
      {id:2,  bookId:2, date:'2026-12-03', start:63,  end:110, minutes:38,  mood:'happy'},
      {id:3,  bookId:2, date:'2026-12-05', start:111, end:160, minutes:42,  mood:'happy'},
      {id:4,  bookId:1, date:'2026-11-20', start:1,   end:100, minutes:80,  mood:'flat'},
      {id:5,  bookId:1, date:'2026-11-28', start:101, end:208, minutes:95,  mood:'happy'},
      {id:6,  bookId:3, date:'2026-09-02', start:1,   end:150, minutes:90,  mood:'happy'},
      {id:7,  bookId:3, date:'2026-09-10', start:151, end:400, minutes:150, mood:'lovely'},
      {id:8,  bookId:3, date:'2026-09-20', start:401, end:650, minutes:160, mood:'happy'},
      {id:9,  bookId:3, date:'2026-10-02', start:651, end:759, minutes:70,  mood:'lovely'},
      {id:10, bookId:6, date:'2026-07-15', start:1,   end:140, minutes:70,  mood:'flat'},
      {id:11, bookId:6, date:'2026-07-22', start:141, end:330, minutes:110, mood:'sad'},
      {id:12, bookId:6, date:'2026-08-03', start:331, end:545, minutes:120, mood:'lovely'},
      {id:13, bookId:5, date:'2026-10-11', start:1,   end:90,  minutes:60,  mood:'sad'}
    ],
    // Kutipan: text = teks_kutipan, page = nomor_halaman
    quotes: [
      {id:1, bookId:2, text:'Sometimes, the people we love are the ones who hurt us the most.', page:112}
    ]
  };

  function clone(o){ return JSON.parse(JSON.stringify(o)); }
  var data = null;
  try { var raw = localStorage.getItem(KEY); data = raw ? JSON.parse(raw) : null; } catch (e) { data = null; }
  if (!data || !data.books) data = clone(seed);
  if (Array.isArray(window.DB_BOOKS)) data.books = window.DB_BOOKS;
  if (Array.isArray(window.DB_SESSIONS)) data.sessions = window.DB_SESSIONS;
  if (Array.isArray(window.DB_QUOTES)) data.quotes = window.DB_QUOTES;
  if (Array.isArray(window.DB_JOURNALS)) data.journals = window.DB_JOURNALS;

  return {
    data: data,
    save: function(){ try { localStorage.setItem(KEY, JSON.stringify(data)); } catch (e) {} },
    nextId: function(list){ return list.reduce(function(m, x){ return Math.max(m, x.id); }, 0) + 1; },
    removeBook: function(id){
      data.books = data.books.filter(function(b){ return b.id !== id; });
      data.sessions = data.sessions.filter(function(s){ return s.bookId !== id; });
      data.quotes = data.quotes.filter(function(q){ return q.bookId !== id; });
      this.save();
    }
  };
})();