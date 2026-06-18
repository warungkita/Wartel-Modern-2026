<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panggilan Wartel Al Fattah</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #0F172A;
            color: #fff;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #jitsi-container {
            width: 100%;
            height: 100%;
            display: none;
        }
        .loading {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-left-color: #6366F1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Chat UI Styles */
        #chat-panel {
            position: absolute;
            top: 0;
            right: -100%; /* Hidden by default */
            width: 380px;
            height: 100%;
            background-color: #E5DDD5;
            z-index: 20;
            display: flex;
            flex-direction: column;
            transition: right 0.3s ease;
            box-shadow: -5px 0 15px rgba(0,0,0,0.2);
        }
        #chat-panel.open {
            right: 0;
        }
        .chat-header {
            background-color: #075E54;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
        }
        .chat-header h3 { margin: 0; font-size: 16px; font-weight: 600; }
        .chat-header p { margin: 0; font-size: 12px; color: rgba(255, 255, 255, 0.8); }
        .chat-close {
            background: none; border: none; color: white; cursor: pointer; padding: 5px;
        }
        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .msg-bubble {
            max-width: 80%;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            color: #303030;
            position: relative;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .msg-mine {
            background-color: #DCF8C6;
            align-self: flex-end;
            border-top-right-radius: 0;
        }
        .msg-theirs {
            background-color: #FFFFFF;
            align-self: flex-start;
            border-top-left-radius: 0;
        }
        .msg-time {
            font-size: 10px;
            color: rgba(0,0,0,0.45);
            text-align: right;
            margin-top: 4px;
            display: block;
        }
        .chat-input-area {
            background-color: #EDEDED;
            padding: 10px 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .chat-input {
            flex: 1;
            border: none;
            padding: 12px 15px;
            border-radius: 20px;
            font-family: inherit;
            outline: none;
        }
        .chat-send {
            background-color: #00A884;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
    <script src="https://meet.ffmuc.net/external_api.js"></script>
</head>
<body>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <h2>Menyambungkan Panggilan...</h2>
        <p style="color: #94A3B8;">Mohon tunggu sebentar</p>
    </div>

    <div id="wrapper" style="position: relative; width: 100%; height: 100%; display: none; overflow: hidden;">
        <div id="jitsi-container"></div>
        
        <!-- Bottom Controls -->
        <div id="controls" style="position: absolute; bottom: 40px; left: 0; right: 0; display: flex; justify-content: center; gap: 20px; z-index: 10;">
            <div style="background: rgba(30, 41, 59, 0.85); padding: 12px 24px; border-radius: 40px; display: flex; gap: 24px; align-items: center; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                
                <!-- Video Toggle -->
                <button onclick="toggleVideo()" id="btn-video" style="background: transparent; border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; display: flex; justify-content: center; align-items: center; transition: all 0.2s;">
                    <svg viewBox="0 0 24 24" width="28" height="28" stroke="white" stroke-width="2" fill="none" class="icon-video"><path d="M23 7l-7 5 7 5V7z"></path><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                </button>
                
                <!-- Audio Toggle -->
                <button onclick="toggleAudio()" id="btn-audio" style="background: transparent; border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; display: flex; justify-content: center; align-items: center; transition: all 0.2s;">
                    <svg viewBox="0 0 24 24" width="28" height="28" stroke="white" stroke-width="2" fill="none" class="icon-audio"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>
                </button>

                <!-- Chat Toggle -->
                <button onclick="toggleChat()" style="background: transparent; border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; display: flex; justify-content: center; align-items: center; transition: all 0.2s;">
                    <svg viewBox="0 0 24 24" width="26" height="26" stroke="white" stroke-width="2" fill="none"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </button>

                <!-- End Call -->
                <button onclick="hangup()" style="background: #EF4444; border: none; width: 60px; height: 60px; border-radius: 50%; cursor: pointer; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);">
                    <svg viewBox="0 0 24 24" width="32" height="32" stroke="white" stroke-width="2" fill="none" style="transform: rotate(135deg);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Chat Panel Overlay -->
        <div id="chat-panel">
            <div class="chat-header">
                <button class="chat-close" onclick="toggleChat()">
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                </button>
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px;">
                    S
                </div>
                <div>
                    <h3>Santri</h3>
                    <p id="chat-status">Menunggu...</p>
                </div>
            </div>
            
            <div class="chat-messages" id="chat-messages">
                <!-- Messages will appear here -->
            </div>

            <div class="chat-input-area">
                <input type="text" id="chat-input" class="chat-input" placeholder="Ketik pesan..." onkeypress="handleKeyPress(event)">
                <button class="chat-send" onclick="sendChat()">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" fill="none"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </div>
        </div>
    </div>

    <script>
        const roomCode = '{{ $roomCode }}';
        const sessionStatus = '{{ $session->status_panggilan }}';

        if (sessionStatus === 'ended') {
            document.getElementById('loading').innerHTML = '<h2>Panggilan ini sudah berakhir.</h2><p style="color: #94A3B8;">Terima kasih.</p>';
        } else {
            const domain = 'meet.ffmuc.net';
            const options = {
                roomName: roomCode,
                width: '100%',
                height: '100%',
                parentNode: document.querySelector('#jitsi-container'),
                configOverwrite: {
                    startWithAudioMuted: false,
                    startWithVideoMuted: false,
                    disableDeepLinking: true,
                },
                interfaceConfigOverwrite: {
                    TOOLBAR_BUTTONS: [],
                    SHOW_JITSI_WATERMARK: false,
                    SHOW_WATERMARK_FOR_GUESTS: false,
                    DEFAULT_BACKGROUND: '#0F172A',
                }
            };
            
            const api = new JitsiMeetExternalAPI(domain, options);
            
            document.getElementById('loading').style.display = 'none';
            document.getElementById('wrapper').style.display = 'block';

            // When receiver joins the video conference successfully
            api.addListener('videoConferenceJoined', function() {
                // Notify the backend that the parent has joined
                fetch('/api/call/' + roomCode + '/join', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Backend notified:', data);
                    document.getElementById('chat-status').innerText = 'Online';
                })
                .catch(error => {
                    console.error('Error notifying backend:', error);
                });
            });

            api.addListener('incomingMessage', function(msg) {
                if(!msg.from.isLocal) {
                    appendMessage(msg.text, false);
                    // Buka panel otomatis jika ada pesan masuk dan sedang ditutup
                    const panel = document.getElementById('chat-panel');
                    if(!panel.classList.contains('open')) toggleChat();
                }
            });

            // When the call is explicitly left
            api.addListener('videoConferenceLeft', function() {
                 document.getElementById('wrapper').style.display = 'none';
                 document.getElementById('loading').style.display = 'flex';
                 document.getElementById('loading').innerHTML = '<h2>Panggilan Selesai</h2><p style="color: #94A3B8;">Anda bisa menutup halaman ini.</p>';
            });
        }

        function toggleChat() {
            const panel = document.getElementById('chat-panel');
            panel.classList.toggle('open');
            if (panel.classList.contains('open')) {
                setTimeout(() => document.getElementById('chat-input').focus(), 300);
            }
        }

        function handleKeyPress(e) {
            if (e.key === 'Enter') sendChat();
        }

        function sendChat() {
            if(!api) return;
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if(!text) return;
            
            api.executeCommand('sendChatMessage', text, '', true);
            appendMessage(text, true);
            input.value = '';
        }

        function appendMessage(text, isMine) {
            const container = document.getElementById('chat-messages');
            const div = document.createElement('div');
            div.className = 'msg-bubble ' + (isMine ? 'msg-mine' : 'msg-theirs');
            
            const now = new Date();
            const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
            
            div.innerHTML = text + '<span class="msg-time">' + timeStr + '</span>';
            container.appendChild(div);
            
            // Scroll to bottom
            container.scrollTop = container.scrollHeight;
        }

        let isAudioMuted = false;
        let isVideoMuted = false;

        function toggleAudio() {
            if(!api) return;
            api.executeCommand('toggleAudio');
            isAudioMuted = !isAudioMuted;
            const btn = document.getElementById('btn-audio');
            btn.style.background = isAudioMuted ? 'white' : 'transparent';
            
            if (isAudioMuted) {
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="28" height="28" stroke="#1E293B" stroke-width="2" fill="none" class="icon-audio"><line x1="1" y1="1" x2="23" y2="23"></line><path d="M9 9v3a3 3 0 0 0 5.12 2.12M15 9.34V4a3 3 0 0 0-5.94-.6"></path><path d="M17 16.95A7 7 0 0 1 5 12v-2m14 0v2a7 7 0 0 1-.11 1.23"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>`;
            } else {
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="28" height="28" stroke="white" stroke-width="2" fill="none" class="icon-audio"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>`;
            }
        }

        function toggleVideo() {
            if(!api) return;
            api.executeCommand('toggleVideo');
            isVideoMuted = !isVideoMuted;
            const btn = document.getElementById('btn-video');
            btn.style.background = isVideoMuted ? 'white' : 'transparent';
            
            if (isVideoMuted) {
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="28" height="28" stroke="#1E293B" stroke-width="2" fill="none" class="icon-video"><path d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2m5.66 0H14a2 2 0 0 1 2 2v3.34l1 1L23 7v10"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;
            } else {
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="28" height="28" stroke="white" stroke-width="2" fill="none" class="icon-video"><path d="M23 7l-7 5 7 5V7z"></path><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>`;
            }
        }

        function hangup() {
            if(api) api.executeCommand('hangup');
            document.getElementById('wrapper').style.display = 'none';
            document.getElementById('loading').style.display = 'flex';
            document.getElementById('loading').innerHTML = '<h2>Panggilan Selesai</h2><p style="color: #94A3B8;">Anda bisa menutup halaman ini.</p>';
        }
    </script>
</body>
</html>
