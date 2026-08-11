<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4 text-center">
      <h4><?= esc($participant['nom']) ?> <?= esc($participant['prenom']) ?></h4>
      <p class="text-muted"><?= esc($participant['email']) ?></p>
      <img src="/participants/<?= $participant['id'] ?>/qrcode" alt="QR Code" class="img-fluid my-3" style="max-width:250px; margin:auto;">
      <div class="d-flex gap-2 justify-content-center">
        <a href="/participants/<?= $participant['id'] ?>/qrcode" download="qrcode_<?= $participant['id'] ?>.png" class="btn btn-primary">
          <i class="bi bi-download"></i> Télécharger
        </a>
        <a href="/admin/participants" class="btn btn-outline-secondary">Retour</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>