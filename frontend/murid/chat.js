// Chat functionality - sama seperti guru
let currentContactId = null;
const chatModal = document.getElementById('chatModal');
const chatInput = document.getElementById('chatInput');
const chatMessages = document.getElementById('chatMessages');

// Open chat modal
function openChat() {
    if (chatModal) {
        chatModal.style.display = 'flex';
    }
}

// Close chat modal
function closeChat() {
    if (chatModal) {
        chatModal.style.display = 'none';
    }
}

// Send message
function sendMessage(e) {
    e.preventDefault();
    
    if (!currentContactId) {
        alert('Pilih kontak terlebih dahulu');
        return;
    }
    
    const pesan = chatInput.value.trim();
    if (!pesan) return;
    
    const formData = new FormData();
    formData.append('penerima_id', currentContactId);
    formData.append('pesan', pesan);
    
    fetch('../../backend/chat_api.php?action=send_message', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            chatInput.value = '';
            loadMessages(currentContactId);
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Load messages for selected contact
function loadMessages(contactId) {
    currentContactId = contactId;
    
    fetch(`../../backend/chat_api.php?action=get_messages&contact_id=${contactId}`)
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            displayMessages(data.data);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Display messages in chat window
function displayMessages(messages) {
    chatMessages.innerHTML = '';
    
    messages.forEach(msg => {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${msg.pengirim_id == msg.pengirim_id ? 'sent' : 'received'}`;
        
        const time = new Date(msg.created_at);
        const timeStr = time.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        
        messageDiv.innerHTML = `
            <p>${msg.pesan}</p>
            <span class="message-time">${timeStr}</span>
        `;
        
        chatMessages.appendChild(messageDiv);
    });
    
    // Scroll to bottom
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Load contacts for chat page
function loadChatContacts() {
    const chatList = document.getElementById('chatList');
    if (!chatList) return;
    
    fetch('../../backend/chat_api.php?action=get_contacts')
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success' && data.data.length > 0) {
            chatList.innerHTML = '';
            data.data.forEach(contact => {
                const lastMessage = contact.last_message ? 
                    contact.last_message.substring(0, 50) + '...' : 
                    'Mulai percakapan';
                
                const lastTime = contact.last_time ? 
                    (time() - new Date(contact.last_time).getTime() < 3600000 ? 
                    'sekarang' : 
                    new Date(contact.last_time).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})) :
                    '';
                
                const html = `
                    <div class="chat-item" onclick="selectChatContact(${contact.id}, this)">
                        <div class="chat-avatar">
                            ${contact.foto_profil ? 
                                `<img src="../../assets/uploads/${contact.foto_profil}" alt="${contact.nama}">` :
                                `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>`
                            }
                        </div>
                        <div class="chat-info">
                            <h4>${contact.nama}</h4>
                            <p class="chat-class">${contact.kelas}</p>
                            <p class="chat-preview">${lastMessage}</p>
                        </div>
                        <span class="chat-time">${lastTime}</span>
                    </div>
                `;
                
                chatList.innerHTML += html;
            });
        }
    })
    .catch(error => console.error('Error:', error));
}

// Select contact in chat page
function selectChatContact(contactId, element) {
    document.querySelectorAll('.chat-item').forEach(item => {
        item.classList.remove('active');
    });
    element.classList.add('active');
    
    currentContactId = contactId;
    loadMessages(contactId);
    displayContactWindow(contactId);
}

// Display contact window with message history
function displayContactWindow(contactId) {
    const chatWindow = document.querySelector('.chat-window');
    if (!chatWindow) return;
    
    // Fetch contact info
    fetch(`../../backend/chat_api.php?action=get_contacts`)
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const contact = data.data.find(c => c.id == contactId);
            if (contact) {
                const contactHeader = `
                    <div class="chat-window-header">
                        <div class="chat-window-avatar">
                            ${contact.foto_profil ? 
                                `<img src="../../assets/uploads/${contact.foto_profil}" alt="${contact.nama}">` :
                                `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>`
                            }
                        </div>
                        <div class="chat-window-info">
                            <h3>${contact.nama}</h3>
                            <p>${contact.kelas}</p>
                        </div>
                    </div>
                `;
                
                // Inject header jika belum ada
                let header = chatWindow.querySelector('.chat-window-header');
                if (!header) {
                    chatWindow.insertAdjacentHTML('afterbegin', contactHeader);
                } else {
                    header.innerHTML = contactHeader;
                }
            }
        }
    });
}

// Search chat
function searchChat(keyword) {
    const chatItems = document.querySelectorAll('.chat-item');
    chatItems.forEach(item => {
        const name = item.querySelector('h4').textContent.toLowerCase();
        if (name.includes(keyword.toLowerCase())) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Handle chat tab switching
document.querySelectorAll('.chat-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.chat-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const tabName = this.dataset.tab;
        // Implement tab functionality if needed
    });
});

// Handle search input
const searchInput = document.getElementById('searchChat');
if (searchInput) {
    searchInput.addEventListener('keyup', function() {
        searchChat(this.value);
    });
}

// Load contacts on page load if in chat page
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('chatList')) {
        loadChatContacts();
    }
});

// Polling untuk update messages setiap 3 detik
setInterval(() => {
    if (currentContactId && document.getElementById('chatModal').style.display !== 'none') {
        loadMessages(currentContactId);
    } else if (currentContactId && document.getElementById('chatList')) {
        loadMessages(currentContactId);
    }
}, 3000);
