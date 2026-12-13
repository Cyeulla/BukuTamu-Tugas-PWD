<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama  = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

if (!is_string($nama) || !is_string($email) ||
    !is_string($pesan)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$nama  = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// Kumpulkan semua pesan error
$errors = [];

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
} elseif (!preg_match('/^[\p{L}][\p{L} .\'\-]*$/u', $nama)) {
    $errors[] = "Nama hanya boleh berisi huruf dan spasi. "
              . "Angka tidak diperbolehkan (contoh benar: Fiza).";
}

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email tidak valid.";
}

if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
} elseif (mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

$valid = count($errors) === 0;
if (!$valid) {
    http_response_code(400);
}

function e(string $teks): string {
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Respons Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($valid): ?>
    <h1>Data berhasil diterima</h1>
    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <h2>Pesan</h2>
    <p class="pesan"><?= e($pesan) ?></p>
    <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
<?php else: ?>
    <h1>Data belum valid</h1>
    <div class="error" role="alert">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
    <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>
