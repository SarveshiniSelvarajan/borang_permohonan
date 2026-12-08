<?php

session_start();

require __DIR__ . '/database.php';

// Get form information
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

// Validation
$error = [];

if ($nama == "") {
    $error['nama'] = "Nama diperlukan";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error['email'] = "Masukkan email yang sah";
}

if ($telefon == "") {
    $error['telefon'] = "Nombor telefon diperlukan";
}

if ($tujuan == "") {
    $error['tujuan'] = "Tujuan permohonan diperlukan";
}

// If validation fails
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

// Check existing record
$check = mysqli_query(
    $conn,
    "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
);

if (!$check) {
    die("Database error: " . mysqli_error($conn));
}

// If record exists, UPDATE
if (mysqli_num_rows($check) > 0) {

    $row = mysqli_fetch_assoc($check);
    $id = $row['id'];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama=?, email=?, telefon=?, tujuan=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssssi",
        $nama,
        $email,
        $telefon,
        $tujuan,
        $id
    );

    $message = "Permohonan berjaya dikemaskini!";

}

// If no record exists, INSERT
else {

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

    $message = "Permohonan berjaya disimpan!";

}

// Execute query
if ($stmt->execute()) {

    // SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'email' => $email,
        'telefon' => $telefon,
        'tujuan' => $tujuan
    ];

    // COOKIES (7 days)
    setcookie("nama", $nama, time() + (86400 * 7), "/");
    setcookie("email", $email, time() + (86400 * 7), "/");
    setcookie("telefon", $telefon, time() + (86400 * 7), "/");
    setcookie("tujuan", $tujuan, time() + (86400 * 7), "/");

    $_SESSION['success'] = $message;

    header("Location: index.php?papar=mysql");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>
