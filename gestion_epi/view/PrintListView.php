<?php
namespace view;

use model\Manufacturer;

/**
 * Vue imprimable de la liste des matériels
 * @author Groupe Model
 * @version 20241205
 */
class PrintListView extends View {

    /**
     * Affiche la liste des matériels avec formulaire de filtres
     * @param array $materials liste de \model\Material
     * @param array $criteria critères de recherche actifs
     * @param Manufacturer[] $manufacturers liste des fabricants pour le filtre
     */
    public function listAll(array $materials, array $criteria, array $manufacturers) {
        $this->getHeader();

        // Formulaire de filtres (non imprimé)
        echo '<div class="no-print">';
        echo '<h2>Recherche de matériels</h2>';
        echo '<form method="get" action="">';
        echo '<input type="hidden" name="route" value="print" />';
        echo '<input type="hidden" name="action" value="list" />';

        echo '<p>Fabricant : <select name="manufacturer_id"><option value="">-- Tous --</option>';
        foreach ($manufacturers as $f) {
            $sel = (isset($criteria['manufacturer_id']) && $criteria['manufacturer_id'] == $f->getId()) ? 'selected' : '';
            echo '<option value="' . $f->getId() . '" ' . $sel . '>'
                . htmlspecialchars($f->getName()) . '</option>';
        }
        echo '</select></p>';

        echo '<p>Type (id) : <input type="number" name="type_id" value="'
            . (isset($criteria['type_id']) ? $criteria['type_id'] : '') . '" /></p>';

        echo '<p>Année d\'acquisition : <input type="number" name="year" value="'
            . (isset($criteria['year']) ? $criteria['year'] : '') . '" /></p>';

        echo '<p>Créateur (id) : <input type="number" name="user_id" value="'
            . (isset($criteria['user_id']) ? $criteria['user_id'] : '') . '" /></p>';

        echo '<p><input type="submit" value="Rechercher" /> '
            . '<button type="button" onclick="window.print()">Imprimer</button></p>';
        echo '</form></div>';

        // Tableau imprimable
        echo '<h2>Liste des matériels (' . count($materials) . ')</h2>';
        echo '<table><thead><tr>'
            . '<th>ID</th><th>Marquage</th><th>Modèle</th><th>Type</th>'
            . '<th>Fabricant</th><th>Acquisition</th><th>Créateur</th>'
            . '<th>Perdu</th><th>Réformé</th>'
            . '</tr></thead><tbody>';

        foreach ($materials as $m) {
            echo '<tr>';
            echo '<td>' . $m->getId() . '</td>';
            echo '<td>' . htmlspecialchars($m->getMarking()) . '</td>';
            echo '<td>' . htmlspecialchars((string)$m->getModelName()) . '</td>';
            echo '<td>' . htmlspecialchars((string)$m->getTypeName()) . '</td>';
            echo '<td>' . htmlspecialchars((string)$m->getManufacturerName()) . '</td>';
            echo '<td>' . htmlspecialchars((string)$m->getAcquisitionDate()) . '</td>';
            echo '<td>' . htmlspecialchars((string)$m->getUserFullName()) . '</td>';
            echo '<td>' . ($m->isLost() ? 'Oui' : 'Non') . '</td>';
            echo '<td>' . ($m->isReformed() ? 'Oui' : 'Non') . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';

        echo '<div class="no-print"><p><button type="button" onclick="window.print()">Imprimer</button></p></div>';

        $this->getFooter();
    }
}