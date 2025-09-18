<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=fuji;charset=utf8',
        'fuji',
        '19890327Fujifuji!'
    );
    // エラー時に例外を投げる設定
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // 接続失敗時のメッセージ
    echo 'データベース接続失敗: ' . $e->getMessage();
    exit;
}
?>