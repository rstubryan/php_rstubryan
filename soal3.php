<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nama   = $_GET['nama'] ?? '';
$alamat = $_GET['alamat'] ?? '';
$hobi   = $_GET['hobi'] ?? '';

$sql = "SELECT p.id, p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        WHERE 1=1";

if (!empty($nama)) {
    $sql .= " AND p.nama LIKE '%" . $conn->real_escape_string($nama) . "%'";
}
if (!empty($alamat)) {
    $sql .= " AND p.alamat LIKE '%" . $conn->real_escape_string($alamat) . "%'";
}
if (!empty($hobi)) {
    $sql .= " AND h.hobi LIKE '%" . $conn->real_escape_string($hobi) . "%'";
}

$sql .= " GROUP BY p.id, p.nama, p.alamat ORDER BY p.id ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Soal 3</title>
    <style>
        table {
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        form {
            border: 1px solid black;
            padding: 15px;
            width: 300px;
        }
        input[type=text] {
            margin: 5px 0;
            width: 90%;
        }
    </style>
</head>
<body>

<h2>Daftar Person & Hobinya</h2>
<table>
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (!empty($row['nama']) && $row['nama'] !== "") ? htmlspecialchars($row['nama']) : '-' ?></td>
            <td><?= (!empty($row['alamat']) && $row['alamat'] !== "") ? htmlspecialchars($row['alamat']) : '-' ?></td>
            <td><?= (!empty($row['hobi'])) ? htmlspecialchars($row['hobi']) : '-' ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="3" style="text-align: center; padding: 15px; background-color: #f8d7da; color: #721c24;">
                <strong>Data tidak ditemukan!</strong> Silakan ubah kriteria pencarian Anda.
            </td>
        </tr>
    <?php endif; ?>
</table>

<h3>Search</h3>
<form method="get">
    Nama : <br>
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br>
    Alamat : <br>
    <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>"><br>
    Hobi : <br>
    <input type="text" name="hobi" value="<?= htmlspecialchars($hobi) ?>"><br><br>
    <input type="submit" value="SEARCH">
</form>

</body>
</html>
