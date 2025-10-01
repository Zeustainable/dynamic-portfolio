<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebarToggle = document.getElementById("sidebarToggle");
        const sidebarToggleTwo = document.getElementById("sidebarToggleTwo");
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("mainContent");

        const mobileSidebar = document.getElementById("mobileSidebar");
        const sidebarOverlay = document.getElementById("sidebarOverlay");

        const MOBILE_BREAKPOINT = 992; // Bootstrap lg breakpoint

        // === Toggle logic ===
        sidebarToggle.addEventListener("click", function () {
            if (window.innerWidth < MOBILE_BREAKPOINT) {
                // Mobile: slide in sidebar + overlay
                mobileSidebar.classList.toggle("active");
                sidebarOverlay.classList.toggle("active");
            } else {
                // Desktop: collapse sidebar (no overlay)
                sidebar.classList.toggle("collapsed");
                mainContent.classList.toggle("expanded");
            }
        });

        sidebarToggleTwo.addEventListener("click", function () {
            if (window.innerWidth < MOBILE_BREAKPOINT) {
                // Mobile: slide in sidebar + overlay
                mobileSidebar.classList.toggle("active");
                sidebarOverlay.classList.toggle("active");
            } else {
                // Desktop: collapse sidebar (no overlay)
                sidebar.classList.toggle("collapsed");
                mainContent.classList.toggle("expanded");
            }
        });

        // === Close mobile sidebar when overlay is clicked ===
        sidebarOverlay.addEventListener("click", function () {
            mobileSidebar.classList.remove("active");
            sidebarOverlay.classList.remove("active");
        });

        // === Highlight active nav link ===
        const navLinks = document.querySelectorAll(".nav-link:not(.dropdown-toggle)");
        navLinks.forEach(link => {
            link.addEventListener("click", function () {
                navLinks.forEach(l => l.classList.remove("active"));
                this.classList.add("active");

                // Close mobile sidebar when a link is clicked
                if (window.innerWidth < MOBILE_BREAKPOINT) {
                    mobileSidebar.classList.remove("active");
                    sidebarOverlay.classList.remove("active");
                }
            });
        });

        // === Handle resize ===
        function handleResize() {
            if (window.innerWidth >= MOBILE_BREAKPOINT) {
                // Reset mobile sidebar & overlay when switching to desktop
                mobileSidebar.classList.remove("active");
                sidebarOverlay.classList.remove("active");
            }
        }
        window.addEventListener("resize", handleResize);
    });
</script>

<!-- ========================================= JAVASCRIPT | RESUME ======================================== -->

<script type="text/javascript" src="/assets/js/Admin/Filter_about_script.js" defer></script>
<script type="text/javascript" src="/assets/js/Admin/Filter_contact_script.js" defer></script>
<script type="text/javascript" src="/assets/js/Admin/Filter_home_script.js" defer></script>
<script type="text/javascript" src="/assets/js/Admin/Filter_project_script.js" defer></script>

<script type="text/javascript" src="/assets/js/Admin/Resume_script.js" defer></script>

<!-- ====================================================================================================== -->