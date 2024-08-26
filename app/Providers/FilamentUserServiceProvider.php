<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use TomatoPHP\FilamentUsers\Facades\FilamentUser;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Filters\Filter;
class FilamentUserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
      
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        FilamentUser::registerAction(\Filament\Actions\Action::make('update'));
        FilamentUser::registerCreateAction(\Filament\Actions\Action::make('create'));
        FilamentUser::registerEditAction(\Filament\Actions\Action::make('edit'));
        FilamentUser::registerFormInput(\Filament\Forms\Components\TextInput::make('custom_field'));
        FilamentUser::registerTableAction(\Filament\Tables\Actions\Action::make('custom_action'));
        FilamentUser::registerTableColumn(\Filament\Tables\Columns\TextColumn::make('custom_column'));
        FilamentUser::registerTableFilter(\Filament\Tables\Filters\Filter::make('custom_filter'));
    }
}
