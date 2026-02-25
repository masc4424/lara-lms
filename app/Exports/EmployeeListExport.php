<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithMapping;

use App\User;
use App\CommonModel;
use Auth;

class EmployeeListExport implements FromCollection, WithHeadings, WithCustomCsvSettings, WithMapping
{
    protected $inputs;
    protected $columns;
    protected $mapping;
    protected $data;

    public function __construct($request)
    {
        // Debug: Log what we're receiving
        \Log::info('Export Request All Data:', $request->all());
        \Log::info('Export Request Columns:', $request->columns ?? 'No columns found');
        
        $this->columns = $request->columns ?? [];
        $this->inputs = $request;
        
        // Debug: Log final columns
        \Log::info('Final Columns Array:', $this->columns);
        
        // Define the mapping of column names to display names
        $this->mapping = [
            "employee_id"           => "Employee ID",
            "full_name"             => "Full Name", 
            "first_name"            => "First Name",
            "middle_name"           => "Middle Name",
            "last_name"             => "Last Name",
            "email"                 => "Email Address",
            "mobile"                => "Mobile Number",
            "dob"                   => "Date of Birth",
            "gender"                => "Gender",
            "department"            => "Department",
            "designation"           => "Designation",
            "account"               => "Account",
            "roles"                 => "Roles",
            "joining_date"          => "Joining Date",
            "employment_status"     => "Employment Status",
            "verification_status"   => "Verification Status",
            "profile_status"        => "Profile Status",
            "address"               => "Address",
            "emergency_contact"     => "Emergency Contact",
            "created_date"          => "Created Date",
            "last_login"            => "Last Login"
        ];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $request = $this->inputs;
        $client_id = Auth::User()->client_id;
        
        // Debug: Check what columns we have
        \Log::info('Collection method - Columns:', $this->columns);
        \Log::info('Collection method - Request columns:', $request->columns ?? 'No request columns');
        
        // Define the SQL for each column
        $availableColumns = [
            "employee_id"           => "users.identification_number as employee_id",
            "full_name"             => "CONCAT(users.fname, ' ', COALESCE(users.mname, ''), ' ', users.lname) AS full_name",
            "first_name"            => "users.fname as first_name",
            "middle_name"           => "users.mname as middle_name", 
            "last_name"             => "users.lname as last_name",
            "email"                 => "users.email",
            "mobile"                => "users.mobile",
            "dob"                   => "DATE_FORMAT(users.dob, '%d-%m-%Y') as dob",
            "gender"                => "CASE WHEN users.gender = 'm' THEN 'Male' WHEN users.gender = 'f' THEN 'Female' ELSE 'Other' END as gender",
            "department"            => "users.department",
            "designation"           => "users.designation",
            "account"               => "GROUP_CONCAT(DISTINCT REPLACE(ast.name,',',' ') SEPARATOR ' | ') AS account",
            "roles"                 => "GROUP_CONCAT(DISTINCT if(r.system_create='y',r.name,cr.role_name) SEPARATOR ', ') as roles",
            "joining_date"          => "DATE_FORMAT(users.created_at, '%d-%m-%Y') as joining_date",
            "employment_status"     => "CASE WHEN users.employment_status = 'active' THEN 'Active' WHEN users.employment_status = 'inactive' THEN 'Inactive' ELSE 'Pending' END as employment_status",
            "verification_status"   => "IF(users.verified = 1, 'Verified', 'Unverified') AS verification_status",
            "profile_status"        => "IF(users.status = 1, 'Active', 'Inactive') AS profile_status",
            "address"               => "CONCAT_WS(', ', users.address, users.city, users.state, users.country) as address",
            "emergency_contact"     => "users.emergency_contact",
            "created_date"          => "DATE_FORMAT(users.created_at, '%d-%m-%Y %H:%i:%s') as created_date",
            "last_login"            => "DATE_FORMAT(users.last_login_at, '%d-%m-%Y %H:%i:%s') as last_login"
        ];

        // If no columns specified, use all available columns
        if (empty($this->columns)) {
            $this->columns = array_keys($availableColumns);
        }

        // Filter the SQL columns based on selected columns
        $queryColumns = array_intersect_key($availableColumns, array_flip($this->columns));

        // Build the SQL query dynamically
        $selectedColumns = implode(", ", $queryColumns);

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $this->data = User::join('model_has_roles as mhr', 'mhr.model_id', 'users.id')
            ->join('roles as r', function($join) {
                $join->on('r.id', 'mhr.role_id')
                    ->where('is_teacher_spacific', '!=', 'y')
                    ->where('student_specific', '!=', 'y');
            })
            ->join('adm_trn_academic_structure_user_role as asur', function($join) {
                $join->on('asur.user_id', 'users.id')
                    ->on('r.id', 'asur.role_id');
            })
            ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', 'asur.academic_struct_id')
            ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', 'r.client_role_id')
            ->where('users.user_type', '!=', 'c')
            ->where('users.client_id', Auth::User()->client_id)
            ->where('users.is_deleted', 'n')
            ->where(function($con) {
                $con->where('users.suppot_user_type', '<>', 'c')
                    ->orWhereNull('users.suppot_user_type');
            })
            // Apply condition if 'Email' filter is provided
            ->when($request->email, function($q) use ($request) {
                $q->where('users.email', 'like', '%' . $request->email . '%');
            })
            // Apply condition if 'Mobile' filter is provided
            ->when($request->mobile_no, function($q) use ($request) {
                $q->where('users.mobile', 'like', '%' . $request->mobile_no . '%');
            })
            // Apply condition if 'Full Name' filter is provided
            ->when($request->full_name, function($q) use ($request) {
                $q->where(function($query) use ($request) {
                    $query->where('users.fname', 'like', '%' . $request->full_name . '%')
                          ->orWhere('users.lname', 'like', '%' . $request->full_name . '%')
                          ->orWhereRaw("CONCAT(users.fname, ' ', users.lname) like ?", ['%' . $request->full_name . '%']);
                });
            })
            // Apply condition if 'Role' filter is provided
            ->when($request->role, function($q) use ($request) {
                $q->where('r.id', $request->role);
            })
            // Apply condition if 'verified' filter is 1/0
            ->when($request->filled('verified') && in_array($request->verified, [0, 1]), function ($q) use ($request) {
                $q->where('users.verified', $request->verified);
            })
            // Apply condition if 'status' filter is 1/0
            ->when($request->filled('status') && in_array($request->status, [0, 1]), function ($q) use ($request) {
                $q->where('users.status', $request->status);
            })
            // Apply condition if 'Account' filter is provided
            ->when($request->account, function($q) use ($request) {
                $q->where('asur.academic_struct_id', $request->account);
            })
            // Apply condition if 'identification_number' filter is provided
            ->when($request->identification_number, function($q) use ($request) {
                $q->where('users.identification_number', 'like', '%' . $request->identification_number . '%');
            })
            // Apply condition if 'Department' filter is provided
            ->when($request->department, function($q) use ($request) {
                $q->where('users.department', 'like', '%' . $request->department . '%');
            })
            // Apply condition if 'Designation' filter is provided
            ->when($request->designation, function($q) use ($request) {
                $q->where('users.designation', 'like', '%' . $request->designation . '%');
            })
            // Apply condition if 'Gender' filter is provided
            ->when($request->gender, function($q) use ($request) {
                $q->where('users.gender', $request->gender);
            })
            // Apply parent child account structure
            ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                $q->whereIn('asur.academic_struct_id', $parentChildAccount);
            })
            ->orderBy('users.fname')
            ->groupBy('users.id')
            ->selectRaw($selectedColumns)
            ->get();

        // Debug: Check the structure of first row
        if ($this->data->count() > 0) {
            $firstRow = $this->data->first();
            \Log::info('First Row Attributes: ', array_keys($firstRow->getAttributes()));
            \Log::info('First Row Data: ', $firstRow->getAttributes());
        }

        return $this->data;
    }

    public function headings(): array
    {
        // Map the column keys to their display names
        $headings = array_values(array_intersect_key($this->mapping, array_flip($this->columns)));
        
        // Debug: Log heading information
        \Log::info('Selected Columns: ', $this->columns);
        \Log::info('Generated Headings: ', $headings);
        \Log::info('Headings Count: ' . count($headings));
        
        return $headings;
    }

    public function map($row): array
    {
        $mappedRow = [];
        
        foreach ($this->columns as $column) {
            // Debug: Log what we're trying to access
            \Log::info("Accessing column: {$column}, Value: " . ($row->{$column} ?? 'NULL'));
            
            $mappedRow[] = $row->{$column} ?? '';
        }
        
        // Debug: Log the final row structure
        \Log::info('Mapped Row Count: ' . count($mappedRow));
        \Log::info('Mapped Row Data: ', $mappedRow);
        
        return $mappedRow;
    }

    public function getCsvSettings(): array
    {
        return [
            'enclosure' => '', // No quotes
            'delimiter' => ',',
            'use_bom' => true,
        ];
    }
}