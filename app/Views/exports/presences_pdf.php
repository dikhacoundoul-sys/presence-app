<!DOCTYPE html>
<html>
<head>
<style>
    body { 
        font-family: Arial, 
        sans-serif; font-size: 12px;
    }
    h2 { 
        text-align: center; 
    }
    table {
         width: 100%; 
         border-collapse: collapse;
         margin-top: 20px; 
    }
    th, td { 
        border: 1px solid #333; 
        padding: 6px 8px; 
        text-align: left; 
    }
    th { 
        background: #eee; 
    }
</style>
</head>
<body>
    <h2>Liste des présences</h2>
    <p><strong>Événement :</strong> <?= esc($evenement['titre']) ?></p>
    <p><strong>Date :</strong> <?= esc($evenement['date']) ?> — <strong>Lieu :</strong> <?= esc($evenement['lieu']) ?></p>
    <table>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Heure d'arrivée</th>
            <th>Statut</th>
        </tr>
        <?php foreach ($presences as $p): ?>
        <tr>
            <td><?= esc($p['nom']) ?></td>
            <td><?= esc($p['prenom']) ?></td>
            <td><?= esc($p['email']) ?></td>
            <td><?= esc($p['heure_arrivee']) ?></td>
            <td><?= esc($p['statut']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p style="margin-top:30px;">Total présents : <?= count($presences) ?></p>
</body>
</html>