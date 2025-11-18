<form method="post">
    Jumlah jam kerja/minggu: <input type="text" name="jam">
    <input type="submit" value="Hitung">
</form>

<?php
if (isset($_POST['jam'])) {
    $jam = $_POST['jam'];

    $upah_normal = 2000;
    $upah_lembur = 3000;

    if ($jam > 48) {
        $jam_normal = 48;
        $jam_lembur = $jam - 48;
    } else {
        $jam_normal = $jam;
        $jam_lembur = 0;
    }

    $total = ($jam_normal * $upah_normal) + ($jam_lembur * $upah_lembur);

    echo "Jam normal: $jam_normal<br>";
    echo "Jam lembur: $jam_lembur<br>";
    echo "Total gaji: Rp " . number_format($total, 0, ',', '.');
}
?>