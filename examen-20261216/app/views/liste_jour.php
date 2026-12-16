<?php ob_start(); ?>

<h1>Liste par jour</h1>

<form method="get" action="/liste" style="margin-bottom:1.5rem">
  <label>Date :
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
  </label>
  <button type="submit">Filtrer</button>
</form>

<?php if (empty($lignes)): ?>
  <p>Aucune intervention pour cette date.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Tracteur</th>
        <th>Chauffeur</th>
        <th>Hectares</th>
        <th>Recette (Ar)</th>
        <th>Gasoil (Ar)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($lignes as $l): ?>
        <tr>
          <td><?= htmlspecialchars($l['immatriculation']) ?></td>
          <td><?= htmlspecialchars($l['chauffeur']) ?></td>
          <td><?= number_format($l['hectares'], 2) ?></td>
          <td><?= number_format($l['recette'], 0, ',', ' ') ?></td>
          <td><?= number_format($l['gasoil'], 0, ',', ' ') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
