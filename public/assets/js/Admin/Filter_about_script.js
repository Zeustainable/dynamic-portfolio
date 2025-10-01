document.addEventListener("DOMContentLoaded", function () {
    const select = document.getElementById("filter-section");
    const sections = document.querySelectorAll("#section-resume-header, #section-resume-body, #section-hobbies-interests, #section-educational-background, #section-awards-certifications");

    function toggleSections() {
        sections.forEach(section => {
            // Map dropdown values to section ids
            const map = {
                "section-resume-header": "section-resume-header",
                "section-resume-body": "section-resume-body",
                "section-hobbies-interests": "section-hobbies-interests",
                "section-educational-background": "section-educational-background",
                "section-awards-certifications": "section-awards-certifications"
            };

            section.style.display = (section.id === map[select.value]) ? "block" : "none";
        });
    }

    // Run on page load
    toggleSections();

    // Run when dropdown changes
    select.addEventListener("change", toggleSections);
});