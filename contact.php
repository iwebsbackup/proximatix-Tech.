<?php
$pageTitle = "Contact Proximatix | Enterprise Technology Solutions";

$pageDescription = "Discuss your enterprise technology project with Proximatix. Explore custom software engineering, AI solutions, cloud modernization, automation, and digital transformation.";

$pageKeywords = "contact Proximatix, enterprise technology consulting, enterprise software development, AI consulting services, cloud modernization partner, digital transformation consulting, custom software engineering, business process automation, enterprise application development, technology solutions provider.";

$pageUrl = "https://proximatix.com/contact";
$pageImage = "https://proximatix.com/assets/og-contact.png";
$pageImageAlt = "Contact Proximatix — Let's Engineer the Solution";
$pageType = "website";

require __DIR__ . "/includes/header.php";
?>

<!-- CONTACT PAGE STRUCTURED DATA -->
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [{
                "@type": "Organization",
                "@id": "https://proximatix.com/#organization",
                "name": "Proximatix Technology",
                "url": "https://proximatix.com/",
                "telephone": "+919990106992",
                "email": "care@proximatix.com",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "3rd Floor, Shyam Plaza, E-599, Block F / Ramphal Chowk, Sector 7 Dwarka",
                    "addressLocality": "New Delhi",
                    "addressRegion": "Delhi",
                    "postalCode": "110075",
                    "addressCountry": "IN"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+919990106992",
                    "contactType": "customer service",
                    "availableLanguage": ["English", "Hindi"]
                },
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://proximatix.com/assets/proximatix-logo.png"
                }
            },
            {
                "@type": "WebSite",
                "@id": "https://proximatix.com/#website",
                "url": "https://proximatix.com/",
                "name": "Proximatix Technology",
                "publisher": {
                    "@id": "https://proximatix.com/#organization"
                },
                "inLanguage": "en"
            },
            {
                "@type": "ContactPage",
                "@id": "https://proximatix.com/contact#webpage",
                "url": "https://proximatix.com/contact",
                "name": "Contact Proximatix | Enterprise Technology Solutions",
                "description": "Contact Proximatix to discuss enterprise technology, software engineering, AI, cloud modernization and digital transformation requirements.",
                "isPartOf": {
                    "@id": "https://proximatix.com/#website"
                },
                "about": {
                    "@id": "https://proximatix.com/#organization"
                },
                "primaryImageOfPage": {
                    "@type": "ImageObject",
                    "url": "https://proximatix.com/assets/og-contact.png"
                },
                "inLanguage": "en"
            }
        ]
    }
</script>

<!-- CONTACT HERO -->
<section class="inner-hero">
    <div class="container">
        <span class="eyebrow">CONTACT PROXIMATIX</span>

        <h1>
            Have a Business Challenge?
            <span>Let's Engineer the Solution.</span>
        </h1>

        <p>
            Tell us what you're trying to achieve. We'll help you explore
            the technology, architecture and execution path.
        </p>
    </div>
</section>

<!-- CONTACT DETAILS AND FORM -->
<section class="section">
    <div class="container contact-grid">

        <!-- LEFT: COMPANY DETAILS -->
        <div>
            <span class="eyebrow">START A CONVERSATION</span>

            <h2>
                Let's Discuss Your Technology Challenge.
                <span>Contact Us</span>
            </h2>

            <p>
                Share your business challenge, product idea, modernization
                requirement or technology need. Contact our team to discuss
                your project and business requirements.
            </p>

            <!-- COMPANY -->
            <div class="contact-detail">
                <b>Proximatix Technology</b>
                <br>
                India | Global Delivery
            </div>

            <!-- MOBILE NUMBER -->
            <div class="contact-detail">
                <b>Call Us</b>
                <br>
                <a href="tel:+919990106992">+91 99901 06992</a>
            </div>

            <!-- EMAIL -->
            <div class="contact-detail">
                <b>Email Us</b>
                <br>
                <a href="mailto:care@proximatix.com">
                    care@proximatix.com
                </a>
            </div>

            <!-- WEBSITE -->
            <div class="contact-detail">
                <b>Website</b>
                <br>
                <a href="https://proximatix.com/" target="_blank" rel="noopener noreferrer">
                    www.proximatix.com ↗
                </a>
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

            <!-- FOCUS -->
            <div class="contact-detail">
                <b>Focus</b>
                <br>
                Consulting • Engineering • AI • Cloud • Enterprise • Digital Platforms
            </div>

        </div>

        <!-- RIGHT: CONTACT FORM -->
        <form
            id="contact-form"
            class="contact-form"
            action="#contact-form"
            method="post">

            <label for="contact-name">Your Name *</label>
            <input
                id="contact-name"
                required
                name="name"
                type="text"
                placeholder="Your Name"
                autocomplete="name">

            <label for="contact-email">Business Email *</label>
            <input
                id="contact-email"
                required
                type="email"
                name="email"
                placeholder="Business Email"
                autocomplete="email">

            <label for="contact-company">Company</label>
            <input
                id="contact-company"
                name="company"
                type="text"
                placeholder="Company"
                autocomplete="organization">

            <label for="contact-interest">What can we help with?</label>
            <select id="contact-interest" name="interest">
                <option value="">What can we help with?</option>
                <option>Website Design and Development</option>
                <option>Software Engineering</option>
                <option>Mobile Application Development</option>
                <option>Digital Marketing</option>
                <option>AI & Data</option>
                <option>Cloud & DevOps</option>
                <option>Enterprise Applications</option>
                <option>Digital Transformation</option>
                <option>Other</option>
            </select>

            <label for="contact-message">Tell us about your business challenge *</label>
            <textarea
                id="contact-message"
                required
                name="message"
                rows="7"
                placeholder="Tell us about your business challenge"></textarea>

            <button class="btn primary" type="submit">
                Start a Conversation →
            </button>
        </form>

    </div>


    <!-- OFFICE LOCATION MAP -->
    <!-- <div class="container">

        <div class="office-map">
            <iframe
                src="https://maps.google.com/maps?q=Proximatix%20Technology%20Pvt%20Ltd,%20Shyam%20Plaza,%20E-599,%20Block%20F,%20Palam%20Extension,%20Sector%207%20Dwarka,%20New%20Delhi%20110075&t=m&z=16&output=embed"
                width="100%"
                height="550"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>
    </div> -->


<!-- OFFICE LOCATION MAPS -->
<div class="container">

    <!-- DWARKA OFFICE MAP -->
    <h3>Dwarka Office – New Delhi</h3>

    <div class="office-map">
        <iframe
            src="https://maps.google.com/maps?q=Proximatix%20Technology%20Pvt%20Ltd,%20Shyam%20Plaza,%20E-599,%20Block%20F,%20Palam%20Extension,%20Sector%207%20Dwarka,%20New%20Delhi%20110075&t=m&z=16&output=embed"
            width="100%"
            height="550"
            style="border:0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin">
        </iframe>
    </div>
    
    <!-- NOIDA OFFICE MAP -->
    <h3>Noida Office – Sector 11</h3>

    <div class="office-map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d112178.8746313553!2d77.4020228!3d28.5219858!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce58b08d5c0b1%3A0xe1981ffbed880fab!2sProximatix%20Technology%20Pvt.%20Ltd.!5e0!3m2!1sen!2sin!4v1797589530148!5m2!1sen!2sin"
            width="100%"
            height="550"
            style="border:0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin">
        </iframe>
    </div>

</div>





</section>



<!-- CONTACT CALL TO ACTION -->
<section class="cta section">
    <div class="container cta-box">
        <span class="eyebrow">CONTACT PROXIMATIX</span>

        <h2>
            Have a Business Challenge?
            <br>
            <span>Let's Discuss Your Technology Needs.</span>
        </h2>

        <p>
            Share your business challenge, product idea, software
            development requirement or digital transformation goals
            with Proximatix. Let's explore the right technology solution
            for your business.
        </p>

        <a class="btn primary" href="#contact-form">
            Contact Us →
        </a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>