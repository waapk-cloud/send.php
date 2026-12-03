<?php
// 1. Panggil daftar kontak
include 'kontak.php';

// 2. Masukkan Token & Phone Number ID terbaru dari halaman API Setup
$token = 'EAAbySK6utmsBTFYHhw9BryvagRZBjXyixIXJc7c85A6M8EYHMYBZCJ0LZCxXTJGvZAe3hcf2T382rJi5P5IZCRaoBCLwJLO2KlGIomazGtYQpHhecU2CezoxGQvA4XeabNIXtS582yjF4zzOgQDZB7FPiCuZBZClYIHA1jIFoXmKXTD9ZAweXPFQWTIAc4JsDUPu5ZBYUmlEvp7xrP6r9TAQCoocx1e6KGdp0nlpRQEZBeqRZBmO68bBKfPIQqYeqDGDSvLqdIyvoxCpxraKqO96k55CIU2ZBXSYTq2Xy3NZA7YQEZD';
$phone_number_id = '1427679550438011';

$url = "https://graph.facebook.com/v21.0/{$phone_number_id}/messages";

$success_count = 0;
$failed_count = 0;

echo "<h2>🚀 Waapk - Laporan Pengiriman WhatsApp</h2>";
echo "<p>Memproses pengiriman pesan template <b>hello_world</b> melalui Waapk...</p><hr>";

foreach ($contacts as $index => $phone) {
    $nomor_urut = $index + 1;
    
    // Pastikan format nomor hanya angka (contoh: 6281376841694)
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);

    $data = [
        "messaging_product" => "whatsapp",
        "to" => $clean_phone,
        "type" => "template",
        "template" => [
            "name" => "hello_world", // Pastikan tertulis hello_world (bukan hello_word)
            "language" => [
                "code" => "en_US"
            ]
        ]
    ];

    $headers = [
        "Authorization: Bearer " . $token,
        "Content-Type: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Tambahan agar tidak terblokir SSL di hosting gratis
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200 || $http_code == 201) {
        $success_count++;
        echo "<div style='color:green; margin-bottom:10px;'>[#$nomor_urut] <b>Berhasil</b> ke nomor $clean_phone</div>";
    } else {
        $failed_count++;
        echo "<div style='color:red; margin-bottom:10px;'>[#$nomor_urut] <b>Gagal</b> ke nomor $clean_phone. Detail:<br><code>" . htmlspecialchars($response) . "</code></div>";
    }
}

echo "<hr><h3>📊 Ringkasan Waapk: Berhasil terkirim: $success_count | Gagal: $failed_count</h3>";
?>
