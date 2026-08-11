<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center mt-4">
  <div class="col-md-6">
    <div class="card p-4 text-center">
      <h4><i class="bi bi-person-check"></i> Bienvenue, <?= esc($participant['prenom']) ?></h4>
      <p class="text-muted">Voici ton QR code personnel à présenter aux événements.</p>

      <img src="/admin/participants/<?= $participant['id'] ?>/qrcode" alt="QR Code" class="img-fluid my-3" style="max-width:250px; margin:auto;">

      <a href="/admin/participants/<?= $participant['id'] ?>/qrcode" download="mon_qrcode.png" class="btn btn-primary">
        <i class="bi bi-download"></i> Télécharger mon QR Code
      </a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>