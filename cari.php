<?php
$daftarNama = [
    "Arka Pratama",
    "Alya Rahma",
    "Bima Saputra",
    "Citra Lestari",
    "Doni Kurniawan",
    "Nadia Putri"
];

$kata = "";
$hasilPencarian = [];

if (isset($_GET["kata"])) {
    $kata = trim($_GET["kata"]);
    if ($kata !== "") {
        foreach ($daftarNama as $orang) {
            if (stripos($orang, $kata) !== false) {
                $hasilPencarian[] = $orang;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pencarian GET</title>
</head>

<body>
    <form method="GET" action="">
        <label for="kata">Kata kunci:</label>
        <input id="kata" name="kata" type="text" value="<?php echo htmlspecialchars($kata, ENT_QUOTES, "UTF-8"); ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if (isset($_GET["kata"])): ?>
        <p>Kata kunci: <?php echo htmlspecialchars($kata, ENT_QUOTES, "UTF-8"); ?></p>
        <?php if ($kata === ""): ?>
            <p>Masukkan kata kunci untuk mencari nama.</p>
        <?php elseif (count($hasilPencarian) > 0): ?>
            <ul>
                <?php foreach ($hasilPencarian as $item): ?>
                    <li><?php echo htmlspecialchars($item, ENT_QUOTES, "UTF-8"); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Nama tidak ditemukan.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>