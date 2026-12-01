<?php

$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$umur = $_POST['umur'];
$jantina = $_POST['jantina'];
$kursus = $_POST['kursus'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata</title>
</head>
<body>

    <h2>Biodata Pelajar</h2>

    Nama: <?php echo htmlspecialchars($nama); ?>
    <br><br>

    No. Matrik: <?php echo htmlspecialchars($matrik); ?>
    <br><br>

    Umur: <?php echo htmlspecialchars($umur); ?>
    <br><br>

    Jantina: <?php echo htmlspecialchars($jantina); ?>
    <br><br>

    Kursus: <?php echo htmlspecialchars($kursus); ?>
    <br><br>

</body>
</html>