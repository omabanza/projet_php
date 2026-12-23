<?php
namespace view;

use model\Material;

/**
 * Vue imprimable de la fiche de vie d'un matériel
 * @author Groupe Model
 * @version 20241205
 */
class LifeSheetView extends View {

    /**
     * Affiche la fiche de vie d'un matériel et son historique de contrôles
     * @param Material $m le matériel
     * @param array $controls historique des contrôles (clés: date, rapport, is_exceptional, controller_name)
     */
    public function lifeSheet(Material $m, array $controls) {
        $this->getHeader();

        echo '<h2>Fiche de vie du matériel #' . $m->getId() . '</h2>';

        echo '<section><h3>Identification</h3>';
        echo '<p><strong>Marquage :</strong> ' . htmlspecialchars($m->getMarking()) . '</p>';
        echo '<p><strong>Date :</strong> ' . htmlspecialchars((string)$m->getDate()) . '</p>';
        echo '<p><strong>Signe distinctif :</strong> ' . htmlspecialchars((string)$m->getDistinctiveSign()) . '</p>';
        echo '<p><strong>Mise en service :</strong> ' . htmlspecialchars((string)$m->getServiceDate()) . '</p>';
        echo '<p><strong>Acquisition :</strong> ' . htmlspecialchars((string)$m->getAcquisitionDate()) . '</p>';
        echo '<p><strong>N° de groupe :</strong> ' . $m->getGroupNumber() . '</p>';
        echo '<p><strong>Perdu :</strong> ' . ($m->isLost() ? 'Oui' : 'Non')
            . ' — <strong>Réformé :</strong> ' . ($m->isReformed() ? 'Oui' : 'Non') . '</p>';
        echo '<p><strong>Modèle :</strong> ' . htmlspecialchars((string)$m->getModelName()) . '</p>';
        echo '<p><strong>Type :</strong> ' . htmlspecialchars((string)$m->getTypeName()) . '</p>';
        echo '<p><strong>Fabricant :</strong> ' . htmlspecialchars((string)$m->getManufacturerName()) . '</p>';
        echo '<p><strong>Créateur :</strong> ' . htmlspecialchars((string)$m->getUserFullName()) . '</p>';
        echo '</section>';

        echo '<section><h3>Historique des contrôles</h3>';
        if (count($controls) == 0) {
            echo '<p>Aucun contrôle enregistré.</p>';
        } else {
            echo '<table><thead><tr>'
                . '<th>Date</th><th>Rapport</th><th>Exceptionnel</th><th>Contrôleur</th>'
                . '</tr></thead><tbody>';
            foreach ($controls as $c) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars((string)$c['date']) . '</td>';
                echo '<td>' . htmlspecialchars((string)$c['rapport']) . '</td>';
                echo '<td>' . ($c['is_exceptional'] ? 'Oui' : 'Non') . '</td>';
                echo '<td>' . htmlspecialchars((string)$c['controller_name']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
        }
        echo '</section>';

        echo '<div class="no-print"><p>'
            . '<button type="button" onclick="window.print()">Imprimer</button> '
            . '<a href="?route=print&action=list">Retour à la liste</a>'
            . '</p></div>';

        $this->getFooter();
    }
}