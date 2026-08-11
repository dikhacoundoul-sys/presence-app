<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h4 class="mb-4"><i class="bi bi-speedometer2"></i> Tableau de bord</h4>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <i class="bi bi-calendar-event fs-1 text-primary"></i>
      <h3 class="mt-2"><?= $nbEvenements ?></h3>
      <p class="text-muted mb-0">Événements</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <i class="bi bi-people fs-1 text-success"></i>
      <h3 class="mt-2"><?= $nbParticipants ?></h3>
      <p class="text-muted mb-0">Participants</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <i class="bi bi-check-circle fs-1 text-info"></i>
      <h3 class="mt-2"><?= $nbPresences ?></h3>
      <p class="text-muted mb-0">Présences enregistrées</p>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white">
    <strong>Derniers événements</strong>
  </div>
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead class="table-light">
        <tr>
            <th>Titre</th>
            <th>Date</th>
            <th>Lieu</th>
            <th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($derniersEvenements as $e): ?>
        <tr>
          <td><?= esc($e['titre']) ?></td>
          <td><?= esc($e['date']) ?></td>
          <td><?= esc($e['lieu']) ?></td>
          <td class="text-end">
            <a href="/admin/evenements/<?= $e['id'] ?>/presences" class="btn btn-sm btn-outline-info">Voir</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($derniersEvenements)): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">Aucun événement.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3">
  <a href="/admin/evenements" class="btn btn-primary"><i class="bi bi-calendar-event"></i> Gérer les événements</a>
  <a href="/admin/participants" class="btn btn-outline-primary"><i class="bi bi-people"></i> Gérer les participants</a>
</div>
<?= $this->endSection() ?>