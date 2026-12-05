<?php
function hitungDiskon(float $harga, float $persen): float
{
    $potongan = $harga * ($persen / 100);
    return $harga - $potongan;
}

function hitungLuasPersegiPanjang(float $panjang, float $lebar): float
{
    return $panjang * $lebar;
}

function cekKelulusan(float $nilai, float $batasLulus = 75.0): string
{
    return $nilai >= $batasLulus ? "Lulus" : "Tidak Lulus";
}

function formatRupiah(float $nominal): string
{
    return "Rp" . number_format($nominal, 0, ",", ".");
}

$hargaAkhir = hitungDiskon(150000, 10);
$luas = hitungLuasPersegiPanjang(8, 4);
$statusLulus = cekKelulusan(78.5);

echo "Harga setelah diskon: " . formatRupiah($hargaAkhir) . "<br>";
echo "Luas persegi panjang (8 x 4): " . $luas . "<br>";
echo "Status kelulusan (nilai 78.5): " . $statusLulus;
?>