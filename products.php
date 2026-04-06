<?php
$pageTitle = 'เติมเกมออนไลน์';
require_once 'includes/header.php';
require_once 'includes/db.php';

$selectedGame = $_GET['game'] ?? 'all';
$games = [
    'freefire' => ['name' => 'Garena Free Fire', 'icon' => '🔥', 'unit' => 'Diamonds', 'color' => '#FF6B35'],
    'rov'      => ['name' => 'Garena RoV', 'icon' => '⚔️', 'unit' => 'คูปอง', 'color' => '#3B82F6'],
    'pubg'     => ['name' => 'PUBG Mobile', 'icon' => '🎯', 'unit' => 'UC', 'color' => '#F59E0B'],
];

$products = fetchAll("SELECT * FROM products ORDER BY game_slug, sort_order");
$grouped = [];
foreach ($products as $p) {
    $grouped[$p['game_slug']][] = $p;
}
?>

<div class="container section">
    <div class="page-header fade-in">
        <h1>🎮 เติมเกมออนไลน์</h1>
        <p>เลือกเกมและแพ็คเกจที่ต้องการ ราคาตรงกับในเกม</p>
    </div>

    <!-- Game Tabs -->
    <div class="game-tabs fade-in">
        <button class="game-tab <?= $selectedGame === 'all' ? 'active' : '' ?>" data-game="all" onclick="App.Products.initTabs()">
            📦 ทั้งหมด
        </button>
        <?php foreach ($games as $slug => $info): ?>
        <button class="game-tab <?= $selectedGame === $slug ? 'active' : '' ?>" data-game="<?= $slug ?>" onclick="App.Products.initTabs()">
            <?= $info['icon'] ?> <?= $info['name'] ?>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Products -->
    <?php foreach ($grouped as $slug => $items): ?>
    <div class="product-section mb-3" data-game="<?= $slug ?>" style="<?= ($selectedGame !== 'all' && $selectedGame !== $slug) ? 'display:none' : '' ?>">
        <h3 class="mb-2" style="display: flex; align-items: center; gap: 10px;">
            <?= $games[$slug]['icon'] ?? '' ?> <?= $games[$slug]['name'] ?? $slug ?>
            <span class="badge badge-processing"><?= $games[$slug]['unit'] ?? '' ?></span>
        </h3>
        <div class="product-grid stagger">
            <?php foreach ($items as $p): ?>
            <div class="product-card">
                <div>
                    <div class="product-amount"><?= htmlspecialchars($p['package_name']) ?></div>
                    <div class="product-name"><?= $games[$slug]['name'] ?? $p['game_name'] ?></div>
                </div>
                <div>
                    <div class="product-price"><?= number_format($p['price'], 0) ?> ฿ <span>THB</span></div>
                    <a href="order.php?product_id=<?= $p['id'] ?>" class="btn btn-primary btn-block">
                        <i class="fas fa-shopping-cart"></i> สั่งซื้อ
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>document.addEventListener('DOMContentLoaded', () => App.Products.init());</script>
<?php require_once 'includes/footer.php'; ?>
