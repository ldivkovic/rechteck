<?php

namespace ldivkovic\Flaechen;
class Gesamt
{

    private array $flaechen = [];

    public function addFlaeche(Rechteck $rechteck): void{
        $this->flaechen[] = $rechteck;

    }

}