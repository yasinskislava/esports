<?php
/* PAGE: Live stream   (file: stream.php)   Styles: css/stream.css */
$pageTitle = 'Live stream';
$pageCss = 'stream.css';
$activeTab = 'tournaments.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <a class="mute" href="tournament.php"><svg class="i" aria-hidden="true"><use href="#icon-arrow-left"/></svg> Back to tournament</a>
    </div>

    <!-- Section: NeSL Official -->
    <section style="padding-top:16px">
      <div class="wrap">
        <div class="wl">
          <div>
            <div class="pl2">
              <div class="grid-bg"></div>
              <div style="position:absolute;left:14px;top:14px;display:flex;gap:8px">
                <span class="tag rd"><span class="dot"></span> LIVE</span><span class="tag">412,806 watching</span>
              </div>
              <div class="score" style="top:50px">NOVA 11 : 9 ECLIPSE<small>Round 21 · Ascent</small></div>
              <div class="q">
                <b>Quality</b>
                <div>Auto</div>
                <div>1080p60 <svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></div>
                <div>720p</div>
                <div>480p</div>
              </div>
              <div class="pc">
                <span role="button" tabindex="0" aria-label="Pause"><svg class="i" aria-hidden="true"><use href="#icon-pause"/></svg></span><span role="button" tabindex="0" aria-label="Volume"><svg class="i" aria-hidden="true"><use href="#icon-volume"/></svg></span>
                <div class="bar" style="width:70px"><i style="width:70%"></i></div>
                <span class="tag rd">LIVE</span><span class="sp"></span><small>CC</small><span role="button" tabindex="0" aria-label="Settings"><svg class="i" aria-hidden="true"><use href="#icon-settings"/></svg></span><span role="button" tabindex="0" aria-label="Theatre mode"><svg class="i" aria-hidden="true"><use href="#icon-theatre"/></svg></span><span role="button" tabindex="0" aria-label="Fullscreen"><svg class="i" aria-hidden="true"><use href="#icon-fullscreen"/></svg></span>
              </div>
            </div>
            <div class="ci">
              <div class="cav"><span>LIVE</span></div>
              <div class="cmain">
                <h3>NeSL Official <svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></h3>
                <b class="f">NeSL Grand Championship · Grand Final</b>
                <div class="chips">
                  <span class="tag pu">Valorant</span><span class="chip" role="button" tabindex="0" aria-pressed="false">English</span><span class="chip" role="button" tabindex="0" aria-pressed="false">UK</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Gemini captions</span>
                </div>
              </div>
              <div class="cact">
                <div class="r1">
                  <a class="btn p s" role="button" tabindex="0"><svg class="i" aria-hidden="true"><use href="#icon-heart"/></svg> Follow</a><a class="btn s" role="button" tabindex="0"><svg class="i" aria-hidden="true"><use href="#icon-gift"/></svg> Gift a sub <svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></a><a class="btn g s" role="button" tabindex="0"><svg class="i" aria-hidden="true"><use href="#icon-star-outline"/></svg> Subscribe <svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></a>
                </div>
                <div class="r2">
                  <b><svg class="i" aria-hidden="true"><use href="#icon-dot"/></svg> 412,806</b><span>4:13:59</span><span role="button" tabindex="0" aria-label="Share"><svg class="i" aria-hidden="true"><use href="#icon-share"/></svg></span><span role="button" tabindex="0" aria-label="More options"><svg class="i" aria-hidden="true"><use href="#icon-more"/></svg></span>
                </div>
              </div>
            </div>
          </div>
          <div class="chatp">
            <div class="chh">
              <span>Stream chat</span><span role="button" tabindex="0" aria-label="Collapse chat"><svg class="i" aria-hidden="true"><use href="#icon-collapse-chat"/></svg></span>
            </div>
            <div class="chm" role="log" aria-live="polite" aria-label="Chat messages">
              <div class="pin">
                <svg class="i" aria-hidden="true"><use href="#icon-pin"/></svg> Welcome to the Grand Final. Be kind. Gemini captions are on.
              </div>
              <div class="cm">
                <i class="ca"></i><span><b style="color:#00BFFF">kira_77</b> GG that clutch <svg class="i" aria-hidden="true"><use href="#icon-flame"/></svg></span>
              </div>
              <div class="cm">
                <i class="ca"></i><span><b style="color:#B58AFF">vortexfan</b> <span class="bd">SUB</span>Gemini called the force buy</span>
              </div>
              <div class="cm"><i class="ca"></i><span><b style="color:#FFC83D">NeonPilot</b> round 14 was insane</span></div>
              <div class="mm" role="menu" aria-label="Message options">
                <a role="button" tabindex="0">Reply</a><a role="button" tabindex="0">Mute user</a><a role="button" tabindex="0">Block user</a><a role="button" tabindex="0">Report message</a>
              </div>
              <div class="cm">
                <i class="ca"></i><span><b style="color:#5fe39a">mod_alex</b> <span class="bd m">MOD</span>Be kind in chat please</span>
              </div>
              <div class="cm">
                <i class="ca"></i><span><b style="color:#00BFFF">zerofox_fan</b> <span class="bd">SUB</span>EZ for Nova <svg class="i" aria-hidden="true"><use href="#icon-smile"/></svg></span>
              </div>
              <div class="cm"><i class="ca"></i><span><b style="color:#B58AFF">pulsegirl</b> Eclipse can still come back!</span></div>
              <div class="cm"><i class="ca"></i><span><b style="color:#FFC83D">ranked_rex</b> What map is next?</span></div>
            </div>
            <div class="cin">
              <div class="inp">
                <span class="mute">Send a message</span><span><svg class="i" aria-hidden="true"><use href="#icon-smile"/></svg></span>
              </div>
              <div class="rb">
                <a role="button" tabindex="0"><svg class="i" aria-hidden="true"><use href="#icon-settings"/></svg> Chat settings</a><a class="btn s g" role="button" tabindex="0">Chat</a>
              </div>
            </div>
          </div>
        </div>
        <div class="grid g4" style="margin-top:18px">
          <div class="card">
            <h3>About this broadcast</h3>
            <p style="margin:8px 0">The final of the NeSL Grand Championship. Best of five on Ascent, Lotus and Haven.</p>
            <div class="tg"><span>Status</span><span class="tag rd">Live</span></div>
            <div class="tg"><span>Organiser</span><b>NeSL Official</b></div>
            <div class="tg"><span>Map</span><b>3 of 5 · Ascent</b></div>
          </div>
          <div class="card">
            <h3>Participating teams</h3>
            <div class="fav">
              <div class="crest">NV</div>
              <div style="flex:1"><b>Nova Esports</b><br><small class="mute">Rank #2</small></div>
            </div>
            <div class="fav">
              <div class="crest b">EC</div>
              <div style="flex:1"><b>Team Eclipse</b><br><small class="mute">Rank #1</small></div>
            </div>
            <p class="note">Players: Zerøfox, NeonPilot, Vyk, Rayne +6</p>
          </div>
          <div class="card">
            <h3>Schedule</h3>
            <div class="tg"><span>Quarter-finals</span><span class="mute">Dec 16</span></div>
            <div class="tg"><span>Semi-finals</span><span class="mute">Dec 17</span></div>
            <div class="tg"><span>Grand Final</span><b>Dec 18 · 19:00</b></div>
          </div>
          <div class="card">
            <h3>Related broadcasts</h3>
            <div class="fav"><span class="spark"></span><span>Semi-final 2 replay</span></div>
            <div class="fav"><span class="spark"></span><span>Pre-show with Gemini</span></div>
            <div class="fav"><span class="spark"></span><span>Team interviews</span></div>
          </div>
        </div>
        <div class="grid g4" style="margin-top:18px">
          <div class="card gb">
            <h3>Subscribe</h3>
            <p>Prices in your marketplace currency (£ GBP).</p>
            <div class="sa">
              <div><span>Tier 1</span><b>£3.99 / month</b></div>
              <div><span>Tier 2</span><b>£7.99 / month</b></div>
              <div><span>Tier 3</span><b>£15.99 / month</b></div>
            </div>
            <a class="btn g s" role="button" tabindex="0">Review and confirm</a>
            <p class="note">Step 1 Choose tier · Step 2 Review · Step 3 Confirm</p>
          </div>
          <div class="card">
            <h3>Gift or donate</h3>
            <div class="chips" style="margin:10px 0">
              <span class="chip" role="button" tabindex="0" aria-pressed="false">£5</span><span class="chip on" role="button" tabindex="0" aria-pressed="true">£10</span><span class="chip" role="button" tabindex="0" aria-pressed="false">£25</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Custom</span>
            </div>
            <div class="inp">Add a message (optional)</div>
            <a class="btn g s" role="button" tabindex="0">Review gift</a>
            <p class="note">You will see the total and a confirmation step before paying.</p>
          </div>
          <div class="card">
            <h3>Share</h3>
            <div class="inp"><span class="mute">starstreams.example/stream/ngc-final</span><span class="x">Copy</span></div>
            <p class="note">Send to a friend</p>
            <div class="mini"><i></i><i></i><i></i><i></i></div>
            <p class="note" style="margin-top:10px">Shared by private message</p>
          </div>
          <div class="card">
            <h3>Report</h3>
            <p>Report this stream or any message in chat.</p>
            <div class="chips" style="margin:10px 0 0">
              <span class="chip" role="button" tabindex="0" aria-pressed="false">Hate speech</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Spam</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Scam</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Other</span>
            </div>
            <a class="btn s" style="margin-top:12px" role="button" tabindex="0">Report stream</a>
          </div>
        </div>
        <p class="note">
          Design only. A real version needs a video streaming service, a live chat server, payment processing and moderation tools.
        </p>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
