<?php

namespace ldivkovic\Flaechen;
class Gesamt
{

    private array $flaechen = [];

    public function addFlaeche(Rechteck $rechteck): void{
        $this->flaechen[] = $rechteck;

    }

    public function getFlaeche(): float{
        $sum = 0;

        foreach ($this->flaechen as $rechteck){
            $sum += $rechteck->getFlaeche();
        }

        return $sum;

    }

}