<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Mail\ExamUploadAnswerLink;

class SendExamBacklogModel extends Model
{
    protected $table = 'adm_tran_send_exam_backlog';
    protected $primaryKey = 'send_exam_backlog_id';
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'user_id',
        'examination_id',
        'link',
        'token',
        'token_generated_at',
        'token_expire_at',
        'send_link_count',
        'is_active',
        'is_submitted_exam',
        'created_by',
        'updated_by'
    ];
    
    protected $casts = [
        'token_generated_at' => 'datetime',
        'token_expire_at' => 'datetime',
        'send_link_count' => 'integer',
    ];

    /**
     * Send exam upload link to user via email
     * 
     * @return bool
     */
    public function sendExamUploadLinkToUsers()
    {
        try {
            Log::info('sendExamUploadLinkToUsers called', [
                'user_id' => $this->user_id,
                'examination_id' => $this->examination_id
            ]);

            // Get student details
            $student = DB::table('users')->where('id', $this->user_id)->first();
            if (!$student || !$student->email) {
                Log::error('Student or email not found', ['user_id' => $this->user_id]);
                return false;
            }

            Log::info('Student retrieved', ['email' => $student->email]);

            // Get examination details
            $examination = DB::table('adm_tran_examination')
                ->where('examination_id', $this->examination_id)
                ->first();
                
            if (!$examination) {
                Log::error('Examination not found', ['examination_id' => $this->examination_id]);
                return false;
            }

            // Prepare student name
            $student_name = $student->full_name ?? trim(($student->fname ?? '') . ' ' . ($student->mname ?? '') . ' ' . ($student->lname ?? ''));

            // Format expiry date
            $expire_at = $this->token_expire_at ? $this->token_expire_at->format('d-m-Y h:i A') : 'Not specified';

            // Get client_id from student
            $client_id = $student->client_id ?? 1;

            // Get logo URL from client table
            $logo_url = DB::table('adm_mst_client')
                ->where('client_id', $client_id)
                ->value('logomark');

            Log::info('Logo URL retrieved', ['logo_url' => $logo_url, 'client_id' => $client_id]);

            // Get help email from client settings
            $help_email = DB::table('adm_mst_client')
                ->where('client_id', $client_id)
                ->value('help_email');

            Log::info('Help email retrieved', ['help_email' => $help_email]);

            // Send email using Mailable - pass logo_url and help_email
            Mail::to($student->email, $student_name)
                ->send(new ExamUploadAnswerLink(
                    $student_name,
                    $examination->name,
                    $this->link,
                    $expire_at,
                    $logo_url,      // Pass logo_url here
                    $help_email     // Pass help_email here
                ));

            Log::info('Email sent successfully', ['email' => $student->email]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send exam link email', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $this->user_id ?? null,
                'examination_id' => $this->examination_id ?? null
            ]);
            return false;
        }
    }
}