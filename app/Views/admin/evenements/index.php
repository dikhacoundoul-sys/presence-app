<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4><i class="bi bi-calendar-event"></i> Événements</h4>
  <a href="/admin/evenements/createEvenements" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel événement</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>Titre</th>
        <th>Date</th>
        <th>Lieu</th>
        <th class="text-end">Actions</th>
    </tr>
      </thead>
      <tbody>
      <?php foreach ($evenements as $e): ?>
        <tr>
          <td><?= esc($e['titre']) ?></td>
          <td><?= esc($e['date']) ?></td>
          <td><?= esc($e['lieu']) ?></td>
          <td class="text-end">
            <a href="/admin/evenements/<?= $e['id'] ?>/scan" class="btn btn-sm btn-success"><i class="bi bi-qr-code-scan"></i> Scanner</a>
            <a href="/admin/evenements/<?= $e['id'] ?>/presences" class="btn btn-sm btn-info"><i class="bi bi-list-check"></i> Présences</a>
            <a href="/admin/evenements/<?= $e['id'] ?>/edit" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
            <form method="post" action="/admin/evenements/<?= $e['id'] ?>/delete" class="d-inline" onsubmit="return confirm('Supprimer cet événement ?');">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($evenements)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">Aucun événement pour le moment.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>