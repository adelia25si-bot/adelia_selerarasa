
<!DOCTYPE html>
<html>
<head>
    <title>Atur Ulang Password</title>
</head>
<body>
    <h2>Halo, {{ $userName }}!</h2>

    <p>Terima kasih sudah mendaftar di Selera Rasa.</p>

    <p>Untuk mengatur password akun kamu, silakan klik tombol berikut:</p>

    <a href="{{ $resetUrl }}"
       style="background-color: #8B4513; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px;">
        Atur Ulang Password
    </a>

    <p>Jika kamu tidak merasa melakukan pendaftaran, abaikan email ini.</p>

    <p>Salam,<br>Tim Selera Rasa</p>
</body>
</html>
