<?php
$pdo = new PDO("mysql:host=localhost;dbname=site_db;charset=utf8", "kullanici", "sifre");
$veriler = $pdo->query("SELECT * FROM bildirim_log ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>📊 Bildirim Paneli</title>
  <style>
    body { font-family: Arial; background: #f0f0f0; padding: 20px; }
    table { border-collapse: collapse; width: 100%; background: white; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background: #ff69b4; color: white; }
  </style>
</head>
<body>
  <h2>📬 Gelen Bildirimler</h2>
  <table>
    <tr><th>#</th><th>İsim</th><th>Mesaj</th><th>IP</th><th>Zaman</th></tr>
    <?php foreach ($veriler as $row): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['isim']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['mesaj'])) ?></td>
      <td><?= $row['ip_adresi'] ?></td>
      <td><?= $row['zaman'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
