<?php
include 'db.php';

// Proses Form saat tombol Simpan diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Update Data Profil
    $nama = $_POST['nama'];
    $profesi = $_POST['profesi'];
    $email = $_POST['email'];
    $linkedin = $_POST['linkedin'];
    $github = $_POST['github'];
    $ipk = $_POST['ipk'];
    $pendidikan = $_POST['pendidikan'];
    $hard_skills = $_POST['hard_skills'];
    $profil_singkat = $_POST['profil_singkat'];

    $stmt = $conn->prepare("UPDATE cv_profile SET nama=?, profesi=?, email=?, linkedin=?, github=?, ipk=?, pendidikan=?, hard_skills=?, profil_singkat=? WHERE id=1");
    $stmt->bind_param("sssssssss", $nama, $profesi, $email, $linkedin, $github, $ipk, $pendidikan, $hard_skills, $profil_singkat);
    $stmt->execute();

    // 2. Update Pengalaman yang Sudah Ada
    if (isset($_POST['exp_id'])) {
        foreach ($_POST['exp_id'] as $index => $exp_id) {
            $posisi = $_POST['posisi'][$index];
            $proyek = $_POST['proyek'][$index];
            $periode = $_POST['periode'][$index];
            $deskripsi = $_POST['deskripsi'][$index];

            $stmt_exp = $conn->prepare("UPDATE cv_pengalaman SET posisi=?, proyek=?, periode=?, deskripsi=? WHERE id=?");
            $stmt_exp->bind_param("ssssi", $posisi, $proyek, $periode, $deskripsi, $exp_id);
            $stmt_exp->execute();
        }
    }

    // 3. Tambah Pengalaman Baru (Jika Diisi)
    if (!empty($_POST['new_posisi']) && !empty($_POST['new_proyek'])) {
        $new_posisi = $_POST['new_posisi'];
        $new_proyek = $_POST['new_proyek'];
        $new_periode = $_POST['new_periode'];
        $new_deskripsi = $_POST['new_deskripsi'];
        
        // Pilihan badge & icon default untuk pengalaman baru
        $badge_color = 'bg-primary';
        $icon = 'fas fa-briefcase bg-primary';

        $stmt_new = $conn->prepare("INSERT INTO cv_pengalaman (posisi, proyek, periode, badge_color, icon, deskripsi) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_new->bind_param("ssssss", $new_posisi, $new_proyek, $new_periode, $badge_color, $icon, $new_deskripsi);
        $stmt_new->execute();
    }

    header("Location: index.php");
    exit();
}

// Ambil data profil
$profile = $conn->query("SELECT * FROM cv_profile WHERE id = 1")->fetch_assoc();

// Ambil data pengalaman
$result_exp = $conn->query("SELECT * FROM cv_pengalaman ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit & Tambah Pengalaman - <?= htmlspecialchars($profile['nama']); ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
      <a href="index.php" class="navbar-brand">
        <span class="brand-text font-weight-light"><strong>Form Edit & Kelola CV</strong></span>
      </a>
    </div>
  </nav>

  <div class="content-wrapper p-4">
    <div class="container">
      <form action="edit.php" method="POST">
        
        <!-- Bagian 1: Edit Profil -->
        <div class="card card-primary">
          <div class="card-header"><h3 class="card-title">1. Edit Data Profil</h3></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 form-group">
                <label>Nama Lengkap</label>
                <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($profile['nama']); ?>" required>
              </div>
              <div class="col-md-6 form-group">
                <label>Profesi / Status</label>
                <input type="text" class="form-control" name="profesi" value="<?= htmlspecialchars($profile['profesi']); ?>" required>
              </div>
              <div class="col-md-4 form-group">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($profile['email']); ?>" required>
              </div>
              <div class="col-md-4 form-group">
                <label>LinkedIn</label>
                <input type="text" class="form-control" name="linkedin" value="<?= htmlspecialchars($profile['linkedin']); ?>">
              </div>
              <div class="col-md-4 form-group">
                <label>GitHub</label>
                <input type="text" class="form-control" name="github" value="<?= htmlspecialchars($profile['github']); ?>">
              </div>
              <div class="col-md-12 form-group">
                <label>IPK</label>
                <input type="text" class="form-control" name="ipk" value="<?= htmlspecialchars($profile['ipk']); ?>">
              </div>
              <div class="col-md-6 form-group">
                <label>Pendidikan</label>
                <textarea class="form-control" name="pendidikan" rows="3"><?= htmlspecialchars($profile['pendidikan']); ?></textarea>
              </div>
              <div class="col-md-6 form-group">
                <label>Hard Skills</label>
                <textarea class="form-control" name="hard_skills" rows="3"><?= htmlspecialchars($profile['hard_skills']); ?></textarea>
              </div>
              <div class="col-md-12 form-group">
                <label>Profil Singkat</label>
                <textarea class="form-control" name="profil_singkat" rows="2"><?= htmlspecialchars($profile['profil_singkat']); ?></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Bagian 2: Edit Pengalaman yang Ada -->
        <div class="card card-info">
          <div class="card-header"><h3 class="card-title">2. Edit Pengalaman & Proyek</h3></div>
          <div class="card-body">
            <?php $no = 1; while($exp = $result_exp->fetch_assoc()): ?>
              <div class="border p-3 mb-3 rounded bg-light">
                <h5><strong>Pengalaman #<?= $no++; ?></strong></h5>
                <input type="hidden" name="exp_id[]" value="<?= $exp['id']; ?>">
                
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label>Posisi / Peran</label>
                    <input type="text" class="form-control" name="posisi[]" value="<?= htmlspecialchars($exp['posisi']); ?>" required>
                  </div>
                  <div class="col-md-4 form-group">
                    <label>Nama Proyek / Instansi</label>
                    <input type="text" class="form-control" name="proyek[]" value="<?= htmlspecialchars($exp['proyek']); ?>" required>
                  </div>
                  <div class="col-md-4 form-group">
                    <label>Periode Waktu</label>
                    <input type="text" class="form-control" name="periode[]" value="<?= htmlspecialchars($exp['periode']); ?>" required>
                  </div>
                  <div class="col-md-12 form-group">
                    <label>Deskripsi Pekerjaan</label>
                    <textarea class="form-control" name="deskripsi[]" rows="2" required><?= htmlspecialchars($exp['deskripsi']); ?></textarea>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>

        <!-- Bagian 3: Form Tambah Pengalaman Baru -->
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> 3. Tambah Pengalaman Baru (Opsional)</h3>
          </div>
          <div class="card-body">
            <p class="text-muted small">*Isi formulir di bawah ini jika ingin menambahkan riwayat pengalaman/proyek baru.</p>
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Posisi / Peran Baru</label>
                <input type="text" class="form-control" name="new_posisi" placeholder="Contoh: Data Analyst Intern">
              </div>
              <div class="col-md-4 form-group">
                <label>Nama Proyek / Instansi</label>
                <input type="text" class="form-control" name="new_proyek" placeholder="Contoh: PT XYZ Indonesia">
              </div>
              <div class="col-md-4 form-group">
                <label>Periode Waktu</label>
                <input type="text" class="form-control" name="new_periode" placeholder="Contoh: Juni 2026 - Sekarang">
              </div>
              <div class="col-md-12 form-group">
                <label>Deskripsi Pekerjaan</label>
                <textarea class="form-control" name="new_deskripsi" rows="2" placeholder="Tuliskan tugas dan pencapaian Anda..."></textarea>
              </div>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Simpan Semua Perubahan</button>
          <a href="index.php" class="btn btn-secondary btn-lg">Batal</a>
        </div>

      </form>
    </div>
  </div>
</div>
</body>
</html>