<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StoreCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'Restaurant Food' => [
                'Cook Foods in Resto',
            ],
            'Food' => [
                'Fresh produce',
                'Packaged food',
                'Beverages',
                'Dairy products',
                'Bakery items',
                'Meat',
                'Seafood',
                'Frozen food',
            ],
            'Non-Food' => [
                'Household Supplies' => [
                    'Cleaning products',
                    'Laundry detergents',
                    'Paper products',
                    'Kitchen supplies',
                ],
                'Personal Care' => [
                    'Health and beauty products',
                    'Shampoos',
                    'Soaps',
                    'Lotions',
                    'Cosmetics',
                    'Personal hygiene items',
                ],
                'Pet Supplies' => [
                    'Pet food',
                    'Toys',
                    'Grooming products',
                    'Accessories for pets',
                ],
                'Electronics' => [
                    'Gadgets',
                    'Home appliances',
                    'Computers',
                    'Accessories',
                ],
                'Clothing and Accessories' => [
                    'Apparel',
                    'Shoes',
                    'Jewelry',
                    'Other fashion items',
                ],
                'Home and Garden' => [
                    'Furniture',
                    'Home decor',
                    'Gardening tools',
                    'Outdoor equipment',
                ],
                'Automotive' => [
                    'Car parts',
                    'Accessories',
                    'Maintenance products',
                ],
                'Office Supplies' => [
                    'Stationery',
                    'Printers',
                    'Office furniture',
                    'Related items',
                ],
                'Toys and Entertainment' => [
                    'Toys',
                    'Board games',
                    'Books',
                    'Video games',
                ],
                'Sports and Fitness' => [
                    'Sports equipment',
                    'Fitness gear',
                    'Outdoor activity products',
                ],
            ],
            'Pharmaceuticals' => [
                'Over-the-counter medications',
                'Prescription drugs',
                'Vitamins',
                'Supplements',
            ],
            'Health and Wellness' => [
                'Health-related products',
                'Fitness equipment',
                'Wellness gadgets',
                'Health supplements',
            ],
            'Baby Products' => [
                'Baby food',
                'Diapers',
                'Clothing',
                'Toys',
                'Nursery furniture',
            ],
            'Stationery and Books' => [
                'Notebooks',
                'Pens',
                'Office supplies',
                'Books',
                'Educational materials',
            ],
            'DIY and Hardware' => [
                'Tools',
                'Building materials',
                'Paints',
                'Home improvement products',
                'Maintenance projects items',
            ],
        ];

        $timestamp = Carbon::now();
        
        foreach ($categories as $category => $subcategories) {
            foreach ($subcategories as $subcategory) {
                if (is_array($subcategory)) {
                    foreach ($subcategory as $item) {
                        DB::table('store_categories')->insert([
                            'category' => $category,
                            'subcategory' => $item,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ]);
                    }
                } else {
                    DB::table('store_categories')->insert([
                        'category' => $category,
                        'subcategory' => $subcategory,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);
                }
            }
        }
    }
}
