(function () {
    "use strict";

    var consentKey = "jenckfraner_cookie_consent";
    var gtmId = "GTM-WG5XJ4F5";

    function getConsent() {
        try {
            return localStorage.getItem(consentKey);
        } catch (error) {
            return null;
        }
    }

    function setConsent(value) {
        try {
            localStorage.setItem(consentKey, value);
        } catch (error) {
            return;
        }
    }

    function loadGoogleTagManager() {
        if (window.jenckFranerGtmLoaded) {
            return;
        }

        window.jenckFranerGtmLoaded = true;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            "gtm.start": new Date().getTime(),
            event: "gtm.js"
        });

        var firstScript = document.getElementsByTagName("script")[0];
        var tag = document.createElement("script");
        tag.async = true;
        tag.src = "https://www.googletagmanager.com/gtm.js?id=" + gtmId;
        firstScript.parentNode.insertBefore(tag, firstScript);
    }

    function getBanner() {
        var banner = document.getElementById("cookie-consent");

        if (banner && banner.parentNode !== document.body) {
            document.body.appendChild(banner);
        }

        return banner;
    }

    function showBanner() {
        var banner = getBanner();
        if (banner) {
            banner.removeAttribute("hidden");
        }
    }

    function hideBanner() {
        var banner = getBanner();
        if (banner) {
            banner.setAttribute("hidden", "hidden");
        }
    }

    function applyConsent(value) {
        if (value === "accepted") {
            loadGoogleTagManager();
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        getBanner();

        var consent = getConsent();

        if (consent) {
            applyConsent(consent);
            hideBanner();
        } else {
            showBanner();
        }

        document.querySelectorAll("[data-cookie-choice]").forEach(function (button) {
            button.addEventListener("click", function () {
                var choice = button.getAttribute("data-cookie-choice") === "accept" ? "accepted" : "rejected";
                setConsent(choice);
                applyConsent(choice);
                hideBanner();
            });
        });

        document.querySelectorAll(".js-cookie-settings").forEach(function (link) {
            link.addEventListener("click", function (event) {
                event.preventDefault();
                showBanner();
            });
        });
    });
}());
