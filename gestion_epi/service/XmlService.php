<?php
namespace service;

use dao\ManufacturerDao;
use dao\MaterialDao;
use dao\Connection;

/**
 * Service d'export / import XML de la base EPI
 * @author Groupe Model
 * @version 20241205
 */
class XmlService {

    /**
     * Construit le XML complet de la base
     * @return string contenu XML
     */
    public function buildXml() {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $root = $dom->createElement('epi_data');
        $dom->appendChild($root);

        // --- Fabricants ---
        $manufacturers = (new ManufacturerDao())->readAll();
        $nodeMan = $dom->createElement('manufacturers');
        $root->appendChild($nodeMan);
        foreach ($manufacturers as $m) {
            $el = $dom->createElement('manufacturer');
            $el->setAttribute('id', $m->getId());
            $el->appendChild($dom->createElement('name', htmlspecialchars($m->getName())));
            $el->appendChild($dom->createElement('short_name', htmlspecialchars((string)$m->getShortName())));
            $nodeMan->appendChild($el);
        }

        // --- Matériels ---
        $materials = (new MaterialDao())->readAll();
        $nodeMat = $dom->createElement('materials');
        $root->appendChild($nodeMat);
        foreach ($materials as $m) {
            $el = $dom->createElement('material');
            $el->setAttribute('id', $m->getId());
            $el->appendChild($dom->createElement('date', (string)$m->getDate()));
            $el->appendChild($dom->createElement('marking', htmlspecialchars($m->getMarking())));
            $el->appendChild($dom->createElement('distinctive_sign', htmlspecialchars((string)$m->getDistinctiveSign())));
            $el->appendChild($dom->createElement('service_date', (string)$m->getServiceDate()));
            $el->appendChild($dom->createElement('acquisition_date', (string)$m->getAcquisitionDate()));
            $el->appendChild($dom->createElement('group_number', $m->getGroupNumber()));
            $el->appendChild($dom->createElement('is_lost', $m->isLost() ? 'true' : 'false'));
            $el->appendChild($dom->createElement('is_reformed', $m->isReformed() ? 'true' : 'false'));
            $el->appendChild($dom->createElement('model_id', (string)$m->getModelId()));
            $el->appendChild($dom->createElement('user_id', (string)$m->getUserId()));
            $nodeMat->appendChild($el);
        }

        // --- Contrôles ---
        $nodeCtrl = $dom->createElement('controls');
        $root->appendChild($nodeCtrl);
        $req = 'SELECT date, rapport, is_exceptional, user_id, material_id FROM control';
        $res = Connection::getConnection()->query($req);
        while ($c = $res->fetch(\PDO::FETCH_ASSOC)) {
            $el = $dom->createElement('control');
            $el->appendChild($dom->createElement('date', $c['date']));
            $el->appendChild($dom->createElement('rapport', htmlspecialchars($c['rapport'])));
            $el->appendChild($dom->createElement('is_exceptional', $c['is_exceptional'] ? 'true' : 'false'));
            $el->appendChild($dom->createElement('user_id', $c['user_id']));
            $el->appendChild($dom->createElement('material_id', $c['material_id']));
            $nodeCtrl->appendChild($el);
        }

        return $dom->saveXML();
    }

    /**
     * Importe un fichier XML dans la base
     * @param string $file_path chemin du fichier XML
     * @return array ['imported' => int, 'errors' => string[]]
     */
    public function importXml($file_path) {
        $errors = array();
        $imported = 0;

        // Sécurité : empêche les attaques XXE
        if (function_exists('libxml_disable_entity_loader')) {
            libxml_disable_entity_loader(true);
        }
        libxml_use_internal_errors(true);

        $xml = simplexml_load_file($file_path, 'SimpleXMLElement', LIBXML_NONET);
        if ($xml === false) {
            foreach (libxml_get_errors() as $err) {
                $errors[] = trim($err->message);
            }
            libxml_clear_errors();
            return array('imported' => 0, 'errors' => $errors);
        }

        $connect = Connection::getConnection();

        // --- Fabricants ---
        if (isset($xml->manufacturers)) {
            $req = 'INSERT INTO manufacturer (id, name, short_name) '
                 . 'VALUES (:id, :name, :short) '
                 . 'ON DUPLICATE KEY UPDATE name=VALUES(name), short_name=VALUES(short_name)';
            $st = $connect->prepare($req);
            foreach ($xml->manufacturers->manufacturer as $m) {
                $st->execute(array(
                    ':id'    => (int)$m['id'],
                    ':name'  => (string)$m->name,
                    ':short' => (string)$m->short_name
                ));
                $imported++;
            }
        }

        // --- Matériels ---
        if (isset($xml->materials)) {
            $req = 'INSERT INTO material '
                 . '(id, date, marking, distinctive_sign, service_date, acquisition_date, '
                 . ' group_number, is_lost, is_reformed, model_id, user_id) '
                 . 'VALUES (:id, :date, :marking, :ds, :sd, :ad, :gn, :il, :ir, :mid, :uid) '
                 . 'ON DUPLICATE KEY UPDATE '
                 . 'date=VALUES(date), marking=VALUES(marking), distinctive_sign=VALUES(distinctive_sign), '
                 . 'service_date=VALUES(service_date), acquisition_date=VALUES(acquisition_date), '
                 . 'group_number=VALUES(group_number), is_lost=VALUES(is_lost), '
                 . 'is_reformed=VALUES(is_reformed), model_id=VALUES(model_id), user_id=VALUES(user_id)';
            $st = $connect->prepare($req);
            foreach ($xml->materials->material as $m) {
                $st->execute(array(
                    ':id'      => (int)$m['id'],
                    ':date'    => (string)$m->date,
                    ':marking' => (string)$m->marking,
                    ':ds'      => (string)$m->distinctive_sign,
                    ':sd'      => (string)$m->service_date,
                    ':ad'      => (string)$m->acquisition_date,
                    ':gn'      => (int)$m->group_number,
                    ':il'      => ((string)$m->is_lost === 'true') ? 1 : 0,
                    ':ir'      => ((string)$m->is_reformed === 'true') ? 1 : 0,
                    ':mid'     => (int)$m->model_id,
                    ':uid'     => (int)$m->user_id
                ));
                $imported++;
            }
        }

        // --- Contrôles ---
        if (isset($xml->controls)) {
            $req = 'INSERT IGNORE INTO control (date, rapport, is_exceptional, user_id, material_id) '
                 . 'VALUES (:date, :rapport, :ie, :uid, :mid)';
            $st = $connect->prepare($req);
            foreach ($xml->controls->control as $c) {
                $st->execute(array(
                    ':date'    => (string)$c->date,
                    ':rapport' => (string)$c->rapport,
                    ':ie'      => ((string)$c->is_exceptional === 'true') ? 1 : 0,
                    ':uid'     => (int)$c->user_id,
                    ':mid'     => (int)$c->material_id
                ));
                $imported++;
            }
        }

        return array('imported' => $imported, 'errors' => $errors);
    }
}