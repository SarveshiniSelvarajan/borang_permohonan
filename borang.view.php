<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 650px;">

        <div class="card-header bg-primary text-white text-center p-3">
            <h2>Borang Permohonan</h2>
        </div>

        <div class="card-body p-4">

            <!-- THREE DATA BUTTONS -->
            <div class="d-flex gap-2 mb-4">

                <a href="index.php?papar=session"
                   class="btn btn-success flex-fill">
                    SESSION
                </a>

                <a href="index.php?papar=cookies"
                   class="btn btn-warning flex-fill">
                    COOKIES
                </a>

                <a href="index.php?papar=mysql"
                   class="btn btn-info flex-fill">
                    MYSQL
                </a>

            </div>

            <!-- Success Message -->
            <?php if ($success != '') { ?>

                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>

            <?php } ?>

            <!-- Form -->
            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label">Nama Penuh</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama penuh"
                           value="<?php echo htmlspecialchars($data['nama'] ?? ''); ?>">

                    <small class="text-danger">
                        <?php echo htmlspecialchars($error['nama'] ?? ''); ?>
                    </small>

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Masukkan email"
                           value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>">

                    <small class="text-danger">
                        <?php echo htmlspecialchars($error['email'] ?? ''); ?>
                    </small>

                </div>

                <!-- Phone -->
                <div class="mb-3">

                    <label class="form-label">Nombor Telefon</label>

                    <input type="text"
                           name="telefon"
                           class="form-control"
                           placeholder="Masukkan nombor telefon"
                           value="<?php echo htmlspecialchars($data['telefon'] ?? ''); ?>">

                    <small class="text-danger">
                        <?php echo htmlspecialchars($error['telefon'] ?? ''); ?>
                    </small>

                </div>

                <!-- Purpose -->
                <div class="mb-3">

                    <label class="form-label">Tujuan Permohonan</label>

                    <textarea name="tujuan"
                              class="form-control"
                              rows="3"
                              placeholder="Nyatakan tujuan permohonan"><?php echo htmlspecialchars($data['tujuan'] ?? ''); ?></textarea>

                    <small class="text-danger">
                        <?php echo htmlspecialchars($error['tujuan'] ?? ''); ?>
                    </small>

                </div>

                <!-- Save Button -->
                <button type="submit" class="btn btn-primary w-100">
                    SIMPAN
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
