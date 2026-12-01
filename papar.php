<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

<h2>Biodata Pelajar</h2>

Nama: <?php echo htmlspecialchars($_SESSION['nama']); ?>
<br><br>

No. Kad Pengenalan: <?php echo htmlspecialchars($_SESSION['ic']); ?>
<br><br>

Umur: <?php echo htmlspecialchars($_SESSION['umur']); ?>
<br><br>

Jantina: <?php echo htmlspecialchars($_SESSION['jantina']); ?>
<br><br>

Alamat: <?php echo htmlspecialchars($_SESSION['alamat']); ?>

</body>
</html>