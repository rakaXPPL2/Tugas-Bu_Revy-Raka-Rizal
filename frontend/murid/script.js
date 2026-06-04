// File upload handler
const fileInput = document.getElementById('file');
if (fileInput) {
    const uploadArea = document.querySelector('.upload-area');
    
    if (uploadArea) {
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
    const taskItems = document.querySelectorAll('.task-item, .task-item-home');
    taskItems.forEach((item, index) => {
        if (index < 5) {
            item.classList.add(`stagger-${index + 1}`);
        }
    });

    // Add stagger classes to quick stats
    const quickStats = document.querySelectorAll('.quick-stat');
    quickStats.forEach((stat, index) => {
        if (index < 5) {
            stat.classList.add(`stagger-${index + 1}`);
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
function openChat() {
    document.getElementById('chatModal').style.display = 'flex';
}

function closeChat() {
    document.getElementById('chatModal').style.display = 'none';
}

function sendMessage(e) {
    e.preventDefault();
    const input = document.getElementById('chatInput');
    const message = input.value;
    
    if (message.trim()) {
        // Simulasi send message
        const messagesDiv = document.getElementById('chatMessages');
        const msgEl = document.createElement('div');
        msgEl.style.cssText = 'background: #63b3ed; color: white; padding: 10px; border-radius: 8px; align-self: flex-end; max-width: 80%;';
        msgEl.textContent = message;
        messagesDiv.appendChild(msgEl);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        input.value = '';
    }
}
