<?php
// Function sanitasi (sesuai modul)
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Variabel
$errors = [];
$success = '';

// Keep value
$nama = '';
$email = '';
$telepon = '';
$alamat = '';
$jk = '';
$tgl_lahir = '';
$pekerjaan = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil & sanitasi
    $nama = sanitize_input($_POST['nama'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $telepon = sanitize_input($_POST['telepon'] ?? '');
    $alamat = sanitize_input($_POST['alamat'] ?? '');
    $jk = sanitize_input($_POST['jk'] ?? '');
    $tgl_lahir = sanitize_input($_POST['tgl_lahir'] ?? '');
    $pekerjaan = sanitize_input($_POST['pekerjaan'] ?? '');

    // VALIDASI

    // Nama
    if (empty($nama)) {
        $errors['nama'] = "Nama wajib diisi";
    } elseif (strlen($nama) < 3) {
        $errors['nama'] = "Nama minimal 3 karakter";
    }

    // Email
    if (empty($email)) {
        $errors['email'] = "Email wajib diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
    }

    // Telepon
    if (empty($telepon)) {
        $errors['telepon'] = "Telepon wajib diisi";
    } elseif (!preg_match('/^08\d{8,11}$/', $telepon)) {
        $errors['telepon'] = "Format telepon harus 08xxxxxxxxxx";
    }

    // Alamat
    if (empty($alamat)) {
        $errors['alamat'] = "Alamat wajib diisi";
    } elseif (strlen($alamat) < 10) {
        $errors['alamat'] = "Alamat minimal 10 karakter";
    }

    // Jenis Kelamin
    if (empty($jk)) {
        $errors['jk'] = "Pilih jenis kelamin";
    }

    // Tanggal lahir
    if (empty($tgl_lahir)) {
        $errors['tgl_lahir'] = "Tanggal lahir wajib diisi";
    } else {
        $umur = date_diff(date_create($tgl_lahir), date_create('today'))->y;
        if ($umur < 10) {
            $errors['tgl_lahir'] = "Umur minimal 10 tahun";
        }
    }

    // Pekerjaan
    if (empty($pekerjaan)) {
        $errors['pekerjaan'] = "Pekerjaan wajib dipilih";
    }

    // Jika tidak ada error
    if (count($errors) == 0) {
        $success = "Registrasi berhasil!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Buku - Session Storage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Form Registrasi Anggota</h4>
                    </div>
                    <div class="card-body">

                        <!-- SUCCESS -->
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                            </div>

                            <!-- CARD OUTPUT -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h5><?php echo $nama; ?></h5>
                                    <p>Email: <?php echo $email; ?></p>
                                    <p>Telepon: <?php echo $telepon; ?></p>
                                    <p>Alamat: <?php echo $alamat; ?></p>
                                    <p>Jenis Kelamin: <?php echo $jk; ?></p>
                                    <p>Tanggal Lahir: <?php echo $tgl_lahir; ?></p>
                                    <p>Pekerjaan: <?php echo $pekerjaan; ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" novalidate>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama"
                                    class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo $nama; ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors['nama'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email"
                                    class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo $email; ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors['email'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Telepon -->
                            <div class="mb-3">
                                <label>Telepon</label>
                                <input type="text" name="telepon"
                                    class="form-control <?php echo isset($errors['telepon']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo $telepon; ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors['telepon'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat"
                                    class="form-control <?php echo isset($errors['alamat']) ? 'is-invalid' : ''; ?>"><?php echo $alamat; ?></textarea>
                                <div class="invalid-feedback">
                                    <?php echo $errors['alamat'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Jenis kelamin -->
                            <div class="mb-3">
                                <label>Jenis Kelamin</label><br>
                                <input type="radio" name="jk" value="Laki-laki" <?php echo ($jk == 'Laki-laki') ? 'checked' : ''; ?>> Laki-laki
                                <input type="radio" name="jk" value="Perempuan" <?php echo ($jk == 'Perempuan') ? 'checked' : ''; ?>> Perempuan
                                <div class="text-danger small">
                                    <?php echo $errors['jk'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir"
                                    class="form-control <?php echo isset($errors['tgl_lahir']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo $tgl_lahir; ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors['tgl_lahir'] ?? ''; ?>
                                </div>
                            </div>

                            <!-- Pekerjaan -->
                            <div class="mb-3">
                                <label>Pekerjaan</label>
                                <select name="pekerjaan"
                                    class="form-select <?php echo isset($errors['pekerjaan']) ? 'is-invalid' : ''; ?>">
                                    <option value="">-- Pilih --</option>
                                    <option value="Pelajar" <?php echo ($pekerjaan == 'Pelajar') ? 'selected' : ''; ?>>Pelajar
                                    </option>
                                    <option value="Mahasiswa" <?php echo ($pekerjaan == 'Mahasiswa') ? 'selected' : ''; ?>>
                                        Mahasiswa</option>
                                    <option value="Pegawai" <?php echo ($pekerjaan == 'Pegawai') ? 'selected' : ''; ?>>Pegawai
                                    </option>
                                    <option value="Lainnya" <?php echo ($pekerjaan == 'Lainnya') ? 'selected' : ''; ?>>Lainnya
                                    </option>
                                </select>
                                <div class="invalid-feedback">
                                    <?php echo $errors['pekerjaan'] ?? ''; ?>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Daftar</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>