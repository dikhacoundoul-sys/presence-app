<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4><i class="bi bi-list-check"></i> Présences : <?= esc($evenement['titre']) ?></h4>
  <div class="d-flex gap-2">
    <a href="/admin/evenements/<?= $evenement['id'] ?>/export/pdf" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
    <a href="/admin/evenements/<?= $evenement['id'] ?>/export/excel" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
    <a href="/admin/evenements/<?= $evenement['id'] ?>/scan" class="btn btn-primary"><i class="bi bi-qr-code-scan"></i> Scanner</a>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped align-middle mb-0" id="presenceTable">
      <thead class="table-light">
        <tr><th>Nom</th>
        <th>Prénom</th>
        <th>Heure d'arrivée</th>
        <th>Statut</th>
    </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>
<p class="text-muted small mt-2"><i class="bi bi-arrow-repeat"></i> Actualisation automatique toutes les 5 secondes</p>
<script>
const evenementId = <?= $evenement['id'] ?>;
function chargerPresences() {
    fetch(`/admin/evenements/${evenementId}/presences/json`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#presenceTable tbody');
            tbody.innerHTML = '';
            if (data.presences.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Aucune présence enregistrée.</td></tr>';
                return;
            }
            data.presences.forEach(p => {
                tbody.innerHTML += `<tr>
                    <td>${p.nom}</td>
                    <td>${p.prenom}</td>
                    <td>${p.heure_arrivee}</td>
                    <td><span class="badge bg-success">${p.statut}</span></td>
                </tr>`;
            });
        });
}
chargerPresences();
setInterval(chargerPresences, 5000);
</script>
<?= $this->endSection() ?>