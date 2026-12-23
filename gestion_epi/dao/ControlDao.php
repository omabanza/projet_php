<?php
namespace dao;
use \PDO;

/**
 * Classe DAO pour la persistance des contrôles périodiques
 * @author Groupe Model (Orlane, Gatlin, Mareme)
 * @version 20241205
 */
class ControlDao extends Dao {

    /**
     * Retourne l'historique des contrôles d'un matériel
     * @param int $material_id
     * @return array tableau associatif avec clés date, rapport, is_exceptional, controller_name
     */
    public function readByMaterial(int $material_id) {
        $req = 'SELECT c.`date`, c.rapport, c.is_exceptional,
                       CONCAT(u.first_name, " ", u.last_name) AS controller_name
                FROM control c
                LEFT JOIN `user` u ON u.id = c.user_id
                WHERE c.material_id = :id
                ORDER BY c.`date` DESC';

        $statement = $this->connect->prepare($req);
        $statement->execute(array(':id' => $material_id));
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}