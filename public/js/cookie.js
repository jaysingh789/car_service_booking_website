(function () {
    document.addEventListener("DOMContentLoaded", function () {
        let scriptTag = document.querySelector("script[cookiestart-id]");
        if (!scriptTag) return;

        let scriptId = scriptTag.getAttribute("cookiestart-id");
        let baseUrl = window.location.origin;
        let cookieConsentError = null;

        // let apiUrl ='https://cookiestart-nbe1804.maketools.dk';
        let apiUrl = "http://127.0.0.1:8000";

        // AJAX request to send ID and base URL
        fetch(
            `${apiUrl}/api/get-cookieconcent-data?id=${scriptId}&url=${baseUrl}`,
            {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                },
                // body: JSON.stringify({ id: scriptId, url: baseUrl }),
            }
        )
            .then((response) => response.json())
            .then((data) => {
                //  document.body.insertAdjacentHTML("beforeend", modalHtml);

                document.body.insertAdjacentHTML("beforeend", data.popup_html);
                document.body.insertAdjacentHTML(
                    "beforeend",
                    data.privacy_popup_html
                );
                if (data.error) {
                    cookieConsentErrorBody =
                        document.querySelector("#cookiestart-error");
                    cookieConsentErrorBody.innerHTML = data.error;
                } else {
                    document.querySelector(
                        ".necessary-cookie-count"
                    ).innerHTML = data.necessary;
                    document.querySelector(
                        ".preferences-cookie-count"
                    ).innerHTML = data.preferences;
                    document.querySelector(
                        ".statistics-cookie-count"
                    ).innerHTML = data.statistics;
                    document.querySelector(
                        ".marketing-cookie-count"
                    ).innerHTML = data.marketing;
                }

                document
                    .getElementById("customizeCookies")
                    .addEventListener("click", function () {
                        // Collect checkbox values
                        let data = {
                            script_id: scriptId,
                            necessary: document.getElementById(
                                "sookieNecessaryCheckbox"
                            ).checked
                                ? 1
                                : 0,
                            preferences: document.getElementById(
                                "sookiePreferencesCheckbox"
                            ).checked
                                ? 1
                                : 0,
                            statistics: document.getElementById(
                                "sookieStatisticsCheckbox"
                            ).checked
                                ? 1
                                : 0,
                            marketing: document.getElementById(
                                "sookieMarketingCheckbox"
                            ).checked
                                ? 1
                                : 0,
                        };

                        console.log("Collected Data:", data);

                        // Send AJAX POST request to Laravel
                        fetch(`${apiUrl}/api/save-cookie-permission`, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify(data),
                        })
                            .then((response) => response.json())
                            .then((result) => {
                                // console.log("Server response:", result);
                                // alert("Preferences saved!");
                            })
                            .catch((error) => console.error("Error:", error));
                    });

                toggleSection();
            })
            .catch((error) => {
                // alert(error.error);
                //  document.body.insertAdjacentHTML("beforeend", error.popup_html);
                console.error("Error:", error);
                // cookieConsentError = error.error;
            });
    });
})();

function toggleSection() {
    if (
        document.cookie
            .split("; ")
            .find((row) => row.startsWith("cookiesAccepted="))
    ) {
        // Hide the cookie modal
        document.querySelector(".sookie-modal-box").style.display = "none";
    } else {
        // Show the cookie modal
        document.querySelector(".sookie-modal-box").style.display = "flex";
    }

    document
        .getElementById("sookieChangeConsent")
        .addEventListener("click", function () {
            document.querySelector(".sookie-modal-box").style.display = "flex";
            let btn = document.querySelectorAll(".toggle-sookie-privacy")[0]; // first element
            if (btn) btn.click();
        });

    document
        .getElementById("acceptAllCookies")
        .addEventListener("click", function () {
            document.querySelector(".sookie-modal-box").style.display = "none";
                document.cookie =
                    "cookiesAccepted=true; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT";
        });

    document
        .getElementById("rejectCookies")
        .addEventListener("click", function () {
            document.querySelector(".sookie-modal-box").style.display = "none";
            document.cookie =
                "cookiesAccepted=true; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT";
        });

          document
        .getElementById("customizeCookies")
        .addEventListener("click", function () {
            document.querySelector(".sookie-modal-box").style.display = "none";
            document.cookie =
                "cookiesAccepted=true; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT";
        });


    document.querySelectorAll(".cookiestart-view").forEach(function (element) {
        element.addEventListener("click", function () {
            let view = this.getAttribute("data-view");

            // Hide all view containers
            document
                .querySelectorAll(".cookiestart-view-container")
                .forEach(function (container) {
                    container.style.display = "none";
                });

            // Show the selected view
            document.getElementById(view).style.display = "block";

            // Remove border class from all buttons
            document
                .querySelectorAll(".cookiestart-view")
                .forEach(function (btn) {
                    btn.classList.remove("border-b-2");
                });

            // Add border class to clicked button
            this.classList.add("border-b-2");
        });
    });

    document.querySelectorAll(".cookiestart-view").forEach(function (button) {
        button.addEventListener("click", function () {
            document
                .querySelectorAll(".cookiestart-view")
                .forEach((btn) => btn.classList.remove("active"));
            let view = this.getAttribute("data-view");
            document
                .querySelectorAll(".cookiestart-view-container")
                .forEach((container) => container.classList.remove("active"));
            document.getElementById(view).classList.add("active");
            this.classList.add("active");
        });
    });

    let toggle = false;
    document.querySelectorAll(".toggle-sookie-privacy").forEach(function (el) {
        el.addEventListener("click", function () {
            let modal = document.querySelector(".sookie-modal-privacy");
            if (!modal) return;
            if (toggle) {
                modal.classList.remove("sookie-privacy-show");
            } else {
                modal.classList.add("sookie-privacy-show");
            }
            toggle = !toggle;
        });
    });
}
