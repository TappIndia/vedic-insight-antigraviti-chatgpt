<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Kundali Analysis',
                'slug' => 'kundali-analysis',
                'description' => 'Vedic birth chart analysis and guidance.',
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'name' => 'Career and Finance',
                'slug' => 'career-finance',
                'description' => 'Astrological guidance for career and finances.',
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'name' => 'Marriage and Relationships',
                'slug' => 'marriage-relationships',
                'description' => 'Guidance for marriage and relationships.',
                'status' => 'active',
                'sort_order' => 3,
            ],
            [
                'name' => 'Personal Guidance',
                'slug' => 'personal-guidance',
                'description' => 'Personalized Vedic astrology consultations.',
                'status' => 'active',
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $category) {
            $existing = $this->db->table('service_categories')
                ->where('slug', $category['slug'])
                ->get()
                ->getRowArray();

            if (!$existing) {
                $this->db->table('service_categories')->insert($category);
            }
        }

        $services = [
            [
                'category_slug' => 'kundali-analysis',
                'name' => 'Kundali Essentials',
                'slug' => 'kundali-essentials',
                'short_description' => 'Essential insights into your birth chart.',
                'description' => 'A focused Vedic Kundali reading covering planetary positions, important life themes and key astrological insights.',
                'price' => 499,
                'featured' => 1,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'kundali-analysis',
                'name' => 'Complete Life Analysis',
                'slug' => 'complete-life-analysis',
                'short_description' => 'A comprehensive analysis of major areas of life.',
                'description' => 'An in-depth Vedic astrology reading covering career, finances, relationships and important life periods.',
                'price' => 999,
                'featured' => 1,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'personal-guidance',
                'name' => 'Premium Personal Guidance',
                'slug' => 'premium-personal-guidance',
                'short_description' => 'Detailed personal guidance based on your birth chart.',
                'description' => 'A premium personalized consultation with detailed astrological insights and practical guidance.',
                'price' => 1499,
                'featured' => 1,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'career-finance',
                'name' => 'Career and Finance Analysis',
                'slug' => 'career-finance-analysis',
                'short_description' => 'Astrological insights into career and financial prospects.',
                'description' => 'A focused analysis of career direction, professional opportunities and financial themes.',
                'price' => 499,
                'featured' => 0,
                'sort_order' => 4,
            ],
            [
                'category_slug' => 'marriage-relationships',
                'name' => 'Marriage Compatibility Analysis',
                'slug' => 'marriage-compatibility-analysis',
                'short_description' => 'Kundali matching and relationship compatibility.',
                'description' => 'A Vedic astrology compatibility analysis for marriage and relationships.',
                'price' => 499,
                'featured' => 0,
                'sort_order' => 5,
            ],
        ];

        foreach ($services as $service) {
            $category = $this->db->table('service_categories')
                ->where('slug', $service['category_slug'])
                ->get()
                ->getRowArray();

            if (!$category) {
                continue;
            }

            $existing = $this->db->table('services')
                ->where('slug', $service['slug'])
                ->get()
                ->getRowArray();

            if (!$existing) {
                unset($service['category_slug']);

                $service['category_id'] = $category['id'];
                $service['status'] = 'active';

                $this->db->table('services')->insert($service);
            }
        }
    }
}
