<?php
namespace view;

/**
 * Vue pour l'export / import XML
 * @author Groupe Model
 * @version 20241205
 */
class XmlView extends View {

    /**
     * Page d'accueil : lien vers l'export et formulaire d'import
     */
    public function index() {
        $this->getHeader();

        echo '<h2>Sauvegarde / Restauration XML</h2>';

        echo '<section><h3>Exporter</h3>';
        echo '<p><a href="?route=xml&action=export">Télécharger la sauvegarde XML</a></p>';
        echo '</section>';

        echo '<section><h3>Importer</h3>';
        echo '<p>Attention : les enregistrements dont l\'id existe déjà seront écrasés.</p>';
        echo '<form method="post" action="?route=xml&action=import" enctype="multipart/form-data">';
        echo '<p><input type="file" name="xml_file" accept=".xml" required /></p>';
        echo '<p><input type="submit" value="Importer" /></p>';
        echo '</form></section>';

        $this->getFooter();
    }
}