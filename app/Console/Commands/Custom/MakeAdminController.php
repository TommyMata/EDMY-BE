<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Str;
use Storage;

class MakeAdminController extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'make:admincontroller {name} {view?} {--a|all} {--s|show} {--c|create} {--u|update} {--d|delete} {--f|file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create customized admin controller';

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
        // fetch options & arguements
        $name = $this->argument('name');
        $view = $this->argument('view');
        $displayAll = $this->option('all');
        $displayShow = $this->option('show');
        $displayCreate = $this->option('create');
        $displayUpdate = $this->option('update');
        $displayDelete = $this->option('delete');
        $displayFile = $this->option('file');

        // get controller folder
        $splitedName = explode('/', $name);
        $controllerFolder = implode('\\', array_slice($splitedName, 0, -1));
        $controllerFolder = $controllerFolder ? '\\' . $controllerFolder : '';

        // get view folder
        $view = $view ? $view .'.' : '';

        // get controller name
        $controllerName = end($splitedName);
        $singularPascal = str_replace('Controller', '', $controllerName); // classname (e.g., MarketingPlanner)
        $singularLower = Str::snake($singularPascal, ' '); // title (e.g., marketing planner)
        $singularDash = Str::snake($singularLower, '_'); // breadcrumb (e.g., marketing_planner)
        $singularSentence = Str::ucfirst($singularLower); // return message (e.g., Marketing planner)
        $singularCamel = Str::camel($singularPascal); // variable (e.g., marketingPlanner)
        $pluralLower = Str::plural($singularLower); // title (e.g., marketing planners)
        $pluralCamel = Str::plural($singularCamel); // route (e.g., marketingPlanners)
        $pluralTitle = ucfirst(preg_replace('/(?<=\\w)(?=[A-Z])/', ' ', $pluralCamel)); // page title (e.g., Marketing Planners)
        $pluralDash = Str::plural($singularDash); // breadcrumb (e.g., marketing_planners)

        // prepare controller
        $contents = '<?php

namespace App\Http\Controllers'. $controllerFolder .';

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\\'. $singularPascal .'Repository;';

$contents .= $displayCreate ? '
use App\Http\Requests'. $controllerFolder .'\\'. $singularPascal .'CreateRequest;' : '';

$contents .= $displayUpdate ? '
use App\Http\Requests'. $controllerFolder .'\\'. $singularPascal .'UpdateRequest;' : '';

$contents .= $displayAll ? '
use App\Http\Resources'. $controllerFolder .'\\'. $singularPascal .'DatatableResource;
use Yajra\Datatables\Datatables;' : '';

$contents .= ($displayFile) ? '
use App\Helpers\FileHelper;' : '';

$contents .= '
use App\Helpers\GeneralHelper;
use DB;

class '. $controllerName .' extends Controller
{
    private $'. $singularCamel .'Repository;';
if ($displayAll) {
    $contents .= '
    private $datatables;';
}
$contents .= '
    private $indexURL;
    private $loadDeactivated;

    public function __construct(
        '. $singularPascal .'Repository $'. $singularCamel .'Repository';

    if ($displayAll) {
        $contents .= ',
        Datatables $datatables';
    }

        $contents .= '
    ) {
        $this->'. $singularCamel .'Repository = $'. $singularCamel .'Repository;';
    if ($displayAll) {
        $contents .= '
        $this->datatables = $datatables;';
    }

        $contents .= '

        $this->indexURL = \''. $view . $pluralCamel .'.index\';
        $this->loadDeactivated = GeneralHelper::loadDeactivated();
    }';

if ($displayAll) {

    $contents .= '

    // add in adminlte
    [
        \'text\'  => \''. $pluralTitle .'\',
        \'url\' => \''. $pluralCamel .'\',
        \'icon\' => \'fas fa-tags\',
    ],

    // add in web
    /** '. $pluralTitle .' */
    Route::group([\'controller\' => \''. $controllerName .'\', \'prefix\' => \''. $pluralCamel .'\', \'as\' => \''. $pluralCamel .'.\'], function () {
        Route::get(\'\', \'index\')->name(\'index\');
        Route::get(\'create\', \'create\')->name(\'create\');
        Route::post(\'\', \'store\')->name(\'store\');
        Route::get(\'{id}\', \'show\')->name(\'show\');
        Route::get(\'{id}/edit\', \'edit\')->name(\'edit\');
        Route::put(\'{id}\', \'update\')->name(\'update\');
        Route::delete(\'{id}\', \'destroy\')->name(\'destroy\');
        Route::post(\'{id}\', \'restore\')->name(\'restore\');
    });

    // add in breadcrumbs
    /** '. $pluralTitle .' */
    Breadcrumbs::for(\''. $pluralDash .'\', function ($trail) {
		$trail->parent(\'home\');
		$trail->push(\''. $pluralTitle .'\', route(\''. $pluralCamel .'.index\'));
	});

	Breadcrumbs::for(\''. $singularDash .'_add_new\', function ($trail) {
		$trail->parent(\''. $pluralDash .'\');
		$trail->push(\''. $pluralTitle .' Add New\', route(\''. $pluralCamel .'.create\'));
	});

	Breadcrumbs::for(\''. $singularDash .'_detail\', function ($trail, $id) {
		$trail->parent(\''. $pluralDash .'\');
		$trail->push(\''. $pluralTitle .' Detail\', route(\''. $pluralCamel .'.show\', $id));
	});

	Breadcrumbs::for(\''. $singularDash .'_edit\', function ($trail, $id) {
		$trail->parent(\''. $pluralDash .'\');
		$trail->push(\''. $pluralTitle .' Edit\', route(\''. $pluralCamel .'.edit\', $id));
	});

    // add in MenuFilter
    $whitelistMenus = [\''. $pluralTitle .'\'];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
		    // get '. $pluralLower .'
			$withTrash = TRUE; // use TRUE if soft-delete
            $filters = [];
			$loads = []; // use $this->loadDeactivated if soft-delete
			$orders = [\'deleted_at\' => \'asc\']; // use "deleted_at" if soft-delete, then sort your custom columns with "ASC"
            $'. $pluralCamel .' = $this->'. $singularCamel .'Repository->get($withTrash, $filters, $loads, $orders);

            $'. $singularCamel .'DatatableResource = '. $singularPascal .'DatatableResource::collection($'. $pluralCamel .');
            return $this->datatables->of($'. $singularCamel .'DatatableResource->toArray($request))->addIndexColumn()->make(TRUE);
        }

        return view($this->indexURL);
    }';
}

if ($displayCreate) {

    $contents .= '

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(\''. $view . $pluralCamel .'.create\');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store('. $singularPascal .'CreateRequest $request)
    {
        DB::beginTransaction();

        try {
            // create '. $singularLower .'
            $payload = $request->only([\'field\']);
            $'. $singularCamel .' = $this->'. $singularCamel .'Repository->create($payload);
            $'. $singularCamel .'ID = $'. $singularCamel .'->id;';

    if ($displayFile) {
        $contents .= '

            // upload file
            if ($request->hasFile(\'field\')) {
                FileHelper::create("'. $pluralCamel .'/$'. $singularCamel .'ID/folder/", $request->field, TRUE);
            }
        ';
    }
    $contents .= '
            DB::commit();
            return redirect()->route($this->indexURL)->with(\'success\', \''. $singularSentence .' created successfully.\');
        } catch (\Exception $e) {
            DB::rollback();
            // GeneralHelper::reportIssueTracker($e);
            return redirect()->route($this->indexURL)->with(\'fail\', \'An unexpected error occurred. Please try again later.\');
        }
    }';
}

if ($displayShow) {
    $contents .= '

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
		// get '. $singularLower .'
		$withTrash = TRUE; // use TRUE if soft-delete
        $filters = [\'id\' => $id];
		$loads = []; // use $this->loadDeactivated if soft-delete
		$orders = [];
        $'. $singularCamel .' = $this->'. $singularCamel .'Repository->get($withTrash, $filters, $loads, $orders, $collectType = \'single\');';

if ($displayFile) {
    $contents .= '

        // get file
        $files = FileHelper::retrieve("'. $pluralCamel .'/$id/folder/");

        return view(\''. $view . $pluralCamel .'.show\', [\''. $singularCamel .'\' => $'. $singularCamel .', \'files\' => $files]);';
} else {
    $contents .= '
        return view(\''. $view . $pluralCamel .'.show\', [\''. $singularCamel .'\' => $'. $singularCamel .']);';
}

        $contents .= '
    }';
}

if ($displayUpdate) {
$contents .= '

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		// get '. $singularLower .'
		$withTrash = TRUE; // use TRUE if soft-delete
        $filters = [\'id\' => $id];
		$loads = []; // use $this->loadDeactivated if soft-delete
		$orders = [];
        $'. $singularCamel .' = $this->'. $singularCamel .'Repository->get($withTrash, $filters, $loads, $orders, $collectType = \'single\');';

if ($displayFile) {
    $contents .= '

        // get file
        $files = FileHelper::retrieve("'. $pluralCamel .'/$id/folder/");

        return view(\''. $view . $pluralCamel .'.edit\', [\''. $singularCamel .'\' => $'. $singularCamel .', \'files\' => $files]);';
} else {
    $contents .= '
        return view(\''. $view . $pluralCamel .'.edit\', [\''. $singularCamel .'\' => $'. $singularCamel .']);';
}

        $contents .= '
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update('. $singularPascal .'UpdateRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            // update '. $singularLower .'
            $withTrash = TRUE; // use TRUE if soft-delete
            $payload = $request->only([\'field\']);
            $this->'. $singularCamel .'Repository->update($id, $payload, $withTrash);';

        if ($displayFile) {
            $contents .= '

            // delete file
            if ($request->has(\'old_upload_to_delete\')) {
                // delete folder
                if ($request->old_upload_to_delete[0]) {
                    FileHelper::deleteFileByName("'. $pluralCamel .'/$id/folder/", json_decode($request->old_upload_to_delete[0]));
                }

                // add with next index here if multiple file inputs exist
            }

            // upload file
            if ($request->hasFile(\'field\')) {
                FileHelper::create("'. $pluralCamel .'/$id/folder/", $request->field);
            }
            ';
        }

            $contents .= '
            DB::commit();
            return redirect()->route($this->indexURL)->with(\'success\', \''. $singularSentence .' updated successfully.\');
        } catch (\Exception $e) {
            DB::rollback();
            // GeneralHelper::reportIssueTracker($e);
            return redirect()->route($this->indexURL)->with(\'fail\', \'An unexpected error occurred. Please try again later.\');
        }
    }';
}

if ($displayDelete) {

    $contents .= '
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            // delete '. $singularLower .'
            $this->'. $singularCamel .'Repository->destroy($id);

            DB::commit();
            return redirect()->route($this->indexURL)->with(\'success\', \''. $singularSentence .' deactivated successfully.\');
        } catch (\Exception $e) {
            DB::rollback();
            // GeneralHelper::reportIssueTracker($e);
            return redirect()->route($this->indexURL)->with(\'fail\', \'An unexpected error occurred. Please try again later.\');
        }
    }

    public function restore(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            // restore '. $singularLower .'
            $this->'. $singularCamel .'Repository->restore($id);

            DB::commit();
            return redirect()->route($this->indexURL)->with(\'success\', \''. $singularSentence .' restored successfully.\');
        } catch (\Exception $e) {
            DB::rollback();
            // GeneralHelper::reportIssueTracker($e);
            return redirect()->route($this->indexURL)->with(\'fail\', \'An unexpected error occurred. Please try again later.\');
        }
    }';
}

$contents .= '
}';

        // prepare data
        $storage = Storage::disk('app');
        $folderpath = 'Http/Controllers';
        $filePath = $folderpath .'/'. $name .'.php';

        // create controller directory
        $storage->makeDirectory($folderpath);

        // check controller exists or not
        if ($storage->exists($filePath)) {
            // show error
           $this->line('<fg=white;bg=red>Admin Controller already exists.</>');
        } else {
            // create controller
            $storage->put($filePath, $contents);
            $this->line('<fg=green>Admin Controller created successfully.</>');
        }
    }
}