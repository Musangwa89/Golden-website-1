document.addEventListener("DOMContentLoaded", function () {

    // Mobile navigation
    const menuToggle = document.getElementById("menuToggle");
    const mainNav = document.getElementById("mainNav");

    if (menuToggle) {
        menuToggle.addEventListener("click", function () {
            mainNav.classList.toggle("show");
        });
    }

    // Menu search and category filter
    const searchBox = document.getElementById("searchBox");
    const categoryFilter = document.getElementById("categoryFilter");
    const menuItems = document.querySelectorAll(".menu-item");
    const noResults = document.getElementById("noResults");

    function filterMenu() {
        if (!searchBox || !categoryFilter) {
            return;
        }

        const searchText = searchBox.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        let visibleItems = 0;

        menuItems.forEach(function (item) {
            const itemName = item.getAttribute("data-name");
            const itemCategory = item.getAttribute("data-category");

            const matchesSearch = itemName.includes(searchText);
            const matchesCategory =
                selectedCategory === "all" ||
                itemCategory === selectedCategory;

            if (matchesSearch && matchesCategory) {
                item.style.display = "block";
                visibleItems++;
            } else {
                item.style.display = "none";
            }
        });

        if (noResults) {
            noResults.style.display = visibleItems === 0 ? "block" : "none";
        }
    }

    if (searchBox) {
        searchBox.addEventListener("keyup", filterMenu);
    }

    if (categoryFilter) {
        categoryFilter.addEventListener("change", filterMenu);
    }

    // Simple reservation validation
    const reservationForm = document.getElementById("reservationForm");

    if (reservationForm) {
        reservationForm.addEventListener("submit", function (event) {
            const guests = document.getElementById("guests").value;

            if (guests < 1) {
                alert("Please enter at least 1 guest.");
                event.preventDefault();
            }
        });
    }

    // Simple contact form feedback
    const contactForm = document.getElementById("contactForm");

    if (contactForm) {
        contactForm.addEventListener("submit", function () {
            alert("Your message is being submitted.");
        });
    }
});