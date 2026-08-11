<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="mb-3"><i class="bi bi-plus-circle"></i> Créer un événement</h4>

      <?php if (isset($validation)): ?>
        <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
      <?php endif; ?>
      <form method="post" action="/admin/evenements">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Titre</label>
          <input type="text" name="titre" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Date</label>
          <input type="datetime-local" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Lieu</label>
          <input type="text" name="lieu" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">Créer</button>
          <a href="/admin/evenements" class="btn btn-outline-secondary">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>