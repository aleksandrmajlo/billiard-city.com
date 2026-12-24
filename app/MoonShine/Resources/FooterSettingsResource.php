<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\FooterSettings;

use MoonShine\Laravel\Enums\Action;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\ComponentContract;

// БАЗОВЫЕ ПОЛЯ (v3)
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Select;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Image;

/**
 * @extends ModelResource<FooterSettings>
 */
class FooterSettingsResource extends ModelResource
{

    protected string $model = FooterSettings::class;
    protected string $title = 'Налаштування футера';
    protected string $slug  = 'footer-settings';

    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Від', 'work_from')
                    ->hint("Напр.: 12:00"),
                Text::make('До', 'work_to')
                    ->hint("Напр.: останнього клієнта"),
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make()->sortable(),

        ];
    }

    /**
     * @param FooterSettings $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }

    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [Action::UPDATE]);
    }
}
