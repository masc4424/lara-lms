<?php
namespace App\Exports;

use App\User; // Make sure this is your User model
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

class StateDashboardReportExport implements FromCollection, WithHeadings, WithCustomCsvSettings
{
    public function __construct($request)
    {
        $this->inputs = $request;
    }
    /**
     * Exported data
     */
    public function collection()
    {
        $request = $this->inputs;
        $state_id = $request->state_id;//dd($state_id);
        return User::select('id', 'email')->get();
    }

    /**
     * CSV Headings
     */
    public function headings(): array
    {
        return ['ID', 'Email'];
    }

    /**
     * CSV Settings
     */
    public function getCsvSettings(): array
    {
        return [
            'enclosure' => '', // No quotes around fields
        ];
    }
}