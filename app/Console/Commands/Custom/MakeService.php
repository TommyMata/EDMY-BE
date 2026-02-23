<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Str;
use Storage;

class MakeService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create service directory inside app';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
     public function handle()
     {
        // prepare variables
        $storage = Storage::disk('app');
        $name = $this->argument('name');    
        $folderpath = 'Services';
        $filePath = $folderpath .'/'. $name .'.php';

        $singularTitle = str_replace('Service', '', $name);
        $singularCamel = Str::camel($singularTitle);

        $contents = '<?php

namespace App\Services;

use App\Repositories\\'. $singularTitle .'Repository;

class '. $name .'
{
    private $'. $singularCamel .'Repository;

    public function __construct(
        '. $singularTitle .'Repository $'. $singularCamel .'Repository
    ) {
        $this->'. $singularCamel .'Repository = $'. $singularCamel .'Repository;
    }
}';

        // create parent folder
        $storage->makeDirectory($folderpath);

        // create file under folder
        if ($storage->exists($filePath)) {
            $this->line('<fg=white;bg=red>Service already exists!</>');
        } else {
            $storage->put($filePath, $contents);
            $this->line('<fg=green>Service created successfully.</>');
        }
    }
}