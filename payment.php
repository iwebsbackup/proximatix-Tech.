<?php
$pageTitle = "Online Payment | Proximatix Technology";

$pageDescription = "Make secure online payments to Proximatix Technology using Razorpay, UPI QR code or direct bank transfer. Contact our team for payment assistance.";

$pageKeywords = "Proximatix online payment, Razorpay payment, UPI payment, Proximatix bank transfer, online payment";

$pageUrl = "https://proximatix.com/payment";

$pageImage = "https://proximatix.com/assets/og-payment.png";

$pageImageAlt = "Online Payment Options for Proximatix Technology";

$pageType = "website";

require __DIR__ . "/includes/header.php";
?>

<!-- PAYMENT PAGE STRUCTURED DATA -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://proximatix.com/payment#webpage",
      "url": "https://proximatix.com/payment",
      "name": "Online Payment | Proximatix Technology",
      "description": "Make secure online payments to Proximatix Technology using Razorpay, UPI QR code or direct bank transfer. Contact our team for payment assistance.",
      "isPartOf": {
        "@id": "https://proximatix.com/#website"
      },
      "about": {
        "@id": "https://proximatix.com/#organization"
      },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/og-payment.png"
      },
      "breadcrumb": {
        "@id": "https://proximatix.com/payment#breadcrumb"
      },
      "inLanguage": "en"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://proximatix.com/payment#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://proximatix.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Payment",
          "item": "https://proximatix.com/payment"
        }
      ]
    }
  ]
}
</script>

<!-- PAYMENT PAGE -->
<section class="payment-page">

    <div class="container">

        <!-- PAYMENT INTRO -->
        <div class="payment-intro">

            <span class="eyebrow">PAYMENT OPTIONS</span>

            <h1>
                Make a <span>Secure Payment</span>
            </h1>

            <p>
                Choose your preferred payment method.
                Pay online using Razorpay, scan our UPI QR code
                or make a direct bank transfer to Proximatix Technology Private Limited.
            </p>

        </div>


        <!-- RAZORPAY PAYMENT SECTION -->
        <section class="payment-card razorpay-card">

            <div class="payment-card-heading">

                <span class="payment-icon" aria-hidden="true">₹</span>

                <div>
                    <span class="payment-card-label">
                        ONLINE PAYMENT
                    </span>

                    <h2>Pay By Razorpay</h2>
                </div>

            </div>

            <p class="payment-description">
                Make a secure online payment through Razorpay.
                Click the button below to proceed with your payment.
            </p>

            <a
                href="https://razorpay.me/@proximatix"
                class="razorpay-button"
                target="_blank"
                rel="noopener noreferrer">

                Pay By Razorpay →

            </a>

            <p class="secure-note">
                Secure payment powered by Razorpay.
            </p>

        </section>


        <!-- UPI QR CODE SECTION -->
        <section class="payment-card qr-card">

            <div class="payment-card-heading">

                <span class="payment-icon" aria-hidden="true">UPI</span>

                <div>
                    <span class="payment-card-label">
                        SCAN & PAY
                    </span>

                    <h2>Pay Using UPI QR Code</h2>
                </div>

            </div>

            <p class="payment-description">
                Scan the QR code using any UPI application
                to make your payment.
            </p>

            <div class="qr-image-wrapper">
                <img
                    src="/assets/razorpay-upi-qr.png"
                    alt="Proximatix Technology Razorpay UPI Payment QR Code"
                    loading="lazy">
            </div>

            <p class="upi-apps">
                Google Pay • PhonePe • Paytm • BHIM UPI
            </p>

            <p class="secure-note">
                Please verify the recipient name before completing payment.
            </p>

        </section>


        <!-- BANK TRANSFER SECTION -->
        <section class="payment-card" aria-labelledby="bank-details-title">

            <div class="payment-card-heading">

                <span class="payment-icon" aria-hidden="true">₹</span>

                <div>
                    <span class="payment-card-label">
                        DIRECT BANK TRANSFER
                    </span>

                    <h2 id="bank-details-title">
                        Bank Account Details
                    </h2>
                </div>

            </div>

            <dl class="bank-details">

                <div class="bank-detail bank-detail-name">

                    <dt>Account name</dt>

                    <dd>
                        Proximatix Technology Private Limited
                    </dd>

                </div>


                <div class="bank-detail bank-detail-account">

                    <dt>Account number</dt>

                    <dd>

                        <span id="account-number">
                            15450200008845
                        </span>

                        <button
                            class="copy-account"
                            type="button"
                            aria-label="Copy account number"
                            data-copy-account>

                            Copy

                        </button>

                    </dd>

                </div>


                <div class="bank-detail">

                    <dt>Account type</dt>

                    <dd>Current</dd>

                </div>


                <div class="bank-detail">

                    <dt>IFSC code</dt>

                    <dd>FDRL0001545</dd>

                </div>


                <div class="bank-detail bank-detail-branch">

                    <dt>Branch</dt>

                    <dd>Dwarka, New Delhi</dd>

                </div>

            </dl>


            <p class="payment-note">

                <span aria-hidden="true">ⓘ</span>

                Please verify the account details with our team
                if you have any questions before making a payment.

            </p>

            <p
                class="copy-status"
                data-copy-status
                role="status"
                aria-live="polite">
            </p>

        </section>


        <!-- PAYMENT SUPPORT -->
        <div class="payment-help">

            <h3>Need Help With Your Payment?</h3>

            <p>
                Contact our team for payment assistance.
            </p>

            <a href="mailto:care@proximatix.com">
                care@proximatix.com
            </a>

            <span>|</span>

            <a href="tel:+919990106992">
                +91 99901 06992
            </a>

        </div>

    </div>

</section>


<!-- PAYMENT PAGE CSS -->
<style>
    .payment-page {
        padding: 76px 0 92px;
        background:
            radial-gradient(ellipse at 84% 8%, #e8f7ff 0, transparent 36%),
            linear-gradient(180deg, #fbfdff, #f3f7fd);
    }


    /* INTRO */

    .payment-intro {
        max-width: 720px;
        margin: 0 auto 34px;
        text-align: center;
    }

    .payment-intro h1 {
        margin: 14px 0 16px;
        font-size: clamp(38px, 5vw, 58px);
        letter-spacing: -2px;
    }

    .payment-intro>p {
        max-width: 600px;
        margin: 0 auto;
        color: #586783;
        font-size: 17px;
        line-height: 1.7;
    }


    /* PAYMENT CARD */

    .payment-card {
        max-width: 760px;
        margin: 25px auto;
        padding: 34px 38px 25px;
        border: 1px solid #e0e9f5;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 20px 55px rgba(20, 53, 104, .09);
    }


    /* CARD HEADING */

    .payment-card-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 25px;
        border-bottom: 1px solid #e9eef6;
    }

    .payment-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 15px;
        background: linear-gradient(135deg, #e9f8ff, #f0edff);
        color: #087eea;
        font-size: 22px;
        font-weight: 800;
    }

    .payment-card-label {
        color: #087eea;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .payment-card-heading h2 {
        margin: 2px 0 0;
        color: #091b52;
        font-size: 21px;
    }

    .payment-description {
        margin: 22px 0;
        color: #586783;
        font-size: 14px;
        line-height: 1.7;
    }


    /* RAZORPAY BUTTON */

    .razorpay-button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 54px;
        padding: 15px 22px;
        border-radius: 12px;
        background: linear-gradient(100deg, #087eea, #6415e8);
        color: #fff !important;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .25s ease;
    }

    .razorpay-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(45, 83, 220, .2);
    }

    /* QR CODE */

    .qr-card {
        text-align: center;
    }

    .qr-card .payment-card-heading {
        text-align: left;
    }

    .qr-image-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 450px;
        box-sizing: border-box;
        margin: 10px auto;
        padding: 14px;
        border: 1px solid #e3eaf4;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .07);
    }

    .qr-image-wrapper img {
        display: block;
        width: 350px;
        max-width: 100%;
        height: auto;
        object-fit: contain;
        margin: 0 auto;
    }

    .upi-apps {
        color: #162b57;
        font-size: 14px;
        font-weight: 700;
    }

    /* SECURE NOTE */

    .secure-note {
        margin: 14px 0 0;
        text-align: center;
        color: #748198;
        font-size: 12px;
    }


    /* BANK DETAILS */

    .bank-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        margin: 7px 0 0;
    }

    .bank-detail {
        min-width: 0;
        padding: 17px 12px 17px 0;
        border-bottom: 1px solid #edf1f7;
    }

    .bank-detail:nth-child(even) {
        padding-left: 20px;
        border-left: 1px solid #edf1f7;
    }

    .bank-detail-name,
    .bank-detail-account,
    .bank-detail-branch {
        grid-column: 1 / -1;
    }

    .bank-detail-name,
    .bank-detail-account,
    .bank-detail-branch {
        padding-left: 0 !important;
        border-left: 0 !important;
    }

    .bank-detail dt {
        margin-bottom: 4px;
        color: #71809a;
        font-size: 12px;
        font-weight: 600;
    }

    .bank-detail dd {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin: 0;
        color: #132855;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }


    /* COPY BUTTON */

    .copy-account {
        flex: 0 0 auto;
        padding: 7px 13px;
        border: 1px solid #dce8f7;
        border-radius: 9px;
        background: #f5f9ff;
        color: #0873d1;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .copy-account:hover {
        background: #eaf4ff;
        border-color: #b8d7f7;
    }

    .copy-account:focus-visible {
        outline: 3px solid #8ac8ff;
        outline-offset: 2px;
    }


    /* PAYMENT NOTE */

    .payment-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 22px 0 0;
        padding: 13px 15px;
        border-radius: 12px;
        background: #f4f8fe;
        color: #5d6c86;
        font-size: 12px;
    }

    .payment-note span {
        color: #087eea;
        font-size: 15px;
    }

    .copy-status {
        min-height: 18px;
        margin: 8px 0 0;
        color: #177245;
        font-size: 12px;
    }


    /* PAYMENT HELP */

    .payment-help {
        margin: 35px 0 0;
        text-align: center;
        color: #65728a;
        font-size: 14px;
    }

    .payment-help h3 {
        color: #091b52;
        font-size: 22px;
    }

    .payment-help a {
        color: #0873d1;
        font-weight: 700;
        text-decoration: none;
    }

    .payment-help a:hover {
        text-decoration: underline;
    }


    /* MOBILE RESPONSIVE */

    @media(max-width: 600px) {

        .payment-page {
            padding: 56px 0 68px;
        }

        .payment-intro {
            text-align: left;
        }

        .payment-intro>p {
            margin-left: 0;
            font-size: 15px;
        }

        .payment-card {
            padding: 25px 20px 17px;
            border-radius: 18px;
        }

        .payment-card-heading h2 {
            font-size: 19px;
        }


        .qr-image-wrapper {
            max-width: 100%;
        }

        .qr-image-wrapper img {
            width: 250px;
            max-width: 100%;
            height: auto;
        }


        .bank-detail dd {
            font-size: 14px;
        }

        .bank-detail:nth-child(even) {
            padding-left: 14px;
        }

        .payment-help {
            font-size: 13px;
            line-height: 1.8;
        }

    }
</style>


<!-- COPY ACCOUNT NUMBER SCRIPT -->
<script>
    document.querySelector('[data-copy-account]')
        ?.addEventListener('click', async function() {

            const account = document
                .getElementById('account-number')
                .textContent
                .trim();

            const status = document.querySelector('[data-copy-status]');

            try {

                await navigator.clipboard.writeText(account);

                status.textContent = 'Account number copied.';

                this.textContent = 'Copied';

                window.setTimeout(() => {

                    this.textContent = 'Copy';

                    status.textContent = '';

                }, 2200);

            } catch (error) {

                status.textContent =
                    'Copy is not available here. Please copy the account number manually.';

            }

        });
</script>


<?php require __DIR__ . "/includes/footer.php"; ?>