<?php
namespace controller;

use service\XmlService;
use view\XmlView;
use view\DefaultView;

/**
 * Contrôleur pour l'export / import XML
 * @author Groupe Model
 * @version 20241205
 */
class XmlCtrl extends Controller {

    public function __construct() {
        parent::__construct();

        if ($this->method == 'GET' && $this->action == '') {
            (new XmlView())->index();
        } elseif ($this->method == 'GET' && $this->action == 'export') {
            $this->export();
        } elseif ($this->method == 'POST' && $this->action == 'import') {
            $this->import();
        } else {
            (new DefaultView())->error404();
        }
    }

    /**
     * Génère et envoie le fichier XML en téléchargement
     */
    private function export() {
        $xml = (new XmlService())->buildXml();
        $filename = 'epi_backup_' . date('Ymd_His') . '.xml';
        header('Content-Type: application/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xml));
        echo $xml;
        exit;
    }

    /**
     * Traite l'upload d'un fichier XML et lance l'import
     */
    private function import() {
        if (!isset($_FILES['xml_file']) || $_FILES['xml_file']['error'] != UPLOAD_ERR_OK) {
            $_SESSION['notification'] = 'Erreur lors de l\'upload du fichier.';
            header('Location: ?route=xml');
            return;
        }
        $result = (new XmlService())->importXml($_FILES['xml_file']['tmp_name']);
        if (count($result['errors']) > 0) {
            $_SESSION['notification'] = 'Import partiel : ' . $result['imported']
                . ' enregistrements. Erreurs : ' . implode('; ', $result['errors']);
        } else {
            $_SESSION['notification'] = 'Import réussi : ' . $result['imported'] . ' enregistrements.';
        }
        header('Location: ?route=xml');
    }
}