<?php

namespace App\Console\Commands\Custom;

use Illuminate\Console\Command;
use Str;
use Storage;

class MakeView extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:view {name} {--a|all} {--s|show} {--c|create} {--u|update} {--d|delete} {--l|localize} {--m|match} {--f|file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create view directory inside resources';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->storage = Storage::disk('resource');
        $this->extension = 'blade.php';
        $this->folderpath = 'views';

        parent::__construct();
    }

    protected function generate($contents, $page) {
        // create file output path
        $filePath = $this->folderpath .'/'. $this->name .'/'. $this->viewFolder .'/'. $page .'.'. $this->extension;

        // create parent folder
        $this->storage->makeDirectory($this->folderpath);

        // create file under folder
        if ($this->storage->exists($filePath)) {
            $this->line('<fg=white;bg=red>'. ucfirst($page) .' blade already exists!</>');
        } else {
            $this->storage->put($filePath, $contents);
            $this->line('<fg=green>'. ucfirst($page) .' blade created successfully.</>');
        }
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
     public function handle()
     {
        // fetch options & arguements
        $this->name = $this->argument('name');
        $displayAll = $this->option('all');
        $displayShow = $this->option('show');
        $displayCreate = $this->option('create');
        $displayUpdate = $this->option('update');
        $displayDelete = $this->option('delete');
        $displayLocalization = $this->option('localize');
        $displayMatch = $this->option('match');
        $displayFile = $this->option('file');

        // get view folder
        $splitedName = explode('/', $this->name);
        $this->viewFolder = implode('\\', array_slice($splitedName, 0, -1));
        // $this->viewFolder = $this->viewFolder ? '\\' . $this->viewFolder : '';

        // get view folder
        $viewfolder = implode('\\', array_slice($splitedName, 0, -1));

        $singularCamel = end($splitedName); // route (e.g., marketingPlanner)
        $singularSnake = Str::snake($singularCamel); // breadcrumb (e.g., marketing_planner)
        $singularTitle = ucfirst(preg_replace('/(?<=\\w)(?=[A-Z])/', ' ', $singularCamel)); // page title (e.g., Marketing Planner)
        $pluralCamel = Str::plural($singularCamel); // variable (e.g., marketingPlanners)
        $pluralPascal = ucwords($pluralCamel); // classname (e.g., MarketingPlanners)
        $pluralSnake = Str::snake($pluralPascal); // breadcrumb (e.g., marketing_planners)
        $pluralTitle = ucfirst(preg_replace('/(?<=\\w)(?=[A-Z])/', ' ', $pluralCamel)); // page title (e.g., Marketing Planners)

        // create index file
        if ($displayAll) {
        $contents = '@extends(\'adminlte::page\')

@section(\'title\', \''. $pluralTitle .'\')

@section(\'content_header\')
    '. $pluralTitle .'
@stop

@section(\'breadcrumbs\')
    {{ Breadcrumbs::render(\''. $pluralSnake.'\') }}
@endsection

@section(\'content\')
    <div class="card">
        <div class="card-body">';

    if ($displayMatch) {
        $contents .='
            <!-- Filters -->
            <form id="datatableFilter" class="collapse">
                <div class="form-row">
                    <!-- Title -->
                    <div class="col mb-3">
                        <label for="filterTitle">Title</label>
                        <input type="text" class="form-control" id="filterTitle" placeholder="Title">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="col text-center">
                    <button id="btnSearchTable" class="btn btn-success" type="button">Search</button>
                    <button id="btnResetTable" class="btn btn-dark" type="reset">Reset</button>
                </div>

                <hr/>
            </form>
            ';
    }

        $contents .='
            <!-- Datatables -->
            <table id="datatable" class="table table-striped w-100">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th class="not_export">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@stop

@push(\'js\')
<script>
    $(function () {';

if ($displayMatch) {
    $contents .= '
        // filter
        const datatableFilterForm = $(\'#datatableFilter\')
        const filterTileInput = $(\'#filterTitle\')

        $(\'#btnSearchTable\').click(function () {
            table.draw()
        })

        $(\'#btnResetTable\').click(function () {
            filterTileInput.val(\'\')

            table.draw()
        })
';
}

$contents .= '
        // datatable
        const exportTitle = \''. $singularTitle .' List\'
        const exportOptions = {
            columns: \':not(.not_export)\',
        }
        const url = "{{ route(\''. $pluralCamel .'.index\') }}"';

    $contents .= '
        const table = $(\'#datatable\').DataTable({';

    if ($displayMatch) {
        $contents .= '
            ajax: {
                url,
                data: function ( d ) {
                    // get filters
                    const title = filterTileInput.val()

                    return $.extend( {}, d, {title})
                }
            },';
        } else {
        $contents .= '
            ajax: url,';
        }


    $contents .= '
            lengthMenu: [ [10, 25, 50, 100, -1], [10, 25, 50, 100, "All"] ],
            layout: {
                top1Start: {
                buttons: [
                    {
                        text: \'Add New\',
                        action: function ( e, dt, node, config ) {
                            window.location.href = "{{ route(\''. $viewfolder . $pluralCamel .'.create\') }}"
                        }
                    },
                    {
                        extend: \'collection\',
                        text: \'Export\',
                        buttons: [
                            {
                                extend: \'csvHtml5\',
                                title: exportTitle,
                                exportOptions: exportOptions
                            },
                            {
                                extend: \'excelHtml5\',
                                title: exportTitle,
                                exportOptions: exportOptions,
                                autoFilter: true,
                                customize: function( xlsx ) {
                                    const sheet = xlsx.xl.worksheets[\'sheet1.xml\']
                                    $(\'row c[r^="C"]\', sheet).attr(\'s\', \'2\')
                                }
                            },
                            {
                                extend: \'pdfHtml5\',
                                title: exportTitle,
                                exportOptions: exportOptions
                            },
                            {
                                extend: \'print\',
                                exportOptions: exportOptions
                            },
                        ]
                    },';

    if ($displayMatch) {
        $contents .= '
                    {
                        text: \'Show Filters\',
                        action: function ( e, dt, node, config ) {
                            const isExpand = datatableFilterForm.hasClass(\'show\')

                            const newLabel = isExpand ? \'Show Filters\' : \'Hide Filters\'
                            table.button(2).text(newLabel)

                            datatableFilterForm.collapse(\'toggle\')
                        }
                    },';
    }
    $contents .= '
                ]},
            },
            columns: [
                {data: \'DT_RowIndex\', name: \'DT_RowIndex\'},
                {data: \'name\', name: \'name\'},
                {data: \'created_at\', name: \'created_at\'},
                {data: \'status\', name: \'status\'},
                {data: \'action\', name: \'action\'}
            ]
        })
    })
</script>
@endpush

@push(\'css\')
@endpush
';
        $this->generate($contents, 'index');

        // create action file
        $contents = '<div class="btn-group">
    ';
    if ($displayShow) {
            $contents .= '<!-- Show -->
    <a class=\'btn btn-info mr-1 rounded\' href="{{ route(\''. $viewfolder . $pluralCamel .'.show\', $'. $singularCamel .'->id) }}">Detail</a>

    ';
    }

    if ($displayUpdate) {
        $contents .= '<!-- Edit -->
    <a class=\'btn btn-primary mr-1 rounded\' href="{{ route(\''. $viewfolder . $pluralCamel .'.edit\', $'. $singularCamel .'->id) }}">Edit</a>

    ';
    }

    if ($displayDelete) {
        $contents .= '<!-- Activate & Deactivate -->
    @if ($'. $singularCamel .'->deleted_at)
        <form method="POST" action="{{ route(\''. $viewfolder . $pluralCamel .'.restore\', $'. $singularCamel .'->id) }}">
            @csrf
            <button type="submit" class="btn btn-warning mr-1 rounded">Activate</button>
        </form>
    @else
        <form method="POST" action="{{ route(\''. $viewfolder . $pluralCamel .'.destroy\', $'. $singularCamel .'->id) }}">
            @method(\'DELETE\')
            @csrf
            <button id="btnDeactivate" class="btn btn-danger mr-1 rounded" data-delete-id="{{$'. $singularCamel .'->id}}">Deactivate</button>
        </form>
    @endif
</div>
';
}
        $this->generate($contents, 'action');
    }

    // create create file
    if ($displayCreate) {
        $contents = '@extends(\'adminlte::page\')

@section(\'title\', \''. $singularTitle .' Add New\')

@section(\'content_header\')
    '. $singularTitle .' Add New
@stop

@section(\'breadcrumbs\')
    {{ Breadcrumbs::render(\''. $singularSnake.'_add_new\') }}
@endsection

@section(\'content\')
    <!-- Use "required" & "autofocus" attributes as necessary -->

    <div class="card">
        <form method="POST" action="{{ route(\''. $viewfolder . $pluralCamel .'.store\') }}"';
            $contents .= $displayFile ? ' enctype="multipart/form-data"' : '';
            $contents .= '>
            @csrf
';

        if ($displayLocalization) {
            $contents .= '
            <!-- Name -->
            <div class="card-header with-border">
                <h3 class="card-title">Name</h3>
            </div>
            <div class="card-body">
                <div class="form-group row required">
                    <label for="inputNameEN" class="col-sm-2 col-form-label">English</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" autofocus class="form-control" id="inputNameEN" name="name_en" value="{{ old(\'name_en\') }}" placeholder="Name in English">
                        @component(\'components.form-errors\', [\'key\' => \'name_en\'])
                        @endcomponent
                    </div>
                </div>
                <div class="form-group row required">
                    <label for="inputNameMM" class="col-sm-2 col-form-label">Myanmar</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" class="form-control" id="inputNameMM" name="name_mm" value="{{ old(\'name_mm\') }}" placeholder="Name in Myanmar">
                        @component(\'components.form-errors\', [\'key\' => \'name_mm\'])
                        @endcomponent
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="card-header with-border">
                <h3 class="card-title">Description</h3>
            </div>
            <div class="card-body">
                <div class="form-group row required">
                    <label for="inputDescriptionEN" class="col-sm-2 col-form-label">English</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescriptionEN" name="description_en" placeholder="Description in English">{{ old(\'description_en\') }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description_en\'])
                        @endcomponent
                    </div>
                </div>
                <div class="form-group row required">
                    <label for="inputDescriptionMM" class="col-sm-2 col-form-label">Myanmar</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescriptionMM" name="description_mm" placeholder="Description in Myanmar">{{ old(\'description_mm\') }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description_mm\'])
                        @endcomponent
                    </div>
                </div>
            </div>';
        } else {
            $contents .= '
            <!-- Basic Info -->
            <div class="card-header with-border">
                <h3 class="card-title">Basic Info</h3>
            </div>
            <div class="card-body">
                <!-- Name -->
                <div class="form-group row required">
                    <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" class="form-control" id="inputName" name="name" value="{{ old(\'name\') }}" placeholder="Name" autofocus>
                        @component(\'components.form-errors\', [\'key\' => \'name\'])
                        @endcomponent
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group row required">
                    <label for="inputDescription" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescription" name="description" placeholder="Description">{{ old(\'description\') }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description\'])
                        @endcomponent
                    </div>
                </div>

                <!-- Township -->
                <div class="form-group row required">
                    <label for="inputTownship" class="col-sm-2 col-form-label">Township</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="inputTownship" name="township_id">
                            <option value=\'\'>-- Please select a township --</option>
                            @foreach ($townships as $township)
                                <option value="{{ $township->id }}">{{ $township->name_en }}</option>
                            @endforeach
                        </select>
                        @component(\'components.form-errors\', [\'key\' => \'township_id\'])
                        @endcomponent
                    </div>
                </div>
            </div>';
        }

            if ($displayFile) {
                $contents .= '

            <!-- Image -->
            <div class="card-header with-border">
                <h3 class="card-title">Image</h3>
            </div>
            <div class="card-body">
                <div class="form-group row file-required">
                    <label for="inputImage" class="col-sm-2 col-form-label">
                        <span>Upload</span> <br/><kbd>5MB, Image Only</kbd>
                    </label>
                    <div class="col-sm-10">
                        <input type="file" accept="image/*" category="image" class="form-control-file" id="inputImage" ';

                    $contents .= $displayFile ? 'name="image"' : 'name="image[]" multiple';

                        $contents .= '/>
                        @component(\'components.form-errors\', [\'key\' => \'image\'])
                        @endcomponent

                        <div class="row push-top upload-preview"></div>
                    </div>
                </div>
            </div>';
            }

            $contents .= '

            <!-- Submit -->
            <div class="card-footer">
                <div class="offset-sm-2 col-sm-10">
                    <button type="submit" class="btn btn-success">Create</button>
                    <a href="{{ route(\''. $viewfolder . $pluralCamel .'.index\') }}" class="btn btn-default" role="button">Back</a>
                </div>
            </div>';

        $contents .= '
        </form>
    </div>
@endsection

@push(\'js\')
<script>
    $(function () {
        // township dropdown
        const townships = @json(old(\'township_id\'));
        $(\'#inputTownship\').val(townships).trigger(\'change\')
    })
</script>
@endpush

@push(\'css\')
@endpush
';
        $this->generate($contents, 'create');
    }

    // create show file
    if ($displayShow) {
        $contents = '@extends(\'adminlte::page\')

@section(\'title\', \''. $singularTitle .' Detail\')

@section(\'content_header\')
    '. $singularTitle .' Detail
@stop

@section(\'breadcrumbs\')
    {{ Breadcrumbs::render(\''. $singularSnake.'_detail\', $'. $singularCamel .'->id) }}
@endsection

@section(\'content\')
    <div class="card">
        <form>';
            if ($displayLocalization) {
                $contents .= '
            <!-- Name -->
            <div class="card-header with-border">
                <h3 class="card-title">Name</h3>
            </div>
            <div class="card-body">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">English</label>
                    <div class="col-sm-10">
                        <p class="form-control-plaintext">{{ $'. $singularCamel .'->name[\'en\'] }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Myanmar</label>
                    <div class="col-sm-10">
                        <p class="form-control-plaintext">{{ $'. $singularCamel .'->name[\'mm\'] }}</p>
                    </div>
                </div>
            </div>';
            } else {
                $contents .= '
            <!-- Basic Info -->
            <div class="card-header with-border">
                <h3 class="card-title">Basic Info</h3>
            </div>
            <div class="card-body">
                <!-- Name -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <p class="form-control-plaintext">{{ $'. $singularCamel .'->name }}</p>
                    </div>
                </div>
            </div>';
            }

            if ($displayFile) {
                $contents .= '

            <!-- Image -->
            <div class="card-header with-border">
                <h3 class="card-title">Image</h3>
            </div>
            <div class="card-body">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Upload</label>
                    <div class="col-sm-10">
                        <div category="image" class="row push-top upload-preview"></div>
                    </div>
                </div>
            </div>';
            }

            $contents .= '

            <!-- Back -->
            <div class="card-footer">
                <div class="offset-sm-2 col-sm-10">
                    <a href="{{ route(\''. $viewfolder . $pluralCamel .'.index\') }}" class="btn btn-default" role="button">Back</a>
                </div>
            </div>';

            $contents .= '
        </form>
    </div>
@endsection

@push(\'js\')
<script>';

$contents .= '
    $(function () {';
if ($displayFile) {
$contents .= '
        // show uploaded files
        showOldUpload(@json($files))
        showOldUpload(@json($anotherFiles), 1)';
}
$contents .= '
    })
</script>
@endpush

@push(\'css\')
@endpush
';
        $this->generate($contents, 'show');
    }

    // create edit file
    if ($displayUpdate) {
        $contents = '@extends(\'adminlte::page\')

@section(\'title\', \''. $singularTitle .' Edit\')

@section(\'content_header\')
    '. $singularTitle .' Edit
@stop

@section(\'breadcrumbs\')
    {{ Breadcrumbs::render(\''. $singularSnake.'_edit\', $'. $singularCamel .'->id) }}
@endsection

@section(\'content\')
    <!-- Use "required" & "autofocus" attributes as necessary -->
    <div class="card">
        <form method="POST" action="{{ route(\''. $viewfolder . $pluralCamel .'.update\', $'. $singularCamel .'->id) }}"';

            if ($displayFile) {
                $contents .= ' enctype="multipart/form-data"';
            }

            $contents .= '>
            @method(\'PUT\')
            @csrf';

            if ($displayLocalization) {
                $contents .= '

            <!-- Name -->
            <div class="card-header with-border">
                <h3 class="card-title">Name</h3>
            </div>
            <div class="card-body">
                <div class="form-group row required">
                    <label for="inputNameEN" class="col-sm-2 col-form-label">English</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" autofocus class="form-control" id="inputNameEN" name="name_en" value="{{ old(\'name_en\', $'. $singularCamel .'->name[\'en\']) }}" placeholder="Name in English">
                        @component(\'components.form-errors\', [\'key\' => \'name_en\'])
                        @endcomponent
                    </div>
                </div>
                <div class="form-group row required">
                    <label for="inputNameMM" class="col-sm-2 col-form-label">Myanmar</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" class="form-control" id="inputNameMM" name="name_mm" value="{{ old(\'name_mm\', $'. $singularCamel .'->name[\'mm\']) }}" placeholder="Name in Myanmar">
                        @component(\'components.form-errors\', [\'key\' => \'name_mm\'])
                        @endcomponent
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="card-header with-border">
                <h3 class="card-title">Description</h3>
            </div>
            <div class="card-body">
                <div class="form-group row required">
                    <label for="inputDescriptionEN" class="col-sm-2 col-form-label">English</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescriptionEN" name="description_en" placeholder="Description in English">{{ old(\'description_en\', $'. $singularCamel .'->description[\'en\']) }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description_en\'])
                        @endcomponent
                    </div>
                </div>
                <div class="form-group row required">
                    <label for="inputDescriptionMM" class="col-sm-2 col-form-label">Myanmar</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescriptionMM" name="description_mm" placeholder="Description in Myanmar">{{ old(\'description_mm\', $'. $singularCamel .'->description[\'mm\']) }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description_mm\'])
                        @endcomponent
                    </div>
                </div>
            </div>';
            } else {
                $contents .= '

            <!-- Basic Info -->
            <div class="card-header with-border">
                <h3 class="card-title">Basic Info</h3>
            </div>
            <div class="card-body">
                <!-- Name -->
                <div class="form-group row required">
                    <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" maxlength="255" class="form-control" id="inputName" name="name" value="{{ old(\'name\', $'. $singularCamel .'->name) }}" placeholder="Name" autofocus>
                        @component(\'components.form-errors\', [\'key\' => \'name\'])
                        @endcomponent
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group row required">
                    <label for="inputDescription" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                        <textarea maxlength="5000" rows="5" class="form-control" id="inputDescription" name="description" placeholder="Description">{{ old(\'description\', $'. $singularCamel .'->description) }}</textarea>
                        @component(\'components.form-errors\', [\'key\' => \'description\'])
                        @endcomponent
                    </div>
                </div>

                <!-- Township -->
                <div class="form-group row required">
                    <label for="inputTownship" class="col-sm-2 col-form-label">Township</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="inputTownship" name="township_id">
                            <option value=\'\'>-- Please select a township --</option>
                                @foreach ($townships as $township)
                                    <option value="{{ $township->id }}">{{ $township->name_en }}</option>
                                @endforeach
                        </select>
                        @component(\'components.form-errors\', [\'key\' => \'township_id\'])
                        @endcomponent
                    </div>
                </div>
            </div>';
            }

            if ($displayFile) {
                $contents .= '

            <!-- Image -->
            <div class="card-header with-border">
                <h3 class="card-title">Image</h3>
            </div>
            <div class="card-body">
                <div class="form-group row file-required">
                    <label for="inputImage" class="col-sm-2 col-form-label">
                        <span>Upload</span> <br/><kbd>5MB, Image Only</kbd>
                    </label>
                    <div class="col-sm-10">
                        <input type="file" accept="image/*" category="image" class="form-control-file" id="inputImage" ';

                        $contents .= $displayFile ? 'name="image"' : 'name="image[]" multiple';

                        $contents .= '/>
                        @component(\'components.form-errors\', [\'key\' => \'image\'])
                        @endcomponent

                        <input type="hidden" name="old_upload_to_delete[]" />
                        <input type="hidden" name="old_upload_count[]" />

                        <div class="row push-top upload-preview"></div>
                    </div>
                </div>
            </div>';
            }

            $contents .= '

            <!-- Submit -->
            <div class="card-footer">
                <div class="offset-sm-2 col-sm-10">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route(\''. $viewfolder . $pluralCamel .'.index\') }}" class="btn btn-default" role="button">Back</a>
                </div>
            </div>';

            $contents .= '
        </form>
    </div>
@endsection

@push(\'js\')
<script>';

$contents .= '
    $(function () {';
if ($displayFile) {
$contents .= '
        // show uploaded files
        addOldUpload(@json($files))
        addOldUpload(@json($anotherFiles), 1)';

    $contents .= '

        // township dropdown
        const townships = @json(old(\'township_id\', $'. $singularCamel .'->townships->pluck(\'id\')->toArray()));
        $(\'#inputTownship\').val(townships).trigger(\'change\')';
}
$contents .= '
    })
</script>
@endpush

@push(\'css\')
@endpush
';
        $this->generate($contents, 'edit');
}
    }
}