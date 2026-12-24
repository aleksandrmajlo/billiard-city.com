<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\ConfiguratorContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShine;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use App\MoonShine\Resources\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRoleResource;
use App\MoonShine\Resources\HeroContentResource;

// ВАЖНО: правильные неймспейсы меню в v3
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;
use App\MoonShine\Resources\PriceSectionResource;
use App\MoonShine\Resources\GallerySectionResource;
use App\MoonShine\Resources\ReviewSectionResource;
use App\MoonShine\Resources\FooterSettingsResource;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * @param  MoonShine  $core
     * @param  MoonShineConfigurator  $config
     *
     */
    public function boot(CoreContract $core, ConfiguratorContract $config): void
    {
        $core
            ->resources([
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
                HeroContentResource::class,
                PriceSectionResource::class,
                GallerySectionResource::class,
                ReviewSectionResource::class,
                FooterSettingsResource::class,
            ])
            ->pages([
                ...$config->getPages(),
            ])

        ;

    }



}
