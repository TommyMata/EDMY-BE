<?php
	$schoolLogoPath = $app->program->school->logo;
	$schoolLogoFullPath = storage_path('app/public/') . $schoolLogoPath;

	function hasContent($value) {
		return isset($value) && !empty($value);
	}

	function getProgramDegree($programId) {
		// Implement the logic to get program degree
		// For example:
		// Return the first degree name from the program's degrees collection
		global $app;
		return $app->program->degrees->first()->name ?? '';
	}

?>
<!DOCTYPE html>
<html>
	<head>
		<!-- <meta charset='utf-8'> -->
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<style>
			@import url('https://fonts.googleapis.com/css?family=Oswald|Roboto:400,500,700,900');
			@import url('https://fonts.googleapis.com/css?family=Roboto:300,400,500,700');


			html {  }
			@page { margin: 130px 60px 60px 60px; }
			h1,h2,h3,h4,h5 {margin:10px 0px 5px 0px;}
			body { font-family: 'Roboto', sans-serif; margin:0px; color:#333333;}
			p { font-size:0.8em; margin:0px; }
			header { position:fixed; top:-85px; left:0px; right:0px; height:150px; }
			footer { position:fixed; bottom:35px; left:0px; right:0px; }
			section { margin-bottom:10px; }


			h1 { font-size:2em; }
			h2 { font-size:1.6em; }
			h3 { font-size:1.4em; }
			h4 { font-size:1.2em; }
			h5 { font-size:1em; }

			.utf-8 { font-family: DejaVu Sans !important; }

			.schoolInfo { width:120px; float:left; }
			.programInifo { padding: 40px 0px 0px 0px; float:right; }
			.clear-fix { clear:both; }



			<!-- table -->
			table { margin:0px; padding:0px;}
			th, td { font-size:0.8em; }
			th { font-weight:bold; background-color:#eeeeee; }
			.label { font-weight:bold; width:180px; }
			.row-strip { background:color:#eeeeee;}

			table .address th { background-color:#ffffff; }
			table .address th:first-child { width:100px !important;}

			.border-top { border-top:1pt solid #666666; }


			.bold { font-weight: bold; }
			.text-right { text-align: right; }

			.title { padding:5px 0px 5px 10px; margin:10px 0px 10px 0px !important; color:#ffffff; background-color:#27a9e1; font-size:14px; font-weight:bold; text-transform:uppercase; }

			.hr-10 { margin-top:10px;}
			.hr-20 { margin-top:20px;}
			.hr-30 { margin-top:30px;}

			.m-b-10 { margin-bottom: 10px }
			.m-b-20 { margin-bottom: 20px }
			.m-b-30 { margin-bottom: 30px }

			.firstname { font-size:30px; color:#27a9e1; font-family: 'Oswald', sans-serif; }
			.lastname { font-size:30px; color:#222222; font-family: 'Oswald', sans-serif; }
			.text-navy { color:#27a9e1; }
			.pull-right { float:rigth; }

		</style>
		<title>{{ $app->program->school->name }} - {{ $app->program->name }} {{ $app->student->firstname }}</title>
	</head>
	<body>
		<header>
			<img src="{!! asset('img/logo.png') !!}" width="180px">
			<span style="width:480px;right:0px;float:right;margin-top:-20px;">
				<p class="text-right">
					<span class="firstname">{{ $app->student->firstname }}</span>&nbsp;
					@if (hasContent($app->student->middlename)) <span class="lastname">{{ $app->student->middlename }}</span>&nbsp;@endif
					<span class="lastname">{{ $app->student->lastname }}</span>
				</p>
				<p class="text-right">{{ $app->student->email }}</p>
				<p class="text-right">{{ date('M d, Y') }}</p>
			</span>
			<hr class="hr-20">
		</header>

		<div class="content">
			<section>
				<div class="schoolInfo">
					@if($schoolLogoPath)
						<img src="{{ $schoolLogoFullPath }}" width="100px">
					@endif
				</div>
				<div class="programInfo">
					{{ getProgramDegree($app->program->id) }}
					<p style="margin-top:5px;font-size:22px;font-weight:bold">{{ $app->program->name }} @if (count($app->program->degrees))  @endif</p>
					<p style="font-size:16px;">{{ $app->program->level->name }} at <span class="text-navy">{{ $app->program->school->name }}</span></p>
				</div>
				<div class="clear-fix"></div>
			</section>



			@if ($app->preferred_states()->exists())
			<section>
				<div class="title">{{ __('Preferred States') }}</div>
				<h5>
					@foreach ($app->preferred_states as $key => $value)
					{{ $value->states->state_name }} ({{ $value->states->state_code }})
					@if ($key+1 < count($app->preferred_states))
					{{ __(',') }}
					@endif
					@endforeach
				</h5>
				<div class="clear-fix"></div>
			</section>
			@endif



			<section>
				<div class="title">{{ __('Student Information') }}</div>
				<table width="100%">
					<tr>
						<td class="label">{{ __('First name') }}</td>
						<td>{{ $app->student->firstname }}</td>
					</tr>


					@if (hasContent($app->student->middlename))
					<tr>
						<td class="label">{{ __('Middle name') }}</td>
						<td>{{ $app->student->middlename }}</td>
					</tr>
					@endif

					<tr>
						<td class="label">{{ __('Last name') }}</td>
						<td>{{ $app->student->lastname }}</td>
					</tr>

					<tr>
						<td class="label">{{ __('Email') }}</td>
						<td>{{ $app->student->email }}</td>
					</tr>

					@if (hasContent($app->student->email2))
					<tr>
						<td class="label">{{ __('Email 2') }}</td>
						<td>{{ $app->student->email2 }}</td>
					</tr>
					@endif

					<tr>
						<td class="label">{{ __('Gender') }}</td>
						<td>@if ($app->student->gender == 'M') {{ __('Male') }} @elseif ($app->student->gender == 'F') {{ __('Female') }} @endif</td>
					</tr>

					@if (count($app->student->country) >= 1)
					<tr>
						<td class="label">{{ __('Nationality') }}</td>
						<td>{{ $app->student->country->country_name }}</td>
					</tr>
					@endif


					@if (count($app->student->general_info) >= 1)
					<tr>
						<td class="label">{{ __('Date of birth') }}</td>
						<td>{{ date('F d, Y', strtotime($app->student->general_info->dateob)) }}</td>

					</tr>
					<tr>
						<td class="label">{{ __('City of birth') }}</td>
						<td>{{ $app->student->general_info->cityob }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Country of birth') }}</td>
						<td>{{ $app->student->general_info->country_of_birth->country_name }}</td>
					</tr>
					@endif


					@if (count($app->student->address))
					@foreach ($app->student->address as $key => $value)
					<tr class="utf-8">
						<td class="label border-top" valign="top">{{ __('Address') }} - {{ $value->name }}</td>
						<td class="border-top">
							<table class="address" width="100%">
								@if (hasContent($value->line1) or hasContent($value->line2) or hasContent($value->line3))
								<tr>
									<th>{{ __('Address') }}</th>
									<td>{{ $value->line1 }} {{ $value->line2 }} {{ $value->line3 }}</td>
								</tr>
								@endif

								@if (hasContent($value->city))
								<tr>
									<th>{{ __('City') }}</th>
									<td>{{ $value->city }}</td>
								</tr>
								@endif

								@if (hasContent($value->province))
								<tr>
									<th>{{ __('Province') }}</th>
									<td>{{ $value->province }}</td>
								</tr>
								@endif

								@if (hasContent($value->zip))
								<tr>
									<th>{{ __('Postal Code') }}</th>
									<td>{{ $value->zip }}</td>
								</tr>
								@endif


								@if (count($value->country))
								<tr>
									<th>{{ __('Country') }}</th>
									<td>{{ $value->country->country_name }}</td>
								</tr>
								@endif
							</table>
						</td>
					</tr>
					@endforeach
					@endif



					@if (count($app->student->phone))
					@foreach ($app->student->phone as $key => $value)
					<tr>
						<td class="label" valign="top">{{ __('Phone') }} - {{ $value->phone_name }}</td>
						<td>
							{{ (count($value->country) ? $value->country->country_name . ' +'.$value->country->country_phone_code : '') }} {{ $value->phone_number }}
						</td>
					</tr>
					@endforeach
					@endif
				</table>
				<div class="clear-fix"></div>
			</section>



			@if ($app->student->passport)
			<section>
				<div class="title">{{ __('Passport:') }} {{ $app->student->passport->number }}</div>
				<table width="60%">
					<tr>
						<td class="label">{{ __('Passport Number') }}</td>
						<td>{{ $app->student->passport->number }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Given Name') }}</td>
						<td>{{ $app->student->firstname }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Family Name') }}</td>
						<td>{{ $app->student->lastname }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Issue Date') }}</td>
						<td>{{ date('F d, Y', strtotime($app->student->passport->issue_date)) }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Expire Date') }}</td>
						<td>{{ date('F d, Y', strtotime($app->student->passport->exp_date)) }}</td>
					</tr>
					<tr>
						<td class="label">{{ __('Country of issue') }}</td>
						<td>{{ $app->student->passport->country->country_name }}</td>
					</tr>
				</table>
			</section>
			@endif


			<section>
				<div class="title">{{ __('Language') }}</div>
				<table width="40%">
					<tr>
						<td class="label">{{ __('Native Languages') }}</td>
						<td>@if ($app->student->native_lang) {{ $app->student->native_lang->name }} @else Unknown @endif</td>
					</tr>
					<tr>
						<td class="label">{{ __('English Language Proficient') }}</td>
						<td>@if ($app->student->eng_proficiency == 1) Yes @else No @endif</td>
					</tr>
				</table>

				@php $engTest = $app->student->eng_test; @endphp
				@if ($app->student->eng_proficiency == 1)
				<table width="100%">
					<thead>
						<tr>
							<th>{{ __('Test') }}</th>
							<th>{{ __('Score') }}</th>
							<th>{{ __('Date') }}</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($engTest as $value)
						<tr id="studentEngTest-{{ $value->id }}">
							<td>{{ $value->eng_test->name }}</td>
							<td>{{ number_format($value->score, 2, '.', ',') }}</td>
							<td>{{ date('M d, Y', strtotime($value->score_date)) }}</td>
						</tr>
						@endforeach
					</tbody>
					<tfoot>
					</tfoot>
				</table>
				@endif
			</section>




			@php $eduTest = $app->student->edu_test; @endphp
			@if (count($eduTest) >= 1)
			<section>
				<div class="title">{{ __('Other Education Test') }}</div>

				<table width="100%">
					<thead>
						<tr>
							<th>{{ __('Test') }}</th>
							<th>{{ __('Score') }}</th>
							<th>{{ __('Test date') }}</th>
							<th>{{ __('Score Valid Until') }}</th>
							<th>{{ __('Test Center') }}</th>
							<th>{{ __('Report Number') }}</th>
							<th>{{ __('Expected Test Date') }}</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($eduTest as $value)
						<tr id="studentEduTest-{{ $value->id }}">
							<td>{{ $value->edu_test->name }}</td>
							<td>{{ $value->score }}</td>
							<td>@if (!empty($value->test_date)) {{ date('M d, Y', strtotime($value->test_date)) }} @endif</td>
							<td>@if (!empty($value->valid_until)) {{ date('M d, Y', strtotime($value->valid_until)) }} @endif</td>
							<td>{{ $value->test_center }}</td>
							<td>{{ $value->report_number }}</td>
							<td>@if (!empty($value->expected_test_date) and empty($value->test_date)) {{ date('M d, Y', strtotime($value->expected_test_date)) }} @endif</td>
						</tr>
						@endforeach
					</tbody>
					<tfoot>
					</tfoot>
				</table>
			</section>
			@endif





			<!-- Education history -->
			@php $eduHistory = $app->student->edu_history; @endphp
			@if (count($eduHistory) >= 1)
			<section>
				<div class="title">{{ __('Education History') }}</div>
				<table width="100%">
					<thead>
						<tr>
							<th>{{ __('Level') }}</th>
							<th>{{ __('Status') }}</th>
							<th>{{ __('School') }}</th>
							<th>{{ __('Program') }}</th>
							<th>{{ __('Degree') }}</th>
							<th>{{ __('GPA') }}</th>
							<th>{{ __('End') }}</th>
						</tr>
					</thead>
					<tbody>
					@foreach ($eduHistory as $value)
					<tr>
						<td>{{ $value->edu_level->name }}</td>
						<td>{{ $value->edu_status->status }}</td>
						<td>{{ $value->school_name }}</td>
						<td>{{ $value->program }}</td>
						<td>{{ $value->degree }}</td>
						<td>{{ $value->gpa }}</td>
						<td>@if ($value->edu_status->status !== 'Current') {{ date('M', strtotime('2000-'.$value->end_month.'-01')) . ' ' . $value->end_year }} @endif </td>
					</tr>
					@endforeach
				</tbody>
				</table>
			</section>
			@endif







			@php $contacts = $app->student->contact_person @endphp
			@if (count($contacts) >= 1)
			<section>
				<div class="title">{{ __('Emergency Contact Person') }}</div>
				<div class="feed-activity-list">
					@foreach ($contacts as $value)
					<div class="m-b-10">
						<p class="bold">{{ $value->firstname }}  {{ $value->lastname }} ({{ $value->relationship }})</p>
						@if (hasContent($value->phone))
						<p>Phone: @if(count($value->country))({{ $value->country->country_name }}) +{{ $value->country->country_phone_code }}@endif {{ $value->phone }}</p>
						@endif

						@if (hasContent($value->email))
						<p>Email: {{ $value->email }}</p>
						@endif
						<p>{{ printAddress($value->address) }}</p>
					</div>
					@endforeach
				</div>
			</section>
			@endif








			@php $workHistory = $app->student->work_history; @endphp
			@if (count($workHistory) >= 1)
			<section>
				<div class="title">{{ __('Work History') }}</div>
				<table width="100%">
					<thead>
						<tr>
							<th>{{ __('Employer') }}</th>
							<th>{{ __('Job Title') }}</th>
							<th>{{ __('Start') }}</th>
							<th>{{ __('End') }}</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($workHistory as $value)
						<tr>
							<td>{{ $value->employer }}</td>
							<td>{{ $value->job_title }}</td>
							<td>{{ date('M d, Y', strtotime($value->start_date)) }}</td>
							<td>@if (hasContent($value->end_date)) {{ date('M d, Y', strtotime($value->end_date)) }} @endif</td>
						</tr>
						@endforeach
					</tbody>
					<tfoot>
					</tfoot>
				</table>
			</section>
			@endif










			@php $references = $app->student->reference; @endphp
			@if (count($references) >= 1)
			<section>
				<div class="title">{{ __('Reference(s)') }}</div>
				<table width="100%">
					<thead>
						<tr>
							<th>{{ __('Name') }}</th>
							<th>{{ __('Relationship') }}</th>
							<th>{{ __('Email') }}</th>
							<th>{{ __('Phone') }}</th>
							<th>{{ __('Language') }}</th>
						</tr>
					</thead>
					<tbody>
						@foreach($references as $value)
						<tr>
							<td>{{ userFullName($value) }}</td>
							<td>{{ $value->relationship }}</td>
							<td>{{ $value->email }}</td>
							<td>
								<?php  $refCountry = $value->country ?>
								@if (count($refCountry) and hasContent($value->phone))
								+{{ $refCountry->country_phone_code }} {{ $value->phone }}
								@endif

								<?php /*
								@if (hasContent($value->country_id) and hasContent($value->phone))
								+{{ $value->country->country_phone_code }} {{ $value->phone }} @endif */?>
							</td>
							<td>
								@if (count($value->native_lang))
									{{ $value->native_lang->name }}
								@endif
								<?php //if (hasContent($value->native_lang_id)) {{ $value->native_lang->name }} @endif ?>
							</td>
						</tr>
						@endforeach
					</tbody>
					<tfoot>
					</tfoot>
				</table>
			</section>
			@endif
		</div>


		<footer>
			<hr class="blue-line">
			<div style="font-size:.8em">
				<span>{{ __('Wellspring International Education') }}</span> <span style="float:right;">&copy;{{ __('Copyright') }} {{ date('Y') }}</span>
			</div>
		</footer>
	</body>
</html>
