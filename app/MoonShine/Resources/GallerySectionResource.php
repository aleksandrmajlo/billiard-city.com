<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\GallerySection;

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
 * @extends ModelResource<GallerySection>
 */
class GallerySectionResource extends ModelResource
{
    protected string $model = GallerySection::class;
    protected string $title = 'Секція: Галерея';
    protected string $slug = 'gallery-section';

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

    public function formFields(): array
    {
        return [
            Box::make([
                Text::make('Заголовок секції', 'heading')->required(),
                Json::make('Зображення', 'items')
                    ->fields([
                        /*
                        Image::make('Фото', 'src')
                            ->disk('public')          // файловая система
                            ->dir('gallery')          // каталог storage/app/public/gallery
                            ->allowedExtensions(['jpg', 'jpeg', 'png', 'webp'])
                            ->keepOriginalFileName()
                            ->removable(),
                        */
                        Image::make('Фото', 'src')
                            ->dir('gallery_lan')
                            ->allowedExtensions(['jpg','jpeg','png','webp'])
                            ->keepOriginalFileName()
                            ->removable(),
                        Text::make('Alt текст', 'alt'),
                    ])
                    ->vertical()   // чтобы поля в элементе шли колонкой
                    ->creatable()
                    ->removable()
                    ->sortable(),
            ])
            /*
           Json::make('Зображення', 'items', [
               Text::make('Шлях до зображення', 'src'),
               Text::make('Alt текст', 'alt'),
               Text::make('Розмір', 'size')->default('1000x667'),
           ])  ->creatable()
               ->removable()
               ->sortable(),
            */
        ];
    }
}
