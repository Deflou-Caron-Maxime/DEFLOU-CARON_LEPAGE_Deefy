<?php

namespace iutnc\deefy\action;

use iutnc\deefy\render\AudioListRenderer;

class AfficherPlaylistSessionAction extends Action{
    
    public function execute():string{
        if(empty($_SESSION['playlist'])){
            return '<p>Aucune playlist enregistré dans votre session, ajoutez-en une en 
            ajoutant une nouvelle playlist ou en cliquant sur une playlist existante </p>';
        }

    
        $playlistCourante = unserialize($_SESSION['playlist']);
        $render = new AudioListRenderer($playlistCourante);
        
        $html = $render->render();
        
        $html .= '<p><a href="?action=add-track">Ajouter une piste à votre playlist</a>';


        return $html;

    }
    
}