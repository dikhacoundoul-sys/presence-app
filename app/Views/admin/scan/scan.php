<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h4 class="text-center mb-3"><i class="bi bi-qr-code-scan"></i> Scan — <?= esc($evenement['titre']) ?></h4>
      <div id="reader" class="mx-auto" style="width:100%; max-width:350px;"></div>
      <div id="result" class="alert mt-3 d-none" role="alert"></div>
      <a href="/admin/evenements/<?= $evenement['id'] ?>/presences" class="btn btn-outline-info mt-2">
        <i class="bi bi-list-check"></i> Voir la liste en temps réel
      </a>
    </div>
  </div>
</div>
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
const evenementId = <?= $evenement['id'] ?>;
const resultEl = document.getElementById('result');
let isProcessing = false;
function onScanSuccess(decodedText) {
    if (isProcessing) return;
    isProcessing = true;
    fetch("<?= base_url('admin/scan/process') ?>", {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `code=${encodeURIComponent(decodedText)}&evenement_id=${evenementId}&<?= csrf_token() ?>=<?= csrf_hash() ?>`
    })
    .then(res => res.json())
    .then(data => {
        resultEl.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');
        resultEl.classList.add(
            data.status === 'success' ? 'alert-success' :
            data.status === 'warning' ? 'alert-warning' : 'alert-danger'
        );
        resultEl.textContent = data.message;
        setTimeout(() => { isProcessing = false; }, 2000);
    });
}
const html5QrCode = new Html5Qrcode("reader");
html5QrCode.start(
    { facingMode: "environment" },
    { fps: 10, qrbox: 250 },
    onScanSuccess
);
</script>
<?= $this->endSection() ?>