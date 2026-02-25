/**
 * PetPals Community – Wizard JS
 *
 * Features:
 *  - Live image preview (FileReader API) for profile_photo and pet_photo
 *  - Bootstrap was-validated form validation
 *  - Auto-dismiss flash alerts after 4 seconds
 *  - Password strength meter
 *  - Confirm password match validation
 */

(function () {
    'use strict';

    // ------------------------------------------------------------------
    // Auto-dismiss flash alerts
    // ------------------------------------------------------------------
    document.querySelectorAll('.flash-alert').forEach(function (el) {
        setTimeout(function () {
            var alert = bootstrap.Alert.getOrCreateInstance(el);
            if (alert) {
                alert.close();
            }
        }, 4000);
    });

    // ------------------------------------------------------------------
    // Live image preview using FileReader API
    // ------------------------------------------------------------------
    function attachImagePreview(inputId, previewWrapperId, previewImgId) {
        var input = document.getElementById(inputId);
        var wrap  = document.getElementById(previewWrapperId);
        var img   = document.getElementById(previewImgId);
        if (!input || !wrap || !img) {
            return;
        }
        input.addEventListener('change', function () {
            var file = this.files[0];
            if (!file) {
                wrap.style.display = 'none';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                wrap.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    attachImagePreview('profile_photo', 'profile-preview-wrap', 'profile-preview-img');
    attachImagePreview('pet_photo',     'pet-preview-wrap',     'pet-preview-img');

    // ------------------------------------------------------------------
    // Password strength meter
    // ------------------------------------------------------------------
    var passwordInput = document.getElementById('password');
    var strengthBar   = document.getElementById('password-strength-bar');
    var strengthText  = document.getElementById('password-strength-text');

    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function () {
            var val      = this.value;
            var strength = 0;

            if (val.length >= 8)                        { strength++; }
            if (/[A-Z]/.test(val))                      { strength++; }
            if (/[0-9]/.test(val))                      { strength++; }
            if (/[^A-Za-z0-9]/.test(val))               { strength++; }

            var pct    = (strength / 4) * 100;
            var colors = ['#dc3545', '#fd7e14', '#ffc107', '#198754'];
            var labels = ['Weak', 'Fair', 'Good', 'Strong'];

            strengthBar.style.width      = pct + '%';
            strengthBar.style.background = colors[strength - 1] || '#dee2e6';

            if (strengthText) {
                strengthText.textContent = val.length > 0 ? labels[strength - 1] || '' : '';
                strengthText.style.color = colors[strength - 1] || '#6c757d';
            }
        });
    }

    // ------------------------------------------------------------------
    // Confirm password match validation
    // ------------------------------------------------------------------
    var confirmInput = document.getElementById('confirm_password');
    if (passwordInput && confirmInput) {
        function checkMatch() {
            if (confirmInput.value && confirmInput.value !== passwordInput.value) {
                confirmInput.setCustomValidity('Passwords do not match.');
            } else {
                confirmInput.setCustomValidity('');
            }
        }
        passwordInput.addEventListener('input', checkMatch);
        confirmInput.addEventListener('input', checkMatch);
    }

    // ------------------------------------------------------------------
    // Bootstrap was-validated form validation
    // ------------------------------------------------------------------
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

})();
