<?php

namespace App\Exports;

use App\Models\Developer;
use App\Models\Station;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Builder $query;
    protected $stations;
    protected $developers;
    protected int $rowNumber = 0;

    public function __construct(Builder $query)
    {
        $this->query = $query->with([
            'stationUser',
            'userGift',
        ]);
        $this->stations = Station::pluck('name', 'id');
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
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

        foreach ($this->stations as $name) {
            $headers[] = strtoupper($name);
        }

        return $headers;
    }

    public function map($user): array
    {
        $this->rowNumber++;
        $below18 = $user->isUnder18();
        $termsAccepted = !empty($user->terms_accepted_at) ? 'Yes' : 'No';
        $guardianConsent = $below18 ? ($user->guardian_consent ? 'Yes' : 'No') : 'N/A';

        $row = [
            $this->rowNumber,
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
        foreach ($this->stations as $sId => $sName) {
            $row[] = in_array($sId, $userStationIds) ? 'Yes' : 'No';
        }

        return $row;
    }
}

