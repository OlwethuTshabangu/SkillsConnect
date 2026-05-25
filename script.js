// =============================================
// script.js - SkillsConnect
// =============================================

document.addEventListener("DOMContentLoaded", function () {

    // --------------------------------------------
    // SEARCH — filter service cards by title
    // --------------------------------------------
    var searchInput = document.getElementById("searchInput");
    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            filterServices();
        });
    }

    // --------------------------------------------
    // CALENDAR — build on page load
    // --------------------------------------------
    if (document.getElementById("calDays")) {
        buildCalendar(currentYear, currentMonth);
    }

});

// --------------------------------------------
// SERVICES PAGE — filter and sort functions
// --------------------------------------------
function filterServices() {
    var searchValue = "";
    var searchInput = document.getElementById("searchInput");
    if (searchInput) {
        searchValue = searchInput.value.toLowerCase();
    }

    var maxPrice    = 500;
    var priceRange  = document.getElementById("priceRange");
    if (priceRange) {
        maxPrice = parseInt(priceRange.value);
    }

    var cards = document.querySelectorAll(".service-card");

    cards.forEach(function (card) {
        var title    = card.getAttribute("data-title") || "";
        var price    = parseFloat(card.getAttribute("data-price")) || 0;
        var matchSearch = title.includes(searchValue);
        var matchPrice  = price <= maxPrice;

        if (matchSearch && matchPrice) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}

function updatePrice(value) {
    var display = document.getElementById("priceValue");
    if (display) {
        display.textContent = value >= 500 ? "R500+" : "R" + value;
    }
    filterServices();
}

function sortServices() {
    var sortVal = document.getElementById("sortSelect").value;
    var grid    = document.getElementById("servicesGrid");
    var cards   = Array.from(grid.querySelectorAll(".service-card"));

    cards.sort(function (a, b) {
        var priceA = parseFloat(a.getAttribute("data-price")) || 0;
        var priceB = parseFloat(b.getAttribute("data-price")) || 0;
        if (sortVal === "price-low")  return priceA - priceB;
        if (sortVal === "price-high") return priceB - priceA;
        return 0;
    });

    // Re-append in new order
    cards.forEach(function (card) {
        grid.appendChild(card);
    });
}

// --------------------------------------------
// BOOKING PAGE — calendar
// --------------------------------------------
var today        = new Date();
var currentMonth = today.getMonth();
var currentYear  = today.getFullYear();
var selectedDateValue = "";

function buildCalendar(year, month) {
    var monthNames = [
        "January","February","March","April","May","June",
        "July","August","September","October","November","December"
    ];

    var header = document.getElementById("calMonthYear");
    if (header) {
        header.textContent = monthNames[month] + " " + year;
    }

    var daysContainer = document.getElementById("calDays");
    if (!daysContainer) return;

    daysContainer.innerHTML = "";

    // Day of week the month starts on
    var firstDay = new Date(year, month, 1).getDay();

    // Total days in month
    var daysInMonth = new Date(year, month + 1, 0).getDate();

    // Empty cells before first day
    for (var i = 0; i < firstDay; i++) {
        var empty = document.createElement("div");
        empty.className = "cal-day empty";
        daysContainer.appendChild(empty);
    }

    // Day cells
    for (var d = 1; d <= daysInMonth; d++) {
        var dayEl   = document.createElement("div");
        var dateObj = new Date(year, month, d);
        var isPast  = dateObj < new Date(today.getFullYear(), today.getMonth(), today.getDate());
        var isToday = (d === today.getDate() && month === today.getMonth() && year === today.getFullYear());

        dayEl.className  = "cal-day";
        dayEl.textContent = d;

        if (isPast) {
            dayEl.classList.add("past");
        } else {
            if (isToday) dayEl.classList.add("today");

            // Click to select date
            (function (day) {
                dayEl.addEventListener("click", function () {
                    // Remove selected from all
                    document.querySelectorAll(".cal-day").forEach(function (el) {
                        el.classList.remove("selected");
                    });
                    this.classList.add("selected");

                    // Format as YYYY-MM-DD for the hidden input
                    var mm = String(month + 1).padStart(2, "0");
                    var dd = String(day).padStart(2, "0");
                    selectedDateValue = year + "-" + mm + "-" + dd;
                    document.getElementById("selectedDate").value = selectedDateValue;
                });
            })(d);
        }

        daysContainer.appendChild(dayEl);
    }
}

function prevMonth() {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    buildCalendar(currentYear, currentMonth);
}

function nextMonth() {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    buildCalendar(currentYear, currentMonth);
}

// Time slot selection
function selectSlot(btn, time) {
    document.querySelectorAll(".slot-btn").forEach(function (b) {
        b.classList.remove("selected");
    });
    btn.classList.add("selected");
    document.getElementById("selectedTime").value = time;
}

// Password visibility toggle
function togglePassword() {
    var pwField = document.getElementById("password");
    if (pwField) {
        pwField.type = pwField.type === "password" ? "text" : "password";
    }
}