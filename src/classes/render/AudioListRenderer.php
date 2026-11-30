<?php 

namespace iutnc\deefy\render;
use \iutnc\deefy\audio\lists as lst;
use iutnc\deefy\audio\tracks as trk;

class AudioListRenderer{

    public function __construct( 
		public lst\AudioList $playlist,
	) {}
	
	public function render(): string {
        $nomSafe = htmlspecialchars($this->playlist->__get("nom"), ENT_QUOTES, 'UTF-8');
        $ch = '<p>Nom : ' . $nomSafe . '</p>';

        foreach($this->playlist->__get('pistes') as $p){
           if ($p instanceof trk\PodcastTrack) {
                $prender = new PodcastTrackRender($p);

            } elseif ($p instanceof trk\AlbumTrack) {
                $prender = new AlbumTrackRenderer($p);

            }

            $ch .= '<p>Piste : ' . $prender->render() . '</p><br>';
            
        }
        return $ch;
	}
}