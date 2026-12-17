<?php
/* PAGE: Marketplace   (file: marketplace.php)   Styles: css/marketplace.css */
$pageTitle = 'Marketplace';
$pageCss = 'marketplace.css';
$activeTab = 'marketplace.php';
// Bootstrap carousel only: the CSS is a carousel-only subset so it does not restyle .card/.btn
$extraCss = ['css/vendor/bootstrap-carousel.css'];
$extraJs = [[
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    'sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz',
]];
require_once './lib/db.php';
require_once './lib/auth.php';
require_once './lib/filters.php';
require_once './lib/matches.php';

$user = current_user($pdo);

$teams = $pdo->query("SELECT team_id, name FROM teams ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT category_id, title FROM product_categories ORDER BY title")->fetchAll();

$selectedTeam = query_id('team');
$selectedCategory = query_id('category');
$marketplaceUrl = fn(array $changes) => filter_url(
    'marketplace.php',
    ['team' => $selectedTeam, 'category' => $selectedCategory],
    $changes,
    'products'
);

// "Buy": one order with one item for the current user. Prices are in GBP.
if (is_valid_post()) {
    $productId = post_id('product_id');
    $stmt = $pdo->prepare("SELECT title FROM products WHERE product_id = ?");
    $stmt->execute([$productId]);
    $productTitle = $stmt->fetchColumn();
    if ($productTitle === false) {
        flash('That product is no longer available.', 'err');
    } else {
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO orders (user_id, currency, fx_rate) VALUES (?, 'GBP', 1)")->execute([$user['user_id']]);
        $orderId = (int) $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO order_items (product_id, order_id) VALUES (?, ?)")->execute([$productId, $orderId]);
        $pdo->commit();
        flash("Order #$orderId placed: $productTitle. You can see it on your profile.");
    }
    redirect($marketplaceUrl([]));
}
$flash = take_flash();

$selectedTeamName = null;
$teamSlides = array_chunk($teams, 4);
$activeSlide = 0;
foreach ($teams as $i => $team) {
    if ((int)$team['team_id'] === $selectedTeam) {
        $selectedTeamName = $team['name'];
        $activeSlide = intdiv($i, 4); 
    }
}

$sql = "
    SELECT p.*, t.name AS team_name, GROUP_CONCAT(c.title ORDER BY c.title SEPARATOR ', ') AS category_name
    FROM products p
    JOIN teams t ON t.team_id = p.team_id
    LEFT JOIN product_category_match pcm ON pcm.product_id = p.product_id
    LEFT JOIN product_categories c ON c.category_id = pcm.category_id
";
$where = [];
$params = [];
if ($selectedTeam !== null) {
    $where[] = "p.team_id = ?";
    $params[] = $selectedTeam;
}
if ($selectedCategory !== null) {
    $where[] = "EXISTS (
        SELECT 1 FROM product_category_match f
        WHERE f.product_id = p.product_id AND f.category_id = ?
    )";
    $params[] = $selectedCategory;
}
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " GROUP BY p.product_id ORDER BY t.name, p.title";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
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
          <span><b class="f">Your region:</b> <?= htmlspecialchars(country_name($user['country'])) ?> · <?= htmlspecialchars(language_name($user['language'])) ?> · Prices in <b style="color:var(--gold)">GBP (£)</b></span><a class="btn s" href="settings.php">Change in settings</a>
        </div>
<?php require __DIR__ . '/includes/flash.php'; ?>
        <h2 style="font-size:26px;margin-bottom:14px">Shop by team</h2>
        <div id="teamCarousel" class="carousel slide team-carousel" aria-label="Teams">
          <div class="carousel-inner">
            <?php foreach ($teamSlides as $slideIndex => $slideTeams): ?>
            <div class="carousel-item<?= $slideIndex === $activeSlide ? ' active' : '' ?>">
              <div class="grid g4">
                <?php foreach ($slideTeams as $team): $isOn = (int)$team['team_id'] === $selectedTeam; ?>
                <div class="card<?= $isOn ? ' gb' : '' ?>">
                  <div class="fav" style="border:0;padding:0 0 12px">
                    <div class="crest b"><?= htmlspecialchars(mb_strtoupper(mb_substr($team['name'], 0, 2))) ?></div>
                    <div>
                      <h3><?= htmlspecialchars($team['name']) ?></h3>
                      <small class="mute"><?= $isOn ? 'Showing below' : 'Jerseys · Hoodies · Caps' ?></small>
                    </div>
                  </div>
                  <a class="btn s<?= $isOn ? ' g' : '' ?>" href="<?= htmlspecialchars($marketplaceUrl(['team' => (int)$team['team_id']])) ?>"<?= $isOn ? ' aria-current="true"' : '' ?>>Shop <?= htmlspecialchars($team['name']) ?></a>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($teamSlides) > 1): ?>
          <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous teams</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next teams</span>
          </button>
          <div class="carousel-indicators">
            <?php foreach ($teamSlides as $slideIndex => $_): ?>
            <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="<?= $slideIndex ?>"<?= $slideIndex === $activeSlide ? ' class="active" aria-current="true"' : '' ?> aria-label="Teams page <?= $slideIndex + 1 ?>"></button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div id="products" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
          <h2 style="font-size:26px"><?= $selectedTeamName !== null ? htmlspecialchars($selectedTeamName) . ' products' : 'All products' ?></h2>
          <?php if ($selectedTeamName !== null): ?>
          <a class="btn s" href="<?= htmlspecialchars($marketplaceUrl(['team' => null])) ?>">Show all teams</a>
          <?php endif; ?>
        </div>
        <?php
        $chipOptions = array_column($categories, 'title', 'category_id');
        $chipSelected = $selectedCategory;
        $chipUrl = fn(?int $id) => $marketplaceUrl(['category' => $id]);
        $chipLabel = 'Filter products by category';
        require __DIR__ . '/includes/filter-chips.php';
        ?>
        <div class="grid g4">
          <!-- <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#B58AFF,#00BFFF);height:120px">
              <span class="tag pu" style="position:absolute;left:10px;top:10px">Picked for you</span>
            </div>
            <h3>Nova 2026 jersey</h3>
            <p>Because you follow Nova</p>
            <div class="pr" style="margin:8px 0 10px">£64.99</div>
            <a class="btn s g" role="button" tabindex="0">Add to basket</a>
          </div> -->
          <?php foreach($products as $product): ?>
          <div class="card prod">
            <div class="art" style="background:linear-gradient(135deg,#3b2a63,#B58AFF);height:120px"></div>
            <h3><?= htmlspecialchars($product['title']) ?></h3>
            <p><?= htmlspecialchars($product['team_name']) ?><?= $product['category_name'] ? ' · ' . htmlspecialchars($product['category_name']) : '' ?></p>
            <div class="pr" style="margin:8px 0 10px">£<?= htmlspecialchars($product['price']) ?></div>
            <form class="act" method="post" action="<?= htmlspecialchars($marketplaceUrl([])) ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
              <button type="submit" class="btn s g">Buy</button>
            </form>
          </div>
          <?php endforeach ?>
          <?php if (!$products): ?>
          <p class="mute">No products match this filter yet.</p>
          <?php endif; ?>
        </div>
        <p class="note">Secure checkout with encrypted payments.</p>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
