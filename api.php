<?php

define('API_KEY', "7544167548:AAEXkU-r64OCbbpT-Ey7XeCuYaS4s7Zgp_I");
define('AdminID', 6176109572);

function bot($method, $data)
{
    $url = "https://api.telegram.org/bot" . API_KEY . "/" . $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // ✅ to‘g‘risi $data
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch); // 🔒 har doim yopish kerak
    if ($res) {
        return json_decode($res);
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phoneNumber = htmlspecialchars($_POST['phone_number']);
    $email = htmlspecialchars($_POST['email']);
    $fullName = htmlspecialchars($_POST['full_name']);
    
    $text = "🌍✈️ *Yangi bog‘lanish so‘rovi!*\n\n"
          . "📌 *Foydalanuvchi quyidagi ma’lumotlarni qoldirdi:*\n\n"
          . "👤 *Ism:* $fullName\n"
          . "📧 *Email:* $email\n"
          . "📱 *Telefon:* $phoneNumber\n\n"
          . "🧳 Sayohat xizmatlariga qiziqmoqda.\n"
          . "📥 Iltimos, aloqaga chiqing va kerakli ma'lumotlarni taqdim eting.";

    bot('sendMessage', [
        'chat_id' => AdminID,
        'text' => $text,
        'parse_mode' => 'Markdown'
    ]);
}
?>
