<?php
/* PAGE: Home   (file: index.php)   Styles: css/home.css */
$pageTitle = 'Home';
$pageCss = 'home.css';
$activeTab = 'index.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">

    <!-- Hero banner -->
    <header class="hero">
      <div class="wrap">
        <div>
          <span class="tag"><span class="dot"></span> 3 events live now</span>
          <h1>Every match. <span>Every moment.</span></h1>
          <p class="lead">
            The National eSports League’s home for live tournaments, powered by Google Gemini. Join late and Gemini catches you up in seconds.
          </p>
          <div class="cta">
            <a class="btn g" href="live.php">Watch live</a><a class="btn" href="tournaments.php">Find tournaments</a>
          </div>
          <div class="stats">
            <div><b>2.4M</b><span class="mute">fans</span></div>
            <div><b>120+</b><span class="mute">tournaments a year</span></div>
            <div><b>11</b><span class="mute">languages</span></div>
          </div>
        </div>
        <div class="stage gb">
          <div class="grid-bg"></div>
          <div class="hud">
            <span class="tag rd"><span class="dot"></span> LIVE · Grand Final</span><span class="tag">412,806 watching</span>
          </div>
          <div class="score">NOVA 11 : 9 ECLIPSE<small>Round 21 · Ascent</small></div>
          <div class="catch gb">
            <h4><span class="spark"></span> Gemini catch-up</h4>
            <ul style="margin:0;padding:0">
              <li><b>R14</b> Eclipse’s 1v3 clutch flipped momentum</li>
              <li><b>R19</b> Expect a Nova force buy</li>
            </ul>
          </div>
          <div class="orb"></div>
        </div>
      </div>
    </header>

    <!-- Section: Featured matches -->
    <section>
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Featured matches</h2>
            <p>Live and starting soon.</p>
          </div>
          <a class="btn" href="live.php">All live matches</a>
        </div>
        <div class="grid g3">
          <div class="card gb">
            <span class="tag rd">LIVE · Valorant</span>
            <div class="teams" style="grid-template-columns:1fr auto 1fr;margin-top:14px">
              <div class="team"><div class="crest">NV</div></div>
              <div class="vs">11–9</div>
              <div class="team r"><div class="crest b">EC</div></div>
            </div>
            <p style="margin-top:12px">NeSL Grand Final</p>
          </div>
          <div class="card gb">
            <span class="tag">Starts in 2h · League of Legends</span>
            <div class="teams" style="grid-template-columns:1fr auto 1fr;margin-top:14px">
              <div class="team"><div class="crest b">VX</div></div>
              <div class="vs">vs</div>
              <div class="team r"><div class="crest">PL</div></div>
            </div>
            <p style="margin-top:12px">Apex Masters, semi-final</p>
          </div>
          <div class="card gb">
            <span class="tag">Tomorrow · Rocket League</span>
            <div class="teams" style="grid-template-columns:1fr auto 1fr;margin-top:14px">
              <div class="team"><div class="crest">RX</div></div>
              <div class="vs">vs</div>
              <div class="team r"><div class="crest b">QZ</div></div>
            </div>
            <p style="margin-top:12px">Spring Split, group stage</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Esports news -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Esports news</h2>
            <p>Stories summarised by Gemini.</p>
          </div>
        </div>
        <div class="grid g3">
          <div class="card">
            <div class="art" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"></div>
            <span class="tag">Valorant</span>
            <h3 style="margin-top:8px">Nova reach a record fourth final</h3>
            <p>Gemini’s rivalry report on the road to the Grand Final.</p>
          </div>
          <div class="card">
            <div class="art" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"></div>
            <span class="tag">Rocket League</span>
            <h3 style="margin-top:8px">Rocket League roster changes explained</h3>
            <p>Every transfer this month in 60 seconds.</p>
          </div>
          <div class="card">
            <div class="art" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"></div>
            <span class="tag">Events</span>
            <h3 style="margin-top:8px">NeSL announces London Grand Championship</h3>
            <p>Tickets and VIP passes now in the marketplace.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Upcoming events -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Upcoming events</h2>
            <p>Countdowns to the biggest tournaments.</p>
          </div>
          <a class="btn" href="tournaments.php">View all</a>
        </div>
        <div class="grid g3">
          <a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Valorant</span>
            </div>
            <div class="body">
              <h3>NeSL Grand Championship</h3>
              <span class="mute">London · Dec 18</span>
              <div class="cd">
                <div>09<small>DAYS</small></div>
                <div>14<small>HRS</small></div>
                <div>32<small>MIN</small></div>
                <div>07<small>SEC</small></div>
              </div>
              <div class="prize">£2,500,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">League of Legends</span>
            </div>
            <div class="body">
              <h3>Apex Masters</h3>
              <span class="mute">Manchester · Jan 12</span>
              <div class="cd">
                <div>34<small>DAYS</small></div>
                <div>02<small>HRS</small></div>
                <div>11<small>MIN</small></div>
                <div>45<small>SEC</small></div>
              </div>
              <div class="prize">£1,000,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Rocket League</span>
            </div>
            <div class="body">
              <h3>Spring Split</h3>
              <span class="mute">Online · Feb 3</span>
              <div class="cd">
                <div>57<small>DAYS</small></div>
                <div>19<small>HRS</small></div>
                <div>50<small>MIN</small></div>
                <div>12<small>SEC</small></div>
              </div>
              <div class="prize">£400,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
