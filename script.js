/* =========================================================
   AGRITECH DRIVER DASHBOARD
   SCRIPT.JS
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
       GLOBAL ELEMENTS
       ===================================================== */

    const body = document.body;

    const sidebar = document.querySelector(".sidebar");
    const sidebarOverlay = document.querySelector(".sidebar-overlay");
    const menuButton = document.querySelector(".menu-button");

    const notificationButton =
        document.querySelector(".notification-button");

    const notificationPanel =
        document.querySelector(".notification-panel");

    const profileButton =
        document.querySelector(".profile-button");

    const profileDropdown =
        document.querySelector(".profile-dropdown");


    /* =====================================================
       MOBILE SIDEBAR
       ===================================================== */

    function openSidebar() {

        if (!sidebar) return;

        sidebar.classList.add("open");

        if (sidebarOverlay) {
            sidebarOverlay.classList.add("active");
        }

        body.classList.add("modal-open");
    }


    function closeSidebar() {

        if (!sidebar) return;

        sidebar.classList.remove("open");

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove("active");
        }

        body.classList.remove("modal-open");
    }


    if (menuButton) {

        menuButton.addEventListener("click", (event) => {

            event.stopPropagation();

            if (sidebar.classList.contains("open")) {
                closeSidebar();
            } else {
                openSidebar();
            }

        });

    }


    if (sidebarOverlay) {

        sidebarOverlay.addEventListener("click", () => {
            closeSidebar();
        });

    }


    /* =====================================================
       SIDEBAR NAVIGATION
       ===================================================== */

    const navigationLinks =
        document.querySelectorAll(".navigation-link");


    navigationLinks.forEach((link) => {

        link.addEventListener("click", function (event) {

            const parent = this.closest(".navigation-item");

            if (!parent) return;

            navigationLinks.forEach((otherLink) => {

                const otherParent =
                    otherLink.closest(".navigation-item");

                if (otherParent) {
                    otherParent.classList.remove("active");
                }

            });


            parent.classList.add("active");

            const pageName =
                this.dataset.label ||
                this.querySelector("span")?.textContent?.trim();

            const targetId = this.dataset.navTarget || this.getAttribute("href");
            const targetSection = targetId ? document.getElementById(targetId.replace('#', '')) : null;
            const dashboardPanel = document.getElementById("dashboard");

            document.querySelectorAll(".nav-panel").forEach((panel) => {
                panel.classList.remove("active");
            });

            if (dashboardPanel) {
                dashboardPanel.classList.toggle("visible", targetId === "dashboard" || targetId === "#dashboard");
            }

            if (targetSection && targetSection.classList.contains("nav-panel")) {
                targetSection.classList.add("active");
                targetSection.scrollIntoView({ behavior: "smooth", block: "start" });
            } else if (targetSection && targetId !== "dashboard" && targetId !== "#dashboard") {
                targetSection.scrollIntoView({ behavior: "smooth", block: "start" });
            } else if (dashboardPanel) {
                dashboardPanel.scrollIntoView({ behavior: "smooth", block: "start" });
            }

            if (pageName && pageName !== "Driver Dashboard") {

                showToast(
                    `${pageName} selected`,
                    `The ${pageName.toLowerCase()} section is ready.`,
                    "success"
                );

            }


            if (window.innerWidth <= 850) {
                closeSidebar();
            }

        });

    });


    /* =====================================================
       NOTIFICATION PANEL
       ===================================================== */

    if (notificationButton) {

        notificationButton.addEventListener("click", (event) => {

            event.stopPropagation();

            notificationPanel?.classList.toggle("active");

            profileDropdown?.classList.remove("active");

        });

    }


    /* =====================================================
       PROFILE DROPDOWN
       ===================================================== */

    if (profileButton) {

        profileButton.addEventListener("click", (event) => {

            event.stopPropagation();

            profileDropdown?.classList.toggle("active");

            notificationPanel?.classList.remove("active");

        });

    }


    /* =====================================================
       CLOSE DROPDOWNS
       ===================================================== */

    document.addEventListener("click", (event) => {

        if (
            notificationPanel &&
            !notificationPanel.contains(event.target) &&
            !notificationButton?.contains(event.target)
        ) {
            notificationPanel.classList.remove("active");
        }


        if (
            profileDropdown &&
            !profileDropdown.contains(event.target) &&
            !profileButton?.contains(event.target)
        ) {
            profileDropdown.classList.remove("active");
        }

    });


    /* =====================================================
       MARK NOTIFICATIONS AS READ
       ===================================================== */

    const markNotificationsButton =
        document.querySelector(".mark-notifications");


    if (markNotificationsButton) {

        markNotificationsButton.addEventListener("click", () => {

            const unreadNotifications =
                document.querySelectorAll(
                    ".notification-item.unread"
                );


            unreadNotifications.forEach((notification) => {
                notification.classList.remove("unread");
            });


            const notificationBadge =
                document.querySelector(".notification-badge");


            if (notificationBadge) {
                notificationBadge.textContent = "0";
                notificationBadge.style.display = "none";
            }


            showToast(
                "Notifications cleared",
                "All notifications have been marked as read.",
                "success"
            );

        });

    }


    /* =====================================================
       DELIVERY DATA
       ===================================================== */

    const deliveryData = {

        1: {
            title: "Fresh Maize Delivery",
            category: "FARM PRODUCE",
            status: "En Route",
            pickup: "Green Valley Farm",
            destination: "Central Market",
            distance: "18.6 km",
            time: "35 mins",
            weight: "1,250 kg",
            customer: "Central Market Ltd.",
            vehicle: "Toyota Hilux",
            payment: "$245"
        },


        2: {
            title: "Vegetable Crates",
            category: "FRESH PRODUCE",
            status: "Pending",
            pickup: "Sunrise Agricultural Farm",
            destination: "Douala Fresh Foods",
            distance: "24.2 km",
            time: "48 mins",
            weight: "780 kg",
            customer: "Douala Fresh Foods",
            vehicle: "Isuzu Truck",
            payment: "$310"
        },


        3: {
            title: "Fertilizer Supply",
            category: "AGRICULTURAL SUPPLY",
            status: "Scheduled",
            pickup: "AgriSupply Warehouse",
            destination: "North Farm Estate",
            distance: "31.8 km",
            time: "1 hr 05 mins",
            weight: "1,800 kg",
            customer: "North Farm Estate",
            vehicle: "Mitsubishi Canter",
            payment: "$420"
        }

    };


    /* =====================================================
       DELIVERY DETAILS MODAL
       ===================================================== */

    const deliveryModal =
        document.querySelector("#deliveryDetailsModal");


    const deliveryDetailsContainer =
        document.querySelector("#deliveryDetails");


    const deliveryButtons =
        document.querySelectorAll(".view-delivery");


    function openDeliveryModal(deliveryId) {

        if (!deliveryModal) return;


        const delivery =
            deliveryData[deliveryId];


        if (!delivery) return;


        if (deliveryDetailsContainer) {

            deliveryDetailsContainer.innerHTML = `

                <div class="delivery-details-grid">

                    <div class="detail-item">
                        <span>Delivery</span>
                        <strong>${delivery.title}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Status</span>
                        <strong>${delivery.status}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Pickup</span>
                        <strong>${delivery.pickup}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Destination</span>
                        <strong>${delivery.destination}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Distance</span>
                        <strong>${delivery.distance}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Estimated Time</span>
                        <strong>${delivery.time}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Package Weight</span>
                        <strong>${delivery.weight}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Customer</span>
                        <strong>${delivery.customer}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Vehicle</span>
                        <strong>${delivery.vehicle}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Delivery Payment</span>
                        <strong>${delivery.payment}</strong>
                    </div>

                </div>

            `;

        }


        openModal(deliveryModal);

    }


    deliveryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const deliveryId =
                button.dataset.delivery;

            openDeliveryModal(deliveryId);

        });

    });


    /* =====================================================
       GENERIC MODAL SYSTEM
       ===================================================== */

    function openModal(modal) {

        if (!modal) return;

        modal.classList.add("active");

        body.classList.add("modal-open");

    }


    function closeModal(modal) {

        if (!modal) return;

        modal.classList.remove("active");

        body.classList.remove("modal-open");

    }


    const closeModalButtons =
        document.querySelectorAll(".modal-close");


    closeModalButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const modal =
                button.closest(".modal-overlay");

            closeModal(modal);

        });

    });


    /* =====================================================
       CLOSE MODAL WHEN CLICKING OUTSIDE
       ===================================================== */

    document.querySelectorAll(".modal-overlay")
        .forEach((overlay) => {

            overlay.addEventListener("click", (event) => {

                if (event.target === overlay) {
                    closeModal(overlay);
                }

            });

        });


    /* =====================================================
       ESCAPE KEY
       ===================================================== */

    document.addEventListener("keydown", (event) => {

        if (event.key !== "Escape") return;


        document.querySelectorAll(".modal-overlay.active")
            .forEach((modal) => {

                closeModal(modal);

            });


        closeSidebar();

        notificationPanel?.classList.remove("active");

        profileDropdown?.classList.remove("active");

    });


    /* =====================================================
       SUPPORT MODAL
       ===================================================== */

    const supportButtons =
        document.querySelectorAll(".support-button");


    const supportModal =
        document.querySelector("#supportModal");


    supportButtons.forEach((button) => {

        button.addEventListener("click", () => {

            openModal(supportModal);

        });

    });


    /* =====================================================
       SUPPORT FORM
       ===================================================== */

    const supportForm =
        document.querySelector("#supportForm");


    const formSuccess =
        document.querySelector(".form-success");


    if (supportForm) {

        supportForm.addEventListener("submit", (event) => {

            event.preventDefault();


            const formData =
                new FormData(supportForm);


            const subject =
                formData.get("subject") || "Support request";


            if (formSuccess) {

                formSuccess.classList.add("show");

            }


            showToast(
                "Support request sent",
                `${subject} has been submitted successfully.`,
                "success"
            );


            supportForm.reset();


            setTimeout(() => {

                if (formSuccess) {
                    formSuccess.classList.remove("show");
                }

                closeModal(supportModal);

            }, 1800);

        });

    }


    /* =====================================================
       LOGOUT MODAL
       ===================================================== */

    const logoutButtons =
        document.querySelectorAll(".logout-button, .logout-link");


    const logoutModal =
        document.querySelector("#logoutModal");


    logoutButtons.forEach((button) => {

        button.addEventListener("click", (event) => {

            event.preventDefault();

            profileDropdown?.classList.remove("active");

            openModal(logoutModal);

        });

    });


    /* =====================================================
       CONFIRM LOGOUT
       ===================================================== */

    const confirmLogout =
        document.querySelector("#confirmLogout");


    if (confirmLogout) {

        confirmLogout.addEventListener("click", () => {

            closeModal(logoutModal);


            showToast(
                "Logging out",
                "Your driver session is being ended.",
                "success"
            );


            setTimeout(() => {

                console.log("Driver logged out.");

                /*
                 * Connect your real authentication system here.
                 *
                 * Example:
                 * window.location.href = "login.html";
                 */

            }, 1000);

        });

    }


    /* =====================================================
       CANCEL LOGOUT
       ===================================================== */

    const cancelLogout =
        document.querySelector("#cancelLogout");


    if (cancelLogout) {

        cancelLogout.addEventListener("click", () => {

            closeModal(logoutModal);

        });

    }


    /* =====================================================
       TOAST SYSTEM
       ===================================================== */

    function showToast(
        title,
        message,
        type = "success"
    ) {

        const toastContainer =
            document.querySelector(".toast-container");


        if (!toastContainer) return;


        const toast =
            document.createElement("div");


        toast.className =
            `toast toast-${type}`;


        toast.innerHTML = `

            <div class="toast-icon">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >

                    <path d="M20 6 9 17l-5-5"></path>

                </svg>

            </div>


            <div class="toast-content">

                <strong>${title}</strong>

                <p>${message}</p>

            </div>


            <button
                class="toast-close"
                type="button"
                aria-label="Close notification"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >

                    <line x1="18" y1="6" x2="6" y2="18"></line>

                    <line x1="6" y1="6" x2="18" y2="18"></line>

                </svg>

            </button>

        `;


        toastContainer.appendChild(toast);


        requestAnimationFrame(() => {

            toast.classList.add("show");

        });


        const closeButton =
            toast.querySelector(".toast-close");


        closeButton.addEventListener("click", () => {

            removeToast(toast);

        });


        setTimeout(() => {

            removeToast(toast);

        }, 4500);

    }


    function removeToast(toast) {

        if (!toast) return;


        toast.classList.remove("show");


        setTimeout(() => {

            toast.remove();

        }, 350);

    }


    /* =====================================================
       DELIVERY ACTION BUTTONS
       ===================================================== */

    const actionButtons =
        document.querySelectorAll("[data-action]");


    actionButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const action =
                button.dataset.action;


            switch (action) {

                case "start":

                    showToast(
                        "Delivery started",
                        "Your delivery has been marked as active.",
                        "success"
                    );

                    break;


                case "navigate":

                    showToast(
                        "Navigation started",
                        "Route navigation is being prepared.",
                        "success"
                    );

                    break;


                case "complete":

                    showToast(
                        "Delivery completed",
                        "The delivery has been marked as completed.",
                        "success"
                    );

                    break;


                case "accept":

                    showToast(
                        "Delivery accepted",
                        "The delivery has been added to your active trips.",
                        "success"
                    );

                    break;


                default:

                    showToast(
                        "Action selected",
                        "The selected action has been triggered.",
                        "success"
                    );

            }

        });

    });


    /* =====================================================
       ANIMATED STATISTICS
       ===================================================== */

    function animateNumber(element, target) {

        if (!element) return;


        const duration = 1200;

        const startTime = performance.now();


        function update(currentTime) {

            const progress =
                Math.min(
                    (currentTime - startTime) / duration,
                    1
                );


            const easedProgress =
                1 - Math.pow(1 - progress, 3);


            const currentValue =
                target * easedProgress;


            element.textContent =
                Math.round(currentValue).toLocaleString();


            if (progress < 1) {

                requestAnimationFrame(update);

            }

        }


        requestAnimationFrame(update);

    }


    const animatedNumbers =
        document.querySelectorAll("[data-count]");


    const numberObserver =
        new IntersectionObserver(
            (entries, observer) => {

                entries.forEach((entry) => {

                    if (!entry.isIntersecting) return;


                    const element =
                        entry.target;


                    const target =
                        Number(element.dataset.count);


                    if (!isNaN(target)) {

                        animateNumber(
                            element,
                            target
                        );

                    }


                    observer.unobserve(element);

                });

            },
            {
                threshold: 0.5
            }
        );


    animatedNumbers.forEach((element) => {

        numberObserver.observe(element);

    });


    /* =====================================================
       CURRENT TIME
       ===================================================== */

    function updateDashboardTime() {

        const timeElement =
            document.querySelector(".dashboard-time");


        if (!timeElement) return;


        const now =
            new Date();


        const options = {
            weekday: "long",
            month: "long",
            day: "numeric",
            year: "numeric"
        };


        timeElement.textContent =
            now.toLocaleDateString(
                "en-US",
                options
            );

    }


    updateDashboardTime();


    /* =====================================================
       LIVE TRIP TIMER
       ===================================================== */

    let tripSeconds = 35 * 60;


    function updateTripTimer() {

        const timer =
            document.querySelector(".trip-timer");


        if (!timer) return;


        if (tripSeconds <= 0) {

            timer.textContent = "Arrived";

            return;

        }


        const minutes =
            Math.floor(tripSeconds / 60);


        const seconds =
            tripSeconds % 60;


        timer.textContent =
            `${minutes}m ${String(seconds).padStart(2, "0")}s`;


        tripSeconds--;

    }


    updateTripTimer();


    setInterval(updateTripTimer, 1000);


    /* =====================================================
       LIVE TRIP STATUS
       ===================================================== */

    const tripStatusButton =
        document.querySelector(".trip-status-button");


    if (tripStatusButton) {

        tripStatusButton.addEventListener("click", () => {

            showToast(
                "Trip is active",
                "Your current delivery is being tracked.",
                "success"
            );

        });

    }


    /* =====================================================
       MAP INITIALIZATION
       ===================================================== */

    let tripMap = null;

    let driverMarker = null;


    function initializeMap() {

        const mapElement =
            document.getElementById("tripMap");


        if (!mapElement) return;


        /*
         * Leaflet must be loaded in index.html.
         */

        if (typeof L === "undefined") {

            console.warn(
                "Leaflet is not loaded. Map cannot be initialized."
            );

            return;

        }


        const pickup =
            [4.0511, 9.7679];


        const destination =
            [4.0614, 9.7866];


        const driver =
            [4.0552, 9.7780];


        tripMap =
            L.map(mapElement, {
                zoomControl: true,
                attributionControl: true
            }).setView(driver, 14);


        L.tileLayer(
            "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
            {
                maxZoom: 19,
                attribution:
                    '&copy; OpenStreetMap contributors'
            }
        ).addTo(tripMap);


        /*
         * Pickup marker
         */

        const pickupIcon =
            L.divIcon({

                className: "custom-map-marker",

                html: `
                    <div style="
                        width:32px;
                        height:32px;
                        border-radius:50%;
                        background:#008F4C;
                        border:4px solid white;
                        box-shadow:0 3px 12px rgba(0,0,0,.2);
                    "></div>
                `,

                iconSize: [32, 32],

                iconAnchor: [16, 16]

            });


        /*
         * Destination marker
         */

        const destinationIcon =
            L.divIcon({

                className: "custom-map-marker",

                html: `
                    <div style="
                        width:32px;
                        height:32px;
                        border-radius:50%;
                        background:#EF4444;
                        border:4px solid white;
                        box-shadow:0 3px 12px rgba(0,0,0,.2);
                    "></div>
                `,

                iconSize: [32, 32],

                iconAnchor: [16, 16]

            });


        /*
         * Driver marker
         */

        const driverIcon =
            L.divIcon({

                className: "driver-map-marker",

                html: `
                    <div style="
                        width:38px;
                        height:38px;
                        border-radius:50%;
                        background:#004D3A;
                        border:4px solid white;
                        box-shadow:0 4px 15px rgba(0,0,0,.25);
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        color:white;
                        font-size:17px;
                    ">
                        🚚
                    </div>
                `,

                iconSize: [38, 38],

                iconAnchor: [19, 19]

            });


        L.marker(
            pickup,
            {
                icon: pickupIcon
            }
        )
        .addTo(tripMap)
        .bindPopup(
            "<strong>Pickup</strong><br>Green Valley Farm"
        );


        L.marker(
            destination,
            {
                icon: destinationIcon
            }
        )
        .addTo(tripMap)
        .bindPopup(
            "<strong>Destination</strong><br>Central Market"
        );


        driverMarker =
            L.marker(
                driver,
                {
                    icon: driverIcon
                }
            )
            .addTo(tripMap)
            .bindPopup(
                "<strong>Your Vehicle</strong><br>Currently en route"
            );


        /*
         * Route line
         */

        L.polyline(
            [
                pickup,
                driver,
                destination
            ],
            {
                color: "#008F4C",
                weight: 5,
                opacity: 0.75,
                dashArray: "8 8"
            }
        ).addTo(tripMap);


        /*
         * Fit route to map
         */

        tripMap.fitBounds(
            [
                pickup,
                destination
            ],
            {
                padding: [30, 30]
            }
        );

    }


    initializeMap();


    /* =====================================================
       SIMULATE DRIVER MOVEMENT
       ===================================================== */

    function simulateDriverMovement() {

        if (!driverMarker) return;


        const current =
            driverMarker.getLatLng();


        const nextLat =
            current.lat + 0.00003;


        const nextLng =
            current.lng + 0.00004;


        driverMarker.setLatLng(
            [nextLat, nextLng]
        );

    }


    /*
     * Move vehicle every few seconds.
     * This is only a front-end simulation.
     */

    setInterval(
        simulateDriverMovement,
        5000
    );


    /* =====================================================
       RESIZE MAP
       ===================================================== */

    window.addEventListener("resize", () => {

        if (tripMap) {

            setTimeout(() => {

                tripMap.invalidateSize();

            }, 300);

        }

    });


    /* =====================================================
       QUICK ACTIONS
       ===================================================== */

    const quickActionButtons =
        document.querySelectorAll(".quick-action");


    quickActionButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const action =
                button.dataset.quickAction;


            if (!action) return;


            if (action === "navigation") {

                showToast(
                    "Navigation",
                    "Your current route is displayed on the map.",
                    "success"
                );

            }


            if (action === "vehicle") {

                document
                    .querySelector(".vehicle-card")
                    ?.scrollIntoView({
                        behavior: "smooth"
                    });

            }


            if (action === "support") {

                openModal(supportModal);

            }

        });

    });


    /* =====================================================
       UPDATE ONLINE STATUS
       ===================================================== */

    const onlineStatus =
        document.querySelector(".online-status");


    function updateOnlineStatus() {

        if (!onlineStatus) return;


        const isOnline =
            navigator.onLine;


        if (isOnline) {

            onlineStatus.textContent =
                "Online";

            onlineStatus.classList.remove(
                "offline"
            );

        } else {

            onlineStatus.textContent =
                "Offline";

            onlineStatus.classList.add(
                "offline"
            );

        }

    }


    window.addEventListener(
        "online",
        () => {

            updateOnlineStatus();

            showToast(
                "Connection restored",
                "You are back online.",
                "success"
            );

        }
    );


    window.addEventListener(
        "offline",
        () => {

            updateOnlineStatus();

            showToast(
                "Connection lost",
                "Some live features may be temporarily unavailable.",
                "success"
            );

        }
    );


    updateOnlineStatus();


    /* =====================================================
       BUTTON LOADING STATE
       ===================================================== */

    document
        .querySelectorAll(".primary-button")
        .forEach((button) => {

            button.addEventListener("click", function () {

                if (
                    this.dataset.noLoading === "true"
                ) {
                    return;
                }


                const originalText =
                    this.innerHTML;


                if (
                    this.dataset.action ||
                    this.classList.contains("view-delivery")
                ) {
                    return;
                }


                this.classList.add("loading");


                this.innerHTML = `

                    <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >

                        <path
                            d="M12 2v4"
                        ></path>

                        <path
                            d="M12 18v4"
                        ></path>

                        <path
                            d="m4.93 4.93 2.83 2.83"
                        ></path>

                        <path
                            d="m16.24 16.24 2.83 2.83"
                        ></path>

                        <path
                            d="M2 12h4"
                        ></path>

                        <path
                            d="M18 12h4"
                        ></path>

                    </svg>

                    Processing...

                `;


                setTimeout(() => {

                    this.innerHTML =
                        originalText;

                    this.classList.remove(
                        "loading"
                    );

                }, 900);

            });

        });


    /* =====================================================
       SMOOTH SCROLLING
       ===================================================== */

    document
        .querySelectorAll('a[href^="#"]')
        .forEach((link) => {

            link.addEventListener("click", function (event) {

                const targetId =
                    this.getAttribute("href");


                if (
                    !targetId ||
                    targetId === "#"
                ) {
                    return;
                }


                const target =
                    document.querySelector(targetId);


                if (!target) return;


                event.preventDefault();


                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            });

        });


    /* =====================================================
       PROFILE MENU ACTIONS
       ===================================================== */

    const profileMenuItems =
        document.querySelectorAll(
            ".profile-dropdown a"
        );


    profileMenuItems.forEach((item) => {

        item.addEventListener("click", () => {

            const text =
                item.textContent.trim();


            profileDropdown?.classList.remove(
                "active"
            );


            showToast(
                text,
                `${text} section selected.`,
                "success"
            );

        });

    });


    /* =====================================================
       INITIAL DASHBOARD MESSAGE
       ===================================================== */

    setTimeout(() => {

        showToast(
            "Welcome back!",
            "Your driver dashboard is ready.",
            "success"
        );

    }, 900);


    /* =====================================================
       DEBUG INFORMATION
       ===================================================== */

    console.log(
        "%cAgriTech Driver Dashboard",
        "font-size:18px;font-weight:bold;color:#008F4C;"
    );


    console.log(
        "Dashboard initialized successfully."
    );

});