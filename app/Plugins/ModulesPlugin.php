<?php

namespace App\Plugins;

use App\Providers\Filament\AdminPanelProvider;

class ModulesPlugin extends AdminPanelProvider
{
    public function __construct($argument)
    {
        parent::__construct($argument);
    }

    public static function make(): self
    {
        // Pass the required argument here if needed
        return new self('your_argument_here');
    }
}
