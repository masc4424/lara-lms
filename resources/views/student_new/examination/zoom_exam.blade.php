<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Zoom Meeting</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/lodash.min.js"></script>
    <script src="https://source.zoom.us/zoom-meeting-3.11.2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/10.5.0/jsrsasign-all-min.js"></script>
</head>
<body>
    <div class="loading" id="loadingMessage">Joining meeting...</div>
    <div id="zmmtg-root"></div>

    <script>
        $(document).ready(function () {
            const sdkKey = "{{ session('sdkKey') }}";
            const sdkSecret = "{{ session('sdkSecret') }}";
            const meetingNumber = "{{ session('meetingId') }}";
            const userName = "{{ session('userName') }}";
            const role = "{{ session('role') }}";
            const passWord = "{{ session('passWord') }}";

            // Initialize Zoom SDK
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

            function startMeeting() {
                const signature = generateSignature(sdkKey, sdkSecret, meetingNumber, role);

                ZoomMtg.init({
                    leaveUrl: "/student/zoom_proctor_leave",
                    isSupportAV: true,
                    disableInvite: true,
                    disableCallOut: true,
                    disableRecord: true,
                    disableJoinAudio: false,
                    audioPanelAlwaysOpen: true,
                    showMeetingHeader: false,
                    disablePreview: true, // Skip preview and join directly
                    success: function () {
                        console.log("Zoom Initialized");
                        // Hide loading message
                        document.getElementById('loadingMessage').style.display = 'none';
                        
                        ZoomMtg.join({
                            sdkKey: sdkKey,
                            signature: signature,
                            meetingNumber: meetingNumber,
                            passWord: passWord,
                            userName: userName,
                            success: function(res) {
                                console.log("Join success", res);
                                // document.getElementById('zoomMeetingContainer').style.display = 'none';
                                
                                // Auto-enable camera and microphone
                                setTimeout(function() {
                                    try {
                                        ZoomMtg.getCurrentUser({
                                            success: function(res) {
                                                // Turn on camera
                                                ZoomMtg.muteVideo({
                                                    userId: res.result.userId,
                                                    mute: false
                                                });
                                                
                                                // Turn on microphone
                                                ZoomMtg.muteAudio({
                                                    userId: res.result.userId,
                                                    mute: false
                                                });
                                            }
                                        });
                                    } catch(e) {
                                        console.log("Auto-enable camera/mic failed:", e);
                                    }
                                }, 3000);
                            },
                            error: function(err) {
                                console.error("Join error", err);
                                document.getElementById('loadingMessage').innerHTML = 'Failed to join meeting. Please refresh the page.';
                            }
                        });
                    },
                    error: function(err) {
                        console.error("Init error", err);
                        document.getElementById('loadingMessage').innerHTML = 'Failed to initialize. Please refresh the page.';
                    }
                });
            }

            // Start meeting after a short delay
            setTimeout(startMeeting, 2000);
        });
    </script>
</body>
</html>