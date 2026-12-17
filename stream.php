<?php
/* PAGE: Live stream   (file: stream.php?match=ID)   Styles: css/stream.css */
$pageTitle = 'Live stream';
$pageCss = 'stream.css';
$activeTab = 'tournaments.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helper.php';
require_once __DIR__ . '/lib/matches.php';

$id = filter_input(INPUT_GET, 'match', FILTER_VALIDATE_INT) ?: 0;
$match = fetch_matches($pdo, ['x.match_id = ?'], [$id])[0] ?? null;

if (!$match) {
    http_response_code(404);
    $pageTitle = 'Broadcast not found';
    require __DIR__ . '/includes/header.php';
    ?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <a class="mute" href="tournaments.php"><svg class="i" aria-hidden="true"><use href="#icon-arrow-left"/></svg> All tournaments</a>
      <h1 style="margin-top:16px">Broadcast not found</h1>
      <p class="mute">This match may have been removed. Pick a broadcast from a tournament page.</p>
    </div>
  </main>
<?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$tournamentId = (int) $match['tournament_id'];
$status = match_status($match['played_at']);
$pageTitle = $match['team_a'] . ' vs ' . $match['team_b'];

// Both teams with their country
$stmt = $pdo->prepare("SELECT team_id, name, country FROM teams WHERE team_id IN (?, ?)");
$stmt->execute([$match['team_a_id'], $match['team_b_id']]);
$teamRows = array_column($stmt->fetchAll(), null, 'team_id');
$teams = [$teamRows[$match['team_a_id']] ?? null, $teamRows[$match['team_b_id']] ?? null];

// Lineups: player usernames per team for this match
$stmt = $pdo->prepare("SELECT ml.team_id, p.username
                       FROM match_lineups ml JOIN players p USING (player_id)
                       WHERE ml.match_id = ? ORDER BY p.username");
$stmt->execute([$id]);
$lineups = [];
foreach ($stmt->fetchAll() as $row) {
    $lineups[$row['team_id']][] = $row['username'];
}

// Every match of the tournament: gives the schedule and related broadcasts
$tournamentMatches = fetch_matches($pdo, ['x.tournament_id = ?'], [$tournamentId], 'x.played_at, x.match_id');

$schedule = [];
foreach ($tournamentMatches as $m) {
    $day = $m['played_at'] ?? 'TBA';
    $schedule[$day] = ($schedule[$day] ?? 0) + 1;
}

// Related: the other matches of this tournament closest in time to this one
$thisDay = strtotime($match['played_at'] ?? 'today');
$related = array_values(array_filter($tournamentMatches, fn($m) => (int) $m['match_id'] !== $id));
usort($related, fn($a, $b) => abs(strtotime($a['played_at'] ?? 'today') - $thisDay) <=> abs(strtotime($b['played_at'] ?? 'today') - $thisDay));
$related = array_slice($related, 0, 3);

$statusInfo = [
    'live'     => ['tag' => 'tag rd', 'label' => 'LIVE',     'avatar' => 'LIVE', 'idle' => 'Live preview · video coming soon'],
    'finished' => ['tag' => 'tag pu', 'label' => 'REPLAY',   'avatar' => 'VOD',  'idle' => 'Replay preview · video coming soon'],
    'upcoming' => ['tag' => 'tag',    'label' => 'UPCOMING', 'avatar' => 'SOON', 'idle' => 'Starts ' . relative_day($match['played_at'])],
][$status];
$relatedAction = ['live' => 'Watch live →', 'finished' => 'Watch replay →', 'upcoming' => 'Open broadcast →'];
$matchDate = $match['played_at'] ? utilDate($match['played_at']) : 'TBA';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$shareUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . strtok($_SERVER['REQUEST_URI'] ?? '/stream.php', '?') . '?match=' . $id;

require __DIR__ . '/includes/header.php';
?>

<main id="main" tabindex="-1">
    <div class="wrap ph">
        <a class="mute" href="tournament.php?tournament-id=<?= $tournamentId ?>">
            <svg class="i" aria-hidden="true"><use href="#icon-arrow-left"/></svg>
            Back to <?= htmlspecialchars($match['tournament']) ?>
        </a>
    </div>

    <section class="stream-page" style="padding-top:16px">
        <div class="wrap">
            <div class="wl">
                <div class="stream-main">
                    <div class="pl2" id="videoPlayer">
                        <div class="grid-bg"></div>
                        <div class="player-top">
                            <span class="<?= $statusInfo['tag'] ?>"><?= $status === 'live' ? '<span class="dot"></span> ' : '' ?><?= $statusInfo['label'] ?></span>
                            <span class="tag"><?= htmlspecialchars($matchDate) ?> · <?= htmlspecialchars(relative_day($match['played_at'])) ?></span>
                        </div>
                        <div class="score"><?= htmlspecialchars(team_initials($match['team_a'])) ?><span>vs</span><?= htmlspecialchars(team_initials($match['team_b'])) ?><small><?= htmlspecialchars($match['team_a']) ?> vs <?= htmlspecialchars($match['team_b']) ?></small></div>
                        <div class="player-message" id="playerMessage" data-idle="<?= htmlspecialchars($statusInfo['idle']) ?>"><?= htmlspecialchars($statusInfo['idle']) ?></div>

                        <div class="quality-menu" id="qualityMenu" hidden>
                            <b>Quality</b>
                            <button type="button" class="quality-option" data-quality="Auto" aria-pressed="false">Auto</button>
                            <button type="button" class="quality-option selected" data-quality="1080p60" aria-pressed="true">1080p60 <span class="quality-tick" aria-hidden="true">✓</span></button>
                            <button type="button" class="quality-option" data-quality="720p" aria-pressed="false">720p</button>
                            <button type="button" class="quality-option" data-quality="480p" aria-pressed="false">480p</button>
                        </div>

                        <div class="pc">
                            <button class="player-control" type="button" id="playButton" aria-label="Play preview" title="Play">
                                <svg class="i"><use href="#icon-play"/></svg>
                            </button>
                            <button class="player-control" type="button" id="muteButton" aria-label="Mute" title="Mute">
                                <svg class="i"><use href="#icon-volume"/></svg>
                            </button>
                            <input class="volume-slider" id="volumeSlider" type="range" min="0" max="100" value="70" aria-label="Volume">
                            <span class="<?= $statusInfo['tag'] ?>"><?= $statusInfo['label'] ?></span>
                            <span class="sp"></span>
                            <span class="player-label">CC</span>
                            <button class="player-control" type="button" id="qualityButton" aria-label="Video quality" title="Quality">
                                <svg class="i"><use href="#icon-settings"/></svg>
                            </button>
                            <button class="player-control" type="button" id="theatreButton" aria-label="Theatre mode" title="Theatre mode">
                                <svg class="i"><use href="#icon-theatre"/></svg>
                            </button>
                            <button class="player-control" type="button" id="fullscreenButton" aria-label="Fullscreen" title="Fullscreen">
                                <svg class="i"><use href="#icon-fullscreen"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="ci">
                        <div class="cav <?= $status ?>"><span><?= $statusInfo['avatar'] ?></span></div>
                        <div class="cmain">
                            <h3>NeSL Official <svg class="i" aria-label="Verified"><use href="#icon-check"/></svg></h3>
                            <b class="f"><?= htmlspecialchars($match['tournament']) ?> · <?= htmlspecialchars($match['team_a']) ?> vs <?= htmlspecialchars($match['team_b']) ?></b>
                            <div class="chips">
                                <span class="tag pu"><?= htmlspecialchars($match['game']) ?></span>
                                <span class="chip"><?= htmlspecialchars($match['location']) ?></span>
                                <span class="chip">English</span>
                                <span class="chip">Gemini captions</span>
                            </div>
                        </div>
                        <div class="cact">
                            <div class="r1">
                                <button class="btn p s" type="button" data-toggle-label="Follow|Following">
                                    <svg class="i"><use href="#icon-heart"/></svg>Follow
                                </button>
                                <button class="btn s" type="button"> <svg class="i"><use href="#icon-gift"/></svg>Gift a sub</button>
                                <button class="btn g s" type="button">Subscribe</button>
                            </div>
                            <div class="r2">
                                <?php if ($status === 'live'): ?><b><svg class="i"><use href="#icon-dot"/></svg> Live now</b><?php endif; ?>
                                <span><?= htmlspecialchars($matchDate) ?> · <?= htmlspecialchars(relative_day($match['played_at'])) ?></span>
                                <button class="icon-action" type="button" aria-label="Share"><svg class="i"><use href="#icon-share"/></svg></button>
                                <button class="icon-action" type="button" aria-label="More options"><svg class="i"><use href="#icon-more"/></svg></button>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="chatp" id="chatPanel">
                    <div class="chh">
                        <span>Stream chat</span>
                        <button class="icon-action" id="collapseChat" type="button" aria-label="Collapse chat">
                            <svg class="i"><use href="#icon-collapse-chat"/></svg>
                        </button>
                    </div>
                    <div class="chm" id="chatMessages" role="log" aria-live="polite" aria-label="Chat messages">
                        <p class="chat-empty" id="chatEmpty">Welcome to the stream. Start the conversation!</p>
                    </div>
                    <div class="cin">
                        <form id="chatForm" class="chat-form">
                            <input class="chat-input" id="chatInput" type="text" maxlength="300" placeholder="Send a message" autocomplete="off" aria-label="Chat message">
                            <button class="send-button" type="submit" aria-label="Send message"><svg class="i"><use href="#icon-send"/></svg></button>
                        </form>
                        <div class="rb">
                            <span class="chat-hint">Be respectful to other viewers.</span>
                            <button class="btn s g" type="submit" form="chatForm">Chat</button>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="broadcast-details">
                <section class="details-section" id="aboutBroadcast">
                    <h3>About this broadcast</h3>
                    <p><?= htmlspecialchars($match['team_a']) ?> take on <?= htmlspecialchars($match['team_b']) ?> in <?= htmlspecialchars($match['game']) ?> at <?= htmlspecialchars($match['tournament']) ?>, <?= htmlspecialchars($match['location']) ?>.</p>
                    <div class="details-meta">
                        <div class="tg"><span>Status</span><?= status_tag($status) ?></div>
                        <div class="tg"><span>Tournament</span><a href="tournament.php?tournament-id=<?= $tournamentId ?>"><b><?= htmlspecialchars($match['tournament']) ?></b></a></div>
                        <div class="tg"><span>Organiser</span><b>NeSL Official</b></div>
                        <div class="tg"><span>Match day</span><b><?= htmlspecialchars($matchDate) ?></b></div>
                    </div>
                </section>

                <section class="details-section">
                    <h3>Participating teams</h3>
                    <div class="team-list">
                        <?php foreach ($teams as $i => $team): if (!$team) continue; ?>
                        <a class="fav" href="teams.php?team=<?= (int) $team['team_id'] ?>">
                            <div class="crest<?= $i ? ' b' : '' ?>"><?= htmlspecialchars(team_initials($team['name'])) ?></div>
                            <div><b><?= htmlspecialchars($team['name']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($team['country'])) ?></small></div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach ($teams as $team): if (!$team) continue; $players = $lineups[$team['team_id']] ?? []; ?>
                    <p class="note"><?= htmlspecialchars($team['name']) ?>: <?= $players ? htmlspecialchars(implode(', ', $players)) : 'lineup to be announced' ?></p>
                    <?php endforeach; ?>
                </section>

                <section class="details-section">
                    <h3>Schedule</h3>
                    <div class="details-meta">
                        <?php $dayNo = 0; foreach ($schedule as $day => $count): $dayNo++; $isThisDay = $day === ($match['played_at'] ?? 'TBA'); ?>
                        <div class="tg<?= $isThisDay ? ' current' : '' ?>">
                            <span>Day <?= $dayNo ?> · <?= $count ?> <?= $count === 1 ? 'match' : 'matches' ?><?= $isThisDay ? ' · this match' : '' ?></span>
                            <?= $day === date('Y-m-d') ? '<b>Today</b>' : '<span class="mute">' . htmlspecialchars($day === 'TBA' ? 'TBA' : utilDate($day)) . '</span>' ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="details-section">
                    <h3>Related broadcasts</h3>
                    <?php if ($related): ?>
                    <div class="related-list">
                        <?php foreach ($related as $m): $mStatus = match_status($m['played_at']); ?>
                        <a href="stream.php?match=<?= (int) $m['match_id'] ?>" class="related-item">
                            <b><?= htmlspecialchars($m['team_a']) ?> vs <?= htmlspecialchars($m['team_b']) ?></b>
                            <small><?= $m['played_at'] ? htmlspecialchars(utilDate($m['played_at'])) . ' · ' : '' ?><?= htmlspecialchars(relative_day($m['played_at'])) ?></small>
                            <span><?= $relatedAction[$mStatus] ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p>No other broadcasts in this tournament yet.</p>
                    <?php endif; ?>
                </section>

                <section class="details-section action-details">
                    <h3>Subscribe</h3>
                    <p>Prices in your marketplace currency (£ GBP).</p>
                    <div class="sa">
                        <div><span>Tier 1</span><b>£3.99 / month</b></div>
                        <div><span>Tier 2</span><b>£7.99 / month</b></div>
                        <div><span>Tier 3</span><b>£15.99 / month</b></div>
                    </div>
                    <button class="btn g s" type="button">Review and confirm</button>
                    <p class="note">Step 1: Choose tier · Step 2: Review · Step 3: Confirm</p>
                </section>

                <section class="details-section action-details">
                    <h3>Gift or donate</h3>
                    <p>Choose an amount to support the broadcaster.</p>
                    <div class="chips amount-options" role="group" aria-label="Donation amount">
                        <button class="chip" type="button" aria-pressed="false">£5</button>
                        <button class="chip on" type="button" aria-pressed="true">£10</button>
                        <button class="chip" type="button" aria-pressed="false">£25</button>
                        <button class="chip" type="button" aria-pressed="false" data-custom-amount>Custom</button>
                    </div>
                    <input class="form-input" id="customAmount" type="number" min="1" step="1" placeholder="Enter custom amount" hidden>
                    <textarea class="form-input" rows="2" maxlength="250" placeholder="Add a message (optional)" aria-label="Donation message"></textarea>
                    <button class="btn g s" type="button">Review gift</button>
                    <p class="note">You will see the total and a confirmation step before paying.</p>
                </section>

                <section class="details-section action-details">
                    <h3>Share</h3>
                    <p>Copy the broadcast link to share it with friends.</p>
                    <div class="copy-row">
                        <input id="streamUrl" type="text" value="<?= htmlspecialchars($shareUrl) ?>" readonly aria-label="Broadcast link">
                        <button class="copy-button" id="copyButton" type="button">
                            <svg class="i"><use href="#icon-copy"/></svg><span>Copy</span>
                        </button>
                    </div>
                    <p class="note" id="copyStatus" aria-live="polite">Shared by private message or any other platform.</p>
                </section>

                <section class="details-section action-details">
                    <h3>Report</h3>
                    <p>Choose a reason to report this stream.</p>
                    <div class="chips report-options" role="group" aria-label="Report reason">
                        <button class="chip" type="button" aria-pressed="false">Hate speech</button>
                        <button class="chip" type="button" aria-pressed="false">Spam</button>
                        <button class="chip" type="button" aria-pressed="false">Scam</button>
                        <button class="chip" type="button" aria-pressed="false">Other</button>
                    </div>
                    <button class="btn s" type="button" id="reportStreamButton">Report stream</button>
                    <p class="note" id="reportStatus" aria-live="polite"></p>
                </section>
            </div>
        </div>
    </section>
</main>

<!-- Context menu appears only when a chat username is clicked. -->
<div class="chat-context-menu" id="chatContextMenu" role="menu" hidden>
    <div class="context-menu-title" id="contextUser">User options</div>
    <button type="button" role="menuitem" data-chat-action="reply">Reply</button>
    <button type="button" role="menuitem" data-chat-action="mute">Mute user</button>
    <button type="button" role="menuitem" data-chat-action="block">Block user</button>
    <button type="button" role="menuitem" data-chat-action="report">Report message</button>
</div>

<script>
(() => {
    const $ = (selector) => document.querySelector(selector);
    const player = $('#videoPlayer');
    const playButton = $('#playButton');
    const playerMessage = $('#playerMessage');
    let playing = false;
    let muted = false;

    function setIcon(button, icon, label) {
        button.innerHTML = `<svg class="i" aria-hidden="true"><use href="#icon-${icon}"></use></svg>`;
        button.setAttribute('aria-label', label);
        button.title = label;
    }

    playButton.addEventListener('click', () => {
        playing = !playing;
        setIcon(playButton, playing ? 'pause' : 'play', playing ? 'Pause preview' : 'Play preview');
        playerMessage.textContent = playing ? 'Preview playing · video source not connected' : playerMessage.dataset.idle;
        playerMessage.classList.toggle('is-playing', playing);
    });

    const muteButton = $('#muteButton');
    const volumeSlider = $('#volumeSlider');
    muteButton.addEventListener('click', () => {
        muted = !muted;
        volumeSlider.value = muted ? 0 : 70;
        setIcon(muteButton, muted ? 'volume-muted' : 'volume', muted ? 'Unmute' : 'Mute');
    });
    volumeSlider.addEventListener('input', () => {
        muted = Number(volumeSlider.value) === 0;
        setIcon(muteButton, muted ? 'volume-muted' : 'volume', muted ? 'Unmute' : 'Mute');
    });

    const qualityMenu = $('#qualityMenu');
    $('#qualityButton').addEventListener('click', () => {
        qualityMenu.hidden = !qualityMenu.hidden;
    });
    qualityMenu.querySelectorAll('[data-quality]').forEach(button => {
        button.addEventListener('click', () => {
            qualityMenu.querySelectorAll('[data-quality]').forEach(item => {
                item.classList.remove('selected');
                item.setAttribute('aria-pressed', 'false');
                const tick = item.querySelector('.quality-tick');
                if (tick) tick.remove();
            });

            button.classList.add('selected');
            button.setAttribute('aria-pressed', 'true');

            const tick = document.createElement('span');
            tick.className = 'quality-tick';
            tick.setAttribute('aria-hidden', 'true');
            tick.textContent = '✓';
            button.append(tick);

            qualityMenu.hidden = true;
            $('#qualityButton').title = 'Quality: ' + button.dataset.quality;
        });
    });

    $('#theatreButton').addEventListener('click', () => player.classList.toggle('theatre-mode'));
    $('#fullscreenButton').addEventListener('click', async () => {
        try {
            if (!document.fullscreenElement) await player.requestFullscreen();
            else await document.exitFullscreen();
        } catch (error) {
            playerMessage.textContent = 'Fullscreen is not available in this browser.';
        }
    });

    document.querySelectorAll('[data-toggle-label]').forEach(button => {
        button.addEventListener('click', () => {
            const labels = button.dataset.toggleLabel.split('|');
            const active = button.classList.toggle('is-active');
            button.lastChild.textContent = active ? labels[1] : labels[0];
        });
    });

    
    const chatForm = $('#chatForm');
    const chatInput = $('#chatInput');
    const chatMessages = $('#chatMessages');
    const chatEmpty = $('#chatEmpty');
    const contextMenu = $('#chatContextMenu');
    let selectedUser = '';

    function closeContextMenu() {
        contextMenu.hidden = true;
    }

    chatForm.addEventListener('submit', event => {
        event.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;
        chatEmpty?.remove();

        const row = document.createElement('div');
        row.className = 'cm';
        const avatar = document.createElement('i');
        avatar.className = 'ca';
        const content = document.createElement('span');
        const username = document.createElement('button');
        username.className = 'chat-username';
        username.type = 'button';
        username.textContent = 'You';
        username.dataset.username = 'You';
        const text = document.createTextNode(' ' + message);
        content.append(username, text);
        row.append(avatar, content);
        chatMessages.append(row);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        chatInput.value = '';
    });

    chatMessages.addEventListener('click', event => {
        const username = event.target.closest('[data-username]');
        if (!username) return;
        selectedUser = username.dataset.username;
        $('#contextUser').textContent = selectedUser;
        const rect = username.getBoundingClientRect();
        contextMenu.style.left = Math.min(rect.left, window.innerWidth - 210) + 'px';
        contextMenu.style.top = Math.min(rect.bottom + 6, window.innerHeight - 190) + 'px';
        contextMenu.hidden = false;
    });

    contextMenu.addEventListener('click', event => {
        const action = event.target.closest('[data-chat-action]')?.dataset.chatAction;
        if (!action) return;
        if (action === 'reply') {
            chatInput.value = '@' + selectedUser + ' ';
            chatInput.focus();
        } else {
            chatInput.placeholder = action === 'mute' ? 'Mute request ready for backend' :
                action === 'block' ? 'Block request ready for backend' : 'Report request ready for backend';
        }
        closeContextMenu();
    });

    document.addEventListener('click', event => {
        if (!contextMenu.contains(event.target) && !event.target.closest('[data-username]')) closeContextMenu();
        if (!qualityMenu.contains(event.target) && !event.target.closest('#qualityButton')) qualityMenu.hidden = true;
    });
    window.addEventListener('scroll', closeContextMenu, true);
    window.addEventListener('resize', closeContextMenu);

    $('#collapseChat').addEventListener('click', () => {
        $('#chatPanel').classList.toggle('chat-collapsed');
    });

    document.querySelectorAll('.amount-options .chip').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.amount-options .chip').forEach(item => {
                item.classList.remove('on');
                item.setAttribute('aria-pressed', 'false');
            });
            button.classList.add('on');
            button.setAttribute('aria-pressed', 'true');
            $('#customAmount').hidden = !button.hasAttribute('data-custom-amount');
        });
    });

    document.querySelectorAll('.report-options .chip').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.report-options .chip').forEach(item => {
                item.classList.remove('on');
                item.setAttribute('aria-pressed', 'false');
            });
            button.classList.add('on');
            button.setAttribute('aria-pressed', 'true');
        });
    });

    $('#copyButton').addEventListener('click', async () => {
        const input = $('#streamUrl');
        try {
            await navigator.clipboard.writeText(input.value);
            $('#copyStatus').textContent = 'Link copied to clipboard.';
        } catch (error) {
            input.select();
            const copied = document.execCommand('copy');
            $('#copyStatus').textContent = copied ? 'Link copied to clipboard.' : 'Select and copy the link manually.';
        }
    });

    $('#reportStreamButton').addEventListener('click', () => {
        const selected = $('.report-options .chip.on');
        $('#reportStatus').textContent = selected
            ? `Report reason selected: ${selected.textContent.trim()}. Backend submission is not connected yet.`
            : 'Please choose a report reason first.';
    });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
