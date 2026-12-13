<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Kampus</title>

    <link rel="stylesheet" href="/minggu11/css/style.css?v=3">
</head>
<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <main class="container">

        <header class="header">
            <div class="logo">
                <!-- Logo website -->
                <svg viewBox="0 0 24 24" width="40" height="40"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 5.5C4 4.67 4.67 4 5.5 4H19V18H5.5C4.67 18 4 18.67 4 19.5V5.5Z"
                          stroke="currentColor" stroke-width="1.5"/>
                    <path d="M4 19.5C4 18.67 4.67 18 5.5 18H19"
                          stroke="currentColor" stroke-width="1.5"/>
                    <path d="M8 8H15M8 11H15"
                          stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round"/>
                </svg>
            </div>

            <p class="subtitle">DIGITAL GUESTBOOK</p>

            <h1>Buku Tamu Kampus</h1>

            <p class="description">
                Silakan isi buku tamu berikut untuk menyampaikan
                pesan, kesan, maupun informasi.
            </p>
        </header>

        <section class="form-card">

            <form action="proses.php" method="post">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="contoh@email.com"
                        maxlength="120"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea
                        id="pesan"
                        name="pesan"
                        rows="5"
                        placeholder="Tuliskan pesan kamu di sini..."
                        maxlength="500"
                        required
                    ></textarea>
                </div>

                <button type="submit" id="kirim">
                    Kirim Pesan
                </button>

            </form>

            <p class="info">
                Data yang dikirim akan disimpan ke dalam database.
            </p>

        </section>

    </main>

</body>
</html>
