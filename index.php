
<?php
session_start();

// Get error messages
$error = $_SESSION['error'] ?? [];

// Get previous form information
$old = $_SESSION['old'] ?? [];

// Get success message
$success = $_SESSION['success'] ?? '';

// Remove old session messages
unset($_SESSION['error']);
unset($_SESSION['old']);
unset($_SESSION['success']);

// Get saved cookie name
$nama = $old['nama'] ?? ($_COOKIE['nama'] ?? '');
$email = $old['email'] ?? '';
$telefon = $old['telefon'] ?? '';
$tujuan = $old['tujuan'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 650px;">

        <div class="card-header bg-primary text-white text-center p-3">

            <h2>Borang Permohonan</h2>

        </div>

        <div class="card-body p-4">

            <!-- Success Message -->
            <?php if ($success != '') { ?>

                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>

            <?php } ?>

            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label">Nama Penuh</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama penuh"
                           value="<?php echo htmlspecialchars($nama); ?>">

                    <small class="text-danger">
                        <?php echo $error['nama'] ?? ''; ?>
                    </small>

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Masukkan email"
                           value="<?php echo htmlspecialchars($email); ?>">

                    <small class="text-danger">
                        <?php echo $error['email'] ?? ''; ?>
                    </small>

                </div>

                <!-- Phone -->
                <div class="mb-3">

                    <label class="form-label">Nombor Telefon</label>

                    <input type="text"
                           name="telefon"
                           class="form-control"
                           placeholder="Masukkan nombor telefon"
                           value="<?php echo htmlspecialchars($telefon); ?>">

                    <small class="text-danger">
                        <?php echo $error['telefon'] ?? ''; ?>
                    </small>

                </div>

                <!-- Purpose -->
                <div class="mb-3">

                    <label class="form-label">Tujuan Permohonan</label>

                    <textarea name="tujuan"
                              class="form-control"
                              rows="3"
                              placeholder="Nyatakan tujuan permohonan"><?php echo htmlspecialchars($tujuan); ?></textarea>

                    <small class="text-danger">
                        <?php echo $error['tujuan'] ?? ''; ?>
                    </small>

                </div>

                <!-- Cookies -->
                <div class="form-check mb-3">

                    <input type="checkbox"
                           name="remember"
                           value="yes"
                           class="form-check-input">

                    <label class="form-check-label">
                        Remember my name (Cookies)
                    </label>

                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary w-100">

                    Hantar Permohonan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
