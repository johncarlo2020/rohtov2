<?php

namespace App\Services;

use App\Exports\UsersExport;
use App\Models\Developer;
use App\Models\Station;
use App\Models\StationUser;
use App\Models\User;
use App\Models\UserGift;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserDatatableService
{
    /**
     * Start date for event customer tracking.
     */
    protected function getStartDate(): Carbon
    {
        return Carbon::create(2025, 6, 17);
    }

    /**
     * Base query for non-admin users registered after the start date.
     */
    public function baseQuery(): Builder
    {
        return User::whereDate('created_at', '>=', $this->getStartDate()->toDateString())
            ->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'admin');
            });
    }

    /**
     * Apply date range and search filters to query.
     */
    public function filteredQuery(Request $request): Builder
    {
        $query = $this->baseQuery();

        $startDate = $request->input('start_date')
            ?? $request->input('date_from')
            ?? $request->input('from');

        $endDate = $request->input('end_date')
            ?? $request->input('date_to')
            ?? $request->input('to');

        if (!empty($startDate)) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if (!empty($endDate)) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $search = $request->input('search.value');
        if (!is_string($search) || trim($search) === '') {
            $search = is_string($request->input('search')) ? trim($request->input('search')) : '';
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('fname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%")
                    ->orWhere('grc_id', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Get 7/7 station completion metrics (total, today, and daily breakdown).
     */
    public function getCompletionMetrics(?Carbon $startDate = null): array
    {
        $startDate = $startDate ?? $this->getStartDate();

        $completedUsers = (clone $this->baseQuery())
            ->whereHas('stationUser', fn($q) => $q->whereBetween('station_id', [1, 6]), '>=', 6)
            ->whereHas('userGift', fn($q) => $q->where('is_redeemed', true))
            ->count();

        $dailyCompletions = UserGift::where('is_redeemed', true)
            ->whereNotNull('redeemed_at')
            ->whereDate('redeemed_at', '>=', $startDate->toDateString())
            ->whereHas('user', function ($q) use ($startDate) {
                $q->whereDate('created_at', '>=', $startDate->toDateString())
                    ->whereDoesntHave('roles', fn($rq) => $rq->where('name', 'admin'));
            })
            ->selectRaw('DATE(redeemed_at) as date, COUNT(DISTINCT user_id) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->map(fn($count) => (int) $count)
            ->toArray();

        $todayKey = Carbon::today()->toDateString();

        return [
            'completedUsers' => $completedUsers,
            'completedToday' => $dailyCompletions[$todayKey] ?? 0,
            'dailyCompletions' => $dailyCompletions,
        ];
    }

    /**
     * Get summary metrics and station/developer meta for initial page load.
     */
    public function getViewData(): array
    {
        $today = Carbon::today();
        $total = $this->baseQuery()->count();
        $userToday = (clone $this->baseQuery())->whereDate('created_at', $today)->count();
        $completionMetrics = $this->getCompletionMetrics();
        $completedUsers = $completionMetrics['completedUsers'];

        $percentage = $total > 0
            ? number_format(($completedUsers / $total) * 100, 2)
            : 0;
        $dailyPercentage = $userToday > 0
            ? number_format(($completionMetrics['completedToday'] / $userToday) * 100, 2)
            : 0;

        $averageTimespentByStation = StationUser::select(
            'station_id',
            \DB::raw('AVG(time_spent) as average_timespent')
        )
            ->groupBy('station_id')
            ->get()
            ->keyBy('station_id');

        $stations = Station::pluck('name', 'id');
        $developers = Developer::pluck('name', 'id');

        return [
            'usersCount' => $total,
            'userToday' => $userToday,
            'completedUsers' => $completedUsers,
            'completedToday' => $completionMetrics['completedToday'],
            'dailyCompletions' => $completionMetrics['dailyCompletions'],
            'percentage' => $percentage,
            'dailyPercentage' => $dailyPercentage,
            'developers' => $developers->map(fn($name) => ['name' => $name]),
            'stations' => $stations->map(function ($name, $id) use ($averageTimespentByStation) {
                return [
                    'name' => $name,
                    'average_timespent' => number_format(
                        ($averageTimespentByStation->get($id)['average_timespent'] ?? 0) / 60,
                        2
                    ),
                ];
            }),
        ];
    }

    /**
     * Process DataTables server-side AJAX request.
     */
    public function getDataTable(Request $request): array
    {
        $totalRecords = $this->baseQuery()->count();

        $query = $this->filteredQuery($request)
            ->with([
                'stationUser',
                'userGift',
                'roles',
            ]);

        $filteredRecords = $query->count();

        // Ordering
        $sortableColumns = [
            0 => 'id',
            1 => 'fname',
            2 => 'email',
            3 => 'number',
            4 => 'dob',
            5 => 'grc_id',
            6 => 'dob',
            7 => 'terms_accepted_at',
            8 => 'terms_accepted_at',
            9 => 'terms_accepted_at',
            10 => 'guardian_consent',
            11 => 'created_at',
        ];

        $orderColIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');

        if (isset($sortableColumns[$orderColIndex])) {
            $query->orderBy($sortableColumns[$orderColIndex], $orderDir);
        } else {
            $query->orderBy('id', 'desc');
        }

        // Pagination
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $users = $query->get();

        $stations = Station::pluck('name', 'id');
        $developers = Developer::pluck('name', 'id');

        $data = [];
        $iteration = $start + 1;

        foreach ($users as $user) {
            $data[] = $this->formatRow($user, $iteration++, $stations, $developers);
        }

        return [
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ];
    }

    /**
     * Format a single user row for DataTables output.
     */
    protected function formatRow(User $user, int $iteration, $stations, $developers): array
    {
        $userStationIds = $user->completedAdminStationIds();
        $stationCols = [];

        foreach ($stations as $sId => $sName) {
            $hasStation = in_array($sId, $userStationIds);
            $class = $hasStation ? 'text-success' : 'text-danger';
            $stationCols[] = '<span class="text-sm mb-0 ' . $class . '">' . ($hasStation ? 'Yes' : 'No') . '</span>';
        }

        if ($user->isProtectedAdmin()) {
            $actionHtml = '<button class="btn btn-secondary btn-sm btn-protected" disabled title="This admin user is protected and cannot be deleted" data-bs-toggle="tooltip" data-bs-placement="top"><i class="fa fa-lock"></i> Protected</button>';
        } else {
            $actionHtml = '<button class="btn btn-danger btn-sm delete-user-btn" data-user-id="' . $user->id . '" data-user-name="' . e($user->fname) . '">Delete</button>';
        }

        $fname = is_array($user->fname) ? implode(' ', $user->fname) : (string) $user->fname;
        $email = is_array($user->email) ? implode(', ', $user->email) : (string) $user->email;
        $dobText = $user->dob ? Carbon::parse($user->dob)->format('d M Y') : '-';
        $below18 = $user->isUnder18();
        $termsAccepted = !empty($user->terms_accepted_at);
        $guardianAccepted = $below18 ? (bool) $user->guardian_consent : null;

        $yesNo = fn(bool $val) => '<span class="text-sm mb-0 ' . ($val ? 'text-success' : 'text-danger') . '">' . ($val ? 'Yes' : 'No') . '</span>';
        $below18Html = '<span class="text-sm mb-0 ' . ($below18 ? 'text-warning fw-bold' : 'text-secondary') . '">' . ($below18 ? 'Yes' : 'No') . '</span>';
        $guardianHtml = is_null($guardianAccepted)
            ? '<span class="text-sm mb-0 text-secondary">N/A</span>'
            : $yesNo($guardianAccepted);

        return array_merge([
            '<span class="d-none user-id-holder" data-user-id="' . $user->id . '"></span>' . $iteration,
            e($fname),
            e($email),
            e($user->number ?? '-'),
            e($dobText),
            e($user->grc_id ?? '-'),
            $below18Html,
            $yesNo($termsAccepted),
            $yesNo($termsAccepted),
            $yesNo($termsAccepted),
            $guardianHtml,
            $user->created_at ? Carbon::parse($user->created_at)->toDayDateTimeString() : '-',
        ], $stationCols, [$actionHtml]);
    }

    /**
     * Export filtered users as CSV or Excel download.
     */
    public function export(Request $request)
    {
        $type = strtolower((string) $request->input('type', 'csv'));
        $rawName = trim((string) $request->input('filename')) ?: 'customers_export';
        $baseName = preg_replace('/\.(csv|xlsx|xls)$/i', '', $rawName);

        $query = $this->filteredQuery($request)->orderBy('id', 'desc');

        if ($type === 'excel' || $type === 'xlsx') {
            return Excel::download(new UsersExport($query), "{$baseName}.xlsx");
        }

        return $this->streamCsv($query, "{$baseName}.csv");
    }

    /**
     * Export filtered users as streaming CSV download.
     */
    protected function streamCsv(Builder $query, string $fileName): StreamedResponse
    {
        $stations = Station::pluck('name', 'id');
        $developers = Developer::pluck('name', 'id');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query, $stations, $developers) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            $headers = [
                'ID',
                'Fullname',
                'Email',
                'Phone',
                'Date of Birth',
                'GRC ID',
                'Below 18',
                'PDPS',
                'Biometric Consent',
                'Loyalty T&C',
                'Guardian Consent',
                'Registration Timestamp',
            ];
            foreach ($stations as $name) {
                $headers[] = strtoupper($name);
            }
            fputcsv($handle, $headers);

            $iteration = 1;
            $query->with(['stationUser', 'userGift'])->chunk(500, function ($users) use ($handle, $stations, &$iteration) {
                foreach ($users as $user) {
                    $below18 = $user->isUnder18();
                    $termsAccepted = !empty($user->terms_accepted_at) ? 'Yes' : 'No';
                    $guardianConsent = $below18 ? ($user->guardian_consent ? 'Yes' : 'No') : 'N/A';

                    $row = [
                        $iteration++,
                        $user->fname,
                        $user->email,
                        $user->number ?? '-',
                        $user->dob ? Carbon::parse($user->dob)->format('d M Y') : '-',
                        $user->grc_id ?? '-',
                        $below18 ? 'Yes' : 'No',
                        $termsAccepted,
                        $termsAccepted,
                        $termsAccepted,
                        $guardianConsent,
                        Carbon::parse($user->created_at)->toDayDateTimeString(),
                    ];

                    $userStationIds = $user->completedAdminStationIds();
                    foreach ($stations as $sId => $sName) {
                        $row[] = in_array($sId, $userStationIds) ? 'Yes' : 'No';
                    }

                    fputcsv($handle, $row);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}

