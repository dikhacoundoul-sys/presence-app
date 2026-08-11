<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4><i class="bi bi-people"></i> Participants</h4>
  <a href="/admin/participants/createParticipants" class="btn btn-primary"><i class="bi bi-person-plus"></i> Ajouter</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th class="text-end">QR Code</th>
    </tr>
      </thead>
      <tbody>
      <?php foreach ($participants as $p): ?>
        <tr>
          <td><?= esc($p['nom']) ?></td>
          <td><?= esc($p['prenom']) ?></td>
          <td><?= esc($p['email']) ?></td>
          <td class="text-end">
            <a href="/admin/participants/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-qr-code"></i> Voir</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($participants)): ?>
        <tr><td colspan="4" class="text-center text-muted py-4">Aucun participant pour le moment.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>