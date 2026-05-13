Fonction non comprise :

 public function afficherGroupementParClient()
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