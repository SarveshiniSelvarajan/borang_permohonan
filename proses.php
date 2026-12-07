
<?php

session_start();

// Connect to MySQL database
$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "borang_permohonan",
    3306
);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed. Please check Laragon.");
}

// Get information from form
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

// Create error array
$error = [];

// Validate name
if ($nama == "") {
    $error['nama'] = "Nama diperlukan";
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error['email'] = "Masukkan email yang sah";
}

// Validate phone
if ($telefon == "") {
    $error['telefon'] = "Nombor telefon diperlukan";
}

// Validate purpose
if ($tujuan == "") {
    $error['tujuan'] = "Tujuan permohonan diperlukan";
}

// If there are errors
if (!empty($error)) {

    $_SESSION['error'] = $error;

    $_SESSION['old'] = [
        'nama' => $nama,
        'email' => $email,
        'telefon' => $telefon,
        'tujuan' => $tujuan
    ];

    header("Location: index.php");
    exit();
}

// SESSION
$_SESSION['nama'] = $nama;

// COOKIES
if (isset($_POST['remember'])) {

    setcookie("nama", $nama, time() + (86400 * 7), "/");

} else {

    setcookie("nama", "", time() - 3600, "/");

}

// MYSQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, email, telefon, tujuan)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $nama,
    $email,
    $telefon,
    $tujuan
);

// Save information
if ($stmt->execute()) {

    $_SESSION['success'] = "Permohonan berjaya dihantar!";

    header("Location: index.php");
    exit();

} else {

    echo "Error saving information: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>
