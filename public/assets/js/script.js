document.addEventListener("DOMContentLoaded", function() {
    // ── Navbar Scroll Effect ──
    const navbar = document.querySelector(".navbar-landing");
    if (navbar) {
        window.addEventListener("scroll", function() {
            if (window.scrollY > 20) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });
    }

    // ── Active Navigation link highlighting on scroll ──
    const sections = document.querySelectorAll("section[id]");
    window.addEventListener("scroll", navHighlighter);

    function navHighlighter() {
        let scrollY = window.pageYOffset;
        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 120;
            const sectionId = current.getAttribute("id");

            const navLink = document.querySelector(`.navbar-nav a[href*="${sectionId}"]`);
            if (navLink) {
                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    document.querySelectorAll(".nav-link-landing").forEach(el => el.classList.remove("active"));
                    navLink.classList.add("active");
                } else {
                    navLink.classList.remove("active");
                }
            }
        });
    }

    // ── Quote Form Submit Handler ──
    const consultForm = document.getElementById("consultationForm");
    if (consultForm) {
        consultForm.addEventListener("submit", function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = consultForm.querySelector("button[type='submit']");
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Submitting...';

            const firstNameVal = document.getElementById("consultFirstName").value;
            const middleNameVal = document.getElementById("consultMiddleName").value;
            const lastNameVal = document.getElementById("consultLastName").value;
            const emailVal = document.getElementById("consultEmail").value;
            const serviceVal = document.getElementById("consultService").value;
            const messageVal = document.getElementById("consultMessage").value;

            $.ajax({
                url: 'actions/submit_quote.php',
                type: 'POST',
                data: {
                    first_name: firstNameVal,
                    middle_name: middleNameVal,
                    last_name: lastNameVal,
                    email: emailVal,
                    service: serviceVal,
                    message: messageVal
                },
                dataType: 'json',
                success: function(response) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;

                    if (response.success) {
                        // Close modal first
                        const modalEl = document.getElementById("consultationModal");
                        if (modalEl) {
                            const modal = bootstrap.Modal.getInstance(modalEl);
                            if (modal) modal.hide();
                        }

                        // Reset form
                        consultForm.reset();

                        if (response.user_created) {
                            // Show credentials popup
                            if (typeof Swal !== "undefined") {
                                Swal.fire({
                                    title: "Quote Sent & Account Created!",
                                    html: `<p class="mb-3">We have received your quote request and created a customer account for you!</p>
                                           <div class="text-start p-3 bg-light rounded border text-secondary" style="font-family: monospace; font-size: 0.85rem; line-height: 1.6;">
                                               <strong>Login Credentials:</strong><br>
                                               Username: <span class="text-primary fw-bold">${response.username}</span><br>
                                               Password: <span class="text-danger fw-bold">${response.temp_password}</span>
                                           </div>
                                           <p class="mt-3 small text-muted">A copy of these credentials has been prepared. Click the button to copy and proceed.</p>`,
                                    icon: "success",
                                    confirmButtonText: "Copy Credentials & Close",
                                    confirmButtonColor: "#10b981"
                                }).then(() => {
                                    const text = `Username: ${response.username}\nPassword: ${response.temp_password}`;
                                    navigator.clipboard.writeText(text);
                                });
                            } else {
                                alert(`Quote sent! Your temporary account credentials are:\nUsername: ${response.username}\nPassword: ${response.temp_password}`);
                            }
                        } else {
                            // Linked to existing account
                            if (typeof Swal !== "undefined") {
                                Swal.fire({
                                    title: "Quote Submitted!",
                                    text: `Your quote request has been received and linked to your existing account (${response.username}).`,
                                    icon: "success",
                                    confirmButtonColor: "#10b981"
                                });
                            } else {
                                alert(`Quote sent and linked to your account (${response.username})!`);
                            }
                        }
                    } else {
                        // Error
                        if (typeof Swal !== "undefined") {
                            Swal.fire({
                                title: "Submission Failed",
                                text: response.message || "An error occurred during submission.",
                                icon: "error",
                                confirmButtonColor: "#ef4444"
                            });
                        } else {
                            alert(response.message || "An error occurred.");
                        }
                    }
                },
                error: function() {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    
                    if (typeof Swal !== "undefined") {
                        Swal.fire({
                            title: "Connection Error",
                            text: "Could not connect to the quote submission server. Please try again.",
                            icon: "error",
                            confirmButtonColor: "#ef4444"
                        });
                    } else {
                        alert("Connection error. Please try again.");
                    }
                }
            });
        });
    }
});
