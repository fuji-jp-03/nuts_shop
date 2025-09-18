<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ログインしていれば true
$loggedin = isset($_SESSION['customer']);
$customer_name = $loggedin ? $_SESSION['customer']['name'] : '';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ナッツショップ</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">ナッツショップ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="product.php">商品一覧</a></li>
        <li class="nav-item"><a class="nav-link" href="favorite-show.php">お気に入り</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="history.php">購入履歴</a></li>
            <li><a class="dropdown-item" href="cart-show.php">カート</a></li>
            <li><a class="dropdown-item" href="purchase-input.php">購入</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="login-input.php">ログイン</a></li>
            <li><a class="dropdown-item" href="logout-input.php">ログアウト</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="customer-input.php">会員登録</a></li>
      </ul>

      <div class="d-flex pe-2"><?=$loggedin ? $_SESSION['customer']['name'].'さん' : '' ?></div>

      <form class="d-flex" role="search" action="product.php">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="keyword">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<!-- Bootstrap JS（Popper含む） -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ハンバーガーリンククリックでメニューを閉じる処理 -->
<script>
document.querySelectorAll('.navbar-nav .nav-link').forEach(function(link) {
  link.addEventListener('click', function() {
    const navbarCollapse = document.querySelector('.navbar-collapse');
    if (navbarCollapse.classList.contains('show')) {
      // BootstrapのCollapseを使って閉じる
      new bootstrap.Collapse(navbarCollapse).hide();
    }
  });
});
</script>

</body>
</html>
