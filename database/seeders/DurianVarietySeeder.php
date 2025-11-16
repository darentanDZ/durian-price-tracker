<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DurianVarietySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $varieties = [
            [
                'name' => 'Musang King',
                'chinese_name' => '猫山王',
                'description' => 'The king of durians, known for its rich, creamy texture and bittersweet taste. Highly sought after and premium priced.',
                'characteristics' => json_encode([
                    'flavor' => 'Bittersweet, rich',
                    'texture' => 'Creamy, smooth',
                    'color' => 'Bright yellow',
                ]),
            ],
            [
                'name' => 'D24',
                'chinese_name' => 'Sultan',
                'description' => 'Also known as Sultan, this variety offers a good balance of sweet and bitter flavors with a creamy texture.',
                'characteristics' => json_encode([
                    'flavor' => 'Sweet with slight bitterness',
                    'texture' => 'Creamy',
                    'color' => 'Pale yellow',
                ]),
            ],
            [
                'name' => 'Black Thorn',
                'chinese_name' => '黑刺',
                'description' => 'A premium variety with dark thorns, known for its intense flavor and creamy flesh.',
                'characteristics' => json_encode([
                    'flavor' => 'Rich, bittersweet',
                    'texture' => 'Very creamy',
                    'color' => 'Golden yellow',
                ]),
            ],
            [
                'name' => 'Red Prawn',
                'chinese_name' => '红虾',
                'description' => 'Named for its reddish-orange flesh, this variety is sweet and has a distinctive color.',
                'characteristics' => json_encode([
                    'flavor' => 'Sweet, mild',
                    'texture' => 'Smooth',
                    'color' => 'Reddish-orange',
                ]),
            ],
            [
                'name' => 'XO',
                'chinese_name' => 'XO',
                'description' => 'Known for its slight alcohol taste, reminiscent of XO cognac. Bittersweet with fermented notes.',
                'characteristics' => json_encode([
                    'flavor' => 'Bittersweet, slightly alcoholic',
                    'texture' => 'Smooth',
                    'color' => 'Pale yellow',
                ]),
            ],
            [
                'name' => 'Golden Phoenix',
                'chinese_name' => '金凤',
                'description' => 'A variety appreciated for its sweet taste and smooth texture.',
                'characteristics' => json_encode([
                    'flavor' => 'Sweet',
                    'texture' => 'Smooth, creamy',
                    'color' => 'Golden yellow',
                ]),
            ],
            [
                'name' => 'Green Bamboo',
                'chinese_name' => '青竹',
                'description' => 'A budget-friendly variety with a milder taste, good for beginners.',
                'characteristics' => json_encode([
                    'flavor' => 'Mild, sweet',
                    'texture' => 'Less creamy',
                    'color' => 'Pale yellow',
                ]),
            ],
            [
                'name' => 'Tekka (D17)',
                'chinese_name' => 'D17',
                'description' => 'A popular variety with good flavor balance and affordability.',
                'characteristics' => json_encode([
                    'flavor' => 'Sweet with slight bitterness',
                    'texture' => 'Moderately creamy',
                    'color' => 'Yellow',
                ]),
            ],
        ];

        foreach ($varieties as $variety) {
            \App\Models\DurianVariety::create($variety);
        }
    }
}
