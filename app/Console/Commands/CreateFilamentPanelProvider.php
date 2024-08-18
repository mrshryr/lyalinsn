<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class CreateFilamentPanelProvider extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:filament-panel-provider';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a FilamentPanelProvider with FilamentImageLibraryPlugin';

    /**
     * The filesystem instance.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected $filesystem;

    /**
     * Create a new command instance.
     *
     * @param \Illuminate\Filesystem\Filesystem $filesystem
     * @return void
     */
    public function __construct(Filesystem $filesystem)
    {
        parent::__construct();
        $this->filesystem = $filesystem;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $path = app_path('Providers/FilamentPanelProvider.php');

        if ($this->filesystem->exists($path)) {
            $this->error('FilamentPanelProvider already exists!');
            return;
        }

        $this->filesystem->ensureDirectoryExists(app_path('Providers'));

        $content = $this->getStubContent();

        $this->filesystem->put($path, $content);

        $this->info('FilamentPanelProvider created successfully.');
    }

    /**
     * Get the content for the stub file.
     *
     * @return string
     */
    protected function getStubContent()
    {
        return <<<PHP
<?php

namespace App\Providers;

use Filament\Panel;
use Filament\PanelProvider;
use Outerweb\FilamentImageLibrary\Filament\Plugins\FilamentImageLibraryPlugin;

class FilamentPanelProvider extends PanelProvider
{
    public function panel(Panel \$panel): Panel
    {
        return \$panel
            ->id('admin')
            ->path('admin')
            ->login()
            ->plugins([
                FilamentImageLibraryPlugin::make(),
            ]);
    }
}
PHP;
    }
}
