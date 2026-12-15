<?php
/* PAGE: Teams and players   (file: teams.php)   Styles: css/teams.css */
$pageTitle = 'Teams and players';
$pageCss = 'teams.css';
$activeTab = 'teams.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Teams and players</h1>
      <p>Profiles, live statistics and rankings.</p>
    </div>

    <!-- Section: Rankings -->
    <section>
      <div class="wrap">
        <div class="grid g2" style="grid-template-columns:1.2fr 1fr">
          <div class="card">
            <h3 style="margin-bottom:8px">Rankings</h3>
            <div class="tw">
              <table class="t">
                <tr>
                  <th>#</th>
                  <th>Team</th>
                  <th>Wins</th>
                  <th>Form</th>
                </tr>
                <tr>
                  <td><b>1</b></td>
                  <td>Team Eclipse</td>
                  <td>16</td>
                  <td>WWLWW</td>
                </tr>
                <tr>
                  <td><b>2</b></td>
                  <td>Nova Esports</td>
                  <td>14</td>
                  <td>WWWLW</td>
                </tr>
                <tr>
                  <td><b>3</b></td>
                  <td>Vortex</td>
                  <td>12</td>
                  <td>LWWLW</td>
                </tr>
                <tr>
                  <td><b>4</b></td>
                  <td>Pulse</td>
                  <td>10</td>
                  <td>WLLWL</td>
                </tr>
              </table>
            </div>
          </div>
          <div class="card gb">
            <div class="fav" style="border:0">
              <div class="crest" style="width:72px;height:72px;font-size:26px">NV</div>
              <div>
                <h3>Nova Esports</h3>
                <span class="mute">London · Founded 2021</span>
              </div>
            </div>
            <div class="grid g2" style="margin-top:10px">
              <div>
                <div class="big" style="font-size:36px">14</div>
                <small class="mute">Wins</small>
              </div>
              <div>
                <div class="big" style="font-size:36px">68%</div>
                <small class="mute">Win rate</small>
              </div>
            </div>
            <div class="bar" style="margin-top:14px"><i style="width:68%"></i></div>
            <p class="note"><span class="spark"></span> Gemini: Nova are strongest on B-site attacks.</p>
          </div>
        </div>
        <h2 style="margin:36px 0 18px;font-size:26px">Player statistics</h2>
        <div class="grid g4">
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">KF</div>
              <div>
                <h3>Zerøfox</h3>
                <span class="mute">Duelist · Eclipse</span>
              </div>
            </div>
            <div class="srow"><span class="mute">K/D</span><b>1.42</b></div>
            <div class="bar"><i style="width:56%"></i></div>
            <div class="srow"><span class="mute">Accuracy</span><b>87%</b></div>
            <div class="bar"><i style="width:87%"></i></div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">NP</div>
              <div>
                <h3>NeonPilot</h3>
                <span class="mute">Controller · Nova</span>
              </div>
            </div>
            <div class="srow"><span class="mute">K/D</span><b>1.31</b></div>
            <div class="bar"><i style="width:52%"></i></div>
            <div class="srow"><span class="mute">Accuracy</span><b>82%</b></div>
            <div class="bar"><i style="width:82%"></i></div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">VK</div>
              <div>
                <h3>Vyk</h3>
                <span class="mute">Sentinel · Vortex</span>
              </div>
            </div>
            <div class="srow"><span class="mute">K/D</span><b>1.18</b></div>
            <div class="bar"><i style="width:47%"></i></div>
            <div class="srow"><span class="mute">Accuracy</span><b>79%</b></div>
            <div class="bar"><i style="width:79%"></i></div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">RA</div>
              <div>
                <h3>Rayne</h3>
                <span class="mute">Initiator · Pulse</span>
              </div>
            </div>
            <div class="srow"><span class="mute">K/D</span><b>1.09</b></div>
            <div class="bar"><i style="width:43%"></i></div>
            <div class="srow"><span class="mute">Accuracy</span><b>74%</b></div>
            <div class="bar"><i style="width:74%"></i></div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
