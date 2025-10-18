<?php
date_default_timezone_set('Europe/Istanbul');

// Gelen veriler
$isim = htmlspecialchars(trim($_POST['isim']));
$mesaj = htmlspecialchars(trim($_POST['mesaj'] ?? ''));
$ip = $_SERVER['REMOTE_ADDR'];
$zaman = date("Y-m-d H:i:s");

// Veritabanına kaydet
$pdo = new PDO("mysql:host=localhost;dbname=arkteche_bildir;charset=utf8mb4", "arkteche_bildir", "Efecan755.");
$pdo->prepare("INSERT INTO bildirim_log (isim, mesaj, ip_adresi, zaman) VALUES (?, ?, ?, ?)")
    ->execute([$isim, $mesaj, $ip, $zaman]);

// Telegram gönderimi
$telegram_token = "7924478139:AAH7bcl-Bee5x2lNHDdQqNEBJbbvtrf4UGo";
$telegram_chat_id = "1179445961";
$telegram_msg = "💌 <b>Yeni Bildirim!</b>\n\n" .
                "👤 <b>İsim:</b> <i>$isim</i>\n" .
                "📝 <b>Mesaj:</b> <i>" . ($mesaj ?: "—") . "</i>\n" .
                "🌍 <b>IP:</b> <i>$ip</i>\n" .
                "🕒 <b>Zaman:</b> <i>$zaman</i>\n\n" .
                "❤️ Biri sana yazdı!";
file_get_contents("https://api.telegram.org/bot$telegram_token/sendMessage?" .
    http_build_query([
        'chat_id' => $telegram_chat_id,
        'text' => $telegram_msg,
        'parse_mode' => 'HTML'
    ])
);

// E-posta
$mail_to = "support@efecan.xyz";
$mail_subject = "📩 Yeni Bildirim: $isim";
$mail_body = "Yeni bir ziyaretçi formu doldurdu:\n\n" .
             "İsim: $isim\n" .
             "Mesaj: $mesaj\n" .
             "IP: $ip\n" .
             "Zaman: $zaman\n";
@mail($mail_to, $mail_subject, $mail_body);

// Yönlendir (önce hiç çıktı olmamalı!)
header("Location: index.html?success=1");
exit;
