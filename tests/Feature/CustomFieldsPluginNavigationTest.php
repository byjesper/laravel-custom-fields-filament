<?php

use ByJesper\LaravelCustomFieldsFilament\CustomFieldsPlugin;
use ByJesper\LaravelCustomFieldsFilament\Resources\CustomFieldDefinitions\CustomFieldDefinitionResource;
use Filament\Facades\Filament;
use Filament\Panel;

afterEach(function (): void {
    Filament::setCurrentPanel(null);
});

it('uses the navigation group and sort configured on the panel plugin', function (): void {
    $panel = Panel::make()->id('admin')->path('admin')->plugin(
        CustomFieldsPlugin::make()
            ->navigationGroup('Settings')
            ->navigationSort(2),
    );

    Filament::setCurrentPanel($panel);

    expect(CustomFieldDefinitionResource::getNavigationGroup())->toBe('Settings')
        ->and(CustomFieldDefinitionResource::getNavigationSort())->toBe(2);
});

it('keeps the default navigation when the panel configures nothing', function (): void {
    $panel = Panel::make()->id('admin')->path('admin')->plugin(
        CustomFieldsPlugin::make(),
    );

    Filament::setCurrentPanel($panel);

    expect(CustomFieldDefinitionResource::getNavigationGroup())->toBe('Settings')
        ->and(CustomFieldDefinitionResource::getNavigationSort())->toBeNull();
});

it('evaluates closure navigation options', function (): void {
    $panel = Panel::make()->id('admin')->path('admin')->plugin(
        CustomFieldsPlugin::make()
            ->navigationGroup(fn (): string => 'Operations')
            ->navigationSort(fn (CustomFieldsPlugin $plugin): int => 7),
    );

    Filament::setCurrentPanel($panel);

    expect(CustomFieldDefinitionResource::getNavigationGroup())->toBe('Operations')
        ->and(CustomFieldDefinitionResource::getNavigationSort())->toBe(7);
});

it('falls back to the default navigation without a current panel', function (): void {
    expect(CustomFieldDefinitionResource::getNavigationGroup())->toBe('Settings')
        ->and(CustomFieldDefinitionResource::getNavigationSort())->toBeNull();
});
