<?php ob_start(); ?>

<h1>Coopérative de tracteurs – Antsirabe</h1>

<p>Application de gestion des interventions, de la disponibilité des tracteurs et des salaires des chauffeurs.</p>

<ul>
  <li><a href="/intervention/ajouter">Saisir une intervention</a></li>
  <li><a href="/liste">Voir la liste par jour</a></li>
  <li><a href="/salaires">Voir les salaires journaliers</a></li>
</ul>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>