<form method="post">
    Jumlah jam kerja per minggu:
    <input type="text" name="jam"><br><br>

    Pilih golongan:
    <select name="gol">
        <option value="A">A - Rp 4.000</option>
        <option value="B">B - Rp 5.000</option>
        <option value="C">C - Rp 6.000</option>
        <option value="D">D - Rp 7.500</option>
    </select>

    <br><br>
    <input type="submit" value="Hitung Gaji">
</form>

<?php
if (isset($_POST['jam']) && isset($_POST['gol'])) {

    $jam = $_POST['jam'];
    $gol = $_POST['gol'];

    // Upah per jam berdasarkan golongan
    switch ($gol) {
        case "A": $upah_jam = 4000; break;
        case "B": $upah_jam = 5000; break;
        case "C": $upah_jam = 6000; break;
        case "D": $upah_jam = 7500; break;
    }

    $upah_lembur = 3000;

    if ($jam > 48) {
        $jam_normal = 48;
        $jam_lembur = $jam - 48;
    } else {
        $jam_normal = $jam;
        $jam_lembur = 0;
    }

    // Hitung upah
    $total_normal = $jam_normal * $upah_jam;
    $total_lembur = $jam_lembur * $upah_lembur;
    $total = $total_normal + $total_lembur;

    echo "<hr>";
    echo "Golongan: $gol<br>";
    echo "Jam normal: $jam_normal<br>";
    echo "Jam lembur: $jam_lembur<br>";
    echo "Total gaji: Rp " . number_format($total, 0, ',', '.');
}
?>