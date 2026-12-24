<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Laravel\Components\Layout\{Locales, Notifications, Profile, Search};
use MoonShine\UI\Components\{Breadcrumbs,
    Components,
    Layout\Flash,
    Layout\Div,
    Layout\Body,
    Layout\Burger,
    Layout\Content,
    Layout\Footer,
    Layout\Head,
    Layout\Favicon,
    Layout\Assets,
    Layout\Meta,
    Layout\Header,
    Layout\Html,
    Layout\Layout,
    Layout\Logo,
    Layout\Menu,
    Layout\Sidebar,
    Layout\ThemeSwitcher,
    Layout\TopBar,
    Layout\Wrapper,
    When};

use MoonShine\MenuManager\MenuItem;
use App\Models\HeroContent;
use App\MoonShine\Resources\HeroContentResource;
use App\MoonShine\Resources\PriceSectionResource;
use App\MoonShine\Resources\GallerySectionResource;
use App\MoonShine\Resources\ReviewSectionResource;
use App\MoonShine\Resources\FooterSettingsResource;
final class MoonShineLayout extends AppLayout
{
    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }
    protected function menu(): array
    {
        $id = HeroContent::query()->value('id') ?? 1;
        $slug = 'hero-content-resource';
        return [
            MenuItem::make('HeroContents', url("/admin/resource/{$slug}/form-page/{$id}"))->translatable('menu'),
            MenuItem::make('Секція: Ціни', url('/admin/resource/price-section-resource/form-page/1')),
            MenuItem::make('Секція: Галерея', url('/admin/resource/gallery-section-resource/form-page/1')),
            MenuItem::make('Секція: Відгуки', url('/admin/resource/review-section-resource/form-page/1')),
            MenuItem::make('Налаштування футера', url('/admin/resource/footer-settings-resource/form-page/1')),
             ...parent::menu(),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);
    }

    public function build(): Layout
    {
        return parent::build();
    }
}
