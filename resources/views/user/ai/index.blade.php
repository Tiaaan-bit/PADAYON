@extends('layouts.user')

@section('title', 'Padayon Massage Center - Aira AI Assistant')

@section('content')



    <div class="relative min-h-[calc(100vh-4rem)] overflow-hidden bg-[#D6BB9E] px-3 py-6 sm:px-6 lg:px-10">

        {{-- BACKGROUND DECORATION --}}
        <div
            class="pointer-events-none absolute left-1/4 top-1/2 h-96 w-96 -translate-y-1/2 rounded-full bg-[#849753]/10 blur-3xl">
        </div>

        <section
            class="relative mx-auto flex min-h-[calc(100vh-7rem)] w-full max-w-7xl flex-col items-center justify-center gap-6 lg:flex-row lg:gap-10">

            {{-- LEFT SIDE: AIRA --}}
            <div class="flex w-full flex-col items-center justify-center text-center lg:w-[45%]">

                {{-- AIRA CHARACTER & INTRODUCTION --}}
                <div class="flex w-full -translate-y-6 flex-col items-center justify-center gap-3">

                    {{-- AIRA CHARACTER --}}
                    <div class="relative flex h-64 w-64 items-center justify-center overflow-hidden rounded-4xl border border-[#6F4E37]/20 bg-[#849753] p-4 shadow-lg sm:h-80 sm:w-80 md:h-96 md:w-96 lg:h-108 lg:w-full"
                        style="background-image: url('{{ asset('images/background.png') }}');">

                        <img id="aira-character" src="{{ asset('images/aira/idel1.gif') }}"
                            data-idle="{{ asset('images/aira/idel1.gif') }}"
                            data-typing="{{ asset('images/aira/idel1.gif') }}"
                            data-listening="{{ asset('images/aira/listening1.gif') }}"
                            data-talking="{{ asset('images/aira/talking1.gif') }}" alt="Aira, your Padayon AI assistant"
                            class="h-full w-full object-contain drop-shadow-md">
                    </div>

                    {{-- AIRA INTRODUCTION --}}
                    <div
                        class="inline-flex items-center gap-2 rounded-2xl border border-[#849753]/25 bg-[#F4EDDB] px-6 py-3 shadow-md">

                        <span class="h-2.5 w-2.5 rounded-full bg-[#849753]"></span>

                        <span class="text-xs font-semibold uppercase tracking-[0.15em] text-[#718442]">
                            Your AI Assistant
                        </span>

                    </div>

                </div>

            </div>

            {{-- RIGHT SIDE: CHAT PANEL --}}
            <div class="w-full lg:w-[55%]">

                <div
                    class="overflow-hidden rounded-2xl border border-[#e8e0d5] bg-white shadow-[0_8px_30px_rgba(111,78,55,0.07)]">

                    {{-- CHAT HEADER --}}
                    <div
                        class="flex items-center justify-between gap-3 border-b border-[#eee5d9] bg-white px-4 py-4 sm:px-5">

                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#849753]/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#849753]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 10h8M8 14h5m-9 6 1.8-3.6A8 8 0 1 1 20 15.5" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-[#6F4E37]">
                                    Chat with Aira
                                </h2>
                            </div>
                        </div>

                        {{-- CONVERSATION CONTROLS --}}
                        <div class="flex shrink-0 items-center gap-2">

                            <button id="aira-new-conversation" type="button" title="Start a new conversation"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#849753]/10 px-3 py-2 text-xs font-semibold text-[#718442] transition hover:bg-[#849753]/20 disabled:opacity-50">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                </svg>

                                <span class="hidden sm:inline">New</span>
                            </button>

                            <button id="aira-clear-conversation" type="button" title="Clear conversation"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-100 bg-white px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50 disabled:opacity-50">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v7m4-7v7" />
                                </svg>

                                <span class="hidden sm:inline">Clear</span>
                            </button>
                        </div>
                    </div>

                    {{-- MESSAGES --}}
                    <div id="aira-messages" role="log" aria-live="polite" aria-label="Conversation with Aira"
                        class="h-72 min-h-0 space-y-3 overflow-y-auto overscroll-contain bg-[#FDFCFB] p-4 sm:h-96 sm:p-5">

                        {{-- BOOK NOW BUTTON WILL APPEAR AFTER AIRA'S RECOMMENDATION --}}

                    </div>



                    {{-- SUGGESTED MESSAGES --}}
                    <div id="aira-suggestions" class="border-t border-[#eee5d9] bg-[#FDFCFB] px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            @foreach (['I have back pain. What massage do you recommend?', 'My shoulders feel tight and tense.', 'What massage services do you offer?', 'Help me choose a suitable massage.'] as $suggestion)
                                <button type="button"
                                    class="aira-suggestion rounded-full border border-[#849753]/30 bg-white px-3 py-2 text-xs font-medium text-[#718442] transition hover:border-[#849753] hover:bg-[#849753]/10 focus:outline-none focus:ring-2 focus:ring-[#849753]/30 disabled:cursor-not-allowed disabled:opacity-50"
                                    data-message="{{ $suggestion }}">
                                    {{ $suggestion }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- ACCESSIBILITY STATUS --}}
                    <p id="aira-character-status" class="sr-only" role="status" aria-live="polite">
                        Ready to help you
                    </p>

                    <p id="aira-voice-instructions" class="mt-3 min-h-5 px-2 text-center text-xs text-gray-500"
                        role="status" aria-live="polite">
                    </p>


                    {{-- MESSAGE INPUT --}}
                    <div class="border-t border-[#eee5d9] bg-white p-3 sm:p-4">


                        <form id="aira-form" class="flex items-end gap-2">

                            <label for="aira-input" class="sr-only">
                                Message Aira
                            </label>

                            <textarea id="aira-input" rows="1" maxlength="2000" placeholder="Ask Aira about your massage needs..."
                                class="max-h-32 min-h-12 min-w-0 flex-1 resize-none overflow-y-auto rounded-xl border border-[#e8e0d5] bg-[#FDFCFB] px-3 py-3 text-sm text-gray-700 placeholder:text-gray-400 focus:border-[#849753] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#849753]/15 sm:px-4"></textarea>

                            {{-- MICROPHONE --}}
                            <button id="aira-mic" type="button" aria-label="Speak your message" title="Speak your message"
                                class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#849753] text-white transition hover:bg-[#718442] focus:outline-none focus:ring-2 focus:ring-[#849753] focus:ring-offset-2 disabled:opacity-50">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <rect x="9" y="2" width="6" height="13" rx="3" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 10a7 7 0 0 0 14 0m-7 7v5m-4 0h8" />
                                </svg>
                            </button>

                            {{-- VOICE REPLIES --}}
                            <button id="aira-voice-toggle" type="button" aria-label="Enable voice replies"
                                aria-pressed="false" title="Toggle voice replies"
                                class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#849753] text-white transition hover:bg-[#718442] focus:outline-none focus:ring-2 focus:ring-[#849753] focus:ring-offset-2">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5 6 9H3v6h3l5 4V5Zm4 4a5 5 0 0 1 0 6m3-9a9 9 0 0 1 0 12" />
                                </svg>
                            </button>

                            {{-- SEND --}}
                            <button id="aira-send" type="submit"
                                class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#6F4E37] px-3 py-3 text-sm font-semibold text-white transition hover:bg-[#59402e] focus:outline-none focus:ring-2 focus:ring-[#6F4E37] focus:ring-offset-2 disabled:opacity-50 sm:px-4">

                                <span class="hidden sm:inline">Send</span>

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13" />
                                </svg>
                            </button>

                        </form>


                    </div>
                </div>


            </div>

        </section>
    </div>




    <script>
        (() => {
            function initializeAira() {

                const elevenLabsEnabled = @json((bool) config('services.elevenlabs.enabled', false));

                let currentUtterance = null;
                const messages = document.getElementById('aira-messages');

                if (!messages || messages.dataset.initialized === 'true') {
                    return;
                }

                const form = document.getElementById('aira-form');
                const input = document.getElementById('aira-input');
                const sendButton = document.getElementById('aira-send');
                const newConversationButton = document.getElementById('aira-new-conversation');
                const clearConversationButton = document.getElementById('aira-clear-conversation');
                const micButton = document.getElementById('aira-mic');
                const voiceToggle = document.getElementById('aira-voice-toggle');
                const voiceInstructions = document.getElementById('aira-voice-instructions');
                const character = document.getElementById('aira-character');
                const characterStatus = document.getElementById('aira-character-status');
                const suggestionsContainer = document.getElementById('aira-suggestions');

                if (
                    !form || !input || !sendButton || !micButton ||
                    !voiceToggle || !voiceInstructions || !character ||
                    !characterStatus || !newConversationButton ||
                    !clearConversationButton
                ) {
                    console.error('Aira initialization failed: required HTML elements are missing.');
                    return;
                }

                // Mark initialized only after confirming required elements exist.
                messages.dataset.initialized = 'true';

                const Recognition =
                    window.SpeechRecognition || window.webkitSpeechRecognition;


                let busy = false;
                let recording = false;
                let recognition = null;
                let pendingTranscript = '';
                let voiceRepliesEnabled = false;
                let currentAudio = null;
                let currentAudioUrl = null;
                let audioRequestController = null;
                let audioGenerating = false;

                // Handle optional suggestion messages.
                suggestionsContainer?.addEventListener('click', event => {
                    const button = event.target.closest('.aira-suggestion');

                    if (!button || busy || recording) {
                        return;
                    }

                    const message = button.dataset.message?.trim();

                    if (message) {
                        sendMessage(message);
                    }
                });

                const savedMessages = @json($messages ?? []);

                const animations = {
                    idle: character.dataset.idle,
                    typing: character.dataset.typing,
                    listening: character.dataset.listening,
                    talking: character.dataset.talking
                };

                function setState(next) {
                    if (!animations[next]) {
                        next = 'idle';
                    }

                    const labels = {
                        idle: 'Ready to help you',
                        typing: 'Aira is thinking...',
                        listening: 'Aira is listening...',
                        talking: 'Aira is speaking...'
                    };

                    characterStatus.textContent = labels[next];

                    if (character.getAttribute('src') !== animations[next]) {
                        character.src = animations[next];
                    }
                }

                function addMessage(role, text) {
                    const row = document.createElement('div');

                    row.className = role === 'user' ?
                        'flex justify-end' :
                        'flex justify-start';

                    const bubble = document.createElement('div');

                    bubble.className = role === 'user' ?
                        'max-w-[88%] whitespace-pre-wrap break-words rounded-2xl rounded-br-sm bg-[#849753] px-4 py-3 text-sm leading-6 text-white' :
                        'max-w-[88%] whitespace-pre-wrap break-words rounded-2xl rounded-bl-sm border border-[#e8e0d5] bg-[#F8F6F2] px-4 py-3 text-sm leading-6 text-gray-800';

                    bubble.textContent = text;
                    row.appendChild(bubble);
                    messages.appendChild(row);
                    messages.scrollTop = messages.scrollHeight;
                }


                function addBookNowButton(serviceId) {
                    const id = Number(serviceId);

                    if (!Number.isSafeInteger(id) || id <= 0) {
                        console.warn('Invalid recommended service ID:', serviceId);
                        return;
                    }

                    const appointmentUrl = @json(route('user.appointments.create'));

                    // Update the existing button if one is already displayed.
                    const existingButton = messages.querySelector('.aira-book-now a');

                    if (existingButton) {
                        existingButton.href =
                            appointmentUrl + '?service_id=' + encodeURIComponent(id);
                        return;
                    }

                    const container = document.createElement('div');

                    container.className = 'flex justify-center aira-book-now pt-2';

                    const button = document.createElement('a');

                    button.href =
                        appointmentUrl + '?service_id=' + encodeURIComponent(id);

                    button.className = `
        inline-flex items-center justify-center gap-2
        rounded-xl bg-[#6F4E37] px-6 py-3
        text-sm font-semibold text-white
        shadow-md transition duration-200
        hover:bg-[#59402e] hover:shadow-lg
        focus:outline-none focus:ring-2
        focus:ring-[#6F4E37] focus:ring-offset-2
    `;

                    button.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round"
                stroke-linejoin="round"
                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z"/>
        </svg>

        <span>Book Now</span>
    `;

                    container.appendChild(button);
                    messages.appendChild(container);

                    messages.scrollTop = messages.scrollHeight;
                }

                // DISPLAY INITIAL GREETING
                function showGreeting() {
                    const greeting = @json('Good day, ' . auth()->user()->name . '! How can I help you today?');

                    addMessage('assistant', greeting);
                }

                // LOAD SAVED CONVERSATION
                if (Array.isArray(savedMessages) && savedMessages.length > 0) {
                    savedMessages.forEach(message => {
                        if (
                            ['user', 'assistant'].includes(message.role) &&
                            typeof message.content === 'string'
                        ) {
                            addMessage(message.role, message.content);
                        }
                    });
                } else {
                    showGreeting();
                }

                function stopListening() {
                    const currentRecognition = recognition;

                    recognition = null;
                    recording = false;
                    pendingTranscript = '';

                    if (currentRecognition) {
                        try {
                            currentRecognition.abort();
                        } catch (error) {
                            // Recognition may already have stopped.
                        }
                    }

                    micButton.setAttribute('aria-label', 'Speak your message');
                    micButton.title = 'Speak your message';
                }


                function stopAudio() {
                    if (audioRequestController) {
                        audioRequestController.abort();
                        audioRequestController = null;
                    }

                    if (currentAudio) {
                        currentAudio.pause();
                        currentAudio.removeAttribute('src');
                        currentAudio.load();
                        currentAudio = null;
                    }

                    if (currentAudioUrl) {
                        URL.revokeObjectURL(currentAudioUrl);
                        currentAudioUrl = null;
                    }

                    audioGenerating = false;
                }


                function updateVoiceToggle() {

                    voiceToggle.setAttribute(
                        'aria-pressed',
                        voiceRepliesEnabled ? 'true' : 'false'
                    );

                    voiceToggle.setAttribute(
                        'aria-label',
                        voiceRepliesEnabled ?
                        'Disable voice replies' :
                        'Enable voice replies'
                    );

                    voiceToggle.classList.toggle(
                        'bg-[#6F4E37]',
                        voiceRepliesEnabled
                    );

                    voiceToggle.classList.toggle(
                        'bg-[#849753]',
                        !voiceRepliesEnabled
                    );
                }

                async function performConversationAction(action) {
                    if (busy || recording) {
                        return;
                    }

                    if (action === 'clear') {
                        const confirmed = window.confirm(
                            'Are you sure you want to clear this conversation? This action cannot be undone.'
                        );

                        if (!confirmed) {
                            return;
                        }
                    }

                    const button = action === 'new' ?
                        newConversationButton :
                        clearConversationButton;

                    busy = true;

                    newConversationButton.disabled = true;
                    clearConversationButton.disabled = true;
                    sendButton.disabled = true;
                    input.disabled = true;
                    micButton.disabled = true;

                    stopListening();
                    stopAudio();

                    setState('typing');

                    voiceInstructions.textContent = action === 'new' ?
                        'Starting a new conversation...' :
                        'Clearing your conversation...';

                    try {
                        const url = action === 'new' ?
                            @json(route('user.ai.new-conversation')) :
                            @json(route('user.ai.clear-conversation'));

                        const response = await fetch(url, {
                            method: action === 'new' ? 'POST' : 'DELETE',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            }
                        });

                        let data;

                        try {
                            data = await response.json();
                        } catch (error) {
                            throw new Error('The server returned an invalid response.');
                        }

                        if (!response.ok) {
                            throw new Error(
                                data.message || 'Unable to update your conversation.'
                            );
                        }

                        // Remove all currently displayed messages.
                        messages.replaceChildren();
                        if (suggestionsContainer) {
                            suggestionsContainer.classList.remove('hidden');
                        }

                        // Display the greeting in the empty conversation.
                        showGreeting();

                        input.value = '';
                        input.style.height = 'auto';

                        voiceInstructions.textContent = action === 'new' ?
                            'Your new conversation is ready.' :
                            'Your conversation has been cleared.';

                        setState('idle');
                    } catch (error) {
                        voiceInstructions.textContent =
                            error.message || 'Unable to update your conversation. Please try again.';

                        setState('idle');
                    } finally {
                        busy = false;

                        suggestionsContainer?.querySelectorAll('.aira-suggestion').forEach(button => {
                            button.disabled = false;
                        });

                        newConversationButton.disabled = false;
                        clearConversationButton.disabled = false;
                        sendButton.disabled = false;
                        input.disabled = false;
                        micButton.disabled = !Recognition;

                        input.focus();
                    }
                }



                async function speakWithBrowser(text) {
                    return new Promise((resolve) => {
                        if (!('speechSynthesis' in window)) {
                            voiceInstructions.textContent =
                                'Your browser does not support spoken responses.';

                            setState('idle');
                            resolve(false);
                            return;
                        }

                        window.speechSynthesis.cancel();

                        const utterance = new SpeechSynthesisUtterance(text);

                        const voices = window.speechSynthesis.getVoices();

                        const preferredVoice =
                            voices.find(voice =>
                                /^en-PH$/i.test(voice.lang)
                            ) ||
                            voices.find(voice =>
                                /^fil-PH$/i.test(voice.lang)
                            ) ||
                            voices.find(voice =>
                                /^en-/i.test(voice.lang) &&
                                /female|zira|samantha|aria|jenny/i.test(voice.name)
                            ) ||
                            voices.find(voice =>
                                /^en-/i.test(voice.lang)
                            );

                        if (preferredVoice) {
                            utterance.voice = preferredVoice;
                            utterance.lang = preferredVoice.lang;
                        } else {
                            utterance.lang = 'en-PH';
                        }

                        utterance.rate = 1;
                        utterance.pitch = 1.1;
                        utterance.volume = 1;

                        currentUtterance = utterance;

                        utterance.onstart = () => {
                            setState('talking');
                            voiceInstructions.textContent = 'Aira is speaking...';
                        };

                        utterance.onend = () => {
                            if (currentUtterance === utterance) {
                                currentUtterance = null;
                                setState('idle');

                                voiceInstructions.textContent =
                                    'Aira has finished speaking. You can continue your consultation.';
                            }

                            resolve(true);
                        };

                        utterance.onerror = (event) => {
                            if (currentUtterance === utterance) {
                                currentUtterance = null;
                                setState('idle');

                                voiceInstructions.textContent =
                                    'Unable to play Aira voice. Please read the chat response.';
                            }

                            console.error('Browser speech error:', event.error);
                            resolve(false);
                        };

                        window.speechSynthesis.speak(utterance);
                    });
                }


                async function speakWithElevenLabs(text) {
                    stopAudio();

                    audioGenerating = true;

                    const controller = new AbortController();
                    audioRequestController = controller;

                    voiceInstructions.textContent =
                        'Aira is preparing your ElevenLabs voice response...';

                    try {
                        const response = await fetch(
                            @json(route('user.ai.speech')), {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'audio/mpeg, application/json',
                                    'X-CSRF-TOKEN': @json(csrf_token())
                                },
                                body: JSON.stringify({
                                    text
                                }),
                                signal: controller.signal
                            }
                        );

                        if (!response.ok) {
                            let errorMessage = 'Unable to generate Aira voice.';

                            try {
                                const data = await response.json();
                                errorMessage = data.message || errorMessage;
                            } catch (error) {
                                // Keep default error.
                            }

                            throw new Error(errorMessage);
                        }

                        const blob = await response.blob();

                        if (!blob.size || controller.signal.aborted) {
                            throw new Error('Aira returned an empty audio response.');
                        }

                        if (audioRequestController !== controller) {
                            return false;
                        }

                        currentAudioUrl = URL.createObjectURL(blob);
                        currentAudio = new Audio(currentAudioUrl);

                        currentAudio.onplay = () => {
                            setState('talking');
                            voiceInstructions.textContent = 'Aira is speaking...';
                        };

                        currentAudio.onended = () => {
                            stopAudio();
                            setState('idle');

                            voiceInstructions.textContent =
                                'Aira has finished speaking. You can continue your consultation.';
                        };

                        currentAudio.onerror = () => {
                            stopAudio();
                            setState('idle');

                            voiceInstructions.textContent =
                                'Unable to play Aira voice. Please read the chat response.';
                        };

                        await currentAudio.play();

                        audioGenerating = false;

                        if (audioRequestController === controller) {
                            audioRequestController = null;
                        }

                        return true;

                    } catch (error) {
                        if (error.name === 'AbortError') {
                            return false;
                        }

                        console.error('ElevenLabs error:', error);

                        stopAudio();

                        // Automatically fall back to the original browser voice.
                        voiceInstructions.textContent =
                            'ElevenLabs is unavailable. Using Aira original voice instead.';

                        return await speakWithBrowser(text);
                    }
                }


                async function speak(text) {
                    if (!voiceRepliesEnabled || !text?.trim()) {
                        return;
                    }

                    stopAudio();

                    if (elevenLabsEnabled) {
                        return await speakWithElevenLabs(text.trim());
                    }

                    return await speakWithBrowser(text.trim());
                }




                async function sendMessage(raw) {
                    const text = raw.trim();

                    if (!text || busy) {
                        return;
                    }

                    busy = true;
                    suggestionsContainer?.querySelectorAll('.aira-suggestion').forEach(button => {
                        button.disabled = true;
                    });
                    sendButton.disabled = true;
                    input.disabled = true;
                    micButton.disabled = true;
                    newConversationButton.disabled = true;
                    clearConversationButton.disabled = true;

                    stopListening();
                    stopAudio();

                    addMessage('user', text);

                    if (suggestionsContainer) {
                        suggestionsContainer.classList.add('hidden');
                    }

                    input.value = '';
                    input.style.height = 'auto';

                    setState('typing');
                    voiceInstructions.textContent = 'Aira is preparing a response...';

                    try {
                        const response = await fetch(@json(route('user.ai.chat')), {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            },
                            body: JSON.stringify({
                                message: text
                            })
                        });

                        let data;

                        try {
                            data = await response.json();
                        } catch (error) {
                            throw new Error(
                                'The server returned an invalid response. Please try again.'
                            );
                        }

                        if (!response.ok) {
                            throw new Error(
                                data.message ||
                                'Aira is temporarily unavailable. Please try again.'
                            );
                        }

                        if (typeof data.reply !== 'string' || !data.reply.trim()) {
                            throw new Error(
                                'Aira returned an empty response. Please try again.'
                            );
                        }

                        addMessage('assistant', data.reply);

                        // Show Book Now only when Laravel verifies an active recommended service.
                        if (
                            /Recommended Massage Service/i.test(data.reply) &&
                            data.recommended_service_id
                        ) {
                            addBookNowButton(data.recommended_service_id);
                        }
                        if (voiceRepliesEnabled) {
                            await speak(data.reply);
                        } else {
                            setState('idle');

                            voiceInstructions.textContent =
                                'You can type another message or press the microphone to speak.';
                        }

                    } catch (error) {
                        console.error('Aira chat error:', error);

                        addMessage(
                            'assistant',
                            error.message || 'Please try again in a moment.'
                        );

                        setState('idle');

                        voiceInstructions.textContent =
                            'There was a problem sending your message. Please try again.';

                    } finally {
                        busy = false;
                        sendButton.disabled = false;
                        input.disabled = false;
                        micButton.disabled = !Recognition;
                        newConversationButton.disabled = false;
                        clearConversationButton.disabled = false;

                        if (!recording && !currentAudio && !audioGenerating) {
                            setState('idle');
                        }

                        input.focus();
                    }
                }


                function startListening() {
                    if (!Recognition) {
                        voiceInstructions.textContent =
                            'Voice input is not supported in this browser. Please type your message.';
                        return;
                    }

                    if (busy || recording) {
                        return;
                    }

                    stopAudio();
                    pendingTranscript = '';

                    const currentRecognition = new Recognition();
                    recognition = currentRecognition;

                    currentRecognition.lang = 'fil-PH';
                    currentRecognition.continuous = false;
                    currentRecognition.interimResults = false;
                    currentRecognition.maxAlternatives = 1;

                    currentRecognition.onstart = () => {
                        recording = true;
                        micButton.setAttribute('aria-label', 'Stop recording');
                        micButton.title = 'Stop recording';

                        voiceInstructions.textContent = 'Aira is listening. Speak now.';
                        setState('listening');
                    };

                    currentRecognition.onresult = event => {
                        const result = event.results[0]?.[0]?.transcript;

                        if (result) {
                            pendingTranscript = result.trim();
                            voiceInstructions.textContent = 'I heard: ' + pendingTranscript;
                        }
                    };

                    currentRecognition.onerror = event => {
                        const errors = {
                            'not-allowed': 'Please allow microphone access in your browser.',
                            'no-speech': 'No speech detected. Please try again.',
                            'network': 'Voice recognition needs a network connection.',
                            'audio-capture': 'No microphone was detected. Check your microphone.',
                            'service-not-allowed': 'Your browser does not allow voice recognition.'
                        };

                        voiceInstructions.textContent =
                            errors[event.error] || 'Voice input failed. Please try again.';
                    };

                    currentRecognition.onend = () => {
                        recording = false;

                        if (recognition === currentRecognition) {
                            recognition = null;
                        }

                        micButton.setAttribute('aria-label', 'Speak your message');
                        micButton.title = 'Speak your message';

                        const transcript = pendingTranscript;
                        pendingTranscript = '';

                        if (transcript && !busy) {
                            voiceInstructions.textContent =
                                'Sending your spoken message to Aira...';

                            sendMessage(transcript);
                        } else if (!busy) {
                            setState('idle');

                            voiceInstructions.textContent =
                                'You can type a message or press the microphone to speak.';
                        }
                    };

                    try {
                        currentRecognition.start();
                    } catch (error) {
                        recognition = null;
                        recording = false;

                        voiceInstructions.textContent =
                            'Unable to start the microphone. Please try again.';

                        setState('idle');
                    }
                }

                // Submit typed messages.
                form.addEventListener('submit', event => {
                    event.preventDefault();
                    sendMessage(input.value);
                });

                // Enter sends; Shift + Enter creates a new line.
                input.addEventListener('keydown', event => {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        form.requestSubmit();
                    }
                });

                // Auto-resize the text area.
                input.addEventListener('input', () => {
                    input.style.height = 'auto';
                    input.style.height = Math.min(input.scrollHeight, 128) + 'px';

                    if (!busy && input.value.trim()) {
                        setState('typing');
                    } else if (!busy && !recording) {
                        setState('idle');
                    }
                });

                // START A NEW CONVERSATION
                newConversationButton.addEventListener('click', () => {
                    performConversationAction('new');
                });

                // CLEAR CURRENT CONVERSATION
                clearConversationButton.addEventListener('click', () => {
                    performConversationAction('clear');
                });

                // Microphone input is optional.
                micButton.addEventListener('click', () => {
                    if (busy) {
                        return;
                    }

                    if (!Recognition) {
                        voiceInstructions.textContent =
                            'Voice input is not supported in this browser. Please type your message.';
                        return;
                    }

                    if (recording && recognition) {
                        try {
                            recognition.stop();
                        } catch (error) {
                            // Recognition may already have stopped.
                        }

                        return;
                    }

                    startListening();
                });

                // Optional spoken replies.

                voiceToggle.addEventListener('click', () => {
                    voiceRepliesEnabled = !voiceRepliesEnabled;

                    updateVoiceToggle();

                    if (!voiceRepliesEnabled) {
                        stopAudio();

                        if (!recording) {
                            setState('idle');
                        }

                        voiceInstructions.textContent =
                            'Voice replies are off. Aira will respond through chat only.';

                        return;
                    }

                    voiceInstructions.textContent =
                        'Voice replies are enabled. Aira will speak.';
                });


                // Initial state.
                micButton.disabled = !Recognition;
                updateVoiceToggle();
                setState('idle');

                voiceInstructions.textContent = Recognition ?
                    'Type a message or press the microphone to speak. Voice replies are optional.' :
                    'Type a message to chat with Aira. Voice input is not supported in this browser.';


            }

            // Support regular page loads and Livewire navigation.
            document.addEventListener('DOMContentLoaded', initializeAira);
            document.addEventListener('livewire:navigated', initializeAira);
        })();
    </script>
@endsection
