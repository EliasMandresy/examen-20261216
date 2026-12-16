<?php
namespace App\Models;

use PDO;

class SalaireModel
{
    public function __construct(private PDO $db) {}

    /**
     * Retourne les pourcentages en vigueur à une date donnée
     * (le plus récent dont date_effet <= $date)
     */
    public function getPourcentagesPourDate(string $date): array
    {
        $st = $this->db->prepare("
            SELECT pourcentage_bas, pourcentage_haut
            FROM pourcentage_salaire
            WHERE date_effet <= ?
            ORDER BY date_effet DESC
            LIMIT 1
        ");
        $st->execute([$date]);
        $row = $st->fetch();
        return $row ?: ['pourcentage_bas' => 6, 'pourcentage_haut' => 20];
    }

    public function getPourcentagesActuels(): array
    {
        return $this->getPourcentagesPourDate(date('Y-m-d'));
    }

    public function ajouterPourcentages(float $bas, float $haut, string $dateEffet): void
    {
        $st = $this->db->prepare("
            INSERT INTO pourcentage_salaire (pourcentage_bas, pourcentage_haut, date_effet)
            VALUES (?, ?, ?)
        ");
        $st->execute([$bas, $haut, $dateEffet]);
    }

    /**
     * Salaire journalier de chaque chauffeur pour une date
     * Règle : 20% si recette_jour >= recette_min du tracteur, sinon 6%
     */
    public function salairesJournaliers(string $date): array
    {
        $pct = $this->getPourcentagesPourDate($date);

        $sql = "
            SELECT
                c.id AS chauffeur_id,
                c.nom || ' ' || c.prenom AS chauffeur,
                t.immatriculation,
                t.recette_min,
                SUM(i.montant_recette) AS recette_jour
            FROM intervention i
            JOIN affectation_jour a ON a.id = i.affectation_id
            JOIN tracteur t         ON t.id = a.tracteur_id
            JOIN chauffeur c        ON c.id = a.chauffeur_id
            WHERE a.date_jour = ?
            GROUP BY c.id, c.nom, c.prenom, t.immatriculation, t.recette_min
        ";
        $st = $this->db->prepare($sql);
        $st->execute([$date]);
        $rows = $st->fetchAll();

        foreach ($rows as &$r) {
            $taux = ($r['recette_jour'] >= $r['recette_min'])
                ? $pct['pourcentage_haut']
                : $pct['pourcentage_bas'];
            $r['taux']   = $taux;
            $r['salaire'] = round($r['recette_jour'] * $taux / 100, 2);
        }
        unset($r);

        return $rows;
    }
}
