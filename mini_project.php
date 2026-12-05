<?php
$data = null;
$error = [];
$old = [
    "nama" => "",
    "nim" => "",
    "prodi" => "",
    "semester" => "",
    "email" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["nama"] = trim($_POST["nama"] ?? "");
    $old["nim"] = trim($_POST["nim"] ?? "");
    $old["prodi"] = trim($_POST["prodi"] ?? "");
    $old["semester"] = trim($_POST["semester"] ?? "");
    $old["email"] = trim($_POST["email"] ?? "");

    if ($old["nama"] === "") {
        $error[] = "Nama wajib diisi.";
    }

    if ($old["nim"] === "") {
        $error[] = "NIM wajib diisi.";
    } elseif (!ctype_digit($old["nim"]) || strlen($old["nim"]) < 8 || strlen($old["nim"]) > 12) {
        $error[] = "NIM harus berupa angka dengan panjang 8 sampai 12 digit.";
    }

    if ($old["prodi"] === "") {
        $error[] = "Program studi wajib diisi.";
    }

    if (!ctype_digit($old["semester"]) || (int) $old["semester"] < 1 || (int) $old["semester"] > 14) {
        $error[] = "Semester harus berupa angka bulat antara 1 dan 14.";
    }

    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $error[] = "Format email tidak valid.";
    }

    if (empty($error)) {
        $data = [
            "nama" => $old["nama"],
            "nim" => $old["nim"],
            "prodi" => $old["prodi"],
            "semester" => (int) $old["semester"],
            "email" => $old["email"]
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Mini Project - Formulir Data Mahasiswa</title>
</head>

<body>
    <h2>Formulir Data Mahasiswa</h2>

    <form method="POST" action="">
        <div>
            <label for="nama">Nama Lengkap:</label><br>
            <input id="nama" name="nama" type="text"
                value="<?php echo htmlspecialchars($old["nama"], ENT_QUOTES, "UTF-8"); ?>" required>
        </div>
        <br>
        <div>
            <label for="nim">NIM (8–12 digit angka):</label><br>
            <input id="nim" name="nim" type="text"
                value="<?php echo htmlspecialchars($old["nim"], ENT_QUOTES, "UTF-8"); ?>" required>
        </div>
        <br>
        <div>
            <label for="prodi">Program Studi:</label><br>
            <input id="prodi" name="prodi" type="text"
                value="<?php echo htmlspecialchars($old["prodi"], ENT_QUOTES, "UTF-8"); ?>" required>
        </div>
        <br>
        <div>
            <label for="semester">Semester (1–14):</label><br>
            <input id="semester" name="semester" type="number" min="1" max="14"
                value="<?php echo htmlspecialchars($old["semester"], ENT_QUOTES, "UTF-8"); ?>" required>
        </div>
        <br>
        <div>
            <label for="email">Email:</label><br>
            <input id="email" name="email" type="email"
                value="<?php echo htmlspecialchars($old["email"], ENT_QUOTES, "UTF-8"); ?>" required>
        </div>
        <br>
        <button type="submit">Kirim Data</button>
        <button type="reset">Reset</button>
    </form>

    <?php if (!empty($error)): ?>
        <h3>Terjadi Kesalahan Validasi:</h3>
        <ul>
            <?php foreach ($error as $pesan): ?>
                <li><?php echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($data !== null): ?>
        <h3>Ringkasan Data Mahasiswa</h3>
        <ul>
            <li><strong>Nama:</strong> <?php echo htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8"); ?></li>
            <li><strong>NIM:</strong> <?php echo htmlspecialchars($data["nim"], ENT_QUOTES, "UTF-8"); ?></li>
            <li><strong>Program Studi:</strong> <?php echo htmlspecialchars($data["prodi"], ENT_QUOTES, "UTF-8"); ?></li>
            <li><strong>Semester:</strong> <?php echo $data["semester"]; ?></li>
            <li><strong>Email:</strong> <?php echo htmlspecialchars($data["email"], ENT_QUOTES, "UTF-8"); ?></li>
        </ul>
    <?php endif; ?>
</body>

</html>