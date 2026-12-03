<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "funcs.php";

$_API_KEY = "qna-st407";

if ($_SERVER["REQUEST_METHOD"] === "GET" && !isset($_GET["key"]) && !isset($_GET["input"])) {
    header("Content-Type: text/html; charset=utf-8");
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Abot - Chatbot</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f4f6f9;
            --surface: #ffffff;
            --header-bg: #f8fafc;
            --border-frame: #cbd5e1;
            --border-divider: #dde3ec;
            --border-bot: #5eead4;
            --border-user: #4338ca;
            --border-input: #94a3b8;
            --border-focus: #4f46e5;
            --border-btn: #cbd5e1;
            --text: #1e293b;
            --muted: #64748b;
            --user-bg: #334155;
            --user-text: #ffffff;
            --bot-bg: #f0fdfa;
            --edit-btn-bg: #f8fafc;
            --edit-btn-hover-bg: #eef2ff;
            --cancel-bg: #f1f5f9;
            --stop-bg: #fef2f2;
            --stop-border: #fca5a5;
            --stop-text: #b91c1c;
        }

        body.dark {
            color-scheme: dark;
            --bg: #0f172a;
            --surface: #1e293b;
            --header-bg: #162032;
            --border-frame: #3b4d6b;
            --border-divider: #2c3b52;
            --border-bot: #0d9488;
            --border-user: #818cf8;
            --border-input: #475569;
            --border-focus: #818cf8;
            --border-btn: #475569;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --user-bg: #475569;
            --user-text: #ffffff;
            --bot-bg: #132a2e;
            --edit-btn-bg: #0f172a;
            --edit-btn-hover-bg: #27354f;
            --cancel-bg: #334155;
            --stop-bg: #3b1619;
            --stop-border: #ef4444;
            --stop-text: #fca5a5;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            height: 100dvh;
            overflow: hidden;
            padding: 20px;
            display: grid;
            place-items: center;
            font-family: Inter, "Segoe UI", system-ui, sans-serif;
            color: var(--text);
            background: var(--bg);
            transition: background 0.2s ease, color 0.2s ease;
        }

        .chat {
            width: min(100%, 680px);
            height: min(720px, 100%);
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: var(--surface);
            border: 1.5px solid var(--border-frame);
            border-radius: 14px;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .header {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1.5px solid var(--border-divider);
            background: var(--header-bg);
        }

        h1 {
            margin: 0 0 2px;
            font-size: 16px;
            font-weight: 600;
        }

        .subtitle {
            margin: 0;
            font-size: 12.5px;
            color: var(--muted);
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border: 1px solid var(--border-btn);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font: inherit;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .theme-btn:hover {
            border-color: var(--border-focus);
        }

        .messages {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
            overflow-y: auto;
            padding: 20px;
        }

        .empty-prompt {
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 16px;
            font-size: clamp(20px, 5vw, 30px);
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: var(--text);
            overflow: hidden;
            animation: fadePrompt 0.25s ease;
        }

        @keyframes fadePrompt {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .message-row.user {
            align-items: flex-end;
            animation: sendSlideIn 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .message-row.bot {
            align-items: flex-start;
            animation: botReceiveIn 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes sendSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes botReceiveIn {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .message {
            max-width: min(80%, 480px);
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .message.arrived {
            animation: popArrive 0.3s ease;
        }

        @keyframes popArrive {
            0% { transform: scale(0.97); }
            60% { transform: scale(1.015); }
            100% { transform: scale(1); }
        }

        .bot .message {
            background: var(--bot-bg);
            color: var(--text);
            border: 1px solid var(--border-bot);
        }

        .user .message {
            background: var(--user-bg);
            color: var(--user-text);
            border: 1px solid var(--border-user);
        }

        .stopped-notice {
            padding: 2px 4px;
            font-size: 13px;
            font-style: italic;
            color: var(--muted);
        }

        .sending-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: var(--muted);
        }

        .sending-spinner {
            width: 10px;
            height: 10px;
            border: 1.8px solid var(--border-btn);
            border-top-color: var(--border-focus);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .typing-dots {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 0;
        }

        .typing-dots span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--muted);
            animation: dotBounce 1.2s infinite ease-in-out;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.15s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.3s; }

        @keyframes dotBounce {
            0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
            40% { transform: translateY(-4px); opacity: 1; }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .meta {
            display: flex;
            align-items: center;
            gap: 6px;
            min-height: 22px;
            font-size: 11px;
            color: var(--muted);
        }

        .edited-label {
            font-style: italic;
        }

        .edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            padding: 0;
            border: 1px solid var(--border-btn);
            border-radius: 6px;
            background: var(--edit-btn-bg);
            color: var(--muted);
            cursor: pointer;
            opacity: 1;
        }

        .edit-btn:hover {
            color: var(--border-focus);
            border-color: var(--border-focus);
            background: var(--edit-btn-hover-bg);
        }

        .edit-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .edit-btn svg {
            width: 12px;
            height: 12px;
        }

        .edit-box {
            display: flex;
            gap: 6px;
            width: min(84%, 480px);
        }

        .edit-input {
            flex: 1;
            min-width: 0;
            padding: 8px 11px;
            border: 1.5px solid var(--border-focus);
            border-radius: 8px;
            font: inherit;
            font-size: 13.5px;
            color: var(--text);
            background: var(--surface);
            outline: none;
        }

        .save-edit-btn, .cancel-edit-btn {
            padding: 0 11px;
            border-radius: 8px;
            font: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .save-edit-btn {
            background: var(--user-bg);
            border: 1px solid var(--border-user);
            color: var(--user-text);
        }

        .cancel-edit-btn {
            background: var(--cancel-bg);
            border: 1px solid var(--border-btn);
            color: var(--text);
        }

        .composer {
            flex-shrink: 0;
            display: flex;
            gap: 8px;
            padding: 14px 16px;
            border-top: 1.5px solid var(--border-divider);
            background: var(--header-bg);
        }

        input#chat-input {
            min-width: 0;
            flex: 1;
            padding: 11px 14px;
            border: 1px solid var(--border-input);
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--surface);
            outline: none;
        }

        input#chat-input:focus {
            border-color: var(--border-focus);
        }

        button#send-button, button#stop-button {
            padding: 0 16px;
            border-radius: 10px;
            font: inherit;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        button#send-button {
            border: 1px solid var(--border-user);
            color: var(--user-text);
            background: var(--user-bg);
        }

        button#send-button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        button#stop-button {
            border: 1px solid var(--stop-border);
            color: var(--stop-text);
            background: var(--stop-bg);
        }

        button#stop-button[hidden] {
            display: none;
        }

        @media (max-width: 600px) {
            body {
                padding: 0;
                height: 100dvh;
                overflow: hidden;
            }
            .chat {
                width: 100%;
                height: 100dvh;
                border: 0;
                border-radius: 0;
            }
            .header {
                padding: 11px 14px;
            }
            h1 {
                font-size: 15px;
            }
            .subtitle {
                font-size: 11.5px;
            }
            .theme-btn {
                padding: 5px 9px;
                font-size: 11.5px;
            }
            .messages {
                padding: 12px 14px;
                gap: 10px;
            }
            .empty-prompt {
                font-size: 20px;
                padding: 8px 12px;
            }
            .composer {
                padding: 10px 12px calc(10px + env(safe-area-inset-bottom));
                gap: 6px;
            }
            input#chat-input {
                padding: 9px 12px;
                font-size: 14px;
            }
            button#send-button, button#stop-button {
                padding: 0 13px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <main class="chat">
        <header class="header">
            <div>
                <h1>ChatBot</h1>
                <p class="subtitle">Asisten obrolan sederhana</p>
            </div>
            <button type="button" class="theme-btn" id="theme-toggle" aria-label="Ganti mode tema">
                <span id="theme-icon" aria-hidden="true">🌙</span>
                <span id="theme-label">Dark Mode</span>
            </button>
        </header>

        <section class="messages" id="messages" aria-live="polite">
            <div class="empty-prompt" id="empty-prompt">Apa yang perlu kita bahas hari ini</div>
        </section>

        <form class="composer" id="chat-form">
            <input id="chat-input" type="text" placeholder="Tulis pesan..." autocomplete="off" required aria-label="Pesan">
            <button id="send-button" type="submit">Kirim</button>
            <button id="stop-button" type="button" hidden>Stop</button>
        </form>
    </main>

    <script>
        const form = document.getElementById("chat-form");
        const input = document.getElementById("chat-input");
        const messages = document.getElementById("messages");
        const emptyPrompt = document.getElementById("empty-prompt");
        const sendButton = document.getElementById("send-button");
        const stopButton = document.getElementById("stop-button");
        const themeToggle = document.getElementById("theme-toggle");
        const themeIcon = document.getElementById("theme-icon");
        const themeLabel = document.getElementById("theme-label");
        const apiKey = "qna-st407";
        const REPLY_DELAY_MS = 2000;

        let turnCounter = 0;
        let activeController = null;

        function hideEmptyPrompt() {
            if (emptyPrompt && emptyPrompt.parentNode) {
                emptyPrompt.remove();
            }
        }

        function applyTheme(isDark) {
            document.body.classList.toggle("dark", isDark);
            themeIcon.textContent = isDark ? "☀️" : "🌙";
            themeLabel.textContent = isDark ? "Light Mode" : "Dark Mode";
            try {
                localStorage.setItem("abot-theme", isDark ? "dark" : "light");
            } catch (_) {}
        }

        const savedTheme = (() => {
            try {
                return localStorage.getItem("abot-theme") === "dark";
            } catch (_) {
                return false;
            }
        })();
        applyTheme(savedTheme);

        themeToggle.addEventListener("click", () => {
            applyTheme(!document.body.classList.contains("dark"));
        });

        function setBusyState(isBusy, isSendingUser = false) {
            stopButton.hidden = !isBusy;
            sendButton.disabled = isBusy;
            if (isSendingUser) {
                sendButton.innerHTML = '<span class="sending-spinner" aria-hidden="true"></span><span>Mengirim...</span>';
            } else if (isBusy) {
                sendButton.textContent = "Memproses...";
            } else {
                sendButton.textContent = "Kirim";
            }
        }

        stopButton.addEventListener("click", () => {
            if (activeController) {
                activeController.abort();
            }
        });

        function waitWithAbort(ms, signal) {
            return new Promise((resolve, reject) => {
                if (signal.aborted) {
                    reject(new DOMException("Aborted", "AbortError"));
                    return;
                }
                const onAbort = () => {
                    clearTimeout(timer);
                    reject(new DOMException("Aborted", "AbortError"));
                };
                const timer = setTimeout(() => {
                    signal.removeEventListener("abort", onAbort);
                    resolve();
                }, ms);
                signal.addEventListener("abort", onAbort, { once: true });
            });
        }

        async function fetchBotReply(question) {
            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();
            const { signal } = activeController;

            const params = new URLSearchParams({ key: apiKey, input: question });
            const [response] = await Promise.all([
                fetch("index.php?" + params.toString(), { signal }),
                waitWithAbort(REPLY_DELAY_MS, signal)
            ]);
            const result = await response.json();
            if (!response.ok || result.message !== "OK") {
                throw new Error(result.message || "Terjadi kesalahan saat menghubungi chatbot.");
            }
            return result.response;
        }

        function setTypingIndicator(botBubble) {
            botBubble.classList.remove("arrived", "stopped-notice");
            botBubble.classList.add("message");
            botBubble.innerHTML = '<span class="typing-dots" aria-label="Bot sedang mengetik"><span></span><span></span><span></span></span>';
        }

        function setBotReplyText(botBubble, text) {
            botBubble.classList.remove("stopped-notice", "arrived");
            botBubble.classList.add("message");
            botBubble.textContent = text;
            void botBubble.offsetWidth;
            botBubble.classList.add("arrived");
            messages.scrollTop = messages.scrollHeight;
        }

        function setStoppedReply(botBubble) {
            botBubble.classList.remove("message", "arrived");
            botBubble.classList.add("stopped-notice");
            botBubble.textContent = "Respon dihentikan.";
            messages.scrollTop = messages.scrollHeight;
        }

        function createEditIcon() {
            const svgNS = "http://www.w3.org/2000/svg";
            const svg = document.createElementNS(svgNS, "svg");
            svg.setAttribute("viewBox", "0 0 24 24");
            svg.setAttribute("fill", "none");
            svg.setAttribute("stroke", "currentColor");
            svg.setAttribute("stroke-width", "2");
            svg.setAttribute("stroke-linecap", "round");
            svg.setAttribute("stroke-linejoin", "round");
            svg.setAttribute("aria-hidden", "true");

            const line = document.createElementNS(svgNS, "path");
            line.setAttribute("d", "M12 20h9");

            const pencil = document.createElementNS(svgNS, "path");
            pencil.setAttribute("d", "M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z");

            svg.append(line, pencil);
            return svg;
        }

        function createBotRow() {
            const row = document.createElement("div");
            row.className = "message-row bot";

            const bubble = document.createElement("div");
            bubble.className = "message";
            setTypingIndicator(bubble);

            row.appendChild(bubble);
            messages.appendChild(row);
            return bubble;
        }

        function startEditing(userRow, bubbleEl, editedLabelEl, botBubbleEl, editBtn) {
            if (userRow.querySelector(".edit-box")) return;

            const currentText = bubbleEl.textContent;
            bubbleEl.style.display = "none";
            editBtn.disabled = true;

            const editBox = document.createElement("div");
            editBox.className = "edit-box";

            const editInput = document.createElement("input");
            editInput.type = "text";
            editInput.className = "edit-input";
            editInput.value = currentText;

            const saveBtn = document.createElement("button");
            saveBtn.type = "button";
            saveBtn.className = "save-edit-btn";
            saveBtn.textContent = "Simpan";

            const cancelBtn = document.createElement("button");
            cancelBtn.type = "button";
            cancelBtn.className = "cancel-edit-btn";
            cancelBtn.textContent = "Batal";

            const cleanup = () => {
                editBox.remove();
                bubbleEl.style.display = "";
                editBtn.disabled = false;
            };

            const commitEdit = async () => {
                const updatedQuestion = editInput.value.trim();
                if (!updatedQuestion) {
                    editInput.focus();
                    return;
                }

                cleanup();

                if (updatedQuestion === currentText) return;

                bubbleEl.textContent = updatedQuestion;
                editedLabelEl.innerHTML = '<span class="sending-badge"><span class="sending-spinner"></span>Memperbarui...</span>';
                setTypingIndicator(botBubbleEl);
                setBusyState(true, true);

                try {
                    const newReply = await fetchBotReply(updatedQuestion);
                    editedLabelEl.textContent = "Diedit";
                    setBotReplyText(botBubbleEl, newReply);
                } catch (error) {
                    if (error.name === "AbortError") {
                        editedLabelEl.textContent = "Diedit";
                        setStoppedReply(botBubbleEl);
                    } else {
                        editedLabelEl.textContent = "Diedit";
                        setBotReplyText(botBubbleEl, error.message || "Tidak dapat terhubung ke server.");
                    }
                } finally {
                    activeController = null;
                    setBusyState(false, false);
                }
            };

            saveBtn.addEventListener("click", commitEdit);
            cancelBtn.addEventListener("click", cleanup);
            editInput.addEventListener("keydown", (e) => {
                if (e.key === "Enter") {
                    e.preventDefault();
                    commitEdit();
                } else if (e.key === "Escape") {
                    e.preventDefault();
                    cleanup();
                }
            });

            userRow.insertBefore(editBox, userRow.querySelector(".meta"));
            editBox.append(editInput, saveBtn, cancelBtn);
            editInput.focus();
            editInput.select();
        }

        function createUserTurn(question) {
            hideEmptyPrompt();
            const turnId = "turn-" + (++turnCounter);

            const userRow = document.createElement("div");
            userRow.className = "message-row user";
            userRow.dataset.turnId = turnId;

            const bubble = document.createElement("div");
            bubble.className = "message";
            bubble.textContent = question;

            const meta = document.createElement("div");
            meta.className = "meta";

            const editedLabel = document.createElement("span");
            editedLabel.className = "edited-label";
            editedLabel.innerHTML = '<span class="sending-badge"><span class="sending-spinner"></span>Mengirim...</span>';

            const editBtn = document.createElement("button");
            editBtn.type = "button";
            editBtn.className = "edit-btn";
            editBtn.title = "Edit pesan";
            editBtn.setAttribute("aria-label", "Edit pesan");
            editBtn.appendChild(createEditIcon());

            meta.append(editedLabel, editBtn);
            userRow.append(bubble, meta);
            messages.appendChild(userRow);

            const botBubble = createBotRow();
            editBtn.addEventListener("click", () => {
                startEditing(userRow, bubble, editedLabel, botBubble, editBtn);
            });

            messages.scrollTop = messages.scrollHeight;
            return { botBubble, editedLabel };
        }

        form.addEventListener("submit", async function (event) {
            event.preventDefault();
            const question = input.value.trim();
            if (!question) return;

            input.value = "";
            input.focus();
            setBusyState(true, true);

            const { botBubble, editedLabel } = createUserTurn(question);

            try {
                const reply = await fetchBotReply(question);
                editedLabel.textContent = "Terkirim";
                setBotReplyText(botBubble, reply);
            } catch (error) {
                if (error.name === "AbortError") {
                    editedLabel.textContent = "Terkirim";
                    setStoppedReply(botBubble);
                } else {
                    editedLabel.textContent = "Gagal kirim";
                    setBotReplyText(botBubble, error.message || "Tidak dapat terhubung ke server.");
                }
            } finally {
                activeController = null;
                setBusyState(false, false);
                input.focus();
            }
        });
    </script>
</body>
</html>
    <?php
    exit;
}

$output = array(
    "timestamp" => date("Y-m-d H:i:s"),
    "message" => "Undefined",
    "input" => null,
    "response" => null
);

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    $output["message"] = "Method not allowed. Use GET.";
} elseif (!isset($_GET["key"]) || !isset($_GET["input"])) {
    http_response_code(400);
    $output["message"] = "Missing required parameters: 'key' and 'input'.";
} else {
    $key = $_GET["key"];
    $input = $_GET["input"];

    if ($key !== $_API_KEY) {
        http_response_code(401);
        $output["message"] = "API Key is not valid.";
    } else {
        $knowledge = load_data("data.json");
        if ($knowledge === false || !is_array($knowledge)) {
            http_response_code(500);
            $output["message"] = "Failed to load knowledge base.";
        } else {
            $output["message"] = "OK";
            $output["input"] = $input;
            $output["response"] = get_response($input, $knowledge);
        }
    }
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($output, JSON_UNESCAPED_UNICODE);