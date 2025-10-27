<?php
$kecamatan = [
    "Gamping",
    "Godean",
    "Moyudan",
    "Minggir",
    "Seyegan",
    "Mlati",
    "Depok",
    "Berbah",
    "Prambanan",
    "Kalasan",
    "Ngemplak",
    "Ngaglik",
    "Sleman",
    "Tempel",
    "Turi",
    "Pakem",
    "Cangkringan"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kecamatan Kabupaten Sleman</title>
</head>
<body>

<h3>Daftar Kecamatan di Kabupaten Sleman</h3>

<table border="1" cellpadding="4" cellspacing="0">
    <tr>
        <th>Nomor</th>
        <th>Kecamatan</th>
    </tr>
    <?php
    $no = 1;
    foreach ($kecamatan as $nama) {
        echo "<tr>";
        echo "<td align='center'>$no</td>";
        echo "<td>$nama</td>";
        echo "</tr>";
        $no++;
    }
    ?>
</table>

</body>
</html>
