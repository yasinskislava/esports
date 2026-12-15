<?php
/* PAGE: Live hub   (file: live.php)   Styles: css/live.css */
$pageTitle = 'Live hub';
$pageCss = 'live.css';
$activeTab = 'live.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Live hub</h1>
      <p>
        Watch past tournaments, highlights and famous clips. Live events and upcoming matches are on the Tournaments page.
      </p>
    </div>

    <!-- Section: Featured replays -->
    <section style="padding-bottom:0">
      <div class="wrap">
        <div class="ctl">
          <div class="inp" style="flex:1"><span class="mute">Search replays, highlights and clips…</span></div>
          <div class="inp">
            <span>Sort: Most viewed</span><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
          </div>
        </div>
        <div class="chips" style="margin:0">
          <span class="chip on" role="button" tabindex="0" aria-pressed="true">All</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Full replays</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Highlights</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Clips</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Valorant</span><span class="chip" role="button" tabindex="0" aria-pressed="false">League of Legends</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Rocket League</span><span class="chip" role="button" tabindex="0" aria-pressed="false">This year</span>
        </div>
      </div>
    </section>

    <!-- Section: Featured replays -->
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Featured replays</h2>
            <p>Full broadcasts from completed tournaments.</p>
          </div>
        </div>
        <div class="grid g3">
          <a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"><span class="dur">3:42:10</span></div>
            <div class="vb">
              <b class="f">Grand Final: Nova vs Eclipse</b><span class="mute">Valorant · NeSL Grand Championship</span><small class="mute">184K views · 2 weeks ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"><span class="dur">2:58:33</span></div>
            <div class="vb">
              <b class="f">Semi-final 2: Vortex vs Pulse</b><span class="mute">League of Legends · Apex Masters</span><small class="mute">96K views · 1 month ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">2:12:05</span></div>
            <div class="vb">
              <b class="f">Spring Split Final</b><span class="mute">Rocket League · Spring Split</span><small class="mute">71K views · 2 months ago</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Recent tournament highlights -->
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Recent tournament highlights</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"><span class="dur">10:24</span></div>
            <div class="vb">
              <b class="f">Top 10 plays of the Grand Final</b><span class="mute">Valorant · NeSL Grand Championship</span><small class="mute">212K views · 2 weeks ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"><span class="dur">0:48</span></div>
            <div class="vb">
              <b class="f">Baron steal wins the series</b><span class="mute">League of Legends · Apex Masters</span><small class="mute">158K views · 1 month ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">0:32</span></div>
            <div class="vb">
              <b class="f">Zerøfox 1v4 clutch</b><span class="mute">Valorant · NeSL Grand Championship</span><small class="mute">403K views · 2 weeks ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)"><span class="dur">0:21</span></div>
            <div class="vb">
              <b class="f">Air dribble double-touch goal</b><span class="mute">Rocket League · Spring Split</span><small class="mute">119K views · 3 weeks ago</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Most popular clips -->
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Most popular clips</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"><span class="dur">0:25</span></div>
            <div class="vb">
              <b class="f">The defuse at 0.4 seconds</b><span class="mute">Valorant · Northern Open</span><small class="mute">1.2M views · 3 months ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"><span class="dur">0:40</span></div>
            <div class="vb">
              <b class="f">Pentakill in the final minute</b><span class="mute">League of Legends · Rift Cup</span><small class="mute">890K views · 2 months ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">0:18</span></div>
            <div class="vb">
              <b class="f">Ceiling shot upset</b><span class="mute">Rocket League · Turbo League</span><small class="mute">644K views · 1 month ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)"><span class="dur">0:36</span></div>
            <div class="vb">
              <b class="f">Casters lose it over an ace</b><span class="mute">Valorant · NeSL Grand Championship</span><small class="mute">512K views · 2 weeks ago</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Legendary esports moments -->
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Legendary esports moments</h2>
            <p>The plays fans still talk about.</p>
          </div>
        </div>
        <div class="grid g4">
          <a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"><span class="dur">8:12</span></div>
            <div class="vb">
              <b class="f">The comeback from 2-11</b><span class="mute">Valorant · NeSL Finals 2024</span><small class="mute">2.8M views · 1 year ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"><span class="dur">1:05</span></div>
            <div class="vb">
              <b class="f">The greatest Baron steal ever</b><span class="mute">League of Legends · Apex Masters 2023</span><small class="mute">2.1M views · 2 years ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">0:44</span></div>
            <div class="vb">
              <b class="f">Overtime goal that won the title</b><span class="mute">Rocket League · Spring Split 2024</span><small class="mute">1.7M views · 1 year ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)"><span class="dur">0:58</span></div>
            <div class="vb">
              <b class="f">Rookie wins 1v5 on debut</b><span class="mute">Valorant · Northern Open 2023</span><small class="mute">1.4M views · 2 years ago</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Trending this week -->
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Trending this week</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)"><span class="dur">0:32</span></div>
            <div class="vb">
              <b class="f">Zerøfox 1v4 clutch</b><span class="mute">Valorant · NeSL Grand Championship</span><small class="mute">403K views · 2 weeks ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)"><span class="dur">0:29</span></div>
            <div class="vb">
              <b class="f">Ace on the final map</b><span class="mute">Valorant · Northern Open</span><small class="mute">288K views · 3 days ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">0:37</span></div>
            <div class="vb">
              <b class="f">Backdoor Nexus win</b><span class="mute">League of Legends · Rift Cup</span><small class="mute">231K views · 5 days ago</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)"><span class="dur">0:19</span></div>
            <div class="vb">
              <b class="f">Redirect on match point</b><span class="mute">Rocket League · Turbo League</span><small class="mute">175K views · 4 days ago</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Browse by game -->
    <section>
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Browse by game</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <a class="gt" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)" role="button" tabindex="0"><b class="f">Valorant</b><small>42 replays</small></a><a class="gt" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)" role="button" tabindex="0"><b class="f">League of Legends</b><small>37 replays</small></a><a class="gt" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)" role="button" tabindex="0"><b class="f">Rocket League</b><small>29 replays</small></a><a class="gt" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)" role="button" tabindex="0"><b class="f">All games</b><small>108 replays</small></a>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
