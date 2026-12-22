<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png"
        href="{{ !empty($websiteSettings?->logo_path)
            ? asset('storage/' . $websiteSettings->logo_path)
            : asset('build/assets/images/logo.png') }}">

    <title>Padayon AI Assistant</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <meta name="theme-color" content="#849753">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <link rel="apple-touch-icon" href="{{ asset('icons/padayon-192.png') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #D6BB9E;
            color: #2F2420;
        }

        main {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .panel {
            position: relative;
            width: 100%;
            max-width: 520px;
            text-align: center;
            background: white;
            padding: 32px 24px;
            border-radius: 24px;
            box-shadow: 0 4px 18px #00000010;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 32px;
        }

        .subtitle {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .mic {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            width: min(76vw, 300px);
            height: min(76vw, 300px);
            min-width: 220px;
            min-height: 220px;
            border: 0;
            border-radius: 50%;
            margin: 24px auto;
            background: #849753;
            color: white;
            font-size: 26px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 8px 0 #61713A;
            transition: transform .15s, background .15s;
            touch-action: manipulation;
        }

        .mic:active {
            transform: translateY(5px);
            box-shadow: 0 3px 0 #61713A;
        }

        .mic:focus-visible,
        .logout-button:focus-visible {
            outline: 5px solid #6F4E37;
            outline-offset: 6px;
        }

        .mic:disabled {
            opacity: .8;
            cursor: wait;
        }

        .mic-icon {
            font-size: 64px;
            line-height: 1;
        }

        #status {
            min-height: 54px;
            margin: 28px 0 12px;
            padding: 16px;
            border-radius: 14px;
            background: #F4EDDB;
            font-size: 18px;
            line-height: 1.5;
        }

        /* SETTINGS MENU */

        .settings-menu {
            position: absolute;
            top: 24px;
            right: 24px;
            z-index: 20;
        }

        .settings-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 12px;
            color: #6F4E37;
            background: white;
            font-size: 18px;
            cursor: pointer;
            list-style: none;
        }

        .settings-toggle::-webkit-details-marker {
            display: none;
        }

        .settings-toggle:focus-visible,
        .settings-logout:focus-visible {
            outline: 4px solid #849753;
            outline-offset: 4px;
        }

        .settings-dropdown {
            position: absolute;
            top: 48px;
            right: 0;
            width: 190px;
            padding: 10px;
            background: white;
            border: 1px solid #E5DED2;
            border-radius: 14px;
            box-shadow: 0 6px 20px #00000018;
        }

        .settings-dropdown form {
            margin: 0;
        }

        .settings-logout {
            width: 100%;
            padding: 13px 16px;
            border: 0;
            border-radius: 10px;
            background: #6F4E37;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-align: left;
        }

        .settings-logout:hover {
            background: #573C2B;
        }

        .settings-link {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 8px;
            border-radius: 10px;
            color: white;
            background: #6F4E37;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            transition: background .2s;
        }

        .settings-link:hover {
            background: #573C2B;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 480px) {
            main {
                padding: 16px;
            }

            .settings-menu {
                top: 12px;
                right: 12px;
            }

            .panel {
                padding: 28px 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <main>

        <details class="settings-menu">

            <summary class="settings-toggle" aria-label="Settings. Open account settings." title="Settings">

                <span aria-hidden="true">▼</span>

            </summary>

            <div class="settings-dropdown">

                <a href="{{ route('therapist.appointments.index') }}" class="settings-link">

                    See All Appointments

                </a>

                <form action="{{ route('logout') }}" method="POST" id="logoutForm">

                    @csrf

                    <button type="submit" class="settings-logout">
                        Log Out
                    </button>

                </form>

            </div>

        </details>

        <section class="panel" aria-labelledby="assistant-heading">

            <button type="button" id="micButton" class="mic" aria-label="Talk to Aira, your Padayon AI assistant"
                aria-describedby="status">

                <span class="mic-icon" aria-hidden="true">🎙</span>

                <span id="buttonLabel">TAP TO TALK</span>

            </button>

            <p id="status" role="status" aria-live="polite" aria-atomic="true">

                Ready to assist. Tap the big button to begin.

            </p>

            <div id="conversation" class="sr-only" aria-live="off">
            </div>

        </section>

    </main>

    <script>
        (() => {

            'use strict';

            // --------------------------------------------------
            // LARAVEL CONFIGURATION
            // --------------------------------------------------

            const chatUrl = @json(route('therapist.ai.chat'));

            const speakUrl = @json(route('therapist.ai.speak'));

            const elevenLabsEnabled =
                @json((bool) config('services.elevenlabs.enabled'));

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            const therapistName =
                @json(auth('therapist')->user()->name ?? 'there');

            // --------------------------------------------------
            // HTML ELEMENTS
            // --------------------------------------------------

            const micButton = document.getElementById('micButton');

            const buttonLabel = document.getElementById('buttonLabel');

            const status = document.getElementById('status');

            // --------------------------------------------------
            // SPEECH RECOGNITION SUPPORT
            // --------------------------------------------------

            const SpeechRecognition =
                window.SpeechRecognition ||
                window.webkitSpeechRecognition;

            // --------------------------------------------------
            // APPLICATION STATE
            // --------------------------------------------------

            let recognition = null;

            let messages = [];

            let busy = false;

            let listening = false;

            let pendingTranscript = '';

            let greeted = false;

            let silenceTimer = null;

            let silenceReminderActive = false;

            let preferredVoice = null;

            let speechRequestId = 0;

            let currentAudio = null;

            let currentAudioUrl = null;

            let audioFinished = null;

            // --------------------------------------------------
            // STATUS AND BUTTON
            // --------------------------------------------------

            function setStatus(message) {
                status.textContent = message;
            }

            function setButton(label, icon = '🎙') {
                buttonLabel.textContent = label;

                micButton.querySelector('.mic-icon').textContent = icon;
            }

            function clearSilenceTimer() {
                if (silenceTimer) {
                    clearTimeout(silenceTimer);
                    silenceTimer = null;
                }
            }

            // --------------------------------------------------
            // FEMALE BROWSER VOICE SELECTION
            // --------------------------------------------------

            function selectFemaleVoice() {

                if (!('speechSynthesis' in window)) {
                    return null;
                }

                const voices = window.speechSynthesis.getVoices();

                if (!voices.length) {
                    return null;
                }

                const englishVoices = voices.filter(voice =>
                    /^en(?:-|$)/i.test(voice.lang)
                );

                const femaleVoicePattern =
                    /female|samantha|karen|moira|tessa|victoria|zira|aria|jenny|ava|emma|sara|susan|hazel|serena|fiona|google uk english female|microsoft.*(zira|aria|jenny|ava|emma)/i;

                preferredVoice =
                    englishVoices.find(voice =>
                        femaleVoicePattern.test(voice.name)
                    ) ||
                    englishVoices.find(voice =>
                        /^en-PH$/i.test(voice.lang)
                    ) ||
                    englishVoices.find(voice =>
                        /^en-US$/i.test(voice.lang)
                    ) ||
                    englishVoices.find(voice =>
                        /^en-GB$/i.test(voice.lang)
                    ) ||
                    englishVoices[0] ||
                    null;

                return preferredVoice;
            }

            if ('speechSynthesis' in window) {

                selectFemaleVoice();

                window.speechSynthesis.addEventListener(
                    'voiceschanged',
                    selectFemaleVoice
                );

            }

            // --------------------------------------------------
            // STOP CURRENT SPEECH
            // --------------------------------------------------

            function stopSpeaking() {

                speechRequestId++;

                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                }

                if (currentAudio) {

                    currentAudio.pause();

                    currentAudio.removeAttribute('src');

                    currentAudio.load();

                    currentAudio = null;

                }

                if (audioFinished) {

                    const finish = audioFinished;

                    audioFinished = null;

                    finish();

                }

                if (currentAudioUrl) {

                    URL.revokeObjectURL(currentAudioUrl);

                    currentAudioUrl = null;

                }

            }

            // --------------------------------------------------
            // BROWSER TEXT TO SPEECH
            // --------------------------------------------------

            function speakWithBrowser(text) {

                return new Promise(resolve => {

                    if (!('speechSynthesis' in window)) {

                        setStatus(text);

                        resolve();

                        return;

                    }

                    stopSpeaking();

                    const currentRequest = speechRequestId;

                    if (!preferredVoice) {
                        selectFemaleVoice();
                    }

                    const utterance =
                        new SpeechSynthesisUtterance(text);

                    if (preferredVoice) {

                        utterance.voice = preferredVoice;

                        utterance.lang = preferredVoice.lang;

                    } else {

                        utterance.lang = 'en-PH';

                    }

                    utterance.rate = 1;

                    utterance.pitch = 1.1;

                    utterance.volume = 1;

                    let finished = false;

                    function finish() {

                        if (finished) return;

                        finished = true;

                        if (currentRequest === speechRequestId) {
                            setButton('TAP TO TALK');
                        }

                        resolve();

                    }

                    utterance.onstart = () => {

                        if (currentRequest !== speechRequestId) return;

                        setStatus(text);

                        setButton('AIRA IS SPEAKING', '🔊');

                    };

                    utterance.onend = finish;

                    utterance.onerror = finish;

                    window.speechSynthesis.speak(utterance);

                });

            }

            // --------------------------------------------------
            // ELEVENLABS TEXT TO SPEECH
            // --------------------------------------------------

            async function speakWithElevenLabs(text) {

                const response = await fetch(speakUrl, {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'audio/mpeg',
                        'X-CSRF-TOKEN': csrfToken
                    },

                    credentials: 'same-origin',

                    body: JSON.stringify({
                        text: text
                    })

                });

                const contentType =
                    response.headers.get('content-type') || '';

                if (!response.ok) {

                    const errorBody = await response.text();

                    console.error('ElevenLabs server response:', {
                        status: response.status,
                        body: errorBody
                    });

                    throw new Error(
                        `Voice generation failed (HTTP ${response.status}).`
                    );

                }

                if (!contentType.toLowerCase().includes('audio/')) {

                    const errorBody = await response.text();

                    console.error(
                        'Unexpected speech response:',
                        errorBody
                    );

                    throw new Error(
                        'The server did not return an audio file.'
                    );

                }

                const audioBlob = await response.blob();

                if (!audioBlob.size) {
                    throw new Error('ElevenLabs returned an empty audio file.');
                }

                stopSpeaking();

                currentAudioUrl = URL.createObjectURL(audioBlob);

                currentAudio = new Audio(currentAudioUrl);

                const audio = currentAudio;

                setStatus(text);

                setButton('AIRA IS SPEAKING', '🔊');

                await new Promise((resolve, reject) => {

                    let finished = false;

                    function cleanup() {

                        audio.removeEventListener('ended', finish);

                        audio.removeEventListener('error', fail);

                    }

                    function finish() {

                        if (finished) return;

                        finished = true;

                        cleanup();

                        if (audioFinished === finish) {
                            audioFinished = null;
                        }

                        resolve();

                    }

                    function fail() {

                        if (finished) return;

                        finished = true;

                        cleanup();

                        if (audioFinished === finish) {
                            audioFinished = null;
                        }

                        reject(
                            new Error(
                                'The browser could not play ElevenLabs audio.'
                            )
                        );

                    }

                    audioFinished = finish;

                    audio.addEventListener('ended', finish);

                    audio.addEventListener('error', fail);

                    audio.play().catch(fail);

                });

                if (currentAudio === audio) {
                    currentAudio = null;
                }

                if (currentAudioUrl) {

                    URL.revokeObjectURL(currentAudioUrl);

                    currentAudioUrl = null;

                }

            }

            // --------------------------------------------------
            // MAIN SPEAK FUNCTION
            // --------------------------------------------------

            async function speak(text, useElevenLabs = false) {

                if (!text || !text.trim()) return;

                if (useElevenLabs && elevenLabsEnabled) {

                    try {

                        await speakWithElevenLabs(text);

                        return;

                    } catch (error) {

                        console.error(
                            'ElevenLabs playback error:',
                            error
                        );

                        stopSpeaking();

                        setStatus(
                            'ElevenLabs voice is unavailable. Using browser voice temporarily.'
                        );

                    }

                }

                await speakWithBrowser(text);

            }

            // --------------------------------------------------
            // AUTOMATIC THERAPIST GREETING
            // --------------------------------------------------

            async function greetTherapist() {

                if (greeted) return;

                const greeting =
                    `Hello, ${therapistName}. I am Aira, your AI assistant.`;

                setStatus(greeting);

                await speak(greeting, true);

                greeted = true;

                setButton('TAP TO TALK');

                setStatus(
                    'I am ready to assist you. Tap the big button whenever you want to talk.'
                );

            }

            // --------------------------------------------------
            // SPEECH RECOGNITION
            // --------------------------------------------------

            function createRecognition() {

                if (!SpeechRecognition) {
                    return null;
                }

                const instance = new SpeechRecognition();

                // Match the working customer Aira language.
                instance.lang = 'fil-PH';

                instance.continuous = false;

                instance.interimResults = false;

                instance.maxAlternatives = 1;

                // --------------------------------------------------
                // RECOGNITION STARTED
                // --------------------------------------------------

                instance.onstart = () => {

                    listening = true;

                    pendingTranscript = '';

                    silenceReminderActive = false;

                    setButton('LISTENING...', '👂');

                    setStatus('Listening. Please speak now.');

                    clearSilenceTimer();

                    // Stop listening if no speech is detected.
                    silenceTimer = setTimeout(() => {

                        if (!listening || busy) return;

                        silenceReminderActive = true;

                        try {

                            instance.stop();

                        } catch (error) {

                            console.error(
                                'Recognition stop error:',
                                error
                            );

                        }

                    }, 7000);

                };

                // --------------------------------------------------
                // SPEECH RESULT
                // --------------------------------------------------

                instance.onresult = event => {

                    const transcript =
                        event.results?.[0]?.[0]?.transcript?.trim();

                    if (transcript) {

                        pendingTranscript = transcript;

                        console.log(
                            'Therapist speech recognized:',
                            transcript
                        );

                    }

                };

                // --------------------------------------------------
                // RECOGNITION ERROR
                // --------------------------------------------------

                instance.onerror = event => {

                    clearSilenceTimer();

                    listening = false;

                    setButton('TAP TO TALK');

                    if (silenceReminderActive) {
                        return;
                    }

                    console.error(
                        'Therapist speech recognition error:', {
                            error: event.error,
                            language: instance.lang,
                            online: navigator.onLine,
                            secureContext: window.isSecureContext,
                            userAgent: navigator.userAgent
                        }
                    );

                    const errors = {

                        'no-speech': 'I did not hear you. Please tap the button and try again.',

                        'not-allowed': 'Microphone permission is blocked. Please enable microphone access.',

                        'service-not-allowed': 'Speech recognition is blocked by the browser.',

                        'audio-capture': 'I cannot find a working microphone.',

                        'network': 'Voice recognition service is unavailable. Please check your connection and try again.',

                        'aborted': 'Voice recognition was stopped.',

                        'language-not-supported': 'The browser does not support the selected recognition language.'

                    };

                    setStatus(
                        errors[event.error] ||
                        'I could not recognize your voice. Please try again.'
                    );

                };

                // --------------------------------------------------
                // RECOGNITION ENDED
                // --------------------------------------------------

                instance.onend = () => {

                    clearSilenceTimer();

                    listening = false;

                    const transcript = pendingTranscript.trim();

                    pendingTranscript = '';

                    if (transcript && !busy) {

                        silenceReminderActive = false;

                        setStatus('I heard: ' + transcript);

                        sendMessage(transcript);

                        return;

                    }

                    if (silenceReminderActive) {

                        silenceReminderActive = false;

                        speak(
                            'I cannot hear you speaking. Tap the button when you are ready to try again.'
                        );

                        return;

                    }

                    if (!busy) {
                        setButton('TAP TO TALK');
                    }

                };

                return instance;

            }

            // --------------------------------------------------
            // START LISTENING
            // --------------------------------------------------

            async function startListening() {

                if (busy || listening) return;

                if (!navigator.onLine) {

                    setStatus(
                        'Your device is offline. Please check your internet connection.'
                    );

                    setButton('TAP TO TALK');

                    return;

                }

                if (!SpeechRecognition) {

                    await speak(
                        'Voice recognition is not available on this browser. Please try a supported browser.'
                    );

                    return;

                }

                stopSpeaking();

                try {

                    recognition = createRecognition();

                    if (!recognition) {

                        throw new Error(
                            'Speech recognition is unavailable.'
                        );

                    }

                    recognition.start();

                    console.log(
                        'Therapist speech recognition started.', {
                            language: recognition.lang,
                            online: navigator.onLine,
                            secureContext: window.isSecureContext
                        }
                    );

                } catch (error) {

                    console.error(
                        'Unable to start speech recognition:',
                        error
                    );

                    setStatus(
                        'I could not start the microphone. Please wait a moment and try again.'
                    );

                    setButton('TAP TO TALK');

                }

            }

            // --------------------------------------------------
            // SEND QUESTION TO LARAVEL / GROQ
            // --------------------------------------------------

            async function sendMessage(text) {

                if (busy || !text || !text.trim()) return;

                busy = true;

                micButton.disabled = true;

                setButton('PLEASE WAIT', '⏳');

                setStatus('Finding your answer...');

                try {

                    await new Promise(resolve =>
                        setTimeout(resolve, 1000)
                    );

                    await speak(
                        "Please wait, I'm finding your answer."
                    );

                    messages.push({

                        role: 'user',

                        content: text.trim()

                    });

                    messages = messages.slice(-10);

                    const response = await fetch(chatUrl, {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json',

                            'Accept': 'application/json',

                            'X-CSRF-TOKEN': csrfToken

                        },

                        credentials: 'same-origin',

                        body: JSON.stringify({

                            messages: messages

                        })

                    });

                    let data;

                    try {

                        data = await response.json();

                    } catch (error) {

                        throw new Error(
                            'The server returned an invalid response.'
                        );

                    }

                    if (response.status === 401) {

                        await speak(
                            'Your session may have expired. Please log in again.'
                        );

                        return;

                    }

                    if (!response.ok) {

                        throw new Error(
                            data.message ||
                            'The assistant is temporarily unavailable.'
                        );

                    }

                    if (
                        typeof data.reply !== 'string' ||
                        !data.reply.trim()
                    ) {

                        throw new Error(
                            'I received an empty answer. Please try again.'
                        );

                    }

                    messages.push({

                        role: 'assistant',

                        content: data.reply.trim()

                    });

                    messages = messages.slice(-10);

                    await speak(data.reply.trim(), true);

                    setStatus(
                        'Ready for your next question. Tap the big button to talk again.'
                    );

                } catch (error) {

                    console.error('Aira assistant error:', error);

                    await speak(
                        'Sorry, I could not get an answer just now. Please tap the button to try again.'
                    );

                    setStatus(
                        'Ready to try again. Tap the big button when you are ready.'
                    );

                } finally {

                    busy = false;

                    micButton.disabled = false;

                    setButton('TAP TO TALK');

                }

            }

            // --------------------------------------------------
            // MAIN MICROPHONE BUTTON
            // --------------------------------------------------

            micButton.addEventListener('click', async () => {

                if (busy || listening) return;

                if (!navigator.onLine) {

                    setStatus(
                        'Your device is offline. Please check your internet connection.'
                    );

                    return;

                }

                if (!preferredVoice) {
                    selectFemaleVoice();
                }

                // If the automatic greeting has not completed,
                // greet the therapist before accepting questions.
                if (!greeted) {

                    await greetTherapist();

                }

                // Inform the therapist before listening.
                await speak('I am listening.');

                await startListening();

            });

            // --------------------------------------------------
            // INITIAL PAGE STATE AND AUTOMATIC GREETING
            // --------------------------------------------------

            async function initializeAira() {

                if (!window.isSecureContext) {

                    setStatus(
                        'This page requires a secure HTTPS connection for microphone access.'
                    );

                    return;

                }

                if (!SpeechRecognition) {

                    setStatus(
                        'Voice recognition is not available on this browser. Please use a supported browser.'
                    );

                    return;

                }

                setStatus('Aira is getting ready...');

                setButton('PLEASE WAIT', '⏳');

                // Wait for browser voices to become available.
                if ('speechSynthesis' in window) {

                    selectFemaleVoice();

                    if (!preferredVoice) {

                        await new Promise(resolve => {

                            const timeout = setTimeout(resolve, 1500);

                            window.speechSynthesis.addEventListener(
                                'voiceschanged',
                                () => {
                                    clearTimeout(timeout);
                                    selectFemaleVoice();
                                    resolve();
                                }, {
                                    once: true
                                }
                            );

                        });

                    }

                }

                // Automatically introduce Aira.
                await greetTherapist();

            }

            window.addEventListener('load', () => {

                initializeAira();

            });

        })();
    </script>

    <!-- SERVICE WORKER -->
    <script>
        if ('serviceWorker' in navigator) {

            window.addEventListener('load', async () => {

                try {

                    const registration =
                        await navigator.serviceWorker.register('/sw.js');

                    console.log(
                        'Padayon PWA registered:',
                        registration.scope
                    );

                } catch (error) {

                    console.error(
                        'Padayon PWA registration failed:',
                        error
                    );

                }

            });

        }
    </script>

    <!-- LOGOUT CONFIRMATION -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const logoutForm =
                document.getElementById('logoutForm');

            if (!logoutForm) return;

            logoutForm.addEventListener('submit', event => {

                const confirmed = window.confirm(
                    'Are you sure you want to log out of Padayon Therapist Assistant?'
                );

                if (!confirmed) {
                    event.preventDefault();
                }

            });

        });
    </script>

</body>

</html>
