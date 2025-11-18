<form method="post">
    Masukkan nomor bulan (1 - 12):
    <input type="text" name="bulan">
    <input type="submit" value="Cek Hari">
</form>

<?php
if (isset($_POST['bulan'])) {
    $bulan = $_POST['bulan'];

    switch ($bulan) {
        case 1: case 3: case 5: case 7: case 8: case 10: case 12:
            $hari = 31;
            break;

        case 4: case 6: case 9: case 11:
            $hari = 30;
            break;

        case 2:
            $hari = 28;  // Februari (tanpa kabisat)
            break;

        default:
            $hari = "Bulan tidak valid!";
    }

    echo "<hr>";
    echo "Jumlah hari: $hari";
}
?>