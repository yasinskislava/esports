<?php
/* PAGE: Marketplace   (file: marketplace.php)   Styles: css/marketplace.css */
$pageTitle = 'Marketplace';
$pageCss = 'marketplace.css';
$activeTab = 'marketplace.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Marketplace</h1>
      <p>Merchandise, event tickets, collectibles and VIP passes, with recommendations from Gemini.</p>
    </div>

    <!-- Section: Shop by team -->
    <section>
      <div class="wrap">
        <div class="card" style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
          <span><b class="f">Your region:</b> United Kingdom · English · <b style="color:var(--gold)">GBP (£)</b></span><a class="btn s" href="settings.php">Change in settings</a>
        </div>
        <h2 style="font-size:26px;margin-bottom:14px">Shop by team</h2>
        <div class="grid g4" style="margin-bottom:34px">
          <div class="card gb">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">NV</div>
              <div>
                <h3>Nova</h3>
                <small class="mute">Your team</small>
              </div>
            </div>
            <a class="btn s g" role="button" tabindex="0">Shop Nova</a>
          </div>
          <div class="card gb">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest b">EC</div>
              <div>
                <h3>Eclipse</h3>
                <small class="mute">Your team</small>
              </div>
            </div>
            <a class="btn s g" role="button" tabindex="0">Shop Eclipse</a>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest">VX</div>
              <div>
                <h3>Vortex</h3>
                <small class="mute">Jerseys · Hoodies · Caps</small>
              </div>
            </div>
            <a class="btn s" role="button" tabindex="0">Shop Vortex</a>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest b">PL</div>
              <div>
                <h3>Pulse</h3>
                <small class="mute">Jerseys · Hoodies · Caps</small>
              </div>
            </div>
            <a class="btn s" role="button" tabindex="0">Shop Pulse</a>
          </div>
        </div>
        <h2 style="font-size:26px;margin-bottom:14px">All products</h2>
        <div class="chips">
          <span class="chip on" role="button" tabindex="0" aria-pressed="true">All</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Teams</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Merchandise</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Tickets</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Collectibles</span><span class="chip" role="button" tabindex="0" aria-pressed="false">VIP passes</span>
        </div>
        <div class="grid g4">
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#B58AFF,#00BFFF);height:120px">
              <span class="tag pu" style="position:absolute;left:10px;top:10px">Picked for you</span>
            </div>
            <h3>Nova 2026 jersey</h3>
            <p>Because you follow Nova</p>
            <div class="pr" style="margin:8px 0 10px">£64.99</div>
            <a class="btn s g" role="button" tabindex="0">Add to basket</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#0a3d66,#00BFFF);height:120px"></div>
            <h3>Grand Championship ticket</h3>
            <p>London · Dec 18</p>
            <div class="pr" style="margin:8px 0 10px">£39.00</div>
            <a class="btn s" role="button" tabindex="0">Buy ticket</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#3b2a63,#B58AFF);height:120px"></div>
            <h3>Clutch moment collectible</h3>
            <p>Limited to 500</p>
            <div class="pr" style="margin:8px 0 10px">£12.00</div>
            <a class="btn s g" role="button" tabindex="0">View</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,var(--panel2),#B58AFF);height:120px">
              <span class="tag pu" style="position:absolute;left:10px;top:10px">Selling fast</span>
            </div>
            <h3>VIP pass</h3>
            <p>Front row and meet and greet</p>
            <div class="pr" style="margin:8px 0 10px">£249.00</div>
            <a class="btn s" role="button" tabindex="0">Reserve</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#0a3d66,#00BFFF);height:120px"></div>
            <h3>Eclipse hoodie</h3>
            <p>Matches your favourites</p>
            <div class="pr" style="margin:8px 0 10px">£54.99</div>
            <a class="btn s" role="button" tabindex="0">Add to basket</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#3b2a63,#B58AFF);height:120px"></div>
            <h3>Team cap</h3>
            <p>Official NeSL merchandise</p>
            <div class="pr" style="margin:8px 0 10px">£24.99</div>
            <a class="btn s g" role="button" tabindex="0">Add to basket</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#B58AFF,#00BFFF);height:120px">
              <span class="tag pu" style="position:absolute;left:10px;top:10px">Picked for you</span>
            </div>
            <h3>Apex Masters ticket</h3>
            <p>Manchester · Jan 12</p>
            <div class="pr" style="margin:8px 0 10px">£29.00</div>
            <a class="btn s g" role="button" tabindex="0">Buy ticket</a>
          </div>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,var(--panel2),#B58AFF);height:120px"></div>
            <h3>Signed poster</h3>
            <p>Collectible, numbered</p>
            <div class="pr" style="margin:8px 0 10px">£35.00</div>
            <a class="btn s" role="button" tabindex="0">View</a>
          </div>
        </div>
        <p class="note">Secure checkout with encrypted payments.</p>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
