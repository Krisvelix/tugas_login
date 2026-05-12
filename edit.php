<?php

session_start();
include 'koneksi.php';

// Proteksi admin
if ($_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

// Cek ID
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,
"SELECT * FROM users WHERE id = $id");

$data = mysqli_fetch_assoc($query);

// Update data
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];

    $password =
    password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
    "UPDATE users SET
    nama='$nama',
    password='$password'
    WHERE id=$id");

    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Edit User</title>
</head>

<body>

<h2>Edit User</h2>

<form method="POST">

<label>Nama</label>
<br>

<input type="text"
name="nama"
value="<?php echo $data['nama']; ?>">

<br><br>

<label>Password Baru</label>
<br>

<input type="password"
name="password">

<br><br>

<button type="submit"
name="update">
Update
</button>

</form>

</body>
</html>