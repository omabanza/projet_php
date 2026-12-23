<?php
namespace dao;
use \PDO;
use model\Material;

/**
 * Classe DAO pour la persistance des matériels
 * @author Groupe Model (Orlane, Gatlin, Mareme)
 * @version 20241205
 */
class MaterialDao extends Dao {

    /**
     * Recherche des matériels avec filtres optionnels
     * @param array $criteria clés possibles : manufacturer_id, type_id, year, user_id
     * @return \model\Material[]
     */
    public function search(array $criteria = array()) {
        $liste = array();
        $req = 'SELECT m.id, m.`date`, m.marking, m.distinctive_sign,
                       m.service_date, m.acquisition_date, m.group_number,
                       m.is_lost, m.is_reformed, m.model_id, m.user_id,
                       mo.name AS model_name,
                       t.name AS type_name,
                       f.name AS manufacturer_name,
                       CONCAT(u.first_name, " ", u.last_name) AS user_full_name
                FROM material m
                LEFT JOIN model mo ON mo.id = m.model_id
                LEFT JOIN type t ON t.id = mo.type_id
                LEFT JOIN manufacturer f ON f.id = mo.manufacturer_id
                LEFT JOIN `user` u ON u.id = m.user_id
                WHERE 1=1';

        $params = array();
        if (!empty($criteria['manufacturer_id'])) {
            $req .= ' AND f.id = :manufacturer_id';
            $params[':manufacturer_id'] = $criteria['manufacturer_id'];
        }
        if (!empty($criteria['type_id'])) {
            $req .= ' AND t.id = :type_id';
            $params[':type_id'] = $criteria['type_id'];
        }
        if (!empty($criteria['year'])) {
            $req .= ' AND YEAR(m.acquisition_date) = :year';
            $params[':year'] = $criteria['year'];
        }
        if (!empty($criteria['user_id'])) {
            $req .= ' AND u.id = :user_id';
            $params[':user_id'] = $criteria['user_id'];
        }

        $req .= ' ORDER BY m.id';
        $statement = $this->connect->prepare($req);
        $statement->execute($params);

        while ($l = $statement->fetch(PDO::FETCH_ASSOC)) {
            $m = new Material(
                $l['marking'],
                $l['date'],
                $l['distinctive_sign'],
                $l['service_date'],
                $l['acquisition_date'],
                (int)$l['group_number'],
                (bool)$l['is_lost'],
                (bool)$l['is_reformed'],
                (int)$l['model_id'],
                (int)$l['user_id'],
                (int)$l['id']
            );
            $m->setModelName($l['model_name']);
            $m->setTypeName($l['type_name']);
            $m->setManufacturerName($l['manufacturer_name']);
            $m->setUserFullName($l['user_full_name']);
            $liste[] = $m;
        }
        return $liste;
    }

    /**
     * Lit un matériel avec toutes ses jointures (pour la fiche de vie)
     * @param int $id
     * @return NULL|\model\Material
     */
    public function readFull(int $id) {
        $req = 'SELECT m.*, mo.name AS model_name, mo.life_time, mo.ce,
                       mo.manufacturer_id, t.name AS type_name,
                       f.name AS manufacturer_name,
                       CONCAT(u.first_name, " ", u.last_name) AS user_full_name
                FROM material m
                LEFT JOIN model mo ON mo.id = m.model_id
                LEFT JOIN type t ON t.id = mo.type_id
                LEFT JOIN manufacturer f ON f.id = mo.manufacturer_id
                LEFT JOIN `user` u ON u.id = m.user_id
                WHERE m.id = :id';

        $statement = $this->connect->prepare($req);
        $statement->execute(array(':id' => $id));

        if ($l = $statement->fetch(PDO::FETCH_ASSOC)) {
            $m = new Material(
                $l['marking'],
                $l['date'],
                $l['distinctive_sign'],
                $l['service_date'],
                $l['acquisition_date'],
                (int)$l['group_number'],
                (bool)$l['is_lost'],
                (bool)$l['is_reformed'],
                (int)$l['model_id'],
                (int)$l['user_id'],
                (int)$l['id']
            );
            $m->setModelName($l['model_name']);
            $m->setTypeName($l['type_name']);
            $m->setManufacturerName($l['manufacturer_name']);
            $m->setUserFullName($l['user_full_name']);
            return $m;
        }
        return null;
    }

    /**
     * Retourne la liste complète des matériels (utilisé pour l'export XML)
     * @return \model\Material[]
     */
    public function readAll() {
        return $this->search();
    }
}