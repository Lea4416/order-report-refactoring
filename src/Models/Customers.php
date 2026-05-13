 <?php



 class Customers{
  private array $paths;
    
  public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }
 
 public function afficher()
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