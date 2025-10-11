<table width="100%" cellpadding="0" cellspacing="0" border="0" style="padding:20px 0;">
  <tr>
    <td align="center">
      <!-- Outer Container -->
      <table width="650" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <!-- Header -->
        <tr>
          <td align="left" style="background: linear-gradient(72.47deg, #7367f0 22.16%, rgba(115, 103, 240, .7) 76.47%); padding:20px;">
            <img src="{{ url('images/logo/'.$logo_url) }}" alt="Logo" height="35" style="display:block;">
          </td>
        </tr>
        <!-- Reminder Section -->
        <tr>
          <td align="left" style="background-color:#000; color:#fff; padding:40px 20px;">
            <h3 style="margin:0; font-weight:400;">Reminder</h3>
            <p style="margin:10px 0; font-size:28px;">Dear Student</p>
            <p style="color:#ccc; font-size:14px; margin:0;">Keep momentum: check your LMS today</p>
          </td>
        </tr>
        <!-- Body Content -->
        <tr>
          <td style="padding:30px 40px; color:#333; line-height:1.6;">
            <p style="margin-top:0;">
              Before the new week begins, take a moment to open <strong>{{ $institution_name ?? '' }}</strong> LMS 
              and review your courses: 
              <ul style="margin:0 0 25px 46px; padding:0; color:#444; font-size:14px; line-height:1.6;">
                @foreach($course_names as $course)
                  <li style="margin-bottom:4px;">{{ $course }}</li>
                @endforeach
              </ul>
            </p>

            <p>Important Notes: </p>
            <ul style="margin:0 0 25px 46px; color:#444; padding:0;">
              <li>Check announcements and new materials</li>
              <li>Skim upcoming deadlines</li>
              <li>Set a small goal for the week</li>
            </ul>

            <a href="{{ route('login') }}" style="background-color:linear-gradient(72.47deg, #7367f0 22.16%, rgba(115, 103, 240, .7) 76.47%); color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; display:inline-block; font-weight:500;">
              Login Now
            </a>
          </td>
        </tr>
        <!-- App Section -->
        <tr>
          <td align="center" style="padding:40px 20px;">
            <img src="{{ asset('images/default/notification.png') }}" alt="Notification" width="557" style="width: 557px; display:block; margin:0 auto;">
          </td>
        </tr>
        <!-- Support Section -->
        <tr>
          <td align="center" style="padding:20px 40px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td align="left" style="color:#333; font-family:Arial, sans-serif; font-size:14px; line-height:20px;">
                  <p style="margin:0 0 5px;">
                    Need help? Write to 
                    <a href="mailto:{{ $help_email ?? '' }}" style="color:#6b5bff; text-decoration:none;">
                      {{ $help_email ?? '' }}
                    </a>.
                  </p>
                  <p style="margin:5px 0 0;">Have a focused week ahead!</p>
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
          <td align="left" style="background-color:#000; color:#fff; padding:25px 10px;">
            <img src="{{ asset('images/logo/logo_arivoo_back.png') }}" alt="Arivo" height="30" style="margin-bottom:10px;">
            <p style="font-size:12px; margin:0;">Adamas Tech Consulting / All rights reserved</p>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>