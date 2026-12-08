<?php

session_start();

require __DIR__ . '/database.php';

// Get selected data source
$papar = $_GET['papar'] ?? '';

// Get messages
$error = $_SESSION['error'] ?? [];
$success = $_SESSION['success'] ?? '';

// Get previous form information
$old = $_SESSION['old'] ?? [];

// Clear temporary messages
unset($_SESSION['error']);
unset($_SESSION['success']);
unset($_SESSION['old']);

// Default empty data
$data = [
    'nama' => '',
    'email' => '',
    'telefon' => '',
    'tujuan' => ''
];

// SESSION
if ($papar == 'session') {

    $data = $_SESSION['permohonan'] ?? $data;

}

// COOKIES
elseif ($papar == 'cookies') {

    $data = [
        'nama' => $_COOKIE['nama'] ?? '',
        'email' => $_COOKIE['email'] ?? '',
        'telefon' => $_COOKIE['telefon'] ?? '',
        'tujuan' => $_COOKIE['tujuan'] ?? ''
    ];

}

// MYSQL
elseif ($papar == 'mysql') {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM permohonan ORDER BY id ASC LIMIT 1"
    );

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    }

}

// Keep old information if validation fails
if (!empty($old)) {
    $data = array_merge($data, $old);
}

require __DIR__ . '/borang.view.php';

?>