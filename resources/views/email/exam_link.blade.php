<table width="100%" cellpadding="0" cellspacing="0" border="0" style="padding:20px 0;">
  <tr>
    <td align="center">
      <!-- Outer Container -->
      <table width="650" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <!-- Header -->
        <tr>
          <td align="center" style="background: #6C63FF; padding:20px;">
            <img src="{{ url('images/logo/'.$logo_url) }}" alt="Logo" height="35" style="display:block; margin:0 auto;">
          </td>
        </tr>
        
        <!-- Hero Section -->
        <tr>
          <td align="center" style="background-color:#6C63FF; color:#fff; padding:40px 20px;">
            <h3 style="margin:0; font-weight:400; font-size:18px; color:#B1AED1;">Exam Answer Sheet Upload</h3>
            <p style="margin:10px 0; font-size:28px; font-weight:400;">Dear {{ $student_name }},</p>
            <p style="color:#E0DDFF; font-size:14px; margin:0;">Your personalized upload link is ready</p>
          </td>
        </tr>
        
        <!-- Body Content -->
        <tr>
          <td style="padding:30px 40px; color:#333; line-height:1.6;">
            <h2 style="color:#6C63FF; font-size:24px; margin-top:0; margin-bottom:20px;">Upload Your Answer Sheet</h2>
            
            <p style="margin-top:0; color:#454562; font-size:15px;">
              Your personalized upload link for <strong>{{ $exam_name }}</strong> is ready.
            </p>
            
            <p style="color:#454562; font-size:15px;">
              Please click the button below to upload your answer sheet.
            </p>

            <div style="background-color:#F8F7FF; border-left:4px solid #6C63FF; padding:15px 20px; margin:25px 0;">
              <p style="margin:0; color:#454562; font-size:14px;">
                <strong style="color:#6C63FF;">⏰ Link expires:</strong> {{ $expire_at }}
              </p>
            </div>

            <div style="margin:30px 0; text-align:center;">
              <a href="{{ $link }}" style="background-color:#C362FF; color:#fff; text-decoration:none; padding:14px 40px; border-radius:50px; display:inline-block; font-weight:600; font-size:16px; box-shadow:0 4px 12px rgba(195,98,255,0.3);">
                Upload Answer Sheet
              </a>
            </div>

            <p style="color:#666; font-size:13px; margin-top:30px; padding-top:20px; border-top:1px solid #E0E0E0;">
              <strong>Important Notes:</strong>
            </p>
            <ul style="margin:10px 0 25px 20px; padding:0; color:#666; font-size:13px; line-height:1.8;">
              <li style="margin-bottom:8px;">Make sure your answer sheet is clear and readable</li>
              <li style="margin-bottom:8px;">Upload only PDF or image files (JPG, PNG)</li>
              <li style="margin-bottom:8px;">Complete the upload before the link expires</li>
              <li style="margin-bottom:8px;">You will receive a confirmation once uploaded successfully</li>
              <li style="margin-bottom:8px;">Make Sure the PDF file should be of Max 100 MB</li>
            </ul>
          </td>
        </tr>
        
        <!-- Image Section -->
        <tr>
          <td align="center" style="padding:20px 20px 40px 20px;">
            <img src="{{ url('/images/mail/webinar_bg_student.jpg') }}" alt="Upload Illustration" width="400" style="max-width: 400px; width:100%; display:block; margin:0 auto; border-radius:8px;">
          </td>
        </tr>
        
        <!-- Support Section -->
        <tr>
          <td align="center" style="padding:20px 40px; background-color:#F9F9F9;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td align="left" style="color:#333; font-family:Arial, sans-serif; font-size:14px; line-height:20px;">
                  @if(!empty($help_email))
                    <p style="margin:0 0 5px; color:#666;">
                      Need help? Write to 
                      <a href="mailto:{{ $help_email }}" style="color:#6C63FF; text-decoration:none; font-weight:600;">
                        {{ $help_email }}
                      </a>
                    </p>
                  @endif
                  <p style="margin:5px 0 0; color:#666;">Good luck with your exam! 📝</p>
                </td>

                <td align="right" style="white-space:nowrap;">
                  <a href="https://apps.apple.com/in/app/arivoo-lms/id6478858129" style="display:inline-block; margin:0 5px;">
                    <img src="{{ asset('images/default/app-store.png') }}" alt="App Store" width="100" style="display:inline-block; border:0;">
                  </a>
                  <a href="https://play.google.com/store/apps/details?id=com.app.arivoolms&hl=en_IN" style="display:inline-block; margin:0 5px;">
                    <img src="{{ asset('images/default/google-play.png') }}" alt="Google Play" width="100" style="display:inline-block; border:0;">
                  </a>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        
        <!-- Footer -->
        <tr>
          <td align="left" style="background-color:#2D2D2D; color:#fff; padding:25px 40px;">
            <img src="{{ asset('images/logo/logo_arivoo_back.png') }}" alt="Arivoo" height="30" style="margin-bottom:10px;">
            <p style="font-size:12px; margin:0; color:#999;">Adamas Tech Consulting / All rights reserved</p>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>