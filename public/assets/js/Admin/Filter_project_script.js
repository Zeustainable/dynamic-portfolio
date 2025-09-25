document.addEventListener("DOMContentLoaded", function () {
    const select = document.getElementById("filter-section");
    const sections = document.querySelectorAll("#section-graphic-design, #section-web-design, #section-web-development");

    function toggleSections() {
        sections.forEach(section => {
            // Map dropdown values to section ids
            const map = {
                "section-graphic-design": "section-graphic-design",
                "section-web-design": "section-web-design",
                "section-web-development": "section-web-development"
            };

            section.style.display = (section.id === map[select.value]) ? "block" : "none";
        });
    }

    // Run on page load
    toggleSections();

    // Run when dropdown changes
    select.addEventListener("change", toggleSections);
});

document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('noneFramework_detail');
    const framework_detail = document.getElementById('framework_detail');
    
    // Set initial state based on checkbox status
    function updateInputState() {
        if (checkbox.checked) {
            framework_detail.disabled = true;
            framework_detail.removeAttribute('required');
        } else {
            framework_detail.disabled = false;
            framework_detail.setAttribute('required', '');
        }
    }
    
    // Set initial state on page load
    updateInputState();
    
    // Handle checkbox changes
    checkbox.addEventListener('change', function() {
        if (this.checked) {
            framework_detail.disabled = true;
            framework_detail.removeAttribute('required');
        } else {
            framework_detail.disabled = false;
            framework_detail.setAttribute('required', '');
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('noneDatabase_detail');
    const database_detail = document.getElementById('database_detail');
    
    // Set initial state based on checkbox status
    function updateInputState() {
        if (checkbox.checked) {
            database_detail.disabled = true;
            database_detail.value = '#';
            database_detail.removeAttribute('required');
        } else {
            database_detail.disabled = false;
            database_detail.setAttribute('required', '');

            // Only reset to default if it's currently set to N/A value
            if (database_detail.value === '#') {
                database_detail.value = '#';
            }
        }
    }
    
    // Set initial state on page load
    updateInputState();
    
    // Handle checkbox changes
    checkbox.addEventListener('change', function() {
        if (this.checked) {
            database_detail.disabled = true;
            database_detail.value = '#';
            database_detail.removeAttribute('required');
        } else {
            database_detail.disabled = false;
            database_detail.value = '#';
            database_detail.setAttribute('required', '');
        }
    });
});