<?php include('components/links.php'); ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Messages</title>
  <style>
    .chat-container {
      display: flex;
      height: calc(100vh - 120px);
      background-color: #f8f9fa;
    }
    
    .chat-sidebar {
      width: 300px;
      border-right: 1px solid #dee2e6;
      background-color: #fff;
      display: flex;
      flex-direction: column;
    }
    
    .chat-header {
      padding: 15px;
      border-bottom: 1px solid #dee2e6;
      background-color: #f8f9fa;
    }
    
    .chat-search {
      padding: 10px 15px;
      border-bottom: 1px solid #dee2e6;
    }
    
    .chat-list {
      flex: 1;
      overflow-y: auto;
    }
    
    .chat-item {
      padding: 12px 15px;
      border-bottom: 1px solid #f1f1f1;
      cursor: pointer;
      transition: background-color 0.2s;
    }
    
    .chat-item:hover {
      background-color: #f8f9fa;
    }
    
    .chat-item.active {
      background-color: #e7f3ff;
    }
    
    .chat-item .unread-indicator {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #0d6efd;
    }
    
    .chat-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      background-color: #f0f4f8;
    }
    
    .chat-messages {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      background-color: #f0f4f8;
      background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM34 54c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm37 11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-7 26c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM58 43c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-48 4c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm65-13c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM63 70c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM54 36c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM34 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23d1d1d1' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
    }
    
    .message {
      max-width: 70%;
      padding: 10px 15px;
      margin-bottom: 15px;
      border-radius: 18px;
      position: relative;
    }
    
    .message.sent {
      background-color: #0d6efd;
      color: white;
      margin-left: auto;
      border-bottom-right-radius: 5px;
    }
    
    .message.received {
      background-color: #ffffff;
      color: #333;
      margin-right: auto;
      border-bottom-left-radius: 5px;
    }
    
    .message-time {
      font-size: 0.75rem;
      opacity: 0.7;
      margin-top: 5px;
      text-align: right;
    }
    
    .chat-input {
      padding: 15px;
      border-top: 1px solid #dee2e6;
      background-color: #fff;
    }
    
    .chat-input-form {
      display: flex;
      gap: 10px;
    }
    
    .chat-input-form input {
      flex: 1;
      border: 1px solid #dee2e6;
      border-radius: 20px;
      padding: 10px 15px;
    }
    
    .chat-input-form button {
      border-radius: 20px;
    }
    
    .chat-header-main {
      padding: 15px;
      border-bottom: 1px solid #dee2e6;
      background-color: #fff;
      display: flex;
      align-items: center;
    }
    
    .chat-header-main img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 10px;
    }
    
    .no-chat-selected {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      color: #6c757d;
    }
  </style>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <?php include 'components/sidebar.php'; ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
     <?php include 'components/header.php'; ?>
      <!--  Header End -->
      <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">Messages</h3>
                    <p class="text-muted mb-0">Chat with your clients and team</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#startChatModal">
                      <i class="ti ti-plus me-1"></i> New Chat
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Chat Interface -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="chat-container">
                <!-- Chat Sidebar -->
                <div class="chat-sidebar">
                  <div class="chat-header">
                    <h5 class="mb-0">Chats</h5>
                  </div>
                  <div class="chat-search">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Search chats...">
                      <button class="btn btn-outline-secondary" type="button">
                        <i class="ti ti-search"></i>
                      </button>
                    </div>
                  </div>
                  <div class="chat-list">
                    <!-- Chat 1 -->
                    <div class="chat-item active" data-chat="1">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">John Smith</h6>
                            <small class="text-muted">10:30 AM</small>
                          </div>
                          <p class="mb-0 text-muted small">Hey, how's the project going?</p>
                        </div>
                        <div class="unread-indicator"></div>
                      </div>
                    </div>
                    
                    <!-- Chat 2 -->
                    <div class="chat-item" data-chat="2">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Sarah Johnson</h6>
                            <small class="text-muted">Yesterday</small>
                          </div>
                          <p class="mb-0 text-muted small">Thanks for the update!</p>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Chat 3 -->
                    <div class="chat-item" data-chat="3">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Michael Brown</h6>
                            <small class="text-muted">Dec 30</small>
                          </div>
                          <p class="mb-0 text-muted small">Can we schedule a call?</p>
                        </div>
                        <div class="unread-indicator"></div>
                      </div>
                    </div>
                    
                    <!-- Chat 4 -->
                    <div class="chat-item" data-chat="4">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Emily Davis</h6>
                            <small class="text-muted">Dec 29</small>
                          </div>
                          <p class="mb-0 text-muted small">Looking forward to the demo</p>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Chat 5 -->
                    <div class="chat-item" data-chat="5">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Robert Wilson</h6>
                            <small class="text-muted">Dec 28</small>
                          </div>
                          <p class="mb-0 text-muted small">Payment has been processed</p>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Chat 6 -->
                    <div class="chat-item" data-chat="6">
                      <div class="d-flex align-items-center">
                        <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Jennifer Lee</h6>
                            <small class="text-muted">Dec 27</small>
                          </div>
                          <p class="mb-0 text-muted small">Feature request submitted</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Chat Main Area -->
                <div class="chat-main">
                  <div class="chat-header-main">
                    <img src="assets/images/profile/user-1.jpg" alt="user">
                    <div>
                      <h6 class="mb-0">John Smith</h6>
                      <small class="text-muted">Online</small>
                    </div>
                  </div>
                  
                  <div class="chat-messages" id="chatMessages">
                    <div class="message received">
                      <div class="message-content">
                        Hi there! How's the project going?
                      </div>
                      <div class="message-time">
                        10:25 AM
                      </div>
                    </div>
                    
                    <div class="message sent">
                      <div class="message-content">
                        Hi John! The project is progressing well. We've completed the design phase and are moving into development.
                      </div>
                      <div class="message-time">
                        10:27 AM
                      </div>
                    </div>
                    
                    <div class="message received">
                      <div class="message-content">
                        That's great to hear! Can you share the timeline for the next phase?
                      </div>
                      <div class="message-time">
                        10:28 AM
                      </div>
                    </div>
                    
                    <div class="message sent">
                      <div class="message-content">
                        Sure! We're planning to complete development by January 15th and testing by January 30th.
                      </div>
                      <div class="message-time">
                        10:30 AM
                      </div>
                    </div>
                    
                    <div class="message received">
                      <div class="message-content">
                        Perfect! Let me know if you need any additional resources.
                      </div>
                      <div class="message-time">
                        10:31 AM
                      </div>
                    </div>
                  </div>
                  
                  <div class="chat-input">
                    <form class="chat-input-form" id="messageForm">
                      <input type="text" class="form-control" placeholder="Type a message..." id="messageInput">
                      <button class="btn btn-primary" type="submit">
                        <i class="ti ti-send"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Start Chat Modal -->
      <div class="modal fade" id="startChatModal" tabindex="-1" aria-labelledby="startChatModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="startChatModalLabel">Start New Chat</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="startChatForm">
                <div class="mb-3">
                  <label for="chatRecipient" class="form-label">Select Contact</label>
                  <select class="form-select" id="chatRecipient" required>
                    <option value="">Choose a contact...</option>
                    <option value="1">John Smith</option>
                    <option value="2">Sarah Johnson</option>
                    <option value="3">Michael Brown</option>
                    <option value="4">Emily Davis</option>
                    <option value="5">Robert Wilson</option>
                    <option value="6">Jennifer Lee</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="initialMessage" class="form-label">Initial Message (Optional)</label>
                  <textarea class="form-control" id="initialMessage" rows="3" placeholder="Type your initial message..."></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="startChatBtn">Start Chat</button>
            </div>
          </div>
        </div>
      </div>
      
     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
 <script>
   document.addEventListener('DOMContentLoaded', function() {
     // Chat selection
     const chatItems = document.querySelectorAll('.chat-item');
     chatItems.forEach(item => {
       item.addEventListener('click', function() {
         // Remove active class from all items
         chatItems.forEach(i => i.classList.remove('active'));
         
         // Add active class to clicked item
         this.classList.add('active');
         
         // Update chat header with selected user
         const userName = this.querySelector('h6').textContent;
         const userImage = this.querySelector('img').src;
         document.querySelector('.chat-header-main h6').textContent = userName;
         document.querySelector('.chat-header-main img').src = userImage;
         
         // Load chat messages for this user (in a real app, this would fetch from server)
         loadChatMessages(this.dataset.chat);
       });
     });
     
     // Load chat messages function
     function loadChatMessages(chatId) {
       // In a real implementation, this would fetch messages from the server
       // For now, we'll just show a message
       const chatMessages = document.getElementById('chatMessages');
       chatMessages.innerHTML = '<div class="text-center text-muted py-5">Loading messages for chat ' + chatId + '...</div>';
       
       // Simulate loading delay
       setTimeout(() => {
         // This would be replaced with actual messages from the server
         chatMessages.innerHTML = `
           <div class="message received">
             <div class="message-content">
               Hi there! How's the project going?
             </div>
             <div class="message-time">
               10:25 AM
             </div>
           </div>
           
           <div class="message sent">
             <div class="message-content">
               Hi! The project is progressing well. We've completed the design phase and are moving into development.
             </div>
             <div class="message-time">
               10:27 AM
             </div>
           </div>
           
           <div class="message received">
             <div class="message-content">
               That's great to hear! Can you share the timeline for the next phase?
             </div>
             <div class="message-time">
               10:28 AM
             </div>
           </div>
           
           <div class="message sent">
             <div class="message-content">
               Sure! We're planning to complete development by January 15th and testing by January 30th.
             </div>
             <div class="message-time">
               10:30 AM
             </div>
           </div>
         `;
         
         // Scroll to bottom
         chatMessages.scrollTop = chatMessages.scrollHeight;
       }, 500);
     }
     
     // Send message functionality
     const messageForm = document.getElementById('messageForm');
     messageForm.addEventListener('submit', function(e) {
       e.preventDefault();
       
       const messageInput = document.getElementById('messageInput');
       const message = messageInput.value.trim();
       
       if (message) {
         // Create new message element
         const messageDiv = document.createElement('div');
         messageDiv.className = 'message sent';
         
         const now = new Date();
         const timeString = now.getHours() + ':' + (now.getMinutes() < 10 ? '0' : '') + now.getMinutes();
         
         messageDiv.innerHTML = `
           <div class="message-content">
             ${message}
           </div>
           <div class="message-time">
             ${timeString}
           </div>
         `;
         
         // Add to chat messages
         document.getElementById('chatMessages').appendChild(messageDiv);
         
         // Clear input
         messageInput.value = '';
         
         // Scroll to bottom
         const chatMessages = document.getElementById('chatMessages');
         chatMessages.scrollTop = chatMessages.scrollHeight;
         
         // Simulate response after delay
         setTimeout(() => {
           const responseDiv = document.createElement('div');
           responseDiv.className = 'message received';
           responseDiv.innerHTML = `
             <div class="message-content">
               Thanks for your message. We'll get back to you soon.
             </div>
             <div class="message-time">
               ${timeString}
             </div>
           `;
           document.getElementById('chatMessages').appendChild(responseDiv);
           chatMessages.scrollTop = chatMessages.scrollHeight;
         }, 2000);
       }
     });
     
     // Start chat button
     document.getElementById('startChatBtn').addEventListener('click', function() {
       const recipient = document.getElementById('chatRecipient').value;
       const initialMessage = document.getElementById('initialMessage').value;
       
       if (recipient) {
         // In a real app, this would create a new chat
         // For now, just select the chat in the list
         const chatItem = document.querySelector(`[data-chat="${recipient}"]`);
         if (chatItem) {
           // Remove active class from all items
           chatItems.forEach(i => i.classList.remove('active'));
           
           // Add active class to selected item
           chatItem.classList.add('active');
           
           // Update chat header
           const userName = chatItem.querySelector('h6').textContent;
           const userImage = chatItem.querySelector('img').src;
           document.querySelector('.chat-header-main h6').textContent = userName;
           document.querySelector('.chat-header-main img').src = userImage;
           
           // Load chat messages
           loadChatMessages(recipient);
           
           // Send initial message if provided
           if (initialMessage.trim()) {
             document.getElementById('messageInput').value = initialMessage;
             messageForm.dispatchEvent(new Event('submit'));
           }
         }
         
         // Close modal
         bootstrap.Modal.getInstance(document.getElementById('startChatModal')).hide();
       }
     });
     
     // Initialize with first chat selected
     if (chatItems.length > 0) {
       chatItems[0].classList.add('active');
     }
   });
 </script>
</body>

</html>