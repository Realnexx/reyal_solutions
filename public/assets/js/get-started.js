$(document).ready(function() {
    let currentStep = 1;
    const totalSteps = 6;
    
    // Check if a service was already pre-selected
    const initialService = $('#selectedProjectType').val();
    if (initialService) {
        // Find matching option card and mark it selected
        $('.wizard-service-option-card').each(function() {
            if ($(this).attr('data-service-name').toLowerCase() === initialService.toLowerCase()) {
                $(this).addClass('selected');
            }
        });
    }

    // Toggle service card selection
    $('.wizard-service-option-card').on('click', function() {
        $('.wizard-service-option-card').removeClass('selected');
        $(this).addClass('selected');
        const serviceName = $(this).attr('data-service-name');
        $('#selectedProjectType').val(serviceName);
    });

    // Toggle feature card selection and highlight card
    $('.feature-checkbox-card').on('click', function(e) {
        const checkbox = $(this).find('input[type="checkbox"]');
        if (!$(e.target).is('input')) {
            checkbox.prop('checked', !checkbox.prop('checked'));
        }
        $(this).toggleClass('selected', checkbox.prop('checked'));

        // Toggle custom input field visibility for Other
        if (checkbox.attr('id') === 'featOther') {
            if (checkbox.prop('checked')) {
                $('#customFeatureWrapper').removeClass('d-none');
                $('#customFeatureInput').focus();
            } else {
                $('#customFeatureWrapper').addClass('d-none');
                $('#customFeatureInput').removeClass('is-invalid is-valid').val('');
                $('#err-customFeatureInput').addClass('d-none');
            }
        }
    });

    $('#customFeatureInput').on('blur', function() {
        const val = $(this).val().trim();
        if ($('#featOther').prop('checked')) {
            if (val.length === 0) {
                showFieldStatus($(this), false, '#err-customFeatureInput', 'Please specify your custom feature.');
            } else {
                showFieldStatus($(this), true, '#err-customFeatureInput', 'Custom feature specified.');
            }
        }
    });

    // Inline check status styling helper
    function showFieldStatus(element, isValid, errorDivId, message) {
        const errorDiv = $(errorDivId);
        if (isValid) {
            errorDiv.removeClass('d-none text-danger').addClass('text-success');
            errorDiv.html(`<i class="fa-solid fa-circle-check"></i> ${message}`);
            element.removeClass('is-invalid').addClass('is-valid');
        } else {
            errorDiv.removeClass('d-none text-success').addClass('text-danger');
            errorDiv.html(`<i class="fa-solid fa-circle-exclamation"></i> ${message}`);
            element.removeClass('is-valid').addClass('is-invalid');
        }
    }

    // Fullname check triggered by first, middle, or last name events
    function checkFullnameExistence() {
        const firstName = $('#wizardFirstName').val().trim();
        const middleName = $('#wizardMiddleName').val().trim();
        const lastName = $('#wizardLastName').val().trim();
        
        if (firstName && lastName) {
            $.post('actions/check_existence.php', {
                type: 'fullname',
                first_name: firstName,
                middle_name: middleName,
                last_name: lastName
            }, function(response) {
                if (response.exists) {
                    showFieldStatus($('#wizardLastName'), false, '#err-wizardLastName', response.message);
                    $('#wizardFirstName').removeClass('is-valid').addClass('is-invalid');
                    $('#wizardMiddleName').removeClass('is-valid').addClass('is-invalid');
                } else {
                    showFieldStatus($('#wizardLastName'), true, '#err-wizardLastName', response.message);
                    $('#wizardFirstName').removeClass('is-invalid').addClass('is-valid');
                    $('#wizardMiddleName').removeClass('is-invalid').addClass('is-valid');
                }
            }, 'json');
        }
    }

    $('#wizardFirstName').on('blur', function() {
        const val = $(this).val().trim();
        if (val.length === 0) {
            showFieldStatus($(this), false, '#err-wizardFirstName', 'First Name is required.');
        } else {
            showFieldStatus($(this), true, '#err-wizardFirstName', 'First Name filled.');
            checkFullnameExistence();
        }
    });

    $('#wizardMiddleName').on('blur', function() {
        checkFullnameExistence();
    });

    $('#wizardLastName').on('blur', function() {
        const val = $(this).val().trim();
        if (val.length === 0) {
            showFieldStatus($(this), false, '#err-wizardLastName', 'Last Name is required.');
        } else {
            checkFullnameExistence();
        }
    });

    $('#wizardEmail').on('blur', function() {
        const val = $(this).val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (val.length === 0) {
            showFieldStatus($(this), false, '#err-wizardEmail', 'Email Address is required.');
        } else if (!emailRegex.test(val)) {
            showFieldStatus($(this), false, '#err-wizardEmail', 'Please enter a valid email address.');
        } else {
            $.post('actions/check_existence.php', { type: 'email', value: val }, function(response) {
                showFieldStatus($('#wizardEmail'), !response.exists, '#err-wizardEmail', response.message);
            }, 'json');
        }
    });

    $('#wizardPhone').on('blur', function() {
        const val = $(this).val().trim();
        if (val.length === 0) {
            $('#err-wizardPhone').addClass('d-none');
            $(this).removeClass('is-invalid is-valid');
        } else {
            const phoneRegex = /^\d{11}$/;
            if (!phoneRegex.test(val)) {
                showFieldStatus($(this), false, '#err-wizardPhone', 'Phone number must be exactly 11 digits (numbers only).');
            } else {
                $.post('actions/check_existence.php', { type: 'phone', value: val }, function(response) {
                    showFieldStatus($('#wizardPhone'), !response.exists, '#err-wizardPhone', response.message);
                }, 'json');
            }
        }
    });



    // Navigation buttons
    $('#nextBtn').on('click', function() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                currentStep++;
                updateWizardUI();
            } else {
                submitWizardData();
            }
        }
    });

    $('#prevBtn').on('click', function() {
        if (currentStep > 1) {
            currentStep--;
            updateWizardUI();
        }
    });

    // Handle Enter key inside text inputs to prevent raw form submission
    $('#wizardForm').on('keydown', function(e) {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            e.preventDefault();
            $('#nextBtn').trigger('click');
        }
    });

    function validateStep(step) {
        if (step === 1) {
            const projectType = $('#selectedProjectType').val();
            if (!projectType) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Service Required',
                    text: 'Please select a type of project to continue.',
                    confirmButtonColor: '#0f62fe'
                });
                return false;
            }
        } else if (step === 2) {
            const details = $('#projectDetailsText').val().trim();
            if (details.length < 15) {
                Swal.fire({
                    icon: 'warning',
                    title: 'More Details Needed',
                    text: 'Please provide a project description of at least 15 characters.',
                    confirmButtonColor: '#0f62fe'
                });
                return false;
            }
        } else if (step === 3) {
            if ($('#featOther').prop('checked')) {
                const customFeat = $('#customFeatureInput').val().trim();
                if (customFeat.length === 0) {
                    showFieldStatus($('#customFeatureInput'), false, '#err-customFeatureInput', 'Please specify your custom feature.');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Custom Feature Required',
                        text: 'You selected "Other", please specify your custom feature.',
                        confirmButtonColor: '#0f62fe'
                    });
                    return false;
                }
            }
        } else if (step === 5) {
            // Check local required fields first to guarantee inline highlights show up
            const firstName = $('#wizardFirstName').val().trim();
            const lastName = $('#wizardLastName').val().trim();
            const email = $('#wizardEmail').val().trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!firstName) showFieldStatus($('#wizardFirstName'), false, '#err-wizardFirstName', 'First Name is required.');
            if (!lastName) showFieldStatus($('#wizardLastName'), false, '#err-wizardLastName', 'Last Name is required.');
            if (!email) {
                showFieldStatus($('#wizardEmail'), false, '#err-wizardEmail', 'Email Address is required.');
            } else if (!emailRegex.test(email)) {
                showFieldStatus($('#wizardEmail'), false, '#err-wizardEmail', 'Please enter a valid email address.');
            }

            const hasErrors = $('#wizardFirstName').hasClass('is-invalid') || 
                              $('#wizardLastName').hasClass('is-invalid') || 
                              $('#wizardEmail').hasClass('is-invalid') || 
                              $('#wizardPhone').hasClass('is-invalid');

            if (hasErrors) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Form Validation Error',
                    text: 'Please correct the highlighted errors before proceeding.',
                    confirmButtonColor: '#0f62fe'
                });
                return false;
            }
        }
        return true;
    }

    function alertWarning(msg) {
        Swal.fire({
            icon: 'warning',
            title: 'Required Field',
            text: msg,
            confirmButtonColor: '#0f62fe'
        });
    }

    function updateWizardUI() {
        // Show/hide sections
        $('.wizard-step-section').removeClass('active');
        $(`.wizard-step-section[data-step-content="${currentStep}"]`).addClass('active');

        // Update Stepper indicators
        $('.stepper-step').removeClass('active completed');
        $('.stepper-step').each(function() {
            const stepNum = parseInt($(this).attr('data-step'));
            if (stepNum === currentStep) {
                $(this).addClass('active');
            } else if (stepNum < currentStep) {
                $(this).addClass('completed');
                $(this).find('.step-circle').html('<i class="fa-solid fa-check"></i>');
            } else {
                $(this).find('.step-circle').text(stepNum);
            }
        });

        // Update progress bar fill width
        const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        $('#progressFill').css('width', `${progressPercentage}%`);

        // Back button visibility
        if (currentStep === 1) {
            $('#prevBtn').hide();
        } else {
            $('#prevBtn').show();
        }

        // Next/Submit button label
        if (currentStep === totalSteps) {
            $('#nextBtn').html('Submit Request <i class="fa-solid fa-paper-plane ms-1"></i>').removeClass('btn-primary').addClass('btn-success');
            populateReviewSummary();
        } else {
            $('#nextBtn').html('Continue <i class="fa-solid fa-arrow-right ms-1"></i>').removeClass('btn-success').addClass('btn-primary');
        }
        
        // Scroll back to stepper smoothly
        $('html, body').animate({
            scrollTop: $('.wizard-stepper-row').offset().top - 120
        }, 300);
    }

    function populateReviewSummary() {
        $('#revProjectType').text($('#selectedProjectType').val());
        $('#revBudget').text($('input[name="budgetRange"]:checked').val());
        $('#revTimeline').text($('input[name="timelineFrame"]:checked').val());

        // Features list compilation
        let selectedFeatures = [];
        $('.feature-checkbox-card input[type="checkbox"]:checked').each(function() {
            const val = $(this).val();
            if (val === 'Other') {
                const customVal = $('#customFeatureInput').val().trim();
                if (customVal) {
                    selectedFeatures.push('Other: ' + customVal);
                }
            } else {
                selectedFeatures.push(val);
            }
        });
        $('#revFeatures').text(selectedFeatures.length > 0 ? selectedFeatures.join(', ') : 'None selected');

        // Contact info details
        const fullName = [
            $('#wizardFirstName').val().trim(),
            $('#wizardMiddleName').val().trim(),
            $('#wizardLastName').val().trim()
        ].filter(Boolean).join(' ');

        const phone = $('#wizardPhone').val().trim() || 'N/A';
        const company = $('#wizardCompany').val().trim() || 'N/A';

        $('#revName').text(`${fullName} (${company})`);
        $('#revEmailPhone').text(`${$('#wizardEmail').val().trim()} / ${phone}`);
    }

    function submitWizardData() {
        // Collect checked features
        let selectedFeatures = [];
        $('.feature-checkbox-card input[type="checkbox"]:checked').each(function() {
            const val = $(this).val();
            if (val === 'Other') {
                const customVal = $('#customFeatureInput').val().trim();
                if (customVal) {
                    selectedFeatures.push('Other: ' + customVal);
                }
            } else {
                selectedFeatures.push(val);
            }
        });

        const projectType = $('#selectedProjectType').val();
        const details = $('#projectDetailsText').val().trim();
        const budget = $('input[name="budgetRange"]:checked').val();
        const timeline = $('input[name="timelineFrame"]:checked').val();

        // Build comprehensive outline message notes
        let projectOutline = `Interested Service: ${projectType}\n`;
        projectOutline += `Budget Range: ${budget}\n`;
        projectOutline += `Timeline Expected: ${timeline}\n`;
        projectOutline += `Features Requested: ${selectedFeatures.length > 0 ? selectedFeatures.join(', ') : 'None'}\n\n`;
        projectOutline += `Project Scope:\n${details}`;

        const customFeature = $('#featOther').prop('checked') ? $('#customFeatureInput').val().trim() : '';

        const formData = {
            first_name: $('#wizardFirstName').val().trim(),
            middle_name: $('#wizardMiddleName').val().trim(),
            last_name: $('#wizardLastName').val().trim(),
            email: $('#wizardEmail').val().trim(),
            phone: $('#wizardPhone').val().trim(),
            company: $('#wizardCompany').val().trim(),
            service: projectType,
            message: projectOutline,
            custom_feature: customFeature
        };

        Swal.fire({
            title: 'Submitting Request...',
            text: 'We are registering your project request and generating security accounts.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'actions/submit_quote.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                Swal.close();
                if (response.status === 'success') {
                    if (response.user_created) {
                        // Display account credentials for instant logins
                        Swal.fire({
                            title: 'Quote Request Submitted!',
                            html: `
                                <div class="text-start p-3 bg-light rounded border mb-3" style="font-size: 0.9rem; line-height: 1.6;">
                                    <p class="text-success fw-bold mb-2"><i class="fa-solid fa-circle-check"></i> Project lead submitted successfully!</p>
                                    <p class="mb-3 text-muted">A customer account has been created for you. Copy your temporary credentials below:</p>
                                    <div class="mb-2">
                                        <strong>Username:</strong>
                                        <div class="input-group mt-1">
                                            <input type="text" class="form-control form-control-sm bg-white" id="tempUser" value="${response.credentials.username}" readonly>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="copyCred('tempUser')"><i class="fa-regular fa-copy"></i></button>
                                        </div>
                                    </div>
                                    <div class="mb-1">
                                        <strong>Temporary Password:</strong>
                                        <div class="input-group mt-1">
                                            <input type="text" class="form-control form-control-sm bg-white" id="tempPass" value="${response.credentials.password}" readonly>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="copyCred('tempPass')"><i class="fa-regular fa-copy"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <span class="small text-danger d-block mt-2">Please copy and save these credentials. You will be redirected to the sign-in page to log in.</span>
                            `,
                            icon: 'success',
                            confirmButtonText: 'Proceed to Login <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>',
                            confirmButtonColor: '#0f62fe',
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'customer_login.php';
                            }
                        });
                    } else {
                        // Account already exists or simple submission
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'Great!',
                            confirmButtonColor: '#0f62fe',
                            allowOutsideClick: false
                        }).then(() => {
                            window.location.href = 'index.php';
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: response.message || 'An error occurred during submission.',
                        confirmButtonColor: '#dc3545'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'An error occurred connecting to the server. Please try again.',
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    }
});

// Clipboard copy helper function used inside Swal modal
function copyCred(elementId) {
    const copyText = document.getElementById(elementId);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);
    
    // Temporarily trigger tooltip-like visual confirmation
    Swal.showValidationMessage('Copied to clipboard!');
    setTimeout(() => {
        Swal.resetValidationMessage();
    }, 1500);
}
