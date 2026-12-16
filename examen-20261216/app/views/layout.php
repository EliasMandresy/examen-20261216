<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Coopérative de tracteurs</title>
<style>
  body { font-family: sans-serif; max-width: 900px; margin: 2rem auto; }
  nav a { margin-right: 1rem; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: .5rem; border-bottom: 1px solid #ddd; text-align: left; }
  .error { color: #b00; }
</style>
</head>
<body>
<nav>
  <a href="/">Accueil</a>
  <a href="/intervention/ajouter">Saisie intervention</a>
  <a href="/liste">Liste par jour</a>
</nav>
<?= $content ?>
</body>
</html>
