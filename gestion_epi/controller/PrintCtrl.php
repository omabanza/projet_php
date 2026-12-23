<?php
namespace controller;

use dao\MaterialDao;
use dao\ControlDao;
use dao\ManufacturerDao;
use view\PrintListView;
use view\LifeSheetView;
use view\DefaultView;

/**
 * Contrôleur pour les impressions : liste de matériels et fiche de vie
 * @author Groupe Model (Orlane, Gatlin, Mareme)
 * @version 20241205
 */
class PrintCtrl extends Controller {

    public function __construct() {
        parent::__construct();

        if ($this->method == 'GET' && ($this->action == 'list' || $this->action == '')) {
            $this->printList();
        } elseif ($this->method == 'GET' && $this->action == 'life_sheet') {
            $this->printLifeSheet();
        } else {
            (new DefaultView())->error404();
        }
    }

    /**
     * Impression de la liste des matériels (avec filtres optionnels)
     */
    private function printList() {
        $criteria = array();
        if (!empty($_GET['manufacturer_id'])) $criteria['manufacturer_id'] = (int)$_GET['manufacturer_id'];
        if (!empty($_GET['type_id']))         $criteria['type_id']         = (int)$_GET['type_id'];
        if (!empty($_GET['year']))            $criteria['year']            = (int)$_GET['year'];
        if (!empty($_GET['user_id']))         $criteria['user_id']         = (int)$_GET['user_id'];

        $materials     = (new MaterialDao())->search($criteria);
        $manufacturers = (new ManufacturerDao())->readAll();

        $view = new PrintListView();
        $view->listAll($materials, $criteria, $manufacturers);
    }

    /**
     * Impression de la fiche de vie d'un matériel
     */
    private function printLifeSheet() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id == 0) {
            (new DefaultView())->error404();
            return;
        }
        $material = (new MaterialDao())->readFull($id);
        if ($material == null) {
            (new DefaultView())->error404();
            return;
        }
        $controls = (new ControlDao())->readByMaterial($id);

        $view = new LifeSheetView();
        $view->lifeSheet($material, $controls);
    }
}