// Sidebar Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const sidebar = document.querySelector('.sidebar');
    const backBtn = document.querySelector('.back-button');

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

    // Search functionality
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const navItems = document.querySelectorAll('.nav-item');

            navItems.forEach(item => {
                const navText = item.querySelector('.nav-link span').textContent.toLowerCase();
                if (navText.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = searchTerm === '' ? 'block' : 'none';
                }
            });
        });
    }

    // Mobile menu toggle (add button dynamically if needed)
    function addMobileMenuButton() {
        if (window.innerWidth <= 1024) {
            if (!document.querySelector('.mobile-menu-btn')) {
                const menuBtn = document.createElement('button');
                menuBtn.className = 'mobile-menu-btn';
                menuBtn.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                `;
                menuBtn.style.cssText = `
                    position: fixed;
                    top: 1rem;
                    left: 1rem;
                    z-index: 1001;
                    width: 40px;
                    height: 40px;
                    border: none;
                    background: #280B0F;
                    border-radius: 8px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                `;
                menuBtn.querySelector('svg').style.cssText = 'width: 24px; height: 24px;';
                document.body.appendChild(menuBtn);

                menuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });

                // Close sidebar when clicking outside
                document.addEventListener('click', function(e) {
                    if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                        sidebar.classList.remove('open');
                    }
                });
            }
        } else {
            const existingBtn = document.querySelector('.mobile-menu-btn');
            if (existingBtn) {
                existingBtn.remove();
            }
            sidebar.classList.remove('open');
        }
    }

    // Check for mobile on load and resize
    addMobileMenuButton();
    window.addEventListener('resize', addMobileMenuButton);
});
