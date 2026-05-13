<?php

require_once("./src/Core/Db.php");
    require_once("./src/Models/Produits.php");
    require_once("./src/Models/Promotions.php");

class Commandes {

    private array $paths;
    public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }

    /**
     * Afficher les commandes sous formats
     *
     * @return void
     */
     public function afficher()
    {
        // Lecture orders (mélange parsing et validation)
        $orders = [];
        $ordLines = file($this->paths['ordPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($ordLines); // remove header
        foreach ($ordLines as $line) {
            $parts = str_getcsv($line);
            $qty = intval($parts[3]);
            $price = floatval($parts[4]);

            if ($qty <= 0 || $price < 0) {
                continue; // validation silencieuse
            }

            $orders[] = [
                'id' => $parts[0],
                'customer_id' => $parts[1],
                'product_id' => $parts[2],
                'qty' => $qty,
                'unit_price' => $price,
                'date' => $parts[5] ?? '',
                'promo_code' => $parts[6] ?? '',
                'time' => $parts[7] ?? '12:00'
            ];
        }
        return $orders;
    }

}