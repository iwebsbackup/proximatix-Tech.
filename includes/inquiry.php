<?php
$inquiryRecipient = "proximatix@gmail.com";

$inquiryStatus = "";
$inquiryStatusType = "";
$inquiryOld = [
    "name" => "",
    "company" => "",
    "email" => "",
    "phone" => "",
    "service" => "",
    "message" => ""
];

$inquiryServices = [
    "Website Design and Development",
    "Custom Software Development",
    "Mobile Application Development",
    "Digital Marketing",
    "CRM Development",
    "ERP Development",
    "Business Process Automation",
    "API and System Integration",
    "Other / Not Sure Yet"
];

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["proximatix_inquiry_submit"])
) {
    foreach ($inquiryOld as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $inquiryOld[$key] = trim($_POST[$key]);
        }
    }

    $name = $inquiryOld["name"];
    $company = $inquiryOld["company"];
    $email = $inquiryOld["email"];
    $phone = $inquiryOld["phone"];
    $service = $inquiryOld["service"];
    $message = $inquiryOld["message"];

    // Honeypot: bots should leave this field empty.
    $website = isset($_POST["website"]) && is_string($_POST["website"])
        ? trim($_POST["website"])
        : "";

    if ($website !== "") {
        $inquiryStatus = "Your inquiry could not be processed.";
        $inquiryStatusType = "error";
    } elseif (
        $name === "" ||
        $email === "" ||
        $service === "" ||
        $message === ""
    ) {
        $inquiryStatus = "Please complete all required fields.";
        $inquiryStatusType = "error";
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        preg_match('/[\r\n]/', $email)
    ) {
        $inquiryStatus = "Please enter a valid email address.";
        $inquiryStatusType = "error";
    } elseif (!in_array($service, $inquiryServices, true)) {
        $inquiryStatus = "Please select a valid service.";
        $inquiryStatusType = "error";
    } elseif (empty($_POST["privacy_consent"])) {
        $inquiryStatus = "Please agree to the privacy consent.";
        $inquiryStatusType = "error";
    } elseif (
        mb_strlen($name) > 120 ||
        mb_strlen($company) > 160 ||
        mb_strlen($email) > 254 ||
        mb_strlen($phone) > 40 ||
        mb_strlen($message) > 3000
    ) {
        $inquiryStatus = "Some fields exceed the allowed length.";
        $inquiryStatusType = "error";
    } elseif (
        $inquiryRecipient === "YOUR_REAL_INQUIRY_EMAIL@example.com" ||
        !filter_var($inquiryRecipient, FILTER_VALIDATE_EMAIL)
    ) {
        $inquiryStatus = "The inquiry form needs to be configured by the website administrator.";
        $inquiryStatusType = "error";
    } else {
        $subject = "New Website Inquiry - Proximatix";

        $emailBody =
            "New inquiry received through the Proximatix website\n\n" .
            "Name: " . $name . "\n" .
            "Company: " . ($company !== "" ? $company : "Not provided") . "\n" .
            "Email: " . $email . "\n" .
            "Phone: " . ($phone !== "" ? $phone : "Not provided") . "\n" .
            "Service: " . $service . "\n\n" .
            "Message:\n" . $message . "\n";

        $headers = [
            "From" => $inquiryRecipient,
            "Reply-To" => $email,
            "Content-Type" => "text/plain; charset=UTF-8",
            "X-Mailer" => "PHP"
        ];

        $sent = mail(
            $inquiryRecipient,
            $subject,
            wordwrap($emailBody, 70, "\r\n"),
            $headers
        );

        if ($sent) {
            $inquiryStatus = "Thank you! Your inquiry has been submitted. Our team will review your message.";
            $inquiryStatusType = "success";

            foreach ($inquiryOld as $key => $value) {
                $inquiryOld[$key] = "";
            }
        } else {
            $inquiryStatus = "We could not send your inquiry right now. Please try again later or use our Contact page.";
            $inquiryStatusType = "error";
        }
    }
}

$inquiryEscape = static function ($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
};
?>

<!-- COMMON PROXIMATIX INQUIRY SECTION -->
<section class="section light-section global-inquiry">
    <div class="container">

        <div class="global-inquiry-grid">

            <!-- LEFT INFORMATION PANEL -->
            <div class="global-inquiry-info">

                <span class="eyebrow">GET IN TOUCH</span>

                <h2>
                    Let's Discuss
                    <span>Your Project.</span>
                </h2>

                <p class="global-inquiry-intro">
                    Tell us about your requirements and business goals.
                    Our team can help you explore suitable technology
                    solutions and the next steps for your project.
                </p>

                <div class="global-inquiry-benefits">

                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon purple">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" />
                            </svg>
                        </div>

                        <div>
                            <h3>Clear Communication</h3>
                            <p>Share your project needs with our team.</p>
                        </div>
                    </div>

                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon blue">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="10" cy="7" r="4" />
                                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>

                        <div>
                            <h3>Project Guidance</h3>
                            <p>Discuss relevant services and requirements.</p>
                        </div>
                    </div>

                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon green">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3z" />
                                <path d="m19 14 1.5 3.5L24 19l-3.5 1.5L19 24l-1.5-3.5L14 19l3.5-1.5L19 14z" />
                            </svg>
                        </div>

                        <div>
                            <h3>Tailored Solutions</h3>
                            <p>Discuss an approach aligned with your goals.</p>
                        </div>
                    </div>

                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon orange">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>

                        <div>
                            <h3>Privacy-Conscious</h3>
                            <p>Inquiry details are used to respond to your request.</p>
                        </div>
                    </div>


                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon orange">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </div>

                        <div>
                            <h3>Call Us</h3>
                            <p>+91 99901 06992</p>
                        </div>
                    </div>

                    <div class="global-inquiry-benefit">
                        <div class="global-inquiry-icon orange">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <div>
                            <h3>Email Us</h3>
                            <p>care@proximatix.com</p>
                        </div>
                    </div>

                </div>
                    <!-- OFFICE ADDRESS -->
                    <div class="contact-detail">
                        <b>Office Address</b>
                        <br>

                        3rd Floor, Shyam Plaza, E-599,
                        Block F / Ramphal Chowk,
                        Sector 7 Dwarka,
                        New Delhi, Delhi 110075

                        <br>

                        <a
                            href="https://share.google/a3PhPD9LtXkTV9JbM"
                            target="_blank"
                            rel="noopener noreferrer">
                            Get Directions ↗
                        </a>
                    </div>

                    <!-- NOIDA OFFICE ADDRESS -->
                    <div class="contact-detail">
                        <b>Noida Office</b>
                        <br>

                        D-31, Sector - 11, Noida,
                        Uttar Pradesh - 201301

                        <br>

                        <a href="https://www.google.com/search?q=Proximatix+Technology+Pvt.+Ltd.+Noida"
                            target="_blank"
                            rel="noopener noreferrer">
                            Get Directions ↗

                        </a>
                    </div>



                    <div class="global-inquiry-note">
                        <span class="global-inquiry-note-dot"></span>
                        <span>Let's explore the right solution for your business.</span>
                    </div>

                </div>

                <!-- RIGHT INQUIRY FORM -->
                <div class="global-inquiry-form-card">

                    <div class="global-inquiry-form-heading">
                        <span class="eyebrow">PROJECT INQUIRY</span>

                        <h2>Send Us an Inquiry</h2>

                        <p>
                            Fill in the details below and tell us how we can help.
                        </p>
                    </div>

                    <?php if ($inquiryStatus !== ""): ?>
                        <div
                            class="global-inquiry-alert <?php echo $inquiryEscape($inquiryStatusType); ?>"
                            role="status"
                            aria-live="polite">
                            <?php echo $inquiryEscape($inquiryStatus); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="global-inquiry-form">

                        <!-- Honeypot anti-spam field -->
                        <div class="global-inquiry-honeypot" aria-hidden="true">
                            <label for="inquiry-website">Website</label>
                            <input
                                type="text"
                                id="inquiry-website"
                                name="website"
                                tabindex="-1"
                                autocomplete="off">
                        </div>

                        <div class="global-inquiry-fields">

                            <div class="global-inquiry-field">
                                <label for="inquiry-name">
                                    Full Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="inquiry-name"
                                    name="name"
                                    placeholder="Enter your full name"
                                    autocomplete="name"
                                    maxlength="120"
                                    value="<?php echo $inquiryEscape($inquiryOld["name"]); ?>"
                                    required>
                            </div>

                            <div class="global-inquiry-field">
                                <label for="inquiry-company">Company Name</label>

                                <input
                                    type="text"
                                    id="inquiry-company"
                                    name="company"
                                    placeholder="Enter your company name"
                                    autocomplete="organization"
                                    maxlength="160"
                                    value="<?php echo $inquiryEscape($inquiryOld["company"]); ?>">
                            </div>

                            <div class="global-inquiry-field">
                                <label for="inquiry-email">
                                    Email Address <span>*</span>
                                </label>

                                <input
                                    type="email"
                                    id="inquiry-email"
                                    name="email"
                                    placeholder="Enter your email address"
                                    autocomplete="email"
                                    maxlength="254"
                                    value="<?php echo $inquiryEscape($inquiryOld["email"]); ?>"
                                    required>
                            </div>

                            <div class="global-inquiry-field">
                                <label for="inquiry-phone">Phone Number</label>

                                <input
                                    type="tel"
                                    id="inquiry-phone"
                                    name="phone"
                                    placeholder="Enter your phone number"
                                    autocomplete="tel"
                                    maxlength="40"
                                    value="<?php echo $inquiryEscape($inquiryOld["phone"]); ?>">
                            </div>

                            <div class="global-inquiry-field full">
                                <label for="inquiry-service">
                                    Service You Are Interested In <span>*</span>
                                </label>

                                <select
                                    id="inquiry-service"
                                    name="service"
                                    required>
                                    <option value="">Select a service</option>

                                    <?php foreach ($inquiryServices as $inquiryService): ?>
                                        <option
                                            value="<?php echo $inquiryEscape($inquiryService); ?>"
                                            <?php echo $inquiryOld["service"] === $inquiryService ? "selected" : ""; ?>>
                                            <?php echo $inquiryEscape($inquiryService); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="global-inquiry-field full">
                                <label for="inquiry-message">
                                    Your Message <span>*</span>
                                </label>

                                <textarea
                                    id="inquiry-message"
                                    name="message"
                                    rows="5"
                                    maxlength="3000"
                                    placeholder="Tell us about your requirements, project idea or specific questions..."
                                    required><?php echo $inquiryEscape($inquiryOld["message"]); ?></textarea>

                                <div class="global-inquiry-message-help">
                                    Please describe your requirements in up to 3000 characters.
                                </div>
                            </div>

                        </div>

                        <label class="global-inquiry-consent">
                            <input
                                type="checkbox"
                                name="privacy_consent"
                                value="1"
                                required>

                            <span>
                                I agree to the
                                <a href="/privacy-policy" target="_blank" rel="noopener">
                                    Privacy Policy
                                </a>
                                and consent to being contacted regarding my inquiry.
                            </span>
                        </label>

                        <button
                            type="submit"
                            name="proximatix_inquiry_submit"
                            value="1"
                            class="global-inquiry-submit">
                            Submit Inquiry
                            <span aria-hidden="true">→</span>
                        </button>

                        <p class="global-inquiry-disclaimer">
                            Please do not include passwords, payment details
                            or other sensitive personal information.
                        </p>

                    </form>
                </div>

            </div>
        </div>
</section>


<style>
    /* Proximatix Inquiry Form CSS */

    /*inquiry form */

    .global-inquiry {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 0% 0%, rgba(44, 130, 255, .09), transparent 45%),
            radial-gradient(ellipse at 100% 100%, rgba(120, 58, 255, .08), transparent 45%),
            #f7faff;
    }

    .global-inquiry-grid {
        display: grid;
        grid-template-columns: minmax(0, .88fr) minmax(0, 1.12fr);
        gap: 48px;
        align-items: center;
    }

    .global-inquiry-info {
        min-width: 0;
    }

    .global-inquiry-info>h2 {
        margin: 14px 0 20px;
        color: #101c42;
        font-size: clamp(34px, 4vw, 54px);
        line-height: 1.12;
        letter-spacing: -1.8px;
    }

    .global-inquiry-info>h2 span {
        display: block;
        color: #315cf5;
        background: linear-gradient(100deg, #0878f9, #772cf4);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .global-inquiry-intro {
        max-width: 560px;
        color: #5d6984;
        font-size: 17px;
        line-height: 1.8;
        margin: 0 0 28px;
    }

    .global-inquiry-benefits {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 26px 20px;
        margin-top: 30px;
    }

    .global-inquiry-benefit {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        min-width: 0;
    }

    .global-inquiry-icon {
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
    }

    .global-inquiry-icon svg {
        width: 27px;
        height: 27px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .global-inquiry-icon.purple {
        color: #8328f5;
        background: #f0e8ff;
    }

    .global-inquiry-icon.blue {
        color: #0784f9;
        background: #e1f3ff;
    }

    .global-inquiry-icon.green {
        color: #10a979;
        background: #dcfbef;
    }

    .global-inquiry-icon.orange {
        color: #e88a1d;
        background: #fff1df;
    }

    .global-inquiry-benefit h3 {
        margin: 2px 0 6px;
        color: #142044;
        font-size: 15px;
        line-height: 1.4;
    }

    .global-inquiry-benefit p {
        margin: 0;
        color: #65718b;
        font-size: 13px;
        line-height: 1.65;
    }

    .global-inquiry-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 32px;
        color: #53617e;
        font-size: 13px;
    }

    .global-inquiry-note-dot {
        width: 9px;
        height: 9px;
        flex: 0 0 9px;
        background: #1eb980;
        border-radius: 50%;
        box-shadow: 0 0 0 5px rgba(30, 185, 128, .12);
    }

    .global-inquiry-form-card {
        min-width: 0;
        padding: clamp(24px, 3vw, 40px);
        background: rgba(255, 255, 255, .97);
        border: 1px solid #e8edf7;
        border-radius: 22px;
        box-shadow: 0 22px 65px rgba(26, 53, 105, .10);
    }

    .global-inquiry-form-heading {
        margin-bottom: 25px;
    }

    .global-inquiry-form-heading .eyebrow {
        display: inline-block;
        margin-bottom: 9px;
    }

    .global-inquiry-form-heading h2 {
        margin: 0 0 8px;
        color: #111d43;
        font-size: clamp(25px, 2.5vw, 34px);
        line-height: 1.25;
        letter-spacing: -.7px;
    }

    .global-inquiry-form-heading p {
        margin: 0;
        color: #68748d;
        font-size: 14px;
        line-height: 1.7;
    }

    .global-inquiry-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px 20px;
    }

    .global-inquiry-field {
        min-width: 0;
    }

    .global-inquiry-field.full {
        grid-column: 1 / -1;
    }

    .global-inquiry-field label {
        display: block;
        margin-bottom: 8px;
        color: #192548;
        font-size: 13px;
        font-weight: 650;
    }

    .global-inquiry-field label span {
        color: #e04455;
    }

    .global-inquiry-field input,
    .global-inquiry-field select,
    .global-inquiry-field textarea {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 13px 14px;
        border: 1px solid #dce4f0;
        border-radius: 10px;
        background: #fff;
        color: #172443;
        font: inherit;
        font-size: 13px;
        line-height: 1.5;
        box-sizing: border-box;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .global-inquiry-field input,
    .global-inquiry-field select {
        min-height: 48px;
    }

    .global-inquiry-field input::placeholder,
    .global-inquiry-field textarea::placeholder {
        color: #8792a8;
        opacity: 1;
    }

    .global-inquiry-field input:focus,
    .global-inquiry-field select:focus,
    .global-inquiry-field textarea:focus {
        outline: none;
        border-color: #5276ff;
        box-shadow: 0 0 0 3px rgba(82, 118, 255, .12);
    }

    .global-inquiry-field textarea {
        min-height: 130px;
        resize: vertical;
    }

    .global-inquiry-message-help {
        margin-top: 6px;
        color: #78839a;
        font-size: 11px;
        line-height: 1.5;
    }

    .global-inquiry-consent {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 22px 0;
        color: #596782;
        font-size: 12px;
        line-height: 1.7;
        cursor: pointer;
    }

    .global-inquiry-consent input {
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        margin-top: 2px;
        accent-color: #4b40f4;
        cursor: pointer;
    }

    .global-inquiry-consent a {
        color: #245ef5;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .global-inquiry-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        min-height: 54px;
        padding: 14px 20px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(100deg, #0878f9, #7229f3);
        box-shadow: 0 9px 22px rgba(78, 71, 242, .20);
        color: #fff;
        font-family: inherit;
        font-size: 15px;
        font-weight: 650;
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .global-inquiry-submit span {
        font-size: 21px;
        line-height: 1;
        transition: transform .2s ease;
    }

    .global-inquiry-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 13px 28px rgba(78, 71, 242, .28);
    }

    .global-inquiry-submit:hover span {
        transform: translateX(4px);
    }

    .global-inquiry-submit:focus-visible {
        outline: 3px solid #9bb3ff;
        outline-offset: 3px;
    }

    .global-inquiry-disclaimer {
        margin: 14px 0 0;
        color: #8791a5;
        font-size: 11px;
        line-height: 1.6;
        text-align: center;
    }

    .global-inquiry-alert {
        margin: 0 0 20px;
        padding: 13px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
    }

    .global-inquiry-alert.success {
        color: #146c45;
        background: #e9f9f0;
        border-color: #bce9ce;
    }

    .global-inquiry-alert.error {
        color: #a12b38;
        background: #fff0f1;
        border-color: #f5c7cc;
    }

    .global-inquiry-honeypot {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        overflow: hidden !important;
        clip-path: inset(50%) !important;
        white-space: nowrap !important;
    }

    @media (max-width: 900px) {
        .global-inquiry-grid {
            grid-template-columns: 1fr;
            gap: 34px;
        }

        .global-inquiry-info>h2 {
            max-width: 650px;
        }

        .global-inquiry-intro {
            max-width: 700px;
        }
    }

    @media (max-width: 560px) {
        .global-inquiry-benefits {
            gap: 22px 12px;
        }

        .global-inquiry-benefit {
            gap: 9px;
        }

        .global-inquiry-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            border-radius: 12px;
        }

        .global-inquiry-icon svg {
            width: 22px;
            height: 22px;
        }

        .global-inquiry-benefit h3 {
            font-size: 13px;
        }

        .global-inquiry-benefit p {
            font-size: 12px;
        }

        .global-inquiry-form-card {
            padding: 22px 17px;
            border-radius: 17px;
        }

        .global-inquiry-fields {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .global-inquiry-field.full {
            grid-column: auto;
        }

        .global-inquiry-info>h2 {
            letter-spacing: -1px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .global-inquiry-submit,
        .global-inquiry-submit span {
            transition: none;
        }
    }
</style>