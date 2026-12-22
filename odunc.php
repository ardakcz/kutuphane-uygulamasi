<?php
require __DIR__ . '/baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol($_POST['csrf'] ?? null);
    if (($_POST['islem'] ?? '') === 'ver') {
        $stmt = $pdo->prepare('INSERT INTO oduncler (kitap_id, uye_adi, alis_tarihi) VALUES (?, ?, CURDATE())');
        $stmt->execute([(int)$_POST['kitap_id'], trim($_POST['uye_adi'])]);
    } elseif (($_POST['islem'] ?? '') === 'iade') {
        $stmt = $pdo->prepare('UPDATE oduncler SET iade_tarihi = CURDATE() WHERE id = ?');
        $stmt->execute([(int)$_POST['odunc_id']]);
    }
}
header('Location: index.php'); exit;
