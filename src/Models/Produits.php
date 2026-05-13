<?php

class Produits
{

    private array $paths;
    public function __construct(Db $db)
    {
        $this->paths = $db->index();
    }

    public function getProducts()
{
    $products = [];

    if (($handle = fopen($this->paths['prodPath'], 'r')) !== false) {

        fgetcsv($handle); // headers

        while (($data = fgetcsv($handle)) !== false) {

            $products[$data[0]] = [
                'id' => $data[0],
                'name' => $data[1],
                'category' => $data[2],
                'price' => (float)$data[3],
                'weight' => (float)($data[4] ?? 1),
                'taxable' => ($data[5] ?? 'true') === 'true'
            ];
        }

        fclose($handle);
    }

    return $products;
}

    public function afficher()
    {
        // Lecture products
        $products = [];

        if (($handle = fopen($this->paths['prodPath'], 'r')) !== false) {

            $headers = fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {

                $products[$data[0]] = [
                    'id' => $data[0],
                    'name' => $data[1],
                    'category' => $data[2],
                    'price' => floatval($data[3]),
                    'weight' => floatval($data[4] ?? 1.0),
                    'taxable' => ($data[5] ?? 'true') === 'true'
                ];
            }

            fclose($handle);
        }
        echo '<table border="1">';
        echo '<thead>
                <tr>
                    <th>Id</th>
                    <th>Nom</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Poid</th>
                    <th>Taxable</th>
                </tr>
                </thead>';
        echo '<tbody>';
        foreach ($products as $p) {
            echo '<tr>
                        <td>' . $p['id'] . '</td>
                        <td>' . $p['name'] . '</td>
                        <td>' . $p['category'] . '</td>
                        <td>' . $p['price'] . '</td>
                        <td>' . $p['weight'] . '</td>
                        <td>' . ($p['taxable'] ? 'Oui' : 'Non') . '</td>
                      </tr>';
        }

        echo '</tbody>';
        echo '</table>';
        return $products;
    }
}
