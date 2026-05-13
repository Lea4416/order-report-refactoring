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
            $loyaltyPoints[$cid] += $o['qty'] * $o['unit_price'] * $loyality_ratio;
        }
        return $loyaltyPoints;
    }
}
