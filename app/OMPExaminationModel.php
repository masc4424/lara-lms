<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OMPExaminationModel extends Model
{
    protected $table = 'adm_tran_omp_examination';
    protected $primaryKey = 'omp_examination_id';

    protected $fillable = [
        'omp_details_id',
        'examination_id',
        'exam_slot_invigilator_id',
        'access_token',
        'token_type',
        'expires_in',
        'zoom_uuid',
        'zoom_id',
        'zoom_host_id',
        'zoom_host_email',
        'zoom_topic',
        'zoom_type',
        'zoom_status',
        'zoom_start_time',
        'zoom_duration',
        'zoom_timezone',
        'zoom_created_at',
        'zoom_start_url',
        'zoom_join_url',
        'zoom_password',
        'zoom_h323_password',
        'zoom_pstn_password',
        'zoom_encrypted_password',
        'encode_client_idsecret',
        'created_by',
        'is_active'
    ];

    public static function getMeetingByInvigilator($invigilatorId)
    {
        return self::where('exam_slot_invigilator_id', $invigilatorId)
                   ->where('is_active', 'y')
                   ->first();
    }
   
    public static function getMeetingWithOMPDetails($invigilatorId, $clientId)
    {
        return self::select([
                'adm_tran_omp_examination.*',
                'omp_details.sdk_key',
                'omp_details.sdk_secret_key',
                'omp_details.zoom_account_id',
                'omp_details.zoom_client_id',
                'omp_details.zoom_client_secret'
            ])
            ->join('adm_tran_omp_details as omp_details', 'omp_details.omp_details_id', '=', 'adm_tran_omp_examination.omp_details_id')
            ->where('adm_tran_omp_examination.exam_slot_invigilator_id', $invigilatorId)
            ->where('adm_tran_omp_examination.is_active', 'y')
            ->where('omp_details.client_id', $clientId)
            ->where('omp_details.is_active', 'y')
            ->first();
    }

    public static function createMeeting(array $meetingData)
    {
        return self::insertGetId($meetingData);
    }

    public function getMeetingResponseData($ompDetails, $userId, $userName)
    {
        return [
            'success' => true,
            'sdkKey' => $ompDetails->sdk_key,
            'sdkSecret' => $ompDetails->sdk_secret_key,
            'meetingId' => $this->zoom_id,
            'passWord' => $this->zoom_password,
            'joinUrl' => $this->zoom_join_url,
            'startUrl' => $this->zoom_start_url,
            'userId' => $userId,
            'userName' => $userName,
            'role' => 1,
        ];
    }

    public static function meetingExists($invigilatorId)
    {
        return self::where('exam_slot_invigilator_id', $invigilatorId)
                   ->where('is_active', 'y')
                   ->exists();
    }

    public static function getActiveMeetingsInPeriod($startTime, $endTime, $clientId)
    {
        return DB::select("
            SELECT COUNT(*) as meeting_count
            FROM adm_tran_omp_examination AS oe
            JOIN adm_tran_omp_details AS od ON od.omp_details_id = oe.omp_details_id
            WHERE DATE_ADD(
                STR_TO_DATE(
                    SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1),
                    '%Y-%m-%dT%H:%i:%s'
                ),
                INTERVAL oe.zoom_duration MINUTE
            ) BETWEEN STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                AND STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
            AND od.client_id = ?
            AND oe.is_active = 'y'
        ", [$startTime, $endTime, $clientId]);
    }

    public function deactivateMeeting()
    {
        $this->is_active = 'n';
        return $this->save();
    }

    public function updateMeetingStatus($status)
    {
        $this->zoom_status = $status;
        return $this->save();
    }

        public static function getMeetingByZoomId($zoomId)
    {
        return self::where('zoom_id', $zoomId)
                   ->where('is_active', 'y')
                   ->first();
    }

    public static function getActiveMeetingsByClient($clientId)
    {
        return self::select([
                'adm_tran_omp_examination.*',
                'omp_details.sdk_key',
                'omp_details.sdk_secret_key'
            ])
            ->join('adm_tran_omp_details as omp_details', 'omp_details.omp_details_id', '=', 'adm_tran_omp_examination.omp_details_id')
            ->where('omp_details.client_id', $clientId)
            ->where('adm_tran_omp_examination.is_active', 'y')
            ->where('omp_details.is_active', 'y')
            ->get();
    }

    public function ompDetails()
    {
        return $this->belongsTo('App\OMPDetailsModel', 'omp_details_id', 'omp_details_id');
    }

    public function examination()
    {
        return $this->belongsTo('App\ExaminationModel', 'examination_id', 'examination_id');
    }

    public function invigilator()
    {
        return $this->belongsTo('App\User', 'created_by', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'y');
    }

    public function scopeForClient($query, $clientId)
    {
        return $query->whereHas('ompDetails', function($q) use ($clientId) {
            $q->where('client_id', $clientId);
        });
    }

    public function getFormattedMeetingData()
    {
        return [
            'meeting_id' => $this->omp_examination_id,
            'zoom_id' => $this->zoom_id,
            'zoom_topic' => $this->zoom_topic,
            'zoom_start_time' => $this->zoom_start_time,
            'zoom_duration' => $this->zoom_duration,
            'zoom_join_url' => $this->zoom_join_url,
            'zoom_start_url' => $this->zoom_start_url,
            'zoom_password' => $this->zoom_password,
            'zoom_status' => $this->zoom_status,
            'created_at' => $this->zoom_created_at,
        ];
    }
}


