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