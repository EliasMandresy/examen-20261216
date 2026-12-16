<?php
namespace App\Models;

use PDO;

class InterventionModel
{
    public function __construct(private PDO $db) {}

    /**
     * Liste par jour : tracteur + chauffeur + hectares + recette + gasoil
     * (Demande 1 de l'examen)
     */
    public function listeParJour(string $date): array
    {
        $sql = "
            SELECT
                t.immatriculation,
                c.nom || ' ' || c.prenom AS chauffeur,
                SUM(p.surface_ha)        AS hectares,
                SUM(i.montant_recette)   AS recette,
                SUM(i.montant_gasoil)    AS gasoil
            FROM intervention i
            JOIN affectation_jour a ON a.id = i.affectation_id
            JOIN tracteur t         ON t.id = a.tracteur_id
            JOIN chauffeur c        ON c.id = a.chauffeur_id
            JOIN parcelle p         ON p.id = i.parcelle_id
            WHERE a.date_jour = ?
            GROUP BY a.id, t.immatriculation, c.nom, c.prenom
            ORDER BY t.immatriculation
        ";
        $st = $this->db->prepare($sql);
        $st->execute([$date]);
        return $st->fetchAll();
    }

    // TODO : méthode pour créer une intervention
    // (gérer d'abord l'affectation_jour si elle n'existe pas encore)
}
