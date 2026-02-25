<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStudentCertification extends Model
{
    protected $table = 'adm_mst_ind_course_student_certification';
    protected $primaryKey = 'ind_course_student_certification_id';

    public $timestamps = false;

    protected $fillable = [
        'certificate_header_id',
        'program_student_id',
        'course_student_id',
        'course_id',
        'student_id',
        'is_publish',
        'publish_date',
        'certificate_no',
        'view_url',
        'download_url',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];

    /**
     * Get public view URL for this certificate (base64 encoded ID)
     */
    public function getViewUrl(): string
    {
        $token = base64_encode($this->ind_course_student_certification_id . ':view');
        return config('app.url') . '/certificates/view/' . $token;
    }

    /**
     * Get public download URL for this certificate (base64 encoded ID)
     */
    public function getDownloadUrl(): string
    {
        $token = base64_encode($this->ind_course_student_certification_id . ':download');
        return config('app.url') . '/certificates/download/' . $token;
    }

    /**
     * Decode token and return the cert ID
     * Returns null if invalid
     */
    public static function decodeToken(string $token): ?int
    {
        $decoded = base64_decode($token, true);

        if (!$decoded) {
            return null;
        }

        $parts = explode(':', $decoded);

        if (count($parts) !== 2 || !is_numeric($parts[0])) {
            return null;
        }

        return (int) $parts[0];
    }
}