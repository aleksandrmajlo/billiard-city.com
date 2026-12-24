<?php

namespace App\MoonShine\Resources;

use App\Models\PriceSection;
use MoonShine\Laravel\Enums\Action;
use MoonShine\Laravel\Fields\Relationships\RelationRepeater;
use MoonShine\Laravel\Resources\ModelResource;   // вместо MoonShine\Resources\ModelResource

// БАЗОВЫЕ ПОЛЯ (v3)
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Select;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\Json;





class PriceSectionResource extends ModelResource
{
    public string $model = PriceSection::class;
    public string $title = 'Секція: Ціни';
    public string $slug  = 'price-section';

    public function formFields(): array
    {
        return [
            Box::make([
                Text::make('Заголовок секції', 'heading')->required(),
                Json::make('Карточки', 'items')
                    ->fields([
                        Text::make('Назва', 'box_title')->required(),
                        Select::make('Колір (модифікатор)', 'box_mod')
                            ->options([
                                'pricing-box-danger'                     => 'danger',
                                'pricing-box-warning pricing-box-right'  => 'warning (right)',
                                'pricing-box-success pricing-box-left'   => 'success (left)',
                            ]),
                        Number::make('Ціна від', 'price_from')->required(),
                        Text::make('Суфікс ціни', 'price_sup')->default('/ ₴ год.'),
                        Textarea::make('Список (кожен з нового рядка)', 'features'),
                        Text::make('Текст кнопки', 'btn_text')->default('Забронювати'),
                        Text::make('Посилання кнопки', 'btn_href')->default('#mailform'),
                        Text::make('Класи обгортки колонки', 'cell_classes')
                            ->hint('Напр.: cell-md-4 cell-sm-6 offset-top-30'),
                    ])
                    ->buttons([])
                    ->vertical()
                    ->sortable(),
            ])
        ];
    }
    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [Action::UPDATE]);
    }

    protected function rules(mixed $item): array
    {
        return [];
    }


}
