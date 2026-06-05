<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
</head>
<body>
    <nav>
        <a href="/" class="active">Home</a>
        <a href="/about">About</a>
    </nav>

    <div class="container">
        <h1>Selamat Datang di WEB SERVER ZAKIAH </h1>
        <p>Ini adalah halaman utama (bebas kreasi) untuk menampilkan projek atau sesuatu yang menarik yang sedang dikembangkan.</p>
        
        <button id="btnAlert" class="btn">Klik Saya!</button>
    </div>

    <script src="{{ asset('JS/style.js') }}"></script>
</body>
</html>

