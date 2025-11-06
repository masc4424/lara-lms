<table width="100%" cellpadding="0" cellspacing="0" border="0" style="padding:20px 0;">
  <tr>
    <td align="center">
      <table width="650" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <tr>
          <td align="left" style="background:#7367f0; padding:20px;">
            <img src="{{ url('images/logo/'.$logo_url) }}" alt="Logo" height="35" style="display:block;">
          </td>
        </tr>

        <tr>
          <td align="left" style="background-color:#000; color:#fff; padding:40px 20px;">
            <h3 style="margin:0; font-weight:400;">Here is the Routine</h3>
            <p style="margin:10px 0; font-size:24px;">Dear Student,</p>
            <p style="color:#ccc; font-size:14px; margin:0;">
              @php
                $startOfWeek = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::SUNDAY);
                $endOfWeek = \Carbon\Carbon::now()->endOfWeek(\Carbon\Carbon::SATURDAY);
                $courseList = $students->pluck('course_name')->unique()->implode(', ');
              @endphp
              Please find below the class routine for 
              <strong>{{ $startOfWeek->format('d M Y') }} - {{ $endOfWeek->format('d M Y') }}</strong>
              for <strong>{{ $courseList ?: 'your enrolled courses' }}</strong>.
            </p>

          </td>
        </tr>

        <tr style="background-color:#F3F1EC;">
          <td style="padding:30px 40px; color:#333; line-height:1.6;">
            <div class="card-body" style="background-color:#fff; border-radius:5px; padding:10px;">
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:15px; border-collapse:collapse;">
                @foreach($students as $routine)
                <tr style="border-bottom:1px solid #ddd;">
                  <td width="70" align="center" style="padding:15px;">
                    <div style="font-size:22px; font-weight:600; color:#000;">
                      {{ \Carbon\Carbon::parse($routine->date)->format('M') }}
                    </div>
                    <div style="font-size:22px; font-weight:700; color:#000; line-height:1;">
                      {{ \Carbon\Carbon::parse($routine->date)->format('d') }}
                    </div>
                  </td>

                  <td style="padding:15px 20px;">
                    <div style="font-size:16px; font-weight:600; color:#7367f0;">
                      {{ $routine->course_name }}
                    </div>
                    <div style="font-size:13px; color:#666; margin-top:3px;">
                      {{ $routine->instructor_name }} |
                      {{ $routine->routine_type == 'on' ? 'Online' : 'Offline' }} |
                      @if(!empty($routine->class_joining_link))
                        <a href="{{ $routine->class_joining_link }}" style="color:#7367f0; text-decoration:none;">
                          {{ $routine->venue_name ?? 'Join Link' }}
                        </a>
                      @else
                        {{ $routine->venue_name ?? 'Join Link' }}
                      @endif
                    </div>
                  </td>

                  <td align="right" style="padding:15px 20px;">
                    <div style="font-size:14px; font-weight:600;">
                      {{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }}
                    </div>
                    <div style="font-size:15px; color:#666;">
                      {{ $routine->duration }} mins
                    </div>
                  </td>
                </tr>
                @endforeach

              </table>
            </div>

            <h4 style="margin-top:35px;">Important Notes:</h4>
            <ul style="margin:0 0 25px 46px; color:#444; padding:0; font-size:14px;">
              <li>Please join each session at least 5 minutes early.</li>
              <li>Ensure you have access to the LMS platform before class begins.</li>
              <li>Be punctual and come prepared for your sessions.</li>
              <li>If you are unable to attend, kindly notify your instructor in advance.</li>
            </ul>

            <h4>Login Details:</h4>
            <ul style="margin:0 0 25px 46px; color:#444; padding:0; font-size:14px;">
              <li>Web Login: <a href="{{ route('login') }}" style="text-decoration:none;">{{ route('login') }}</a></li>
              <li>Mobile App: Search for "Arivoo-LMS" on the App Store or Google Play.</li>
            </ul>

            <p>If you have any questions or require assistance, feel free to contact your Admin / Instructor / Teacher.</p>
          </td>
        </tr>

        <tr style="background-color:#F3F1EC;">
          <td align="center">
            <img src="{{ asset('images/default/notification.png') }}" alt="Notification" width="557" style="display:block; margin:0 auto;">
          </td>
        </tr>

        <tr style="background-color:#F3F1EC;">
          <td align="center" style="padding:20px 40px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td align="left" style="color:#333; font-size:14px;">
                  @if(!empty($help_email))
                    <p style="margin:0 0 5px;">
                      Need help? Write to
                      <a href="mailto:{{ $help_email }}" style="color:#6b5bff; text-decoration:none;">{{ $help_email }}</a>.
                    </p>
                  @endif
                  <p style="margin:5px 0 0;">Have a focused week ahead!</p>
                </td>

                <td align="right" style="white-space:nowrap;">
                  <a href="https://apps.apple.com/in/app/arivoo-lms/id6478858129" style="display:inline-block; margin:0 5px;">
                    <img src="{{ asset('images/default/app-store.png') }}" alt="App Store" width="100">
                  </a>
                  <a href="https://play.google.com/store/apps/details?id=com.app.arivoolms&hl=en_IN" style="display:inline-block; margin:0 5px;">
                    <img src="{{ asset('images/default/google-play.png') }}" alt="Google Play" width="100">
                  </a>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td align="left" style="background-color:#000; color:#fff; padding:25px 10px;">
            <img src="{{ asset('images/logo/logo_arivoo_back.png') }}" alt="Arivoo" height="30" style="margin-bottom:10px;">
            <p style="font-size:12px; margin:0;">Adamas Tech Consulting / All rights reserved</p>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>