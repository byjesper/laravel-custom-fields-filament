<?php

namespace ByJesper\LaravelCustomFieldsFilament;

use ByJesper\LaravelCustomFieldsFilament\Resources\CustomFieldDefinitions\CustomFieldDefinitionResource;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use UnitEnum;

class CustomFieldsPlugin implements Plugin
{
    use EvaluatesClosures;

    protected string|UnitEnum|Closure|null $navigationGroup = null;

    protected int|Closure|null $navigationSort = null;

    public function __construct()
    {
        $this->evaluationIdentifier = 'plugin';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'custom-fields';
    }

    public function navigationGroup(string|UnitEnum|Closure|null $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): string|UnitEnum|null
    {
        return $this->evaluate($this->navigationGroup);
    }

    public function navigationSort(int|Closure|null $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->evaluate($this->navigationSort);
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            CustomFieldDefinitionResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
