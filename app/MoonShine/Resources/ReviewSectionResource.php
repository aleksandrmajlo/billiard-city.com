<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\ReviewSection;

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
 * @extends ModelResource<ReviewSection>
 */
class ReviewSectionResource extends ModelResource
{
    protected string $model = ReviewSection::class;
    protected string $title = 'Секція: Відгуки';
    protected string $slug  = 'review-section';

    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
        ];
    }
    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [Action::UPDATE]);
    }
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make()->sortable(),
                Text::make('Заголовок секції', 'heading')->required(),
                Json::make('Відгуки', 'items')
                    ->fields([
                        Image::make('Фото', 'photo')
                            ->disk('public')
                            ->dir('reviews')
                            ->allowedExtensions(['jpg','jpeg','png','webp'])
                            ->keepOriginalFileName()
                            ->removable(),
                        Text::make('Заголовок', 'title'),
                        Textarea::make('Текст', 'text'),
                        Text::make('Автор', 'author'),
                    ])
                    ->vertical()
                    ->creatable()
                    ->removable()
                    ->sortable(),
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
        ];
    }

    /**
     * @param ReviewSection $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
}
