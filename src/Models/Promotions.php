<?php

require_once("./src/Core/Db.php");

class Promotions
{

    const loyality_ratio = 0.01;

    private array $paths;

    public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }

    /**
     * Afficher les promotions
     *
     * @return void
     */
    public function afficher()
    {
        // Lecture promotions (parsing avec @ pour supprimer warnings)
        $promotions = [];
        if (file_exists($this->paths['promoPath'])) {
            $promoLines = @file($this->paths['promoPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($promoLines !== false) {
                array_shift($promoLines); // header
                foreach ($promoLines as $line) {
                    $p = str_getcsv($line);
                    $promotions[$p[0]] = [
                        'code' => $p[0],
                        'type' => $p[1],
                        'value' => $p[2],
                        'active' => ($p[3] ?? 'true') !== 'false'
                    ];
                }
            }
        }
        return $promotions;
    }

        /**
     * Avoir une promotion
     *
     * @return void
     */
    public function getPromotions()
{
    $promotions = [];

    if (($handle = fopen($this->paths['promoPath'], 'r')) !== false) {

        fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {

            $promotions[$data[0]] = [
                'code' => $data[0],
                'type' => $data[1],
                'value' => $data[2],
                'active' => ($data[3] ?? 'true') === 'true'
            ];
        }

        fclose($handle);
    }

    return $promotions;
}


    /**
     * Calcuk point de fidélité
     *
     * @return void
     */
    public function calculPoint()
    {
        $loyaltyPoints = [];
        $orders = [];
        $orders = file($this->paths['ordPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($orders as $o) {
            $cid = $o['customer_id'];
            if (!isset($loyaltyPoints[$cid])) {
                $loyaltyPoints[$cid] = 0;
            }
            // Calcul basé sur prix commande
            $loyaltyPoints[$cid] += $o['qty'] * $o['unit_price'] * SELF::loyality_ratio;
        }
        return $loyaltyPoints;
    }

        public function pallier(){
        $sub = 0;
            // Remise par paliers (duplication + magic numbers)
        $disc = 0.0;
        if ($sub > 50) {
            $disc = $sub * 0.05;
        }
        if ($sub > 100) {
            $disc = $sub * 0.10; // écrase la précédente (bug intentionnel)
        }
        if ($sub > 500) {
            $disc = $sub * 0.15;
        }
        if ($sub > 1000 && $level === 'PREMIUM') {
            $disc = $sub * 0.20;
        }
        }
}
