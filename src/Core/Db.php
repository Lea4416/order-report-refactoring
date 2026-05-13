<?php

class Db{
    public string $base;
    public string $custPath;
    public string $ordPath;
    public string $prodPath;
    public string $shipPath;
    public string $promoPath;

    public function index():array{

        $base = __DIR__ . '/../../legacy/data';

        return [
            'custPath' => $base . '/customers.csv',
            'ordPath' => $base . '/orders.csv',
            'prodPath' => $base . '/products.csv',
            'shipPath' => $base . '/shipping_zones.csv',
            'promoPath' => $base . '/promotions.csv',
        ];
    }

}