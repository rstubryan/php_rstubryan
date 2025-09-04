<?php

$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;
$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? '';
$hobi = $_POST['hobi'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Soal 2</title>
    <style>
        form {
            border: 1px solid black;
            padding: 20px;
            margin: 20px 0;
            width: 250px;
        }
        input[type=text] {
            margin-left: 10px;
        }
        input[type=submit] {
            margin-top: 10px;
            padding: 5px 20px;
        }
    </style>
</head>
<body>

<?php if ($step == 1): ?>
    <form method="post">
        Nama Anda : <input type="text" name="nama" required>
        <br><br>
        <input type="hidden" name="step" value="2">
        <input type="submit" value="SUBMIT">
    </form>

<?php elseif ($step == 2): ?>
    <form method="post">
        Umur Anda : <input type="text" name="umur" required>
        <br><br>
        <input type="hidden" name="step" value="3">
        <input type="hidden" name="nama" value="<?= htmlspecialchars($nama) ?>">
        <input type="submit" value="SUBMIT">
    </form>

<?php elseif ($step == 3): ?>
    <form method="post">
        Hobi Anda : <input type="text" name="hobi" required>
        <br><br>
        <input type="hidden" name="step" value="4">
        <input type="hidden" name="nama" value="<?= htmlspecialchars($nama) ?>">
        <input type="hidden" name="umur" value="<?= htmlspecialchars($umur) ?>">
        <input type="submit" value="SUBMIT">
    </form>

<?php else: ?>
    <div style="border:1px solid black; padding:10px; width:250px;">
        Nama: <?= htmlspecialchars($nama) ?><br>
        Umur: <?= htmlspecialchars($umur) ?><br>
        Hobi: <?= htmlspecialchars($hobi) ?>
    </div>
<?php endif; ?>

</body>
</html>
