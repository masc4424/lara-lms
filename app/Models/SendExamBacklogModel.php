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
            // Get student details
            $student = DB::table('users')->where('id', $this->user_id)->first();
            if (!$student || !$student->email) {
                Log::error('Student not found or email missing', ['user_id' => $this->user_id]);
                return false;
            }

            // Get examination details
            $examination = DB::table('adm_tran_examination')->where('examination_id', $this->examination_id)->first();
            if (!$examination) {
                Log::error('Examination not found', ['examination_id' => $this->examination_id]);
                return false;
            }

            // Prepare student name
            $student_name = $student->full_name ?? trim(($student->fname ?? '') . ' ' . ($student->mname ?? '') . ' ' . ($student->lname ?? ''));

            // Format expiry date
            $expire_at = $this->token_expire_at ? $this->token_expire_at->format('d-m-Y h:i A') : 'Not specified';

            // Send email using Mailable with markdown
            Mail::to($student->email, $student_name)
                ->send(new ExamUploadAnswerLink(
                    $student_name,
                    $examination->name,
                    $this->link,
                    $expire_at
                ));

            // Update send count
            DB::table($this->table)
                ->where($this->primaryKey, $this->{$this->primaryKey})
                ->increment('send_link_count');
            
            Log::info('Exam link sent successfully', [
                'user_id' => $this->user_id,
                'email' => $student->email,
                'examination_id' => $this->examination_id
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send exam link email', [
                'error' => $e->getMessage(),
                'user_id' => $this->user_id,
                'examination_id' => $this->examination_id
            ]);
            return false;
        }
    }

}