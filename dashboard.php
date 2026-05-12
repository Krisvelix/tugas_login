<?php

session_start();
include 'koneksi.php';

// Jika belum login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {

    // Hanya admin
    if ($_SESSION['nama'] !== 'admin') {
        header("Location: dashboard.php");
        exit;
    }

    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM users WHERE id = $id");

    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>

    <style>

        body {
            font-family: Arial;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 60%;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        .edit {
            background: orange;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
        }

        .hapus {
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
        }

    </style>

</head>

<body>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <b><?php echo $_SESSION['nama']; ?></b>
</p>

<?php if ($_SESSION['nama'] === 'admin') : ?>

<h3>Manajemen Data User</h3>

<table>

<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php

$query = mysqli_query($conn, "SELECT * FROM users");

while ($data = mysqli_fetch_assoc($query)) {

?>

<tr>

<td><?php echo $data['id']; ?></td>

<td><?php echo $data['nama']; ?></td>

<td>

<a class="edit"
href="edit.php?id=<?php echo $data['id']; ?>">
Edit
</a>

<a class="hapus"
href="dashboard.php?hapus=<?php echo $data['id']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<?php else : ?>

<h3>Dashboard User</h3>

<p>Anda bukan admin.</p>

<?php endif; ?>

</body>
</html>