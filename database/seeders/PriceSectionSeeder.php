<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PriceSection;

class PriceSectionSeeder extends Seeder
{
    public function run(): void
    {
        PriceSection::firstOrCreate(
            ['id' => 1],
            [
                'heading' => 'Ціни',
                'items' => [
                    [
                        'box_title'   => 'Піраміда',
                        'color'       => 'danger',
                        'price_from'  => 170,
                        'price_sup'   => '/ ₴ год.',
                        'features'    => "7 столів\nНеобмежена кількість гравців\nз 12 по 17 - 170 грн/год\nз 17 по 23 - 220 грн/год\nвихідні з 11 по 23 − 220 грн/год",
                        'btn_text'    => 'Забронювати',
                        'btn_href'    => '#mailform',
                        'cell_classes'=> 'cell-md-4 cell-sm-8 cell-md-push-1',
                        'box_mod'     => 'pricing-box-danger',
                    ],
                    [
                        'box_title'   => 'Пул',
                        'color'       => 'warning',
                        'price_from'  => 160,
                        'price_sup'   => '/ ₴ год.',
                        'features'    => "5 столів\nз 12 по 17 - 160 грн/год\nз 17 по 23 - 220 грн/год\nвихідні з 11 по 23 − 220 грн/год",
                        'btn_text'    => 'Забронювати',
                        'btn_href'    => '#mailform',
                        'cell_classes'=> 'cell-md-4 cell-sm-6 offset-top-30',
                        'box_mod'     => 'pricing-box-warning pricing-box-right',
                    ],
                    [
                        'box_title'   => 'Снукер',
                        'color'       => 'success',
                        'price_from'  => 200,
                        'price_sup'   => '/ ₴ год.',
                        'features'    => "Світло завжди є\nз 12 по 17 - 200 грн/год\nз 17 - 240 грн/год\nвихідні з 11 по 23 − 240 грн/год",
                        'btn_text'    => 'Забронювати',
                        'btn_href'    => '#mailform',
                        'cell_classes'=> 'cell-md-4 cell-sm-6 offset-top-30 cell-md-push-2',
                        'box_mod'     => 'pricing-box-success pricing-box-left',
                    ],
                ],
            ]
        );
    }
}
