<?php ob_start(); ?>

<h1>Saisie d'une intervention</h1>

<?php if (!empty($error)): ?>
  <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/intervention/store">
  <p>
    <label>Date du jour<br>
      <input type="date" name="date_jour" value="<?= date('Y-m-d') ?>" required>
    </label>
  </p>

  <p>
    <label>Tracteur<br>
      <select name="tracteur_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($tracteurs as $t): ?>
          <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['immatriculation'] . ' (' . $t['marque'] . ')') ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Chauffeur<br>
      <select name="chauffeur_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($chauffeurs as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Parcelle<br>
      <select name="parcelle_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($parcelles as $p): ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom'] . ' (' . $p['surface_ha'] . ' ha)') ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Date et heure de début<br>
      <input type="datetime-local" name="date_heure_debut" required>
    </label>
  </p>

  <p>
    <label>Date et heure de fin<br>
      <input type="datetime-local" name="date_heure_fin" required>
    </label>
  </p>

  <p>
    <label>Montant recette (Ar)<br>
      <input type="number" name="montant_recette" min="0" step="1000" required>
    </label>
  </p>

  <p>
    <label>Montant gasoil (Ar)<br>
      <input type="number" name="montant_gasoil" min="0" step="1000" value="0" required>
    </label>
  </p>

  <button type="submit">Enregistrer l'intervention</button>
  <a href="/">Annuler</a>
</form>

<?php $content = ob_get_clean();
include __DIR__ . '/layout.php'; ?>