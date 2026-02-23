<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Storage;

class MakeScope extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:scope {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create scope directory inside app';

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
        $folderpath = 'Scopes';
        $filePath = $folderpath .'/'. $name .'.php';

        $contents = '<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class '. $name .' implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->where(\'column\', \'value\');
    }
}';

        // create parent folder
        $storage->makeDirectory($folderpath);

        // create file under folder
        if ($storage->exists($filePath)) {
            $this->line('<fg=white;bg=red>Scope already exists!</>');
        } else {
            $storage->put($filePath, $contents);
            $this->line('<fg=green>Scope created successfully.</>');
        }
    }
}