document.addEventListener("DOMContentLoaded", function () {

    const chatForm = document.getElementById("chatForm");
    const chatInput = document.getElementById("chatInput");
    const chatMessages = document.getElementById("chatMessages");
    const resetChat = document.getElementById("resetChat");
    const welcomeSection =	 document.getElementById("welcomeSection");
    const suggestionButtons = document.querySelectorAll(".suggestion-button");
    const sendButton = document.getElementById("sendButton");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    let conversationHistory = [];
    let isSending = false;


    // FORMAT TEKS BOLD SECARA AMAN
    function appendFormattedText(element, text) {

        const parts = text.split(/(\*\*.*?\*\*)/g);

        parts.forEach(function (part) {

            if (part.startsWith("**") && part.endsWith("**")) {

                const bold = document.createElement("strong");
                bold.textContent = part.slice(2, -2);

                element.appendChild(bold);

            } else {

                element.appendChild(
                    document.createTextNode(part)
                );

            }

        });

    }


    // MENAMPILKAN PESAN
    function addMessage(message, sender) {

        const messageWrapper = document.createElement("div");
        messageWrapper.classList.add("chat-message", sender);

        const messageContent = document.createElement("div");
        messageContent.classList.add("message-content");

        if (sender === "bot") {

            // UBAH BULLET YANG BERJAJAR MENJADI BARIS BARU
            let formattedMessage = message
                .replace(/\r\n/g, "\n")
                .replace(/\s*•\s*/g, "\n• ")
                .replace(
                    /\s*\*\*(Minuman|Pastry)\*\*\s*/gi,
                    "\n**$1**\n"
                )
                .replace(/[ \t]+\n/g, "\n")
                .trim();

            const lines = formattedMessage.split("\n");

            lines.forEach(function (line) {

                const lineElement = document.createElement("div");

                if (line.trim() === "") {

                    lineElement.classList.add("message-empty");

                } else {

                    lineElement.classList.add("message-line");

                    if (line.trim().startsWith("• ")) {

                        lineElement.classList.add(
                            "message-list-item"
                        );

                    }

                    appendFormattedText(
                        lineElement,
                        line.trim()
                    );

                }

                messageContent.appendChild(lineElement);

            });

        } else {

            messageContent.textContent = message;

        }

        messageWrapper.appendChild(messageContent);
        chatMessages.appendChild(messageWrapper);

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }


    // TYPING INDICATOR
    function showTypingIndicator() {

        const typingWrapper = document.createElement("div");

        typingWrapper.classList.add(
            "chat-message",
            "bot",
            "typing-message"
        );

        const typingContent = document.createElement("div");

        typingContent.classList.add(
            "message-content",
            "typing-indicator"
        );

        for (let i = 0; i < 3; i++) {

            const dot = document.createElement("span");
            dot.classList.add("typing-dot");

            typingContent.appendChild(dot);

        }

        typingWrapper.appendChild(typingContent);
        chatMessages.appendChild(typingWrapper);

        chatMessages.scrollTop = chatMessages.scrollHeight;

        return typingWrapper;
    }


    // MENGIRIM PESAN KE GEMINI AI
    chatForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const message = chatInput.value.trim();

        if (message === "" || isSending) {
            return;
        }

        isSending = true;

        welcomeSection.style.display = "none";

        addMessage(message, "user");

        chatInput.value = "";
        sendButton.disabled = true;

        let typingIndicator = null;

        try {

            typingIndicator = showTypingIndicator();

            const response = await fetch("/chatbot/send", {

                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },

                body: JSON.stringify({
                    message: message,
                    history: conversationHistory
                })

            });

            const data = await response.json();

            if (!response.ok || !data.success) {

                throw new Error(
                    data.message || "Terjadi kesalahan pada server."
                );

            }

            typingIndicator.remove();

            addMessage(data.reply, "bot");

            conversationHistory.push(
                {
                    role: "user",
                    content: message
                },
                {
                    role: "assistant",
                    content: data.reply
                }
            );

        } catch (error) {

            console.error("Chatbot Error:", error);

            if (typingIndicator) {
                typingIndicator.remove();
            }

            addMessage(
                "Maaf, terjadi gangguan saat menghubungi AI. Silakan coba kembali.",
                "bot"
            );

        } finally {
            isSending = false;
            sendButton.disabled = false;
            chatInput.focus();
        }

    });


    // PERTANYAAN REKOMENDASI
    suggestionButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            if (isSending) {
                return;
            }

            chatInput.value = button.textContent.trim();
            chatInput.focus();

        });

    });


    // NEW CHAT
    resetChat.addEventListener("click", function () {

        if (isSending) {
            return;
        }

        chatMessages.innerHTML = "";
        chatMessages.appendChild(welcomeSection);

        welcomeSection.style.display = "flex";

        chatInput.value = "";
        conversationHistory = [];
    });
});