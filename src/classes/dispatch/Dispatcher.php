<?php

namespace iutnc\deefy\dispatch;

class Dispatcher {
    private String $action;
    private array $routes;
    public function __construct(){
        if (isset($_GET['action'])){
            $this->action = $_GET['action'];
        } else {
            $this->action = 'default';
        }
        
    }

    public function run() : void {
        if (isset($this->routes[$this->action])) {
			$html = (new ($this->routes[$this->action])())->execute();
			$this->renderPage($html);	
		} else {
			throw new \Exception("Action '{$this->action}' not found");	
		}
    }
            

    public function addRoute(string $action, string $class) : self {
        $this->routes[$action] = $class;
        return $this;
    }

    private function renderPage(string $html) : void {
        echo <<<HTML
        <!DOCTYPE HTML>
        <html lang='fr'>
        <head>
            <title>Deefy</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="style.css" rel="stylesheet">
        </head>
            <body>
                <div class="accueil">
                    <h1 class ="titre">Mini-Projet Deefy</h1>
                    <div class = "barre-navigation"> 
                        <a href='?action=default'>Accueil</a>
                        <a href='?action=add-playlist'>Nouvelle playlist</a>
                        <a href='?action=show-playlist'>Voir vos playlists</a>
                        <a href='?action=playlist-session'>Voir la playlist courante</a>
                        <a href='?action=clear-session'>Vider le cache</a>
                    </div>
                </div>
                <div class="contenu">
                    $html
                <div>
            </body>
        </html>
        HTML;
    }
}