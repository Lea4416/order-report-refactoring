<?php

require_once("./src/Core/Db.php");

class ShippingZone{
 
 private array $paths;
    public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }

    /**
     * Afficher les zones de livraison
     *
     * @return void
     */
     public function afficher()
    {
        // Lecture shipping zones (encore une autre variation)
        $shippingZones = [];
        $shipContent = file_get_contents($this->paths['shipPath']);
        $shipLines = explode("\n", $shipContent);
        array_shift($shipLines); // remove header
        foreach ($shipLines as $line) {
            if (trim($line) === '') continue;
            $p = str_getcsv($line);
            $shippingZones[$p[0]] = [
                'zone' => $p[0],
                'base' => floatval($p[1]),
                'per_kg' => floatval($p[2] ?? 0.5)
            ];
        }
        return $shippingZones;
    }
}