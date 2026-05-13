 <?php

    require_once("./src/Models/Produits.php");
    require_once("./src/Models/Promotions.php");

    class Customers
    {
        private array $paths;

        private Produits $produits;
        private Promotions $promotions;

        public function __construct(Db $db)
        {
            $this->paths = $db->index();

            $this->produits = new Produits($db);
            $this->promotions = new Promotions($db);
        }

        /**
         * Afficher la liste des clients
         *
         * @return void
         */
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
            echo '<table border="1">';
            echo '<thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Level</th>
                    <th>Zone</th>
                    <th>currency</th>
                </tr>
                </thead>';
            echo '<tbody>';
            foreach ($customers as $c) {
                echo '<tr>
                        <td>' . $c['id'] . '</td>
                        <td>' . $c['name'] . '</td>
                        <td>' . $c['level'] . '</td>
                        <td>' . $c['shipping_zone'] . '</td>
                        <td>' . $c['currency'] . '</td>
                      </tr>';
            }

            echo '</tbody>';
            echo '</table>';
            return $customers;
        }


        public function groupementClient()
        {
            $orders = file($this->paths['ordPath'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            $products = $this->produits->getProducts();
            $promotions = $this->promotions->getPromotions();

            $totalsByCustomer = [];

            foreach ($orders as $line) {

                [$cid, $productId, $qty, $unitPrice, $promoCode, $time] =
                    str_getcsv($line, ';');

                $prod = $products[$productId] ?? [];
                $basePrice = $prod['price'] ?? (float)$unitPrice;

                $discountRate = 0;
                $fixedDiscount = 0;

                if (!empty($promoCode) && isset($promotions[$promoCode])) {
                    $promo = $promotions[$promoCode];

                    if ($promo['active']) {
                        if ($promo['type'] === 'PERCENTAGE') {
                            $discountRate = (float)$promo['value'] / 100;
                        } elseif ($promo['type'] === 'FIXED') {
                            $fixedDiscount = (float)$promo['value'];
                        }
                    }
                }

                $lineTotal =
                    $qty * $basePrice * (1 - $discountRate)
                    - $fixedDiscount * $qty;

                $hour = (int)explode(':', $time)[0];

                $morningBonus = 0;
                if ($hour < 10) {
                    $morningBonus = $lineTotal * 0.03;
                }

                $lineTotal -= $morningBonus;

                if (!isset($totalsByCustomer[$cid])) {
                    $totalsByCustomer[$cid] = [
                        'subtotal' => 0,
                        'weight' => 0,
                        'items' => [],
                        'morningBonus' => 0
                    ];
                }

                $totalsByCustomer[$cid]['subtotal'] += $lineTotal;
                $totalsByCustomer[$cid]['weight'] += ($prod['weight'] ?? 1) * $qty;
                $totalsByCustomer[$cid]['items'][] = $line;
                $totalsByCustomer[$cid]['morningBonus'] += $morningBonus;
            }

            return $totalsByCustomer;
        }
    }
