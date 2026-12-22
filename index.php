<?php
require __DIR__ . '/baglan.php';
$sql = "SELECT k.id, k.ad AS kitap_adi, k.yil, y.ad AS yazar_adi,
        o.id AS aktif_odunc_id, o.uye_adi
        FROM kitaplar k
        JOIN yazarlar y ON y.id = k.yazar_id
        LEFT JOIN oduncler o ON o.kitap_id = k.id AND o.iade_tarihi IS NULL
        ORDER BY k.id ASC";
$kitaplar = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Kütüphane Uygulaması</title>
<style>.rozet{background:#b91c1c;color:#fff;padding:2px 8px;border-radius:999px;font-size:12px;}</style></head><body>
<h1>Kütüphane Kitap Listesi</h1>
<table border="1" cellpadding="8">
  <tr><th>Kitap</th><th>Yazar</th><th>Yıl</th><th>Durum</th><th>İşlem</th></tr>
  <?php foreach ($kitaplar as $k): ?>
    <tr>
      <td><?= e($k['kitap_adi']) ?></td>
      <td><?= e($k['yazar_adi']) ?></td>
      <td><?= (int)$k['yil'] ?></td>
      <td><?php if ($k['aktif_odunc_id']): ?><span class="rozet">Ödünçte</span> (<?= e($k['uye_adi']) ?>)<?php else: ?>Müsait<?php endif; ?></td>
      <td>
        <?php if ($k['aktif_odunc_id']): ?>
          <form action="odunc.php" method="POST">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="islem" value="iade">
            <input type="hidden" name="odunc_id" value="<?= (int)$k['aktif_odunc_id'] ?>">
            <button type="submit">İade Al</button>
          </form>
        <?php else: ?>
          <form action="odunc.php" method="POST">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="islem" value="ver">
            <input type="hidden" name="kitap_id" value="<?= (int)$k['id'] ?>">
            <input name="uye_adi" required placeholder="Üye adı">
            <button type="submit">Ödünç Ver</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table></body></html>
