<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>

        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-between">
                <li class="nav-item">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span id="current-date" class="text-muted"></span>
                        </div>
                        <div>
                            <span id="current-time" class="text-muted"></span>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-icon-hover" data-bs-toggle="modal" data-bs-target="#notificationModal"
                        href="javascript:void(0)">
                        <i class="ti ti-bell-ringing"></i>
                        <div class="notification bg-primary rounded-circle"></div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="aiChatIcon" data-bs-toggle="modal"
                        data-bs-target="#aiChatModal">
                        <i class="ti ti-message-dots"></i>
                        <div class="notification bg-info rounded-circle"></div>
                    </a>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="assets/images/profile/user-1.jpg" alt="" width="35" height="35"
                            class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body">
                            <a href="my-profile.php"
                                class="d-flex align-items-center gap-2 dropdown-item <?php echo !hasPermission('profile.view') ? 'd-none' : ''; ?>  data-permission="
                                profile.view">
                                <i class="ti ti-user fs-6"></i>
                                <p class="mb-0 fs-3">My Profile</p>
                            </a>
                            <a href="my-account.php"
                                class="d-flex align-items-center gap-2 dropdown-item <?php echo !hasPermission('account.view') ? 'd-none' : ''; ?> data-permission="
                                account.view">
                                <i class="ti ti-mail fs-6"></i>
                                <p class="mb-0 fs-3">My Account</p>
                            </a>
                            <a href="my-tasks.php"
                                class="d-flex align-items-center gap-2 dropdown-item <?php echo !hasPermission('tasks.view') ? 'd-none' : ''; ?> data-permission="
                                tasks.view">
                                <i class="ti ti-list-check fs-6"></i>
                                <p class="mb-0 fs-3">My Task</p>
                            </a>
                            <a href="audit-logs.php"
                                class="d-flex align-items-center gap-2 dropdown-item <?php echo !hasPermission('audit_logs.view') ? 'd-none' : ''; ?> data-permission="
                                audit_logs.view">
                                <i class="ti ti-clipboard-list fs-6"></i>
                                <p class="mb-0 fs-3">Audit Logs</p>
                            </a>
                            <a href="departments.php"
                                class="d-flex align-items-center gap-2 dropdown-item <?php echo !hasPermission('department.view') ? 'd-none' : ''; ?> data-permission="
                                department.view">
                                <i class="ti ti-building fs-6"></i>
                                <p class="mb-0 fs-3">Departments</p>
                            </a>
                            <a href="#" class="d-flex align-items-center gap-2 dropdown-item" data-bs-toggle="modal"
                                data-bs-target="#logoutModal">
                                <i class="ti ti-logout fs-6"></i>
                                <p class="mb-0 fs-3">Logout</p>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Logout Modal -->
                <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to logout? You will need to login again to access the system.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-danger"
                                    data-bs-dismiss="modal">Cancel</button>
                                <a href="logout.php" class="btn btn-primary">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <script>
            function updateDateTime() {
                const now = new Date();

                const dateOptions = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                const date = now.toLocaleDateString('en-US', dateOptions);

                const timeOptions = {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                };
                const time = now.toLocaleTimeString('en-US', timeOptions);

                document.getElementById('current-date').textContent = date;
                document.getElementById('current-time').textContent = time;
            }

            // Update the date and time immediately
            updateDateTime();

            // Update the date and time every second
            setInterval(updateDateTime, 1000);
        </script>
    </nav>
</header>




<!-- Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationModalLabel">Notifications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <i class="ti ti-bell-filled fs-5 text-primary"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">New message received</h6>
                        <small class="text-muted">2 minutes ago</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="notiCheck1">
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <i class="ti ti-calendar-event fs-5 text-success"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">Project deadline approaching</h6>
                        <small class="text-muted">1 hour ago</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="notiCheck2">
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <i class="ti ti-file-text fs-5 text-warning"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">New report generated</h6>
                        <small class="text-muted">3 hours ago</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="notiCheck3">
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <i class="ti ti-users fs-5 text-info"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">New client registered</h6>
                        <small class="text-muted">5 hours ago</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="notiCheck4">
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <i class="ti ti-shopping-cart fs-5 text-danger"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">New order placed</h6>
                        <small class="text-muted">1 day ago</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="notiCheck5">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger" data-bs-dismiss="modal">Clear
                    All</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">View All</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Marked.js for Markdown rendering -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<!-- AI Chat Modal -->
<div class="modal fade" id="aiChatModal" tabindex="-1" aria-labelledby="aiChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content overflow-hidden border-0 shadow-lg"
            style="border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                        <i class="ti ti-robot text-white fs-8"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold mb-0" id="aiChatModalLabel">System Assistant</h5>
                        <div class="d-flex align-items-center">
                            <span class="bg-success rounded-circle me-2" style="width: 8px; height: 8px;"></span>
                            <small class="text-white text-opacity-75">AI Powered • Online</small>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="aiChatMessages" class="p-4"
                    style="height: 450px; overflow-y: auto; background: #f8fafc; scroll-behavior: smooth;">
                    <!-- Welcome Message -->
                    <div class="d-flex mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0"
                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="ti ti-robot text-primary fs-5"></i>
                        </div>
                        <div class="p-3 bg-white shadow-sm" style="border-radius: 0 15px 15px 15px; max-width: 80%;">
                            <p class="mb-0 text-dark">Hello! I'm your AI Assistant. How can I help you today with your
                                accomplishment reports or system navigation?</p>
                        </div>
                    </div>
                </div>

                <div class="p-3 border-top bg-white">
                    <form id="aiChatForm" class="d-flex gap-2 align-items-center">
                        <input type="text" id="aiChatMessageInput" class="form-control border-0 bg-light p-3"
                            placeholder="Type your message here..." autocomplete="off" style="border-radius: 12px;">
                        <button type="button" id="aiChatSendBtn"
                            class="btn btn-primary d-flex align-items-center justify-content-center p-3"
                            style="border-radius: 12px; width: 50px; height: 50px;">
                            <i class="ti ti-send fs-6"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #aiChatMessages::-webkit-scrollbar {
        width: 6px;
    }

    #aiChatMessages::-webkit-scrollbar-track {
        background: transparent;
    }

    #aiChatMessages::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }

    #aiChatMessages::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }

    .chat-bubble-user {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        color: white;
        border-radius: 15px 0 15px 15px;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
    }

    .chat-bubble-ai {
        background: white;
        color: #1e293b;
        border-radius: 0 15px 15px 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Premium Table Styling in Chat */
    .chat-bubble-ai table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 15px 0;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        font-size: 0.85rem;
    }

    .chat-bubble-ai th {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        text-align: left;
        padding: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .chat-bubble-ai td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }

    .chat-bubble-ai tr:last-child td {
        border-bottom: none;
    }

    .chat-bubble-ai tr:hover td {
        background-color: #f8fafc;
    }

    /* Code block styling */
    .chat-bubble-ai pre {
        background: #f1f5f9;
        padding: 12px;
        border-radius: 8px;
        margin: 10px 0;
        font-size: 0.8rem;
        overflow-x: auto;
    }

    .typing-indicator span {
        height: 8px;
        width: 8px;
        float: left;
        margin: 0 1px;
        background-color: #94a3b8;
        display: block;
        border-radius: 50%;
        opacity: 0.4;
    }

    .typing-indicator span:nth-of-type(1) {
        animation: 1s blink infinite 0.3333s;
    }

    .typing-indicator span:nth-of-type(2) {
        animation: 1s blink infinite 0.6666s;
    }

    .typing-indicator span:nth-of-type(3) {
        animation: 1s blink infinite 0.9999s;
    }

    @keyframes blink {
        50% {
            opacity: 1;
        }
    }
</style>

<script>
    $(document).ready(function () {
        let chatHistory = [];
        const $chatMessages = $('#aiChatMessages');
        const $chatForm = $('#aiChatForm');
        const $chatInput = $('#aiChatMessageInput');

        // Configure marked
        marked.setOptions({
            breaks: true,
            gfm: true
        });

        function appendMessage(role, content) {
            const isAi = role === 'assistant' || role === 'system';
            if (role === 'system') return; // Don't show system prompts

            const icon = isAi ? 'ti-robot text-primary' : 'ti-user text-info';
            const bgOpacity = isAi ? 'bg-primary' : 'bg-info';
            const bubbleClass = isAi ? 'chat-bubble-ai' : 'chat-bubble-user';
            const alignClass = isAi ? 'flex-row' : 'flex-row-reverse';
            const marginClass = isAi ? 'me-3' : 'ms-3';

            // Use marked for AI to support tables and formatting, plain text for user
            const formattedContent = isAi ? marked.parse(content) : content.replace(/\n/g, '<br>');

            const html = `
            <div class="d-flex ${alignClass} mb-4">
                <div class="${bgOpacity} bg-opacity-10 rounded-circle p-2 ${marginClass} flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti ${icon} fs-5"></i>
                </div>
                <div class="p-3 ${bubbleClass}" style="max-width: 80%;">
                    <div class="mb-0">${formattedContent}</div>
                </div>
            </div>
        `;

            $chatMessages.append(html);
            $chatMessages.scrollTop($chatMessages[0].scrollHeight);
        }

        function showTyping() {
            const html = `
            <div id="aiTyping" class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti ti-robot text-primary fs-5"></i>
                </div>
                <div class="p-3 chat-bubble-ai d-flex align-items-center" style="width: 60px;">
                    <div class="typing-indicator">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        `;
            $chatMessages.append(html);
            $chatMessages.scrollTop($chatMessages[0].scrollHeight);
        }

        function hideTyping() {
            $('#aiTyping').remove();
        }

        const chatActionUrl = 'actions/ai_chat.php'; // Works for all files in /admin/

        $chatForm.on('submit', function (e) {
            e.preventDefault();
            $('# aiChatSendBtn').click();
        });

        $('#aiChatSendBtn').on('click', function (e) {
            e.preventDefault();
            const msg = $chatInput.val().trim();
            if (!msg || $(this).prop('disabled')) return;

            appendMessage('user', msg);
            $chatInput.val('');
            showTyping();
            $(this).prop('disabled', true);

            $.ajax({
                url: chatActionUrl,
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    message: msg,
                    history: chatHistory
                }),
                success: function (response) {
                    hideTyping();
                    $('#aiChatSendBtn').prop('disabled', false);
                    if (response.success) {
                        appendMessage('assistant', response.reply);
                        chatHistory.push({ role: 'user', content: msg });
                        chatHistory.push({ role: 'assistant', content: response.reply });
                        // Keep history manageable
                        if (chatHistory.length > 20) chatHistory = chatHistory.slice(-20);
                    } else {
                        appendMessage('assistant', 'Sorry, I encountered an error: ' + response.message);
                    }
                },
                error: function (xhr, status, error) {
                    hideTyping();
                    $('#aiChatSendBtn').prop('disabled', false);
                    console.error("AI Chat Error:", status, error);
                    appendMessage('assistant', 'Sorry, I couldn\'t connect to the server. Please check your connection.');
                }
            });
        });
    });
</script>