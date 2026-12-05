<?php
$error = null;
$subtotal = null;
$barang = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $barang = trim($_POST["barang"] ?? "");
    $hargaInput = trim($_POST["harga"] ?? "");
    $jumlahInput = trim($_POST["jumlah"] ?? "");

    if (
        $barang === "" ||
        !is_numeric($hargaInput) ||
        !ctype_digit($jumlahInput) ||
        (float) $hargaInput < 0 ||
        (int) $jumlahInput < 1
    ) {
        $error = "Periksa kembali nama barang, harga, dan jumlah.";
    } else {
        $harga = (float) $hargaInput;
        $jumlah = (int) $jumlahInput;
        $subtotal = $harga * $jumlah;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Transaksi Barang - Latihan 7</title>
</head>

<body>
    <form method="POST" action="">
        <label>Nama barang
            <input name="barang" type="text" value="<?php echo htmlspecialchars($barang, ENT_QUOTES, "UTF-8"); ?>"
                required>
        </label>
        <label>Harga
            <input name="harga" type="number" min="0" step="0.01" required>
        </label>
        <label>Jumlah
            <input name="jumlah" type="number" min="1" step="1" required>
        </label>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($error !== null) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    } elseif ($subtotal !== null) {
        echo "<p>Barang: " . htmlspecialchars($barang, ENT_QUOTES, "UTF-8") . "</p>";
        echo "<p>Subtotal: Rp" . number_format($subtotal, 0, ",", ".") . "</p>";
    }
    ?>
</body>

</html>