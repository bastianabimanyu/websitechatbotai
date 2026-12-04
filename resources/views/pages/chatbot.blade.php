@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
@endpush

@section('title', 'AI Assistant - Brew & Bean')

@section('content')

<main class="chatbot-page">

    <div class="chatbot-container">

        <!-- CHAT HEADER -->
        <div class="chatbot-header">

            <div class="chatbot-brand">

                <div class="chatbot-avatar">
                    ☕
                </div>

                <div>
                    <h2>Brew & Bean Assistant</h2>
                    <span class="assistant-status">
                        <span class="status-dot"></span>
                        Your coffee companion
                    </span>
                </div>

            </div>

            <button type="button" class="chat-reset" id="resetChat">
                ↻ New Chat
            </button>

        </div>


        <!-- CHAT BODY -->
        <div class="chatbot-body" id="chatMessages">

            <!-- WELCOME MESSAGE -->
            <div class="welcome-section" id="welcomeSection">

                <div class="welcome-icon">
                    ☕
                </div>

                <span class="welcome-label">
                    WELCOME TO BREW & BEAN
                </span>

                <h1>
                    Hello! What can I<br>
                    help you with today?
                </h1>

                <p>
                    I'm your Brew & Bean assistant.
                    Ask me anything about our coffee,
                    menu, prices, and services.
                </p>


                <!-- SUGGESTED QUESTIONS -->
                <div class="suggestion-list">

                    <button type="button" class="suggestion-button">
                        What coffee do you recommend?
                    </button>

                    <button type="button" class="suggestion-button">
                        What is your opening time?
                    </button>

                    <button type="button" class="suggestion-button">
                        Do you have any special packages?
                    </button>

                    <button type="button" class="suggestion-button">
                        Where is your coffee shop located?
                    </button>

                </div>

            </div>

        </div>


        <!-- CHAT INPUT -->
        <div class="chatbot-input-area">

            <form id="chatForm" class="chatbot-form">

                <input
                    type="text"
                    id="chatInput"
                    placeholder="Ask anything about Brew & Bean..."
                    autocomplete="off"
                >

                <button type="submit" id="sendButton">
                    Send
                    <span>➤</span>
                </button>

            </form>

            <p class="chatbot-disclaimer">
                Brew & Bean Assistant can only answer questions
                related to our coffee shop.
            </p>
        </div>
    </div>
</main>


@push('scripts')
    <script src="{{ asset('js/chatbot.js') }}" defer></script>
@endpush

@endsection