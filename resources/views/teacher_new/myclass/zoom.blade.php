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
            // const userName = "{{ session('userName') }}";
            const baseUserName = "{{ session('userName') }}";
            const role = "{{ session('role') }}";
            const passWord = "{{ session('passWord') }}";

            // Assign a unique name based on localStorage count (browser-specific)
            const storageKey = `zoom_user_suffix_${meetingNumber}`;
            let suffix = localStorage.getItem(storageKey);
            if (!suffix) {
                suffix = "1";
            } else {
                suffix = (parseInt(suffix) + 1).toString();
            }
            localStorage.setItem(storageKey, suffix);
            const userName = `${baseUserName} ${suffix}`;


            // Initialize Zoom SDK
            ZoomMtg.setZoomJSLib("https://source.zoom.us/3.11.2/lib", "/av");
            ZoomMtg.preLoadWasm(); // Load WebAssembly
           
            function generateSignature(sdkKey, sdkSecret, meetingNumber, role) {
                const iat = Math.round(new Date().getTime() / 1000) - 30;
                const exp = iat + 60 * 60 * 2; // 2 hours expiration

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
                    leaveUrl: "/dashboard",
                    isSupportAV: true,
                    success: function () {
                        console.log("Zoom Initialized");
                        ZoomMtg.join({
                            sdkKey: sdkKey,
                            signature: signature,
                            meetingNumber: meetingNumber,
                            passWord: passWord,
                            userName: userName,
                            success: function(res) {
                                console.log("Join success", res);
                            },
                            error: function(err) {
                                console.error("Join error", err);
                            }
                        });
                    },
                    error: function(err) {
                        console.error("Init error", err);
                    }
                });
            }

            // Automatically start Zoom meeting
            setTimeout(startMeeting, 2000); // Add delay to ensure resources load properly
        });
    </script>
</body>
</html>
