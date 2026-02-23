<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Str;
use Storage;

class MakeAPIController extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:apicontroller {name} {--a|all} {--s|show} {--c|create} {--u|update} {--d|delete} {--f|file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create customized API controller';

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

        // get controller name
        $controllerName = end($splitedName);
        $singularTitle = str_replace('Controller', '', $controllerName); // classname (e.g., MarketingPlanner)
        $singularLower = Str::snake($singularTitle, ' '); // title comment (e.g., marketing planner)
        $singularSentence = Str::ucfirst($singularLower); // return message (e.g., Marketing planner)
        $singularCamel = Str::camel($singularTitle); // variable (e.g., marketingPlanner)
        $pluralLower = Str::plural($singularLower); // title comment (e.g., marketing planners) 
        $pluralCamel = Str::plural($singularCamel); // route (e.g., marketingPlanners)

        // prepare controller
        $contents = '<?php

namespace App\Http\Controllers'. $controllerFolder .';

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\\'. $singularTitle .'Repository;';

$contents .= $displayAll ? '
use App\Http\Requests'. $controllerFolder .'\\'. $singularTitle .'IndexRequest;' : '';

$contents .= $displayCreate ? '
use App\Http\Requests'. $controllerFolder .'\\'. $singularTitle .'CreateRequest;' : '';

$contents .= $displayUpdate ? '
use App\Http\Requests'. $controllerFolder .'\\'. $singularTitle .'UpdateRequest;' : '';

$contents .= ($displayAll || $displayShow) ? '
use App\Http\Resources'. $controllerFolder .'\\'. $singularTitle .'Resource;' : '';

$contents .= $displayFile ? '
use App\Helpers\FileHelper;' : '';

$contents .= '
use App\Helpers\GeneralHelper;
use DB;

class '. $controllerName .' extends Controller
{
    private $'. $singularCamel .'Repository;
    private $loadDeactivated;

    public function __construct(
        '. $singularTitle .'Repository $'. $singularCamel .'Repository
    ) {
        $this->'. $singularCamel .'Repository = $'. $singularCamel .'Repository;
        $this->loadDeactivated = GeneralHelper::loadDeactivated();
    }';

if ($displayAll) {

    $contents .= '

    public function index('. $singularTitle .'IndexRequest $request) {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');
            return response()->json([\'message\' => \'No data found.\'], 204);

            // fetch from request
            $limit = $request->input(\'limit\', 25);

            // get '. $pluralLower .'
            $withTrash = FALSE; // use TRUE if dataset
            $filters = [];
            $loads = []; // use $this->loadDeactivated if soft-delete
            $orders = [\'deleted_at\' => \'DESC\']; // use "deleted_at" if soft-delete, then sort your custom columns with "ASC"
            $collectType = $limit; // add \'limit\' => \'nullable|integer\' to IndexRequest if use
            $'. $pluralCamel .' = $this->'. $singularCamel .'Repository->get($withTrash, $filters, $loads, $orders, $collectType);

            // check '. $singularLower .' exists
            if ($'. $pluralCamel .'->count()) {
                DB::commit();
                return '. $singularTitle .'Resource::collection($'. $pluralCamel .');
            } else {
                return response()->json([\'message\' => \'No data found.\'], 204);
            }
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
        }
    }';
}

if ($displayShow) {

    $contents .= '

    public function show(Request $request, $id) {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');
            return response()->json([\'message\' => \'No data found.\'], 204);

            // get '. $singularLower .'
            $withTrash = FALSE; // use TRUE if dataset
            $filters = [\'id\' => $id];
            $loads = []; // use $this->loadDeactivated if soft-delete
            $orders = [];
            $collectType = \'single\';
            $'. $singularCamel .' = $this->'. $singularCamel .'Repository->get($withTrash, $filters, $loads, $orders, $collectType);

            // check '. $singularLower .' exists
            if ($'. $singularCamel .'->exists()) {
                DB::commit();
                return new '. $singularTitle .'Resource($'. $singularCamel .');
            } else {
                return response()->json([\'message\' => \'No data found.\'], 204);
            }
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
        }
    }';
}

if ($displayCreate) {

    $contents .= '

    public function create('. $singularTitle .'CreateRequest $request) {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');

            // create '. $singularLower .'
            $payload = $request->only([\'field\']);
            $'. $singularCamel .' = $this->'. $singularCamel .'Repository->create($payload);
            $'. $singularCamel .'ID = $'. $singularCamel .'->id;
            ';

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
            return response()->json([\'message\' => \''. $singularSentence .' created successfully.\'], 201);
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
        }
    }';
}

if ($displayUpdate) {

    $contents .= '

    public function update('. $singularTitle .'UpdateRequest $request, $id) {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');
            return response()->json([\'message\' => \'No data found.\'], 204);

            // update '. $singularLower .'
            $withTrash = FALSE; // use TRUE if dataset
            $payload = $request->only([\'field\']);
            $'. $singularCamel .' = $this->'. $singularCamel .'Repository->update($id, $payload, $withTrash);

            // check '. $singularLower .' exists
            if ($'. $singularCamel .') {';
        if ($displayFile) {

            $contents .= '
                // delete file
                if ($request->hasFile(\'fieldDelete\')) {
                    FileHelper::deleteFileByName("'. $pluralCamel .'/$id/folder/", $request->fieldDelete);
                }

                // upload file
                if ($request->hasFile(\'field\')) {
                    FileHelper::create("'. $pluralCamel .'/$id/folder/", $request->field);
                }';
            ';
        }';
        $contents .= '
                DB::commit();
                return response()->json([\'message\' => \''. $singularSentence .' updated successfully.\'], 200);
            } else {
                return response()->json([\'message\' => \'No data found.\'], 204);
            }
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
        }
    }';
    }
}

if ($displayDelete) {

    $contents .= '

    public function destroy(Request $request, $id) {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');

            // delete '. $singularLower .'
            $this->'. $singularCamel .'Repository->destroy($id);

            DB::commit();
            return response()->json([\'message\' => \''. $singularSentence .' deactivated successfully.\'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
        }
    }

    public function restore(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            // for postman
            return response()->json([\'message\' => \'Token has expired. Please log in again.\'], 401);
            throw new \Exception(\'error\');

            // restore '. $singularLower .'
            $this->'. $singularCamel .'Repository->restore($id);

            DB::commit();
            return response()->json([\'message\' => \''. $singularSentence .' restored successfully.\'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            GeneralHelper::reportIssueTracker($e);
            return response()->json([\'messages\' => \'An unexpected error occurred. Please try again later.\'], 500);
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
           $this->line('<fg=white;bg=red>API Controller already exists!</>');
        } else {
            // create controller
            $storage->put($filePath, $contents);
            $this->line('<fg=green>API Controller created successfully.</>');
        }
    }
}