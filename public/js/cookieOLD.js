(function () {


    document.addEventListener("DOMContentLoaded", function () {
        let modalHtml = `
        <style>
          .text-color-secondary {
              color: #3e7194;
          }
      
          .cookiestart-text-color {
              color: rgb(75 85 99 / var(--tw-text-opacity));
          }
      
          .cookiestart-modal {
              position: fixed;
              inset: 0;
              background: rgba(31, 41, 55, 0.5);
              display: none;
              align-items: center;
              justify-content: center;
              z-index: 200;
          }
      
          .cookiestart-modal-body {
              background: white;
              border-radius: 8px;
              box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
              width: 80%;
              max-width: 800px;
              max-height: 90vh;
              padding: 16px;
              position: absolute;
              top: 50%;
              left: 50%;
              transform: translate(-50%, -50%);
          }
      
          .cookiestart-header {
              display: flex;
              justify-content: space-between;
              align-items: center;
              padding: 16px;
              border-bottom: 1px solid #ddd;
              max-height: 10vh;
          }
      
          .cookiestart-top-button {
              display: grid;
              grid-template-columns: repeat(3, 1fr);
              gap: 8px;
              padding: 16px;
              max-height: 10vh;
          }
      
          .cookiestart-top-button button {
              padding: 8px;
              border-bottom: 2px solid transparent;
              cursor: pointer;
          }
      
          .cookiestart-top-button button.active {
              border-bottom: 2px solid #3e7194;
          }
      
          .cookiestart-content {
              padding: 16px;
              display: flex;
              justify-content: center;
              max-height: 50vh;
          }
      
          .cookiestart-view-container {
              display: none;
              padding: 16px;
          }
      
          .cookiestart-view-container.active {
              display: block;
          }
      
          .cookiestart-view-container .inner-content {
              display: flex;
              flex-direction: column;
              gap: 10px;
              max-height: 100%;
              overflow-y: scroll;
          }
      
          .cookiestart-footer-button {
              display: flex;
              gap: 8px;
              padding: 16px;
              max-height: 20vh;
          }
      
          .cookiestart-footer-button button {
              flex: 1;
              padding: 12px;
              border-radius: 6px;
              background: #3e7194;
              color: white;
              cursor: pointer;
              border: none;
          }
      
          .cookiestart-view-container .cookie-section {
              border-bottom: 2px solid #d1d5db;
              /* Gray-300 */
              padding: 1rem;
              width: 100%;
          }
      
          .cookiestart-view-container .cookie-header {
              display: flex;
              align-items: center;
              justify-content: space-between;
              cursor: pointer;
              width: 100%;
          }
      
          .cookiestart-view-container .cookie-title {
              display: flex;
              align-items: center;
              gap: 0.5rem;
          }
      
          .cookiestart-view-container .cookie-count {
              background-color: #d1d5db;
              /* Gray-300 */
              color: #1f2937;
              /* Gray-800 */
              font-size: 0.875rem;
              padding: 0.125rem 0.5rem;
              border-radius: 9999px;
          }
      
          .cookiestart-view-container .cookie-toggle {
              position: relative;
              display: inline-flex;
              align-items: center;
              cursor: pointer;
          }
      
          .cookiestart-view-container .cookie-toggle input {
              position: absolute;
              width: 0;
              height: 0;
              opacity: 0;
          }
      
          .cookiestart-view-container .cookie-slider {
              width: 2.5rem;
              /* 10 in Tailwind */
              height: 1.25rem;
              /* 5 in Tailwind */
              background-color: #d1d5db;
              /* Gray-300 */
              border-radius: 9999px;
              transition: background 0.3s ease;
          }
      
          .cookiestart-view-container .cookie-slider:before {
              content: "";
              position: absolute;
              top: 2px;
              left: 2px;
              width: 1rem;
              height: 1rem;
              background-color: #6b7280;
              /* Gray-500 */
              border-radius: 50%;
              transition: transform 0.3s ease, background 0.3s ease;
          }
      
          .cookiestart-view-container .cookie-toggle input:checked+.cookie-slider {
              background-color: #3e7194;
          }
      
          .cookiestart-view-container .cookie-toggle input:checked+.cookie-slider:before {
              transform: translateX(1.25rem);
              /* 5 in Tailwind */
              background-color: white;
          }
      
          .cookiestart-view-container .cookie-description {
              margin-top: 0.5rem;
              color: #4b5563;
              /* Gray-600 */
          }
      
          #cookiestart-error{
          color:red;
          padding:5px;
          font-size:18px;
          text-align:center;
          }
      </style>
      


      
                 
      <div class="cookiestart-modal">
          <div class="cookiestart-modal-body">
             <p id="cookiestart-error">  </p> 
              <div class="cookiestart-header">
                  <h2 style="font-size: 1.5rem; font-weight: bold; color: balck; margin-left: 1rem;">Cookie<span style="color: #3e7194;">Start</span>
                 </h2>
                 <h3 style="font-size: 1.125rem;">
                   cookiestart <br> 
                     <span style="color: #3e7194; font-size: 0.875rem;">by CryLemon</span>
                 </h3>
              </div>
      
              <div class="cookiestart-top-button">
                  <button data-view="cookiestart-consent" class="cookiestart-view active">
                      Consent
                  </button>
                  <button data-view="cookiestart-details" class="cookiestart-view">
                      Details
                  </button>
                  <button data-view="cookiestart-about" class="cookiestart-view">
                      About
                  </button>
              </div>
      
      
              <div class="cookiestart-content">
                  <div id="cookiestart-consent" class="cookiestart-view-container active">
                      <div class="inner-content">
                          <strong> This website uses cookies</strong>
                          <p class="cookiestart-text-color">
                              We use cookies to personalise content and ads, to provide social media features and to analyse
                              our traffic. We also share information about your use of our site with our social media,
                              advertising and analytics partners who may combine it with other information that you’ve
                              provided to them or that they’ve collected from your use of their services.
                          </p>
                      </div>
                  </div>
      
      
                  <div id="cookiestart-details" class="cookiestart-view-container hidden">
                      <div class="inner-content">
      
                          <div class="cookie-section">
                              <!-- Header with Toggle -->
                              <div class="cookie-header">
                                  <div class="cookie-title">
                                      <span class="font-semibold text-lg">Necessary</span>
                                      <span class="necessary-cookie-count">0</span>
                                  </div>
      
                                  <!-- Toggle Switch (Disabled for Necessary Cookies) -->
                                  <label class="cookie-toggle" onclick="alert('Mandatory - can not be deselected. Necessary cookies help make a website usable by enabling basic functions like page navigation and access to secure areas of the website. The website cannot function properly without these cookies.')">
                                      <input type="checkbox" checked disabled id="necessaryCheckbox"  >
                                      <div class="cookie-slider"></div>
                                  </label>
                              </div>
      
                              <!-- Description (Collapsible) -->
                              <div id="necessaryCookies" class="cookie-description">
                                  Necessary cookies help make a website usable by enabling basic functions like page
                                  navigation and
                                  access to secure areas of the website. The website cannot function properly without these
                                  cookies.
                              </div>
                          </div>


                                 <div class="cookie-section">
                              <!-- Header with Toggle -->
                              <div class="cookie-header" onclick="">
                                  <div class="cookie-title">
                                      <span class="font-semibold text-lg">Preferences</span>
                                      <span class="preferences-cookie-count">0</span>
                                  </div>
      
                                  <!-- Toggle Switch (Disabled for Necessary Cookies) -->
                                  <label class="cookie-toggle">
                                      <input type="checkbox" id="necessaryCheckbox" >
                                      <div class="cookie-slider"></div>
                                  </label>
                              </div>
      
                              <!-- Description (Collapsible) -->
                              <div id="necessaryCookies" class="cookie-description">
                                 Preference cookies enable a website to remember information that changes the way the website behaves or looks, like your preferred language or the region that you are in.
                              </div>
                          </div>

                              <div class="cookie-section">
                              <!-- Header with Toggle -->
                              <div class="cookie-header" onclick="">
                                  <div class="cookie-title">
                                      <span class="font-semibold text-lg">Statistics</span>
                                      <span class="statistics-cookie-count">0</span>
                                  </div>
      
                                  <!-- Toggle Switch (Disabled for Necessary Cookies) -->
                                  <label class="cookie-toggle">
                                      <input type="checkbox" id="necessaryCheckbox" >
                                      <div class="cookie-slider"></div>
                                  </label>
                              </div>
      
                              <!-- Description (Collapsible) -->
                              <div id="necessaryCookies" class="cookie-description">
                                 Statistic cookies help website owners to understand how visitors interact with websites by collecting and reporting information anonymously.
                              </div>
                          </div>



                          <div class="cookie-section">
                          <!-- Header with Toggle -->
                          <div class="cookie-header" onclick="">
                              <div class="cookie-title">
                                  <span class="font-semibold text-lg">Marketing</span>
                                  <span class="marketing-cookie-count">0</span>
                              </div>
  
                              <!-- Toggle Switch (Disabled for Necessary Cookies) -->
                              <label class="cookie-toggle">
                                  <input type="checkbox"  id="necessaryCheckbox" >
                                  <div class="cookie-slider"></div>
                              </label>
                          </div>
  
                          <!-- Description (Collapsible) -->
                          <div id="necessaryCookies" class="cookie-description">
                            Marketing cookies are used to track visitors across websites. The intention is to display ads that are relevant and engaging for the individual user and thereby more valuable for publishers and third party advertisers.
                          </div>
                      </div>
                      </div>
                  </div>
      
                  <div id="cookiestart-about" class="cookiestart-view-container hidden">
                      <div class="inner-content">
                          Cookies are small text files that can be used by websites to make a user's experience
                          more efficient.<br style=""><br style="">The law states that we can store
                          cookies on your device if they are strictly necessary for the operation of this site. For
                          all other types of cookies we need your permission.&nbsp;This means that cookies which are
                          categorized as necessary, are processed based on GDPR Art. 6 (1) (f). All other cookies,
                          meaning those from the categories preferences and marketing, are processed based on GDPR
                          Art. 6 (1) (a) GDPR.<br style=""><br style="">This site uses different types of
                          cookies. Some cookies are placed by third party services that appear on our pages.<br style=""><br
                              style="">
      
                      </div>
                  </div>
              </div>
      
              <div class="cookiestart-footer-button">
                  <button id="rejectCookies"  class="">
                      Deny
                  </button>
                  <button id="customizeCookies" data-view="cookiestart-details" class="cookiestart-details cookiestart-view">
                      Customize
                  </button>
                  <button id="acceptAllCookies"  class="">
                      Allow all
                  </button>
              </div>
          </div>
      </div>
      
              `;

        let scriptTag = document.querySelector("script[cookiestart-id]");
        if (!scriptTag) return;

        let scriptId = scriptTag.getAttribute("cookiestart-id");
        let baseUrl = window.location.origin;
        let cookieConsentError = null;

        // AJAX request to send ID and base URL
        fetch(`https://cookiestart.com/api/get-cookieconcent-data?id=${scriptId}&url=${baseUrl}`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
            }
            // body: JSON.stringify({ id: scriptId, url: baseUrl }),
        })
            .then((response) => response.json())
            .then((data) => {
                document.body.insertAdjacentHTML("beforeend", modalHtml);

                console.log(data);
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


                toggleSection();

            })
            .catch((error) => {
                 console.error("Error:", error.error);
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
        document.querySelector(".cookiestart-modal").style.display = "none";
    } else {
        // Show the cookie modal
        document.querySelector(".cookiestart-modal").style.display = "flex";
    }

    document
        .getElementById("acceptAllCookies")
        .addEventListener("click", function () {
            document.querySelector(".cookiestart-modal").style.display = "none";
            document.cookie =
                "cookiesAccepted=true; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT";
        });

    document
        .getElementById("rejectCookies")
        .addEventListener("click", function () {
            document.querySelector(".cookiestart-modal").style.display = "none";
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
}
