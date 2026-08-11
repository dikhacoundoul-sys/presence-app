<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?? 'Gestion de Présence' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { 
        background: #f4f6f9; 
    }
    .navbar-brand {
         font-weight: 600; 
        }
    .card {
         border: none; box-shadow: 0 1px 4px rgba(0,0,0,0.08); 
         }
</style>
</head>
<body>

<?php if (session()->get('isLoggedIn')): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="/admin/dashboard"><i class="bi bi-qr-code"></i> Présence</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="/admin/evenements"><i class="bi bi-calendar-event"></i> Événements</a>
      <a class="nav-link" href="/admin/participants"><i class="bi bi-people"></i> Participants</a>
      <a class="nav-link text-warning" href="/deconnexion"><i class="bi bi-box-arrow-right"></i> Déconnexion (<?= esc(session()->get('user_nom')) ?>)</a>
    </div>
  </div>
</nav>
<?php endif; ?>
<div class="container pb-5">
<?php if (session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?= $this->renderSection('content') ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>