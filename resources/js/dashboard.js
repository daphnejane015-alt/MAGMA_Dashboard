// Dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    // Sidebar Toggle Functionality
    if (sidebar && sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 1024) {
                // Mobile: toggle open/close
                sidebar.classList.toggle('open');
            } else {
                // Desktop: toggle collapsed state
                sidebar.classList.toggle('collapsed');
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024 && 
                sidebar.classList.contains('open') && 
                !sidebar.contains(e.target) && 
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    // Profile Dropdown Toggle
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.querySelector('.profile-dropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('active');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('active');
            }
        });
    }

    // Toggle sub-navigation
    const navItems = document.querySelectorAll('.nav-item');

    navItems.forEach(item => {
        const navLink = item.querySelector('.nav-link');
        const subNav = item.querySelector('.sub-nav');

        if (subNav) {
            navLink.addEventListener('click', function(e) {
                e.preventDefault();
                const isActive = item.classList.contains('active');

                // Close all other sub-navigations
                navItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });

                // Toggle current item
                item.classList.toggle('active');
            });
        }
    });

    // File Upload Functionality
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');

    if (uploadArea && fileInput) {
        // Click to browse
        uploadArea.addEventListener('click', function() {
            fileInput.click();
        });

        // Drag and drop events
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('dragover');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        });

        // File input change
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });
    }

    // Handle file selection
    function handleFile(file) {
        const validExtensions = ['.csv', '.xlsx'];
        const fileExtension = '.' + file.name.split('.').pop().toLowerCase();

        if (validExtensions.includes(fileExtension)) {
            // Update upload area to show selected file
            const uploadText = uploadArea.querySelector('.upload-text');
            const acceptedFormats = uploadArea.querySelector('.accepted-formats');

            uploadText.innerHTML = `Selected: <strong>${file.name}</strong>`;
            acceptedFormats.textContent = `Size: ${formatFileSize(file.size)}`;

            // Simulate validation (in real app, this would parse the file)
            simulateValidation(file);
        } else {
            alert('Please upload a CSV or XLSX file.');
        }
    }

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // Simulate file validation
    function simulateValidation(file) {
        const cardCounts = document.querySelectorAll('.card-count');

        // Simulate processing delay
        setTimeout(() => {
            // In a real application, this would parse the file and count records
            // For demo purposes, we'll use random numbers
            const totalRecords = Math.floor(Math.random() * 50) + 10;
            const validRecords = Math.floor(totalRecords * 0.8);
            const warnings = Math.floor(totalRecords * 0.15);
            const errors = totalRecords - validRecords - warnings;

            // Animate the numbers
            animateNumber(cardCounts[0], totalRecords);
            animateNumber(cardCounts[1], validRecords);
            animateNumber(cardCounts[2], warnings);
            animateNumber(cardCounts[3], errors);
        }, 500);
    }

    // Animate number counting
    function animateNumber(element, target) {
        let current = 0;
        const increment = target / 20;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 50);
    }

    // Download template button
    const downloadBtn = document.querySelector('.download-template-btn');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            // Create a sample CSV template
            const template = 'username,role,branch,department\njohn.doe,Manager,Main Branch,Operations\njane.smith,Staff,Branch A,Sales';
            
            const blob = new Blob([template], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'staff_template.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        });
    }

    // Handle window resize for responsive behavior
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024 && sidebar) {
            // Desktop: remove mobile open state
            sidebar.classList.remove('open');
        }
    });

    // Password Visibility Toggle (Login & Register)
    document.querySelectorAll('.password-toggle').forEach(toggleBtn => {
        toggleBtn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');

            const eyeOpen = this.querySelector('.icon-eye-open');
            const eyeClosed = this.querySelector('.icon-eye-closed');
            if (eyeOpen && eyeClosed) {
                eyeOpen.style.display = isHidden ? 'none' : 'block';
                eyeClosed.style.display = isHidden ? 'block' : 'none';
            }
        });
    });

    // Password Strength Meter (Register Page)
    const strengthBox = document.getElementById('passwordStrengthBox');
    const registerPassword = document.getElementById('password');
    if (strengthBox && registerPassword) {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const strengthBadge = document.getElementById('passwordStrengthBadge');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthWarning = document.getElementById('passwordStrengthWarning');

        const updatePasswordStrength = () => {
            const val = registerPassword.value;
            const lowerVal = val.toLowerCase();

            const emailUser = (emailInput?.value || '').split('@')[0].trim().toLowerCase();
            const nameParts = (nameInput?.value || '')
                .toLowerCase()
                .split(/\s+/)
                .filter(part => part.length >= 3);

            const containsPersonalInfo = val.length > 0 && (
                (emailUser.length >= 3 && lowerVal.includes(emailUser)) ||
                nameParts.some(part => lowerVal.includes(part))
            );

            const checks = [
                { passed: val.length >= 8, hint: 'at least 8 characters' },
                { passed: /[A-Z]/.test(val), hint: 'an uppercase letter' },
                { passed: /[a-z]/.test(val), hint: 'a lowercase letter' },
                { passed: /[0-9]/.test(val), hint: 'a number' },
                { passed: /[^A-Za-z0-9\s]/.test(val), hint: 'a special character' },
                { passed: val.length > 0 && !/\s/.test(val), hint: 'no spaces' },
                { passed: val.length > 0 && !/(.)\1\1/.test(val), hint: 'no 3+ repeated characters' },
                { passed: val.length > 0 && !containsPersonalInfo, hint: 'no name or email' },
            ];

            const metCount = checks.filter(c => c.passed).length;
            const missingHints = checks.filter(c => !c.passed).map(c => c.hint);
            const percent = (metCount / checks.length) * 100;

            strengthBar.style.width = `${percent}%`;
            strengthBar.classList.remove('medium', 'strong');
            strengthBadge.classList.remove('idle', 'weak', 'good', 'strong');
            strengthWarning.classList.remove('is-good');

            if (val.length === 0) {
                strengthBadge.textContent = 'Not Good';
                strengthBadge.classList.add('idle');
                strengthWarning.style.display = 'none';
                strengthWarning.textContent = '';
            } else if (metCount === checks.length) {
                strengthBadge.textContent = 'Strong';
                strengthBadge.classList.add('strong');
                strengthBar.classList.add('strong');
                strengthWarning.style.display = 'none';
                strengthWarning.textContent = '';
            } else if (metCount >= 5) {
                strengthBadge.textContent = 'Good';
                strengthBadge.classList.add('good');
                strengthBar.classList.add('medium');
                strengthWarning.classList.add('is-good');
                strengthWarning.textContent = `Warning: Include ${missingHints.join(', ')}.`;
                strengthWarning.style.display = 'block';
            } else {
                strengthBadge.textContent = 'Not Good';
                strengthBadge.classList.add('weak');
                strengthWarning.textContent = `Warning: Password is too weak. Include ${missingHints.join(', ')}.`;
                strengthWarning.style.display = 'block';
            }
        };

        registerPassword.addEventListener('input', updatePasswordStrength);
        nameInput?.addEventListener('input', updatePasswordStrength);
        emailInput?.addEventListener('input', updatePasswordStrength);
        updatePasswordStrength();
    }
});
