<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Zoom Meeting</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Zoom SDK -->
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/lodash.min.js"></script>
    <script src="https://source.zoom.us/zoom-meeting-3.11.2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/10.5.0/jsrsasign-all-min.js"></script>
</head>
<body>
    <div id="zmmtg-root"></div>

    <script>
        $(document).ready(function () {
            const sdkKey = "{{ session('sdkKey') }}";
            const sdkSecret = "{{ session('sdkSecret') }}";
            const meetingNumber = "{{ session('meetingId') }}";;
            const baseUserName = "{{ session('userName') }}";
            const role = "{{ session('role') }}";
            const passWord = "{{ session('passWord') }}";

            // Get browser identifier for unique naming across browsers
            function getBrowserId() {
                const userAgent = navigator.userAgent;
                if (userAgent.includes('Chrome') && !userAgent.includes('Edg')) return 'Chrome';
                if (userAgent.includes('Firefox')) return 'Firefox';
                if (userAgent.includes('Safari') && !userAgent.includes('Chrome')) return 'Safari';
                if (userAgent.includes('Edg')) return 'Edge';
                return 'Browser';
            }

            // Enhanced user naming system for multi-browser support
            const browserId = getBrowserId();
            const storageKey = `zoom_user_suffix_${meetingNumber}_${browserId}`;
            let suffix = localStorage.getItem(storageKey);
            if (!suffix) {
                suffix = "1";
            } else {
                suffix = (parseInt(suffix) + 1).toString();
            }
            localStorage.setItem(storageKey, suffix);
            const userName = `${baseUserName} (${browserId}-${suffix})`;

            // Audio/Video conflict detection and handling
            let audioVideoStrategy = 'listen_only'; // Default strategy for multi-browser
            
            // Check if this is the primary browser (first one opened)
            const primaryBrowserKey = `zoom_primary_browser_${meetingNumber}`;
            let isPrimaryBrowser = false;
            
            if (!localStorage.getItem(primaryBrowserKey)) {
                localStorage.setItem(primaryBrowserKey, browserId);
                isPrimaryBrowser = true;
                audioVideoStrategy = 'full_av'; // Only primary browser gets full A/V
            }

            // Initialize Zoom SDK with multi-browser considerations
            ZoomMtg.setZoomJSLib("https://source.zoom.us/3.11.2/lib", "/av");
            ZoomMtg.preLoadWasm();
           
            function generateSignature(sdkKey, sdkSecret, meetingNumber, role) {
                const iat = Math.round(new Date().getTime() / 1000) - 30;
                const exp = iat + 60 * 60 * 2;

                const oHeader = { alg: "HS256", typ: "JWT" };
                const oPayload = {
                    appKey: sdkKey,
                    mn: meetingNumber,
                    role: role,
                    iat: iat,
                    exp: exp,
                    tokenExp: exp
                };

                const sHeader = JSON.stringify(oHeader);
                const sPayload = JSON.stringify(oPayload);
                return KJUR.jws.JWS.sign("HS256", sHeader, sPayload, sdkSecret);
            }

            // Enhanced error handling for multi-browser scenarios
            function handleZoomError(error, context) {
                console.error(`Zoom ${context} error:`, error);
                
                // Common multi-browser error scenarios
                if (error.type === 'MEDIA_ACCESS_DENIED' || 
                    error.reason === 'Media access denied' ||
                    error.code === 3000) {
                    console.warn('Media access denied - switching to listen-only mode');
                    audioVideoStrategy = 'listen_only';
                    // Retry connection in listen-only mode
                    setTimeout(() => startMeeting(true), 2000);
                }
            }

            function startMeeting(retryMode = false) {
                const signature = generateSignature(sdkKey, sdkSecret, meetingNumber, role);

                // Configure init options based on browser strategy
                const initOptions = {
                    leaveUrl: "/dashboard",
                    isSupportAV: isPrimaryBrowser && !retryMode,
                    success: function () {
                        console.log("Zoom Initialized for", browserId);
                        
                        // Configure join options for multi-browser
                        const joinOptions = {
                            sdkKey: sdkKey,
                            signature: signature,
                            meetingNumber: meetingNumber,
                            passWord: passWord,
                            userName: userName,
                            success: function(res) {
                                console.log(`Join success in ${browserId}:`, res);
                                
                                // Post-join configuration for non-primary browsers
                                if (!isPrimaryBrowser || retryMode) {
                                    setTimeout(() => {
                                        // Mute audio/video for secondary browsers to avoid conflicts
                                        try {
                                            if (typeof ZoomMtg.mute === 'function') {
                                                ZoomMtg.mute({
                                                    mute: true,
                                                    success: () => console.log('Audio muted for secondary browser'),
                                                    error: (err) => console.log('Mute error:', err)
                                                });
                                            }
                                            if (typeof ZoomMtg.muteVideo === 'function') {
                                                ZoomMtg.muteVideo({
                                                    mute: true,
                                                    success: () => console.log('Video muted for secondary browser'),
                                                    error: (err) => console.log('Video mute error:', err)
                                                });
                                            }
                                        } catch (e) {
                                            console.log('Post-join mute configuration:', e);
                                        }
                                    }, 3000);
                                }
                            },
                            error: function(err) {
                                handleZoomError(err, 'join');
                            }
                        };

                        // Add audio/video settings for secondary browsers
                        if (!isPrimaryBrowser || retryMode) {
                            joinOptions.muteAudio = true;
                            joinOptions.muteVideo = true;
                        }

                        ZoomMtg.join(joinOptions);
                    },
                    error: function(err) {
                        handleZoomError(err, 'init');
                    }
                };

                ZoomMtg.init(initOptions);
            }

            // Cleanup function for when browser/tab closes
            window.addEventListener('beforeunload', function() {
                // Reset primary browser if this was the primary
                if (isPrimaryBrowser) {
                    localStorage.removeItem(primaryBrowserKey);
                }
            });

            // Enhanced startup sequence with browser detection
            console.log(`Starting Zoom in ${browserId} - Primary: ${isPrimaryBrowser}`);
            
            // Staggered startup to avoid resource conflicts
            const startupDelay = isPrimaryBrowser ? 2000 : 4000;
            setTimeout(startMeeting, startupDelay);
        });
    </script>
</body>
</html>