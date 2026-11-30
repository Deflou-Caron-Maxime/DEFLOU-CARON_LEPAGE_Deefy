<?php
declare(strict_types=1);

namespace iutnc\deefy\render;

use \iutnc\deefy\audio\tracks as atr;


class PodcastTrackRender{


	
	public function __construct( 
		public atr\PodcastTrack $piste
	) {}
	
	public function render(): string {
		 return "<div>"
            . '<h3>' . $this->piste->titre . '</h3>'
            . '<p>Auteur : '. $this->piste->getAuteur() . '</p>'
            . '<p>Date : '. $this->piste->getDate() . '</p>'
			. "<audio controls src=\"{$this->piste->chemin}\"></audio>"
            . '<p>Chemin : ' . $this->piste->chemin . '</p>'
            . '</div>';
	}
	
}