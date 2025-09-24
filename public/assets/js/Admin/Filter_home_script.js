document.addEventListener("DOMContentLoaded", function () {
    const select = document.getElementById("filter-section");
    const sections = document.querySelectorAll("#section-hero, #section-technical-skills, #section-tools-technologies");

    function toggleSections() {
        sections.forEach(section => {
            // Map dropdown values to section ids
            const map = {
                "section-hero": "section-hero",
                "section-technical-skills": "section-technical-skills",
                "section-tools-technologies": "section-tools-technologies"
            };

            section.style.display = (section.id === map[select.value]) ? "block" : "none";
        });
    }

    // Run on page load
    toggleSections();

    // Run when dropdown changes
    select.addEventListener("change", toggleSections);
});