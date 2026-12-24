<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\HeroContent;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\ComponentContract;

use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

use MoonShine\Support\ListOf;
use MoonShine\Laravel\Enums\Action;

/**
 * @extends ModelResource<HeroContent>
 */
class HeroContentResource extends ModelResource
{
    protected string $model = HeroContent::class;

    protected string $title = 'Секція 1. Розслабтеся';

    protected string $slug = 'hero-content-resource';

    // Разрешаем только редактирование
    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [Action::UPDATE]);
    }

    protected function indexFields(): iterable
    {
        return [
            Text::make('Заголовок', 'hero_title')
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                Text::make('Заголовок', 'hero_title')
                    ->required()
                    ->hint('Короткий текст—наприклад: "Розслабтеся, граючи в більярд"'),

                Textarea::make('Підзаголовок', 'hero_subtitle')
                    ->hint('Багаторядковий текст. Переноси рядків залишаються на фронті.'),
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
        ];
    }

    /**
     * @param HeroContent $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
    public function redirectAfterSave(): string
    {
        $id = \App\Models\HeroContent::query()->value('id');
        $uri = $this->uriKey();
        return url("/admin/resource/{$uri}/{$id}/edit");
    }

}
