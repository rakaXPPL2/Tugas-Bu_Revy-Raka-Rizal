// File upload handler
const fileInput = document.getElementById('foto');
if (fileInput) {
    const uploadArea = document.querySelector('.upload-area');
    
    uploadArea.addEventListener('click', () => fileInput.click());
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileName = file.name;
            uploadArea.innerHTML = `
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <p style="color: #10b981; font-weight: 600;">${fileName}</p>
                <small style="color: #999;">File berhasil dipilih</small>
            `;
        }
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = 'var(--primary)';
        uploadArea.style.background = 'rgba(99, 179, 237, 0.05)';
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.style.borderColor = 'var(--gray-light)';
        uploadArea.style.background = 'white';
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = 'var(--gray-light)';
        uploadArea.style.background = 'white';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            const file = files[0];
            const fileName = file.name;
            uploadArea.innerHTML = `
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <p style="color: #10b981; font-weight: 600;">${fileName}</p>
                <small style="color: #999;">File berhasil dipilih</small>
            `;
        }
    });
}

// Form validation
const forms = document.querySelectorAll('form');
forms.forEach(form => {
    form.addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (input.value.trim() === '') {
                input.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                input.style.borderColor = 'var(--gray-light)';
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Semua field harus diisi');
        }
    });

    form.querySelectorAll('input, textarea, select').forEach(field => {
        field.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.style.borderColor = 'var(--gray-light)';
            }
        });
    });
});

// Auto-dismiss alerts
const alerts = document.querySelectorAll('.alert-success');
alerts.forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.3s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    }, 3000);
});

// Add active class to current nav link
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animation on scroll with stagger
document.addEventListener('DOMContentLoaded', function() {
    // Add stagger classes to task items
    const taskItems = document.querySelectorAll('.task-item');
    taskItems.forEach((item, index) => {
        if (index < 5) {
            item.classList.add(`stagger-${index + 1}`);
        }
    });

    // Add stagger classes to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        if (index < 5) {
            card.classList.add(`stagger-${index + 1}`);
        }
    });

    // Intersection Observer for additional animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe elements that don't have animation yet
    document.querySelectorAll('.card, .section').forEach(el => {
        observer.observe(el);
    });

    // Fade out animation on page leave
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'A' && e.target.getAttribute('href') && !e.target.getAttribute('href').startsWith('#')) {
            const mainContainer = document.querySelector('.main-container');
            if (mainContainer) {
                mainContainer.classList.add('fade-out');
            }
        }
    });
});

// Chat Functions
let currentChatContactId = null;
const chatModal = document.getElementById('chatModal');
const chatInput = document.getElementById('chatInput');
const chatMessages = document.getElementById('chatMessages');

function openChat() {
    if (chatModal) {
        chatModal.style.display = 'flex';
    }
}

function closeChat() {
    if (chatModal) {
        chatModal.style.display = 'none';
    }
}

function sendMessage(e) {
    e.preventDefault();
    
    const pesan = chatInput.value.trim();
    if (!pesan) return;
    
    // For now, just display locally
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message sent';
    messageDiv.innerHTML = `
        <p>${pesan}</p>
        <span class="message-time">sekarang</span>
    `;
    
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    chatInput.value = '';
}
