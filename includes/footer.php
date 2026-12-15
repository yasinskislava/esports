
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
         GEMINI HELP CHAT WIDGET (bottom-right; checkbox opens/closes it, js/chat.js talks to api/chat.php)
         The conversation lives in the PHP session, so it carries over from page to page.
         ============================================================ -->
    <input type="checkbox" id="bo" class="bo" aria-label="Open or close Gemini help chat">
  <div class="bot" role="complementary" aria-label="Gemini help chat">
    <div class="panel gb">
      <div class="ph3">
        <span class="spark"></span>
        <div>
          <b class="f">Gemini Assistant</b><small><svg class="i" aria-hidden="true"><use href="#icon-dot"/></svg> Online</small>
        </div>
        <span class="sp"></span><button type="button" class="ib" id="chat-reset" title="New conversation" aria-label="New conversation"><svg class="i" aria-hidden="true"><use href="#icon-plus"/></svg></button><label for="bo" class="ib" title="Close" aria-label="Close" tabindex="0" role="button"><svg class="i" aria-hidden="true"><use href="#icon-close"/></svg></label>
      </div>
      <div class="pb">
        <div id="chat-log" class="chat-log" role="log" aria-live="polite" data-seq="<?= (int)($chatSeq ?? 0) ?>">
          <div class="m">Hi! I can help with tournaments, teams, players or finding merch in the shop.</div>
<?php foreach ($chatHistory ?? [] as $turn): ?>
          <div class="m<?= $turn['role'] === 'user' ? ' u' : '' ?>"><?= htmlspecialchars($turn['parts'][0]['text'] ?? '') ?></div>
<?php endforeach; ?>
        </div>
        <form id="chat-form" class="inp">
          <input id="chat-input" class="fin" type="text" maxlength="1000" autocomplete="off" placeholder="Ask Gemini…" aria-label="Message Gemini">
          <button type="submit" class="send" aria-label="Send"><svg class="i" aria-hidden="true"><use href="#icon-send"/></svg></button>
        </form>
      </div>
    </div>
    <label class="tease" for="bo">Need help? Ask Gemini</label><label class="launch" for="bo" aria-label="Open Gemini help chat"><span class="spark"></span></label>
  </div>
  <script src="js/chat.js"></script>
<?php foreach ($extraJs ?? [] as $script): [$src, $integrity] = (array)$script + [1 => null]; ?>
  <script src="<?= htmlspecialchars($src) ?>"<?= $integrity ? ' integrity="' . htmlspecialchars($integrity) . '" crossorigin="anonymous"' : '' ?>></script>
<?php endforeach; ?>
</body>
</html>
