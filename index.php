<?php
include 'db.php';

// Ambil Data Profil
$sql_profile = "SELECT * FROM cv_profile WHERE id = 1";
$result_profile = $conn->query($sql_profile);
$profile = $result_profile->fetch_assoc();

// Ambil Data Pengalaman
$sql_exp = "SELECT * FROM cv_pengalaman ORDER BY id ASC";
$result_exp = $conn->query($sql_exp);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV AdminLTE - <?= htmlspecialchars($profile['nama']); ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
      <a href="#" class="navbar-brand">
        <span class="brand-text font-weight-light"><strong>Curriculum Vitae</strong> | <?= htmlspecialchars($profile['nama']); ?></span>
      </a>
      <a href="edit.php" class="btn btn-primary btn-sm ml-auto"><i class="fas fa-edit"></i> Edit CV & Pengalaman</a>
    </div>
  </nav>

  <div class="content-wrapper">
    <section class="content-header"><div class="container"></div></section>

    <section class="content">
      <div class="container">
        <div class="row">
          <!-- Sidebar Profil -->
          <div class="col-md-4">
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle" src="foto.jpg" alt="User profile picture">
                </div>
                <h3 class="profile-username text-center"><?= htmlspecialchars($profile['nama']); ?></h3>
                <p class="text-muted text-center"><?= htmlspecialchars($profile['profesi']); ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item"><b><i class="far fa-envelope"></i> Email</b> <a class="float-right text-dark"><?= htmlspecialchars($profile['email']); ?></a></li>
                  <li class="list-group-item"><b><i class="fab fa-linkedin"></i> LinkedIn</b> <a href="<?= htmlspecialchars($profile['linkedin']); ?>" target="_blank" class="float-right">LinkedIn</a></li>
                  <li class="list-group-item"><b><i class="fab fa-github"></i> GitHub</b> <a href="<?= htmlspecialchars($profile['github']); ?>" target="_blank" class="float-right">GitHub</a></li>
                  <li class="list-group-item"><b><i class="fas fa-graduation-cap"></i> IPK</b> <a class="float-right text-dark"><?= htmlspecialchars($profile['ipk']); ?></a></li>
                </ul>
              </div>
            </div>

            <div class="card card-primary">
              <div class="card-header"><h3 class="card-title">Tentang Saya</h3></div>
              <div class="card-body">
                <strong><i class="fas fa-book mr-1"></i> Pendidikan</strong>
                <p class="text-muted"><?= $profile['pendidikan']; ?></p>
                <hr>
                <strong><i class="fas fa-pencil-alt mr-1"></i> Hard Skills</strong>
                <p class="text-muted mt-2"><?= htmlspecialchars($profile['hard_skills']); ?></p>
                <hr>
                <strong><i class="far fa-file-alt mr-1"></i> Profil Singkat</strong>
                <p class="text-muted"><?= htmlspecialchars($profile['profil_singkat']); ?></p>
              </div>
            </div>
          </div>

          <!-- Main Content (Timeline Pengalaman Dinamis) -->
          <div class="col-md-8">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#pengalaman" data-toggle="tab">Pengalaman & Proyek</a></li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="pengalaman">
                    <div class="timeline timeline-inverse">
                      
                      <?php while($exp = $result_exp->fetch_assoc()): ?>
                        <div class="time-label">
                          <span class="<?= $exp['badge_color']; ?>"><?= htmlspecialchars($exp['periode']); ?></span>
                        </div>
                        <div>
                          <i class="<?= $exp['icon']; ?>"></i>
                          <div class="timeline-item">
                            <h3 class="timeline-header">
                              <a href="#"><?= htmlspecialchars($exp['posisi']); ?></a> - <?= htmlspecialchars($exp['proyek']); ?>
                            </h3>
                            <div class="timeline-body">
                              <?= htmlspecialchars($exp['deskripsi']); ?>
                            </div>
                          </div>
                        </div>
                      <?php endwhile; ?>

                      <div>
                        <i class="far fa-clock bg-gray"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer text-center">
    <strong>Dibuat untuk Tugas Pemrograman Internet.</strong> CV by <?= htmlspecialchars($profile['nama']); ?>.
  </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>