<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f6fa;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            text-decoration: none;
            color: #000;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<h1>Home Page</h1>
<p>Selamat datang di CodeIgniter 4</p>

<div class="container">
    <a href="/routing" class="card">
        <h3>Routing</h3>
        <p>Mengatur URL agar terhubung ke controller.</p>
    </a>

    <a href="/controller" class="card">
        <h3>Controller</h3>
        <p>Menampilkan data dari controller.</p>
    </a>

    <a href="/view" class="card">
        <h3>View</h3>
        <p>Menampilkan halaman view biasa.</p>
    </a>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Berita</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
        }

        h1 {
            text-align: center;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        .card h3 {
            margin: 0 0 10px;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<h1>Portal Berita Kampus</h1>

<div class="container">

    <?php for($i=1; $i<=5; $i++): ?>
    <div class="card">
        <img src="https://picsum.photos/400/200?random=<?= $i ?>" alt="Berita">

        <div class="card-body">
            <h3>Judul Berita <?= $i ?></h3>
            <p>
                Ini adalah ringkasan singkat berita ke-<?= $i ?>.
                Berisi informasi terbaru seputar kegiatan kampus.
            </p>
            <a href="#" class="btn">Baca Selengkapnya</a>
        </div>
    </div>
    <?php endfor; ?>

</div>

</body>
</html>