<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Str;
use Storage;

class MakeRepository extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:repository {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create repository directory inside app';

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
        $folderpath = 'Repositories';
        $filePath = $folderpath .'/'. $name .'.php';

        $singularTitle = str_replace('Repository', '', $name);
        $singularCamel = Str::camel($singularTitle);

        $contents = '<?php

namespace App\Repositories;

use App\Models\\'. $singularTitle .';
use App\Helpers\GeneralHelper;

class '. $name .' extends BaseRepository
{
    private $'. $singularCamel .';
    private $loadDeactivated;

    public function __construct('. $singularTitle .' $'. $singularCamel .') {
        $this->'. $singularCamel .' = $'. $singularCamel .';
        $this->loadDeactivated = GeneralHelper::loadDeactivated();
        parent::__construct($'. $singularCamel .');
    }
}';

        // create parent folder
        $storage->makeDirectory($folderpath);

        // create file under folder
        if ($storage->exists($filePath)) {
            $this->line('<fg=white;bg=red>Repository already exists!</>');
        } else {
            $storage->put($filePath, $contents);
            $this->line('<fg=green>Repository created successfully.</>');
        }
    }
}