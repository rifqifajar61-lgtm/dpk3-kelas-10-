<?php
include 'harga.php';

$nama = "";
$tujuan = "Jakarta";
$kelas = "Eksekutif";
$jumlah = 1;
$member = false;

$hasilHargaTiket = "";
$hasilSubTotal = "";
$hasilDiskon = "";
$hasilTotalBayar = "";

if (isset($_POST['hitung'])) {
    $nama = $_POST['nama'];
    $tujuan = $_POST['tujuan'];
    $kelas = $_POST['kelas'];
    $jumlah = (int)$_POST['jumlah'];
    $member = isset($_POST['member']);

    $hasilHargaTiket = $hargaTiket[$tujuan][$kelas];
    $hasilSubTotal = $hasilHargaTiket * $jumlah;
    $hasilDiskon = $member ? ($hasilSubTotal * 10 / 100) : 0;
    $hasilTotalBayar = $hasilSubTotal - $hasilDiskon;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Travel Bintang Abadi</title>
    <style>
        body { font-family: "Times New Roman", serif; }
        table { border-collapse: collapse; margin: 0 auto; }
        td { padding: 6px 10px; }
        h2 { text-align: center; }
        .kotak { border: 2px solid black; padding: 20px; width: 600px; margin: 20px auto; }
        input[type="text"], input[type="number"], select { width: 150px; }
        .tombol { text-align: center; margin-top: 15px; }
        button { padding: 6px 20px; margin: 0 5px; }
    </style>
</head>
<body>

<div class="kotak">
    <h2>Travel Bintang Abadi</h2>

    <form method="post" action="">
        <table width="100%">
            <tr>
                <td width="50%" valign="top">
                    <table>
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>"></td>
                        </tr>
                        <tr>
                            <td>Tujuan</td>
                            <td>:</td>
                            <td>
                                <select name="tujuan">
                                    <?php foreach ($hargaTiket as $kota => $isi) { ?>
                                        <option value="<?php echo $kota; ?>" <?php echo ($tujuan == $kota) ? "selected" : ""; ?>><?php echo $kota; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td>:</td>
                            <td>
                                <select name="kelas">
                                    <?php foreach (array("Eksekutif", "Bisnis", "Ekonomi") as $k) { ?>
                                        <option value="<?php echo $k; ?>" <?php echo ($kelas == $k) ? "selected" : ""; ?>><?php echo $k; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Jumlah Tiket</td>
                            <td>:</td>
                            <td><input type="number" name="jumlah" value="<?php echo $jumlah; ?>" min="1"></td>
                        </tr>
                        <tr>
                            <td>Member</td>
                            <td>:</td>
                            <td><input type="checkbox" name="member" <?php echo $member ? "checked" : ""; ?>> Ya</td>
                        </tr>
                    </table>
                </td>

                <td width="50%" valign="top">
                    <table>
                        <tr>
                            <td>Harga Tiket</td>
                            <td>:</td>
                            <td><input type="text" value="<?php echo $hasilHargaTiket; ?>" readonly></td>
                        </tr>
                        <tr>
                            <td>Sub Total</td>
                            <td>:</td>
                            <td><input type="text" value="<?php echo $hasilSubTotal; ?>" readonly></td>
                        </tr>
                        <tr>
                            <td>Diskon</td>
                            <td>:</td>
                            <td><input type="text" value="<?php echo $hasilDiskon; ?>" readonly></td>
                        </tr>
                        <tr>
                            <td>Total Bayar</td>
                            <td>:</td>
                            <td><input type="text" value="<?php echo $hasilTotalBayar; ?>" readonly></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="tombol">
            <button type="submit" name="hitung">Hitung</button>
            <button type="button" onclick="window.location.href='index.php'">Ulang</button>
        </div>
    </form>
</div>

</body>
</html>