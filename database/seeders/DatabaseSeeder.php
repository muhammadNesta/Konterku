<?php

namespace Database\\Seeders;

use App\\Models\\Product;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@konterku.test'], [
            'name' => 'Admin KonterKu', 'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $products = [
            ['sku'=>'AKS-001','name'=>'Charger USB Type-C 20W','product_type'=>'physical','category'=>'Charger','cost_price'=>45000,'selling_price'=>65000,'stock'=>12,'min_stock'=>5,'tracks_stock'=>true],
            ['sku'=>'AKS-002','name'=>'Kabel Data Type-C','product_type'=>'physical','category'=>'Kabel','cost_price'=>15000,'selling_price'=>25000,'stock'=>4,'min_stock'=>5,'tracks_stock'=>true],
            ['sku'=>'AKS-003','name'=>'Tempered Glass Universal','product_type'=>'physical','category'=>'Pelindung Layar','cost_price'=>8000,'selling_price'=>15000,'stock'=>25,'min_stock'=>8,'tracks_stock'=>true],
            ['sku'=>'PUL-010','name'=>'Pulsa 10.000','product_type'=>'pulsa','category'=>'Pulsa','operator'=>'All Operator','cost_price'=>10200,'selling_price'=>12000,'stock'=>0,'min_stock'=>0,'tracks_stock'=>false],
            ['sku'=>'DATA-5GB','name'=>'Paket Data 5GB','product_type'=>'data','category'=>'Paket Data','operator'=>'Telkomsel','cost_price'=>22000,'selling_price'=>27000,'stock'=>0,'min_stock'=>0,'tracks_stock'=>false],
        ];
        foreach ($products as $product) Product::updateOrCreate(['sku'=>$product['sku']], $product + ['is_active'=>true]);
    }
}
