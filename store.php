<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
// تشغيل الوضع العادي: لا تعرض أخطاء PHP للمستخدم
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
// طµظپط­ط© ظ…طھط¬ط± ط¹ط§ظ…ط© ط¶ظ…ظ† ظ…ط¬ظ„ط¯ SAYMON â€” طھط¹ط±ط¶ ط§ظ„ظ…ظ†طھط¬ط§طھ ط¯ظˆظ† ط§ظ„ط­ط§ط¬ط© ظ„طھط³ط¬ظٹظ„ ط¯ط®ظˆظ„
$products_file = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'products.json';
$products = [];
if (file_exists($products_file)) {
    $products = json_decode(file_get_contents($products_file), true) ?? [];
}
// ط¨ظ†ط§ط، طھطµظ†ظٹظپط§طھ
$cats = [];
foreach ($products as $p) {
    $c = trim($p['category'] ?? 'ط¹ط§ظ…');
    if ($c === '') $c = 'ط¹ط§ظ…';
    if (!in_array($c, $cats)) $cats[] = $c;
}
// طھط­ظ‚ظ‚ ظ…ظ† ظˆط¬ظˆط¯ طµظˆط±ط© ط§ظ„ظ€ heroطŒ ط¥ظ† ظ„ظ… طھظƒظ† ظ…ظˆط¬ظˆط¯ط© ط§ط³طھط®ط¯ظ… طھط¯ط±ط¬ ظ„ظˆظ†ظٹ ط¨ط¯ظٹظ„
$hero_file_path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'hero-furniture.jpg';
$hero_style = '';
if (file_exists($hero_file_path)) {
    $hero_style = "background-image:url('../img/hero-furniture.jpg')";
} else {
    $hero_style = "background: linear-gradient(135deg,#667eea 0%,#764ba2 100%)";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ظ…طھط¬ط± SAYMON</title>
  <style>
    body{font-family:Tahoma, Arial, sans-serif;direction:rtl;margin:0;background:#f7f7f7;color:#222}
    .container{max-width:1100px;margin:24px auto;padding:0 16px}
    .hero{position:relative;color:#fff;display:flex;align-items:center;justify-content:center;text-align:center;padding:56px 20px;background-size:cover;background-position:center;border-radius:10px}
    .hero::after{content:'';position:absolute;inset:0;background:rgba(0,0,0,0.35);border-radius:10px}
    .hero .hero-content{position:relative;z-index:2}
    .hero h1{font-size:28px;margin:0 0 8px}
    .categories-row{display:flex;gap:12px;overflow-x:auto;padding:12px 0;margin:18px 0}
    .category-card{flex:0 0 auto;background:#fff;padding:8px 12px;border-radius:10px;box-shadow:0 3px 8px rgba(0,0,0,0.06);cursor:pointer}
    .category-card.active{outline:3px solid rgba(102,126,234,0.9)}
    .products-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
    .product-card{background:#fff;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.06);padding:12px;text-align:center}
    .product-card img{height:140px;width:100%;object-fit:cover;border-radius:8px;margin-bottom:10px}
    .product-name{font-weight:700;margin:8px 0}
    .product-price{color:#667eea;font-weight:700;margin-bottom:8px}
    .btn{background:#2d2d2d;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
    footer{margin:36px 0 60px;text-align:center;color:#777}
  </style>
</head>
<body>
  <div class="container">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
      <div>
        <a href="index.php" style="text-decoration:none;color:#222;font-weight:bold;font-size:20px">ظ…ظ†طµط© SAYMON</a>
      </div>
      <nav>
        <a href="owner-login.php" style="text-decoration:none;color:#667eea;font-weight:bold">ظ„ظˆط­ط© ط§ظ„طھط­ظƒظ…</a>
      </nav>
    </header>
    <section class="hero" style="<?= $hero_style ?>">
      <div class="hero-content">
        <h1>طھطµظ…ظٹظ… ظ…ظ†ط²ظ„ظƒ ط¨ط£ظ†ط§ظ‚ط© ظˆظپط®ط§ظ…ط©</h1>
        <p>طھطµظپط­ طھط´ظƒظٹظ„طھظ†ط§ ظ…ظ† ط§ظ„ط£ط«ط§ط« ظˆط§ظ„ط¯ظٹظƒظˆط±. ط§ط¶ط؛ط· ط¹ظ„ظ‰ ط§ظ„طھطµظ†ظٹظپ ظ„ظپظ„طھط±ط© ط§ظ„ظ…ظ†طھط¬ط§طھ.</p>
      </div>
    </section>

    <div id="categoriesSection">
      <div class="categories-row">
        <div class="category-card active" data-cat="all">ظƒظ„</div>
        <?php foreach ($cats as $c): ?>
          <div class="category-card" data-cat="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></div>
        <?php endforeach; ?>
      </div>
    </div>

    <section>
      <div class="products-grid" id="productsGrid">
        <?php if (count($products) === 0): ?>
          <div style="grid-column:1/-1;text-align:center;padding:40px;color:#999">ظ„ط§ طھظˆط¬ط¯ ظ…ظ†طھط¬ط§طھ ط­ط§ظ„ظٹط§ظ‹</div>
        <?php else: ?>
          <?php foreach ($products as $p): ?>
            <div class="product-card" data-cat="<?= htmlspecialchars($p['category'] ?? 'ط¹ط§ظ…') ?>">
              <?php if (!empty($p['image'])): ?>
                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
              <?php else: ?>
                <div style="height:140px;display:flex;align-items:center;justify-content:center;background:#f0f0f0;border-radius:8px">ًں“¦</div>
              <?php endif; ?>
              <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
              <div class="product-price"><?= number_format($p['price'],2) ?> ط¬.ظ…</div>
              <div style="margin:8px 0;color:#666;font-size:14px"><?= htmlspecialchars(mb_substr($p['description'] ?? '',0,80)) ?>...</div>
              <button class="btn" onclick="alert('طھظ…طھ ط¥ط¶ط§ظپط© ط§ظ„ظ…ظ†طھط¬ ط¥ظ„ظ‰ ط§ظ„ط³ظ„ط© (ظ†ظ…ظˆط°ط¬ظٹ)')">ًں›’ ط£ط¶ظپ ظ„ظ„ط³ظ„ط©</button>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <footer>ط¬ظ…ظٹط¹ ط§ظ„ط­ظ‚ظˆظ‚ ظ…ط­ظپظˆط¸ط© آ© <?= date('Y') ?> ظ…ظ†طµط© SAYMON</footer>
  </div>

  <script>
    // ظپظ„طھط±ط© ط¨ط³ظٹط·ط© ط¨ط§ظ„طھظپط§ط¹ظ„ ظ…ط¹ ط§ظ„ظƒط§ط±طھظ…
    document.querySelectorAll('.category-card').forEach(card=>{
      card.addEventListener('click',function(){
        document.querySelectorAll('.category-card').forEach(c=>c.classList.remove('active'));
        this.classList.add('active');
        const cat = this.getAttribute('data-cat');
        document.querySelectorAll('.product-card').forEach(pc=>{
          if (cat === 'all') { pc.style.display = ''; return; }
          pc.style.display = (pc.getAttribute('data-cat') === cat) ? '' : 'none';
        });
      });
    });
  </script>
</body>
</html>
