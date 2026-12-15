
  <!-- ============================================================
       FOOTER
       ============================================================ -->
  <footer aria-label="Site footer">
    <div class="wrap">
      <div class="fg">
        <div>
          <div class="logo"><span class="star"></span>Star <b>Streams</b></div>
          <p class="mute" style="max-width:300px">The National eSports League’s digital home, built with Google Gemini.</p>
          <div class="soc"><i>X</i><i>YT</i><i>DC</i><i>TW</i><i>IG</i></div>
        </div>
        <div>
          <h4>Watch</h4>
          <a role="button" tabindex="0">Live hub</a><a role="button" tabindex="0">Tournaments</a><a role="button" tabindex="0">Highlights</a>
        </div>
        <div>
          <h4>Shop</h4>
          <a role="button" tabindex="0">Merchandise</a><a role="button" tabindex="0">Tickets</a><a role="button" tabindex="0">VIP passes</a>
        </div>
        <div>
          <h4>Company</h4>
          <a role="button" tabindex="0">About</a><a role="button" tabindex="0">Privacy and GDPR</a><a role="button" tabindex="0">Contact</a>
        </div>
      </div>
      <div class="fb">
        <span>© 2026 Star Streams. A design concept, not a real product.</span><span><span class="spark"></span> Powered by Google Gemini</span>
      </div>
    </div>
  </footer>

    <!-- ============================================================
         GEMINI HELP CHAT WIDGET (bottom-right, opens and closes with CSS only)
         ============================================================ -->
    <input type="checkbox" id="bo" class="bo" aria-label="Open or close Gemini help chat">
  <div class="bot" role="complementary" aria-label="Gemini help chat">
    <div class="panel gb">
      <div class="ph3">
        <span title="Drag to move"><svg class="i" aria-hidden="true"><use href="#icon-grip"/></svg></span><span class="spark"></span>
        <div>
          <b class="f">Gemini Assistant</b><small><svg class="i" aria-hidden="true"><use href="#icon-dot"/></svg> Online</small>
        </div>
        <span class="sp"></span><span class="ib" title="New conversation" aria-label="New conversation" tabindex="0" role="button"><svg class="i" aria-hidden="true"><use href="#icon-plus"/></svg></span><label for="bo" class="ib" title="Minimise" aria-label="Minimise" tabindex="0" role="button"><svg class="i" aria-hidden="true"><use href="#icon-minus"/></svg></label><label for="bo" class="ib" title="Close" aria-label="Close" tabindex="0" role="button"><svg class="i" aria-hidden="true"><use href="#icon-close"/></svg></label>
      </div>
      <div class="pb">
        <div class="m">Hi! I can help with tournaments, tickets or finding your team’s jersey.</div>
        <div class="m u">Where can I buy a Nova jersey?</div>
        <div class="m">Go to Marketplace, then Shop by team, then Nova.</div>
        <div class="inp">Ask Gemini…</div>
      </div>
    </div>
    <label class="tease" for="bo">Need help? Ask Gemini</label><label class="launch" for="bo" aria-label="Open Gemini help chat"><span class="spark"></span></label>
  </div>
<?php foreach ($extraJs ?? [] as $script): [$src, $integrity] = (array)$script + [1 => null]; ?>
  <script src="<?= htmlspecialchars($src) ?>"<?= $integrity ? ' integrity="' . htmlspecialchars($integrity) . '" crossorigin="anonymous"' : '' ?>></script>
<?php endforeach; ?>
</body>
</html>
