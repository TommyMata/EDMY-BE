<?php

namespace App\Helpers;

use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Log;
use Illuminate\Support\Str;
use App\Models\School;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;

class GeneralHelper
{
    public static function loadDeactivated() {
        return function ($query) {
            $query->withTrashed();
        };
    }

    public static function formatDuration($value, $type = 1) { // 1 - min
        $label = ($value > 1) ? 'mins' : 'min';
        return $value .' '. $label;
    }

    public static function formatCurrency($value, $suffix = '') {
        $currency = '£';
        return $currency .''. $value . ($suffix);
    }

    public static function formatLastActiveAt($value) {
        return $value ? $value->ago() : '';
    }

    public static function reportIssueTracker($e, $type = 2) { // 1 - Sentry, 2 - Bugsnag
        if ($type == 1) {
            \Sentry\captureException($e);
        } else if ($type == 2) {
            \Bugsnag\Bugsnag::notifyException($e);
        } else if ($type == 3) {
            Log::channel('slack')->error($e->getMessage());
        }
    }

    public static function coordinateDistance($lat1, $lon1, $lat2, $lon2, $unit = 'miles') {
        if ($lat1 && $lon1 && $lat2 && $lon2) {
            // calculate distance
            $theta = $lon1 - $lon2;
            $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
            $dist = acos($dist);
            $dist = rad2deg($dist);
            $miles = round($dist * 60 * 1.1515, 2);

            // format distance
            switch ($unit) {
                case 'km':
                    return ($miles * 1.609344) .' km';
                    break;
                case 'miles':
                    return $miles .' miles';
                    break;
            }
        } else {
            return;
        }
    }

    public static function addTrailingSlash($paths) {
        if (is_string($paths)) {
            return rtrim($paths, '/') . '/';
        } elseif (is_array($paths)) {
            return array_map(function($path) {
                return rtrim($path, '/') . '/';
            }, $paths);
        }

        return $paths;
    }

    public static function ageOfRecord($value)
    {
        // convert to carbon
        $past = Carbon::parse($value);
        $now = Carbon::now();

        // calculate differences
        $years = round($past->diffInYears($now), 2);
        $months = round($past->copy()->addYears($years)->diffInMonths($now), 2);
        $days = round($past->copy()->addYears($years)->addMonths($months)->diffInDays($now), 2);
        $hours = round($past->diffInHours($now), 2);
        $minutes = round($past->diffInMinutes($now), 2);

        // label differences
        $duration = [];
        if ($years >= 1) {
            $duration[] = "{$years} years";
            $duration[] = "{$months} months";
            $duration[] = "{$days} days";
        } else if ($months >= 1) {
            $duration[] = "{$months} months";
            $duration[] = "{$days} days";
            $duration[] = "{$hours} hours";
        } else if ($hours >= 1) {
            $duration[] = "{$hours} hours";
            $duration[] = number_format($minutes % 60, 2) . " minutes";
        } else {
            $duration[] = number_format($minutes, 2) . " minutes";
        }

        return implode(', ', $duration);
    }

    public function generateRandomToken()
    {
        return Str::random(40);
    }

    public function generateRandomPassword()
    {
        return Str::random(8) . Str::upper(Str::random(2)) . random_int(10, 99) . '!@#';
    }

    public function userFullName($user) {
        $result = "";
        if (!empty($user->firstname)) $result .= $user->firstname;
        if (!empty($user->middlename)) $result .= " " . $user->middlename;
        if (!empty($user->lastname)) $result .= " " . $user->lastname;
        $result = ucwords(trim($result));
        return $result;
    }

    public function getInputFilter(Request $request, $key) {
        $input = $request->input($key, '');
        return $input == '-1' ? '' : $input;
    }

    public function getSchoolProgramName($program)
    {
        $name = $program->name;

        if ($program->degrees && $program->degrees->isNotEmpty()) {
            $degreeNames = $program->degrees->pluck('name')->toArray();
            $name .= ' (' . implode(', ', $degreeNames) . ')';
        }

        return $name;
    }

    public static function formatDate($date, $format = 'Y-m-d H:i:s.u')
    {
        return $date ? Carbon::parse($date)->format($format) : null;
    }

    public static function formatDateForDisplay($date)
    {
        return $date ? date('M d, Y', strtotime($date)) : null;
    }

    public static function getApplicationStatusByRole($user)
    {
        $statusCol = [
            ['status' => 'adminStatus', 'role' => Role::ADMIN],
            ['status' => 'agentStatus', 'role' => Role::AGENT],
            ['status' => 'studentStatus', 'role' => Role::STUDENT],
            ['status' => 'schoolStatus', 'role' => Role::SCHOOL_ACCOUNT],
            ['status' => 'wsschoolAdminStatus', 'role' => Role::WS_SCHOOL_ADMIN],
            ['status' => 'wsagentRepStatus', 'role' => Role::WS_AGENT_REPRESENTATIVE],
        ];

        $matched = collect($statusCol)->first(fn($item) => $user->hasRole($item['role']));

        $selected = $matched ?? collect($statusCol)->firstWhere('role', 'Admin');

        return $selected['status'];
    }

     public static function getWsSchool($filter = null)
    {
        $query = School::select('id', 'name')
            ->where('is_ws_school', 1)
            ->orderBy('tier_level')
            ->orderBy('name');

        if ($filter !== 'all') {
            $query->where('status_id', 1);
        }

        return $query->get();
    }

}
