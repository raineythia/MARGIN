<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/home.css">
</head>
<body>

<!-- Ikon dipakai ulang lewat <symbol> -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M12 6c-2-1.5-5-2-9-2v14c4 0 7 .5 9 2 2-1.5 5-2 9-2V4c-4 0-7 .5-9 2zM12 6v14"/></symbol>
  <symbol id="i-feather" viewBox="0 0 24 24"><path d="M20 4c-8 0-13 5-13 12l-3 4M20 4c0 6-4 11-11 11M14 10H9"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></symbol>
  <symbol id="i-shuffle" viewBox="0 0 24 24"><path d="M3 7h4c5 0 5 10 10 10h4M3 17h4c1.5 0 2.5-.8 3.3-2M14 8.5C14.8 7.6 15.8 7 17 7h4M18 4l3 3-3 3M18 14l3 3-3 3"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-page" viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h7M9 17h5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 2c.6 5.5 4.5 9.4 10 10-5.5.6-9.4 4.5-10 10-.6-5.5-4.5-9.4-10-10 5.5-.6 9.4-4.5 10-10z"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-bow" viewBox="0 0 80 60"><path d="M40 30C30 10 8 4 6 16c-2 12 14 22 34 14zM40 30c10-20 32-26 34-14 2 12-14 22-34 14zM40 30c-4 8-10 18-14 26M40 30c4 8 10 18 14 26"/><circle cx="40" cy="30" r="5"/></symbol>
  <symbol id="i-branch" viewBox="0 0 120 120"><path d="M10 115C30 80 55 50 100 8M40 80c-14-2-22-12-20-26 14 2 22 12 20 26zM62 55c-12-4-16-16-12-28 12 4 16 16 12 28zM82 30c-8-6-9-17-3-26 8 6 9 17 3 26z"/></symbol>
</svg>

<aside class="sidebar" id="sidebar" aria-label="Main menu">
  <div class="brand">
    <svg class="bow" viewBox="0 0 80 60"><use href="#i-bow"/></svg>
    <div class="logo">MARGIN<span class="sub">Between The Lines</span></div>
    <hr>
    <div class="tag">Read · Reflect · Remember</div>
  </div>
  <nav class="nav">
    <a href="home.php" class="active" title="Home"><svg><use href="#i-home"/></svg><span>Home</span></a>
    <a href="bookshelf.php" title="My Bookshelf"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" title="Between The Lines Journal"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" title="Stats &amp; Recap"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" title="Profile"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>

<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
    <label class="search">
      <svg><use href="#i-search"/></svg>
      <input type="search" placeholder="Search for a book..." aria-label="Search for a book">
    </label>
    <div class="avatar"><i>R</i></div>
  </header>

  <!-- Quote yang bisa diacak -->
  <section class="hero" aria-label="Quote of the moment">
    <div class="petals" aria-hidden="true">
      <svg class="p1" viewBox="0 0 120 120"><use href="#i-branch"/></svg>
      <svg class="p2" viewBox="0 0 120 120"><use href="#i-branch"/></svg>
    </div>
    <div class="quote-box" id="quoteBox" aria-live="polite">
      <blockquote id="quoteText">“Be selfish,” he whispered. “Be brave.”</blockquote>
      <cite id="quoteSrc">Babel, or the Necessity of Violence · R.F. Kuang</cite>
    </div>
    <div class="hero-actions">
      <button class="btn soft" id="openAdd" type="button"><svg><use href="#i-plus"/></svg>Add quote</button>
      <button class="shuffle" id="shuffle" type="button" aria-label="Show another quote"><svg><use href="#i-shuffle"/></svg></button>
    </div>
  </section>

  <div class="grid">
    <div class="stack">
      <!-- Reading Recap -->
      <section class="panel" aria-labelledby="t-recap">
        <div class="row">
          <h2 id="t-recap"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Your Reading Journey</h2>
          <a href="recap.php" class="more">View Details <svg><use href="#i-arrow"/></svg></a>
        </div>
        <div class="recap">
          <div class="stat"><svg><use href="#i-book"/></svg><b>6</b><small>Books Finished</small></div>
          <div class="stat"><svg><use href="#i-page"/></svg><b>3,240</b><small>Total Pages</small></div>
          <div class="stat"><svg><use href="#i-clock"/></svg><b>42h</b><small>Reading Time</small></div>
          <p class="note">One more page, one more story.</p>
        </div>
      </section>

      <!-- Sedang dibaca -->
      <section class="panel" aria-labelledby="t-now">
        <h2 id="t-now"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Currently Reading</h2>
        <div class="reading">
          <div class="cover">A LITTLE BOOK OF MEMORIES</div>
          <div class="info">
            <h3>A Little Book of Memories</h3>
            <div class="author">Tania K.</div>
            <div class="pbar"><div class="progress" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"><i></i></div><span>65%</span></div>
            <div class="hint">Past the halfway mark. Keep turning the pages.</div>
          </div>
          <a href="book.php?id=1" class="btn">Update Progress <svg><use href="#i-arrow"/></svg></a>
        </div>
      </section>
    </div>

    <div class="stack">
      <!-- Lihat jurnal -->
      <section class="panel" aria-labelledby="t-journal">
        <div class="row">
          <h2 id="t-journal"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Between The Lines Journal</h2>
          <a href="journal.php" class="more">Open <svg><use href="#i-arrow"/></svg></a>
        </div>
        <div class="entry">
          <q>Some lines quietly stay longer than the story itself.</q>
          <small>Latest entry · 28 November</small>
          <span class="chip">Calm</span>
        </div>
        <a href="journal.php" class="btn soft">Write a new entry</a>
      </section>

      <!-- Ajakan membaca -->
      <section class="panel ask" aria-labelledby="t-ask">
        <h2 id="t-ask">Reading something new?</h2>
        <p>Give it a place on your shelf and let the story begin.</p>
        <a href="add-book.php" class="btn"><svg><use href="#i-plus"/></svg>Add a book</a>
      </section>
    </div>
  </div>
</div>


<dialog id="quoteDialog" class="dialog" aria-labelledby="t-addq">
  <form id="quoteForm">
    <h2 id="t-addq">Add a quote</h2>
    <label>Quote
      <textarea id="qText" rows="3" required placeholder="Type the line you want to remember..."></textarea>
    </label>
    <label>Book
      <input id="qBook" list="shelfBooks" required placeholder="Choose or type a book title">
    </label>
    <datalist id="shelfBooks"><option value="A Little Book of Memories"></datalist>
    <label>Page number
      <input id="qPage" type="number" min="1" placeholder="e.g. 128">
    </label>
    <div class="dialog-actions">
      <button type="button" class="btn soft" id="cancelAdd">Cancel</button>
      <button type="submit" class="btn">Save quote</button>
    </div>
  </form>
</dialog>

<script src="js/sidebar.js"></script>
<script src="js/quotes.js"></script>
<script src="js/home.js"></script>
</body>
</html>