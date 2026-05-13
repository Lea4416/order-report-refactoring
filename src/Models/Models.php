<?php

require_once("./src/Core/Db.php");

class Models
{

    /**
     * Taxation produit
     * cont int
     */
    const tax = 0.2;

    /**
     * Limite d'envoie
     * const int
     */
    const shipping_limit = 50;

    /**
     * Fais de port
     * const int
     */
    const ship = 5.0;

    /**
     * Limite de commande
     * const int
     */
    const premium_thresold = 1000;

    /**
     * Reduction fidélité
     * const int
     */
    const loyality_ratio = 0.01;

    /**
     * Frais de manutention
     * const 2.5
     */
    const handling_fee = 2.5;

    /**
     * Réduction maximal
     * const int
     */
    const max_discount = 200;

    private array $paths;

    public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }


    public function afficherCustomers()
    {
        // Lecture customers (parsing mélangé avec logique)
        $customers = [];
        $custFile = fopen($this->paths['custPath'], 'r');
        $header = fgetcsv($custFile); // skip header
        while (($row = fgetcsv($custFile)) !== false) {
            $customers[$row[0]] = [
                'id' => $row[0],
                'name' => $row[1],
                'level' => $row[2] ?? 'BASIC',
                'shipping_zone' => $row[3] ?? 'ZONE1',
                'currency' => $row[4] ?? 'EUR'
            ];
        }
        fclose($custFile);
        return $customers;
    }

    public function afficherProduit()
    {
        // Lecture products (duplication du parsing, méthode différente)
        $products = [];
        if (($handle = fopen($this->paths['prodPath'], 'r')) !== false) {
            $headers = fgetcsv($handle);
            while (($data = fgetcsv($handle)) !== false) {
                try {
                    $products[$data[0]] = [
                        'id' => $data[0],
                        'name' => $data[1],
                        'category' => $data[2],
                        'price' => floatval($data[3]),
                        'weight' => floatval($data[4] ?? 1.0),
                        'taxable' => ($data[5] ?? 'true') === 'true'
                    ];
                } catch (Exception $e) {
                    // Skip silencieux
                    continue;
                }
            }
            fclose($handle);
            return $products;
        }
    }

    public function afficherShippingZones()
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

    public function afficherPromotions()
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

    public function afficherCommandes()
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

    public function afficgerGroupementParClient()
    {
        $orders = [];
        $ordLines = file($this->paths['ordPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        // Groupement par client (logique métier mélangée)
        $totalsByCustomer = [];
        foreach ($ordLines as $o) {
            $cid = $o['customer_id'];

            // Récupération produit avec fallback
            $prod = $products[$o['product_id']] ?? [];
            $basePrice = $prod['price'] ?? $o['unit_price'];

            // Application promo (logique complexe et bugguée)
            $promoCode = $o['promo_code'];
            $discountRate = 0;
            $fixedDiscount = 0;

            if (!empty($promoCode) && isset($promotions[$promoCode])) {
                $promo = $promotions[$promoCode];
                if ($promo['active']) {
                    if ($promo['type'] === 'PERCENTAGE') {
                        $discountRate = floatval($promo['value']) / 100;
                    } elseif ($promo['type'] === 'FIXED') {
                        // Bug: appliqué par ligne au lieu de global
                        $fixedDiscount = floatval($promo['value']);
                    }
                }
            }
        }
    }

    public function calculPromotion()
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

    public function groupementClient()
    {
        $orders = [];
        $orders = file($this->paths['ordPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $totalsByCustomer = [];
        foreach ($orders as $o) {
            $cid = $o['customer_id'];

            // Récupération produit avec fallback
            $prod = $products[$o['product_id']] ?? [];
            $basePrice = $prod['price'] ?? $o['unit_price'];

            // Application promo (logique complexe et bugguée)
            $promoCode = $o['promo_code'];
            $discountRate = 0;
            $fixedDiscount = 0;

            if (!empty($promoCode) && isset($promotions[$promoCode])) {
                $promo = $promotions[$promoCode];
                if ($promo['active']) {
                    if ($promo['type'] === 'PERCENTAGE') {
                        $discountRate = floatval($promo['value']) / 100;
                    } elseif ($promo['type'] === 'FIXED') {
                        // Bug: appliqué par ligne au lieu de global
                        $fixedDiscount = floatval($promo['value']);
                    }
                }
            }

            // Calcul ligne avec réduction promo
            $lineTotal = $o['qty'] * $basePrice * (1 - $discountRate) - $fixedDiscount * $o['qty'];

            // Bonus matin (règle cachée basée sur heure)
            $hour = intval(explode(':', $o['time'])[0]);
            $morningBonus = 0;
            if ($hour < 10) {
                $morningBonus = $lineTotal * 0.03; // 3% réduction supplémentaire
            }
            $lineTotal = $lineTotal - $morningBonus;

            if (!isset($totalsByCustomer[$cid])) {
                $totalsByCustomer[$cid] = [
                    'subtotal' => 0.0,
                    'items' => [],
                    'weight' => 0.0,
                    'promoDiscount' => 0.0,
                    'morningBonus' => 0.0
                ];
            }

            $totalsByCustomer[$cid]['subtotal'] += $lineTotal;
            $totalsByCustomer[$cid]['weight'] += ($prod['weight'] ?? 1.0) * $o['qty'];
            $totalsByCustomer[$cid]['items'][] = $o;
            $totalsByCustomer[$cid]['morningBonus'] += $morningBonus;
        };
    }



}
