<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Stats &amp; Recap · MARGIN : Between The Lines</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/page-card.css">
<link rel="stylesheet" href="css/recap.css">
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
  <symbol id="i-calendar" viewBox="0 0 24 24"><path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4"/></symbol>
  <symbol id="i-happy" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M8.500 14c1 1.800 2.100 2.600 3.500 2.600s2.500-.8 3.500-2.600"/></symbol>
  <symbol id="i-sad" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M8.500 16.500c1-1.800 2.100-2.600 3.500-2.600s2.500.8 3.500 2.600"/></symbol>
  <symbol id="i-lovely" viewBox="0 0 24 24"><path d="M12 20s-7-4.200-7-9.200C5 8 7 6.500 9 6.500c1.300 0 2.400.6 3 1.700.6-1.100 1.700-1.700 3-1.700 2 0 4 1.500 4 4.300 0 5-7 9.200-7 9.200z"/></symbol>
  <symbol id="i-flat" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 10h.01M15 10h.01"/><path d="M9 15.500h6"/></symbol>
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
    <a href="home.php" title="Home"><svg><use href="#i-home"/></svg><span>Home</span></a>
    <a href="bookshelf.php" title="My Bookshelf"><svg><use href="#i-book"/></svg><span>My Bookshelf</span></a>
    <a href="journal.php" title="Between The Lines Journal"><svg><use href="#i-feather"/></svg><span>Between The Lines Journal</span></a>
    <a href="recap.php" class="active" title="Stats &amp; Recap" aria-current="page"><svg><use href="#i-chart"/></svg><span>Stats &amp; Recap</span></a>
    <a href="profile.php" title="Profile"><svg><use href="#i-user"/></svg><span>Profile</span></a>
  </nav>
  <div class="side-art"><svg viewBox="0 0 120 120"><use href="#i-branch"/></svg></div>
</aside>


<div class="main">
  <header class="topbar">
    <button class="toggle" id="toggle" aria-label="Toggle menu" aria-expanded="true"><svg><use href="#i-menu"/></svg></button>
  </header>

  <section class="add-card" aria-labelledby="t-recap">
    <svg class="deco branch" viewBox="0 0 120 120" aria-hidden="true"><use href="#i-branch"/></svg>
    <svg class="deco bow" viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg>

    <div class="add-head">
      <h1 id="t-recap"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Stats &amp; Recap</h1>
      <p>A look back at your reading journey.</p>
      <div class="divider"><svg viewBox="0 0 80 60" aria-hidden="true"><use href="#i-bow"/></svg></div>
    </div>

    <div class="tabs" role="group" aria-label="Choose a period">
      <button type="button" class="tab" data-period="week" aria-pressed="true">This Week</button>
      <button type="button" class="tab" data-period="month" aria-pressed="false">This Month</button>
      <button type="button" class="tab" data-period="year" aria-pressed="false">This Year</button>
      <button type="button" class="tab" data-period="all" aria-pressed="false">All Time</button>
    </div>
    <p class="range" id="rangeText"></p>

    <div class="kpis">
      <div class="kpi"><svg><use href="#i-book"/></svg><div><b id="kBooks">0</b><small>Books Read</small></div></div>
      <div class="kpi"><svg><use href="#i-clock"/></svg><div><b id="kTime">0</b><small>Total Reading Time</small></div></div>
      <div class="kpi"><svg><use href="#i-page"/></svg><div><b id="kPages">0</b><small>Pages Read</small></div></div>
      <div class="kpi"><svg><use href="#i-calendar"/></svg><div><b id="kSess">0</b><small>Reading Sessions</small></div></div>
    </div>

    <section class="spanel" aria-labelledby="t-act">
      <h2 id="t-act"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Reading Activity</h2>
      <div class="chart" id="chart">
        <div class="plot">
          <div class="yaxis" id="yaxis" aria-hidden="true"></div>
          <div class="grid" aria-hidden="true"><i style="bottom:0"></i><i style="bottom:50%"></i><i style="bottom:100%"></i></div>
          <div class="bars" id="bars" aria-hidden="true"></div>
        </div>
        <div class="xlabels" id="xlabels" aria-hidden="true"></div>
        <ul class="sr" id="chartList"></ul>
      </div>
      <p class="empty-note" id="actEmpty" hidden>No reading sessions in this period yet.</p>
      <p class="cap" id="actCap"></p>
    </section>

    <div class="row2">
      <section class="spanel" aria-labelledby="t-brk">
        <h2 id="t-brk"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Reading Breakdown</h2>
        <p class="cap">Your whole shelf</p>
        <div class="donut-wrap">
          <div class="donut">
            <svg viewBox="0 0 120 120" aria-hidden="true" id="donut"><circle class="ring-bg" cx="60" cy="60" r="48"/></svg>
            <div class="donut-c"><b id="dPct">0%</b><small>completed</small></div>
          </div>
          <ul class="legend" id="legend"></ul>
        </div>
      </section>

      <section class="spanel" aria-labelledby="t-mood">
        <h2 id="t-mood"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg>Your Reading Mood</h2>
        <p class="cap">How you felt after reading</p>
        <div class="top-mood" id="topMood" hidden>
          <svg class="tm-icon"><use href="#i-happy" id="tmUse"/></svg>
          <div><small>Most common mood</small><b id="tmLabel"></b></div>
        </div>
        <ul class="mood-rows" id="moodRows"></ul>
        <p class="empty-note" id="moodEmpty" hidden>No moods recorded in this period yet. Pick one after your next session.</p>
      </section>
    </div>

    <section class="spanel recap" aria-labelledby="t-rc">
      <h2 id="t-rc"><svg class="spark" viewBox="0 0 24 24"><use href="#i-spark"/></svg><span id="rcTitle">This Week’s Recap</span></h2>
      <div class="rc-body" aria-live="polite">
        <div class="rc-book" id="rcBook" hidden>
          <div class="rc-cover" id="rcCover"></div>
          <div><small>Most read</small><b id="rcTitleBook"></b><span id="rcAuthor"></span></div>
        </div>
        <div class="rc-text">
          <p id="rcSentence"></p>
          <p class="rc-cheer" id="rcCheer"></p>
          <a href="bookshelf.php" class="btn soft" id="rcCta" hidden>Open My Bookshelf</a>
        </div>
      </div>
    </section>

    <figure class="closing" id="closing" aria-label="A quote from your collection">
      <blockquote id="pQuote"></blockquote>
      <figcaption id="pSrc"></figcaption>
    </figure>
  </section>
</div>

<script src="js/sidebar.js"></script>
<script src="js/store.js"></script>
<script src="js/quotes.js"></script>
<script src="js/recap.js"></script>
</body>
</html>