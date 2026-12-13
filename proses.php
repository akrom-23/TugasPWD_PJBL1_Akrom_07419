<?php
require_once "koneksi.php";

// Memastikan metode pengiriman POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

// Mengambil data formulir
$nama  = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// Memeriksa tipe data
if (!is_string($nama) || !is_string($email) || !is_string($pesan)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// Membersihkan spasi
$nama  = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// Validasi data
$errors = [];

if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}

if (
    mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false
) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}

if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}

// Menyimpan data menggunakan PDO
if (!$errors) {
    try {
        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $sql = "INSERT INTO buku_tamu (nama, email, pesan)
                VALUES (:nama, :email, :pesan)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nama"  => $nama,
            ":email" => $email,
            ":pesan" => $pesan
        ]);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        $errors[] = "Gagal menyimpan data ke database.";
    }
} else {
    http_response_code(422);
}

// Menampilkan data dengan aman
function aman($teks) {
    return htmlspecialchars(
        $teks,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Respons Buku Tamu</title>

<style>

/* RESET */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BACKGROUND EMERALD AURORA */

body {
    min-height: 100vh;
    font-family: "Segoe UI", Arial, sans-serif;
    color: white;

    background: linear-gradient(
        -45deg,
        #010e09,
        #022c22,
        #064e3b,
        #031b14
    );

    background-size: 400% 400%;
    animation: aurora 12s ease infinite;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 30px 20px;
    overflow-x: hidden;
}

@keyframes aurora {
    0%, 100% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }
}

/* CAHAYA AURORA */

.light {
    position: fixed;
    width: 400px;
    height: 400px;

    background: #10b981;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.25;

    pointer-events: none;
    animation: floating 8s ease-in-out infinite;
}

.light-one {
    top: -100px;
    left: -80px;
}

.light-two {
    bottom: -100px;
    right: -80px;
    animation-delay: -4s;
}

@keyframes floating {
    0%, 100% {
        transform: translate(0, 0);
    }

    50% {
        transform: translate(35px, -50px);
    }
}

/* KARTU GLASSMORPHISM */

.card {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 520px;
    padding: 35px;

    background: rgba(6, 45, 34, 0.80);
    backdrop-filter: blur(25px);

    border: 1px solid rgba(52, 211, 153, 0.35);
    border-radius: 28px;

    box-shadow:
        0 25px 70px rgba(0, 0, 0, 0.5),
        0 0 60px rgba(16, 185, 129, 0.25);

    text-align: center;
    animation: entrance 1s ease both;
}

@keyframes entrance {
    from {
        opacity: 0;
        transform: translateY(45px) scale(0.88);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ANIMASI CINCIN ENERGI */

.icon-area {
    position: relative;

    width: 155px;
    height: 155px;

    margin: 0 auto 25px;

    display: grid;
    place-items: center;
}

.energy-ring {
    position: absolute;
    inset: 0;

    border: 2px dashed #34d39980;
    border-radius: 50%;

    animation: rotateRing 8s linear infinite;
}

.energy-ring::before,
.energy-ring::after {
    content: "";
    position: absolute;
    left: 50%;

    width: 10px;
    height: 10px;

    background: #a7f3d0;
    border-radius: 50%;

    box-shadow:
        0 0 15px #34d399,
        0 0 25px #10b981;
}

.energy-ring::before {
    top: -5px;
}

.energy-ring::after {
    bottom: -5px;
}

@keyframes rotateRing {
    to {
        transform: rotate(360deg);
    }
}

/* GELOMBANG ENERGI */

.pulse-ring {
    position: absolute;
    inset: 16px;

    border: 1px solid #34d399;
    border-radius: 50%;

    animation: pulse 3s ease-out infinite;
}

.pulse-ring.second {
    animation-delay: 1.5s;
}

@keyframes pulse {
    from {
        transform: scale(0.8);
        opacity: 0.9;
    }

    to {
        transform: scale(1.45);
        opacity: 0;
    }
}

/* ANIMASI CENTANG */

.success-icon {
    position: relative;

    width: 105px;
    height: 105px;

    display: grid;
    place-items: center;

    border: 2px solid #34d399;
    border-radius: 50%;

    background: radial-gradient(
        circle, #065f46, #022c22
    );

    box-shadow:
        0 0 30px #10b98160,
        inset 0 0 25px #10b98130;
}

.success-icon svg {
    width: 75px;
    height: 75px;
}

.success-icon path {
    fill: none;
    stroke: #a7f3d0;
    stroke-width: 6;
    stroke-linecap: round;
    stroke-linejoin: round;

    stroke-dasharray: 100;
    stroke-dashoffset: 100;

    animation: drawCheck 1.2s 0.4s forwards;
}

@keyframes drawCheck {
    to {
        stroke-dashoffset: 0;
    }
}

/* PARTIKEL BINTANG BERCAHAYA */

.particles {
    position: fixed;
    inset: 0;

    pointer-events: none;
    overflow: hidden;
}

.particles span {
    position: absolute;

    left: var(--x);
    top: var(--y);

    width: var(--size);
    height: var(--size);

    background: var(--color);
    border-radius: 50%;

    box-shadow: 0 0 15px var(--color);

    animation: sparkle var(--duration)
        ease-in-out var(--delay) infinite;
}

@keyframes sparkle {
    0%, 100% {
        opacity: 0.1;
        transform: translateY(0) scale(0.5);
    }

    50% {
        opacity: 1;
        transform: translateY(-35px) scale(1.2);
    }
}

/* JUDUL KEBERHASILAN */

.subtitle {
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 4px;
    color: #6ee7b7;

    animation: reveal 0.8s 0.4s both;
}

h1 {
    margin: 12px 0;
    font-size: 29px;
    font-weight: 800;

    animation: reveal 0.8s 0.6s both;
}

.description {
    font-size: 14px;
    line-height: 1.8;
    color: #a7f3d0;

    animation: reveal 0.8s 0.8s both;
}

@keyframes reveal {
    from {
        opacity: 0;
        transform: translateY(18px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* DETAIL PENGIRIMAN */

.data-box {
    margin-top: 25px;
    padding: 22px;

    background: rgba(1, 20, 14, 0.65);
    border: 1px solid #34d39930;
    border-radius: 16px;

    text-align: left;

    animation: reveal 0.8s 1s both;
}

.detail-title {
    display: flex;
    align-items: center;
    gap: 10px;

    font-size: 17px;
    font-weight: 700;
    color: #a7f3d0;

    margin-bottom: 22px;
    padding-bottom: 14px;

    border-bottom: 1px solid #34d39940;

    text-shadow: 0 0 15px #10b98150;
}

.detail-title svg {
    width: 21px;
    height: 21px;
    stroke: #6ee7b7;
    fill: none;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.data-item {
    margin-bottom: 18px;
    padding-bottom: 15px;

    border-bottom: 1px solid #34d39920;
}

.data-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.data-label {
    display: block;
    margin-bottom: 6px;

    font-size: 11px;
    color: #6ee7b7;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.data-value {
    font-size: 14px;
    line-height: 1.7;
    color: white;

    overflow-wrap: anywhere;
    white-space: pre-wrap;
}

/* TOMBOL KEMBALI */

.btn {
    display: block;
    position: relative;
    overflow: hidden;

    width: 100%;
    margin-top: 25px;
    padding: 16px;

    background: linear-gradient(
        135deg, #059669, #047857
    );

    border: 1px solid #34d39960;
    border-radius: 13px;

    color: white;
    text-decoration: none;

    font-size: 14px;
    font-weight: bold;

    box-shadow: 0 5px 25px #10b98140;
    transition: 0.3s ease;
}

.btn:hover {
    transform: translateY(-4px);

    box-shadow:
        0 10px 35px #10b98180,
        0 0 20px #34d39940;
}

.btn:active {
    transform: scale(0.97);
}

/* ANIMASI KILAUAN TOMBOL */

.btn::before {
    content: "";

    position: absolute;
    top: 0;
    left: -100%;

    width: 60%;
    height: 100%;

    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.35),
        transparent
    );

    transform: skewX(-25deg);
    animation: shine 4s infinite;
}

@keyframes shine {
    0% {
        left: -100%;
    }

    50%, 100% {
        left: 150%;
    }
}

/* FOOTER */

.footer {
    margin-top: 22px;
    font-size: 11px;
    color: #6ee7b7;
}

/* TAMPILAN ERROR */

.error-icon {
    width: 85px;
    height: 85px;

    display: grid;
    place-items: center;

    margin: 0 auto 20px;

    border-radius: 50%;
    background: #450a0a;
    border: 2px solid #ef4444;

    color: #fca5a5;
    font-size: 40px;
}

.error-list {
    margin-top: 20px;
    padding: 20px 35px;

    text-align: left;
    color: #fecaca;
    background: #450a0a;

    border: 1px solid #ef4444;
    border-radius: 12px;
}

.error-list li {
    margin-bottom: 10px;
}

.error-list li:last-child {
    margin-bottom: 0;
}

/* RESPONSIVE MOBILE */

@media (max-width: 480px) {
    .card {
        padding: 25px;
    }

    h1 {
        font-size: 24px;
    }

    .icon-area {
        transform: scale(0.9);
    }

    .data-box {
        padding: 18px;
    }
}

/* AKSESIBILITAS ANIMASI */

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
    }

    .success-icon path {
        stroke-dashoffset: 0;
    }

    .particles,
    .pulse-ring {
        display: none;
    }
}

</style>
</head>

<body>

<!-- CAHAYA BACKGROUND -->

<div class="light light-one"></div>
<div class="light light-two"></div>

<?php if (!$errors): ?>

<!-- PARTIKEL BINTANG TANPA JAVASCRIPT -->

<div class="particles" aria-hidden="true">

<?php
$warna = [
    "#34d399",
    "#6ee7b7",
    "#10b981",
    "#a7f3d0",
    "#facc15",
    "#ffffff"
];

for ($i = 0; $i < 70; $i++) {

    $x = rand(0, 100);
    $y = rand(0, 100);
    $size = rand(2, 6);
    $duration = rand(30, 70) / 10;
    $delay = rand(0, 50) / 10;
    $color = $warna[array_rand($warna)];

    echo "<span style='
        --x: {$x}%;
        --y: {$y}%;
        --size: {$size}px;
        --duration: {$duration}s;
        --delay: {$delay}s;
        --color: {$color};
    '></span>";
}
?>

</div>

<main class="card">

    <!-- ANIMASI CENTANG DAN CINCIN ENERGI -->

    <div class="icon-area" aria-hidden="true">

        <div class="energy-ring"></div>

        <div class="pulse-ring"></div>
        <div class="pulse-ring second"></div>

        <div class="success-icon">

            <svg viewBox="0 0 100 100">
                <path d="M25 50 L43 68 L78 30"/>
            </svg>

        </div>

    </div>

    <div class="subtitle">
        SUBMISSION COMPLETE
    </div>

    <h1>Data Berhasil Disimpan!</h1>

    <p class="description">
        Terima kasih telah mengisi buku tamu.
        Informasi Anda telah berhasil disimpan.
    </p>

    <!-- DETAIL PENGIRIMAN DATA -->

    <div class="data-box">

        <h2 class="detail-title">

            <svg viewBox="0 0 24 24"
                 aria-hidden="true">
                <rect x="5" y="4" width="14"
                      height="17" rx="2"/>
                <rect x="9" y="2" width="6"
                      height="4" rx="1"/>
                <path d="M9 12l2 2 4-4"/>
                <path d="M9 17h6"/>
            </svg>

            Detail Pengiriman

        </h2>

        <div class="data-item">

            <span class="data-label">
                Nama Lengkap
            </span>

            <div class="data-value"><?= aman($nama) ?></div>

        </div>

        <div class="data-item">

            <span class="data-label">
                Alamat Email
            </span>

            <div class="data-value"><?= aman($email) ?></div>

        </div>

        <div class="data-item">

            <span class="data-label">
                Pesan
            </span>

            <div class="data-value"><?= aman($pesan) ?></div>

        </div>

    </div>

    <a href="index.php" class="btn">
        &larr; Kembali ke Form
    </a>

    <div class="footer">
        &#10003; Data berhasil tersimpan ke database
    </div>

</main>

<?php else: ?>

<!-- HALAMAN JIKA PENGIRIMAN GAGAL -->

<main class="card">

    <div class="error-icon">!</div>

    <h1>Pengiriman Gagal</h1>

    <p class="description">
        Terjadi kendala saat memproses pengiriman.
    </p>

    <ul class="error-list">

        <?php foreach ($errors as $error): ?>

            <li><?= aman($error) ?></li>

        <?php endforeach; ?>

    </ul>

    <a href="index.php" class="btn">
        &larr; Kembali ke Form
    </a>

</main>

<?php endif; ?>

</body>
</html>