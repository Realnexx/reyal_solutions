$(document).ready(function () {
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });

    // Navbar Scrolled Effect
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('#mainNav').addClass('scrolled');
        } else {
            $('#mainNav').removeClass('scrolled');
        }
    });

    // Smooth Scrolling for anchor links (handling optional offsets)
    $('a[href^="#"]').on('click', function (event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 70
            }, 800);
        }
    });

    // Dark Mode Toggle
    $('#themeToggle').click(function () {
        $('body').toggleClass('light-theme');
        const icon = $(this).find('i');

        if ($('body').hasClass('light-theme')) {
            icon.removeClass('fa-moon').addClass('fa-sun');
            document.documentElement.style.setProperty('--dark-bg', '#ffffff');
            document.documentElement.style.setProperty('--text-main', '#0a0e17');
            document.documentElement.style.setProperty('--text-muted', '#555555');
            document.documentElement.style.setProperty('--card-bg', 'rgba(0, 0, 0, 0.05)');
            document.documentElement.style.setProperty('--glass-border', '1px solid rgba(0, 0, 0, 0.1)');
        } else {
            icon.removeClass('fa-sun').addClass('fa-moon');
            document.documentElement.style.setProperty('--dark-bg', '#0a0e17');
            document.documentElement.style.setProperty('--text-main', '#ffffff');
            document.documentElement.style.setProperty('--text-muted', '#b0b0b0');
            document.documentElement.style.setProperty('--card-bg', 'rgba(255, 255, 255, 0.05)');
            document.documentElement.style.setProperty('--glass-border', '1px solid rgba(255, 255, 255, 0.1)');
        }
    });

    // Typewriter Effect
    const typeWriterElement = document.getElementById('typewriter-output');
    if (typeWriterElement) {
        const lines = [
            "> Initializing Reyal System Core...",
            "> Loading Neural Modules...",
            "> Connection Established. Welcome."
        ];

        let lineIndex = 0;
        let charIndex = 0;

        function typeLine() {
            if (lineIndex < lines.length) {
                if (charIndex === 0) {
                    // Create a new line div
                    const newLine = document.createElement('div');
                    newLine.classList.add('mb-1');
                    if (lineIndex === lines.length - 1) {
                        newLine.classList.add('text-primary'); // Last line primary color
                    }
                    newLine.id = `line-${lineIndex}`;
                    typeWriterElement.appendChild(newLine);
                }

                if (charIndex < lines[lineIndex].length) {
                    const currentLineElement = document.getElementById(`line-${lineIndex}`);
                    currentLineElement.innerHTML = lines[lineIndex].substring(0, charIndex + 1) + '<span class="typing-cursor"></span>';

                    // Remove cursor from previous lines
                    if (lineIndex > 0) {
                        const prevLine = document.getElementById(`line-${lineIndex - 1}`);
                        const prevContent = prevLine.innerText; // Remove cursor span
                        prevLine.innerHTML = prevContent;
                    }

                    charIndex++;
                    setTimeout(typeLine, 50); // Speed of typing
                } else {
                    // Line finished
                    const currentLineElement = document.getElementById(`line-${lineIndex}`);
                    // Keep cursor blinking on the current line until next one starts

                    lineIndex++;
                    charIndex = 0;
                    setTimeout(typeLine, 500); // Pause between lines
                }
            } else {
                // All done
            }
        }

        // Start typing after a slight delay
        setTimeout(typeLine, 1000);
    }

    // Global Toast Notification Function
    window.showToast = function(message, type = 'success', title = '') {
        const container = $('#toastContainer');
        if (!container.length) return;

        if (!title) {
            switch(type) {
                case 'success': title = 'Success'; break;
                case 'error': title = 'Error'; break;
                case 'warning': title = 'Warning'; break;
                case 'info': title = 'Information'; break;
            }
        }

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const toast = $(`
            <div class="toast-custom toast-${type}">
                <div class="toast-icon">
                    <i class="fas ${icons[type]}"></i>
                </div>
                <div class="toast-content">
                    <span class="toast-title">${title}</span>
                    <span class="toast-message">${message}</span>
                </div>
                <div class="toast-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        `);

        container.append(toast);
        
        // Trigger entrance animation
        setTimeout(() => toast.addClass('show'), 100);

        // Auto close
        const timer = setTimeout(() => {
            closeToast(toast);
        }, 5000);

        // Manual close
        toast.find('.toast-close').click(function() {
            clearTimeout(timer);
            closeToast(toast);
        });

        function closeToast(t) {
            t.removeClass('show');
            setTimeout(() => t.remove(), 500);
        }
    };
});
