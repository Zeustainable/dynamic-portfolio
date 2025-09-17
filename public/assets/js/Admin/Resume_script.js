document.addEventListener("DOMContentLoaded", function () {
    const formatType = document.getElementById("format_type");

    const contentTitle = document.getElementById("content_title");
    const fromMonth = document.getElementById("from_month");
    const fromYear = document.getElementById("from_year");
    const toMonth = document.getElementById("to_month");
    const toYear = document.getElementById("to_year");

    function updateFields() {
        const value = formatType.value;

        // Reset all fields to default
        [contentTitle, fromMonth, fromYear, toMonth, toYear].forEach(field => {
            field.disabled = false;
            field.required = false;
        });

        if (value === "A") {
            // Disable and not required: content_title, from/to month, from/to year
            [contentTitle, fromMonth, fromYear, toMonth, toYear].forEach(field => {
                field.disabled = true;
                field.required = false;
                if (field.tagName === "SELECT") field.value = "#"; // reset select
                else field.value = ""; // reset input
            });
        }

        if (value === "B") {
            // Require: content_title, from/to month, from/to year
            [contentTitle, fromMonth, fromYear, toMonth, toYear].forEach(field => {
                field.disabled = false;
                field.required = true;
            });
        }

        if (value === "C") {
            // Require: from/to month, from/to year
            [fromMonth, fromYear, toMonth, toYear].forEach(field => {
                field.disabled = false;
                field.required = true;
            });

            // Disable and not required: content_title
            contentTitle.disabled = true;
            contentTitle.required = false;
            contentTitle.value = "";
        }
    }

    // Run on page load (if default selection exists)
    updateFields();

    // Run whenever format type changes
    formatType.addEventListener("change", updateFields);
});