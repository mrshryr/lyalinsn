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
        FilamentUser::registerAction(Action::make('update'));
        FilamentUser::registerCreateAction(Action::make('update'));
        FilamentUser::registerEditAction(Action::make('update'));
        FilamentUser::registerFormInput(TextInput::make('text'));
        FilamentUser::registerTableAction(TableAction::make('update'));
        FilamentUser::registerTableColumn(Column::make('text'));
        FilamentUser::registerTableFilter(Filter::make('text'));
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
