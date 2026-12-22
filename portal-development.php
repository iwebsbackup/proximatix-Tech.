<?php

/**
 * Proximatix Technology
 * Portal Development Landing Page
 */

// ================= SEO META DATA =================

$pageTitle = "Portal Development Services | Custom Web Portals | Proximatix";

$pageDescription = "Proximatix Technology offers custom portal development services for real estate, classified, matrimonial, B2B directory, NGO fundraising, education and healthcare businesses.";

$pageKeywords = "portal development company, portal development services, custom web portal development, real estate portal development, classified portal development, matrimonial portal development, B2B directory portal, NGO portal development, education portal development, hospital portal development";

$pageUrl = "https://proximatix.com/portal-development";

$pageImage = "https://proximatix.com/assets/og-portal-development.png";

$pageImageAlt = "Custom Portal Development Solutions by Proximatix Technology";

$pageType = "website";

// ================= LOAD PORTAL DATA =================

require_once __DIR__ . "/portal-data.php";

if (!isset($portalPages) || !is_array($portalPages)) {
    $portalPages = [];
}

// ================= PORTAL URL MAPPING =================

$portalUrlMap = [
    "real-estate-portal" => "portal-development/real-estate-portal-development",
    "classified-portal" => "portal-development/classified-portal-development",
    "matrimonial-portal" => "portal-development/matrimonial-portal-development",
    "b2b-directory-portal" => "portal-development/b2b-directory-portal-development",
    "ngo-fundraising-portal" => "portal-development/ngo-fundraising-portal-development",
    "education-portal" => "portal-development/education-portal-development",
    "hospital-clinic-portal" => "portal-development/hospital-clinic-portal-development"
];

// ================= PORTAL IMAGE MAPPING =================
// All images are directly inside public_html/assets/

$portalImages = [
    "real-estate-portal" => [
        "image" => "/assets/real-estate-portal.jpg",
        "alt" => "Real estate property portal development by Proximatix"
    ],
    "classified-portal" => [
        "image" => "/assets/classified-portal.jpg",
        "alt" => "Online classified portal website development"
    ],
    "matrimonial-portal" => [
        "image" => "/assets/matrimonial-portal.jpg",
        "alt" => "Matrimonial matchmaking portal development"
    ],
    "b2b-directory-portal" => [
        "image" => "/assets/b2b-directory-portal.jpg",
        "alt" => "B2B business directory portal development"
    ],
    "ngo-fundraising-portal" => [
        "image" => "/assets/ngo-fundraising-portal.jpg",
        "alt" => "NGO fundraising and donation portal development"
    ],
    "education-portal" => [
        "image" => "/assets/education-portal.jpg",
        "alt" => "Online education and e-learning portal development"
    ],
    "hospital-clinic-portal" => [
        "image" => "/assets/hospital-clinic-portal.jpg",
        "alt" => "Hospital and clinic portal development"
    ]
];

// ================= HELPER FUNCTION =================

function portalEscape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= BUILD ITEM LIST =================

$portalItems = [];
$position = 1;

foreach ($portalPages as $slug => $portal) {

    if (!is_array($portal) || empty($portal["title"])) {
        continue;
    }

    $detailUrl = $portalUrlMap[$slug] ?? $slug;

    $portalItems[] = [
        "@type" => "ListItem",
        "position" => $position++,
        "name" => $portal["title"],
        "url" => "https://proximatix.com/" . $detailUrl
    ];
}

// ================= STRUCTURED DATA =================

$offerItems = [];

foreach ($portalPages as $slug => $portal) {

    if (!is_array($portal) || empty($portal["title"])) {
        continue;
    }

    $offerItems[] = [
        "@type" => "OfferCatalog",
        "name" => $portal["title"],
        "itemListElement" => [
            [
                "@type" => "Service",
                "name" => $portal["title"],
                "description" => $portal["desc"] ?? ""
            ]
        ]
    ];
}

$structuredData = [
    "@context" => "https://schema.org",
    "@graph" => [

        [
            "@type" => "Organization",
            "@id" => "https://proximatix.com/#organization",
            "name" => "Proximatix Technology",
            "url" => "https://proximatix.com/",
            "logo" => [
                "@type" => "ImageObject",
                "url" => "https://proximatix.com/assets/logo.png"
            ]
        ],

        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],
            "about" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
            ],
            "primaryImageOfPage" => [
                "@type" => "ImageObject",
                "url" => $pageImage
            ]
        ],

        [
            "@type" => "BreadcrumbList",
            "@id" => $pageUrl . "#breadcrumb",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => "https://proximatix.com/"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Portal Development",
                    "item" => $pageUrl
                ]
            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Custom Portal Development Services",
            "serviceType" => "Web Portal Development",
            "url" => $pageUrl,
            "description" => $pageDescription,
            "provider" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "hasOfferCatalog" => [
                "@type" => "OfferCatalog",
                "name" => "Portal Development Solutions",
                "itemListElement" => $offerItems
            ]
        ],

        [
            "@type" => "ItemList",
            "@id" => $pageUrl . "#portals",
            "name" => "Portal Development Solutions",
            "numberOfItems" => count($portalItems),
            "itemListElement" => $portalItems
        ]
    ]
];

$portalSchemaJson = json_encode(
    $structuredData,
    JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
);

// ================= HEADER =================

require __DIR__ . "/includes/header.php";
?>

<script type="application/ld+json">
    <?php echo $portalSchemaJson; ?>
</script>

<style>
    .portal-page {
        --navy: #071b55;
        --blue: #075ee8;
        --cyan: #11bde5;
        --muted: #64748b;
        color: #17233d;
    }

    .portal-page * {
        box-sizing: border-box;
    }

    .portal-wrap {
        width: min(1160px, calc(100% - 40px));
        margin: auto;
    }

    /* HERO */

    .portal-hero {
        padding: 85px 0 75px;
        background:
            radial-gradient(circle at 85% 20%, #dff8ff 0, transparent 34%),
            linear-gradient(135deg, #f5f9ff, #fff 60%, #edf7ff);
    }

    .portal-hero-grid {
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        gap: 44px;
        align-items: center;
    }

    .portal-eyebrow {
        display: inline-block;
        color: var(--blue);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .portal-hero h1 {
        font-size: clamp(38px, 5vw, 62px);
        line-height: 1.08;
        color: var(--navy);
        margin: 0 0 22px;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .portal-hero h1 span {
        display: block;
        color: #0878dc;
    }

    .portal-hero p {
        font-size: 18px;
        line-height: 1.8;
        color: #53627b;
        max-width: 690px;
        margin: 0 0 26px;
    }

    .portal-actions {
        display: flex;
        gap: 13px;
        flex-wrap: wrap;
    }

    .portal-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 23px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 750;
        background: linear-gradient(100deg, #075ee8, #08a9dc);
        color: #fff;
        box-shadow: 0 8px 22px #075ee826;
        transition: .2s ease;
    }

    .portal-btn:hover {
        transform: translateY(-2px);
        color: #fff;
    }

    .portal-btn.alt {
        background: #fff;
        color: var(--blue);
        border: 1px solid #cfe0f7;
        box-shadow: none;
    }

    /* HERO CARD */

    .portal-hero-card {
        border: 1px solid #dce9fa;
        border-radius: 24px;
        background: #fff;
        padding: 28px;
        box-shadow: 0 22px 55px #0c397314;
    }

    .portal-hero-card strong {
        display: block;
        color: var(--navy);
        font-size: 21px;
        margin-bottom: 12px;
    }

    .portal-hero-card p {
        font-size: 15px;
        margin: 0;
        line-height: 1.7;
    }

    .portal-mini-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 22px;
    }

    .portal-mini {
        padding: 15px;
        border-radius: 13px;
        background: #f2f7ff;
        color: #183b75;
        font-size: 14px;
        font-weight: 700;
    }

    /* COMMON SECTION */

    .portal-section {
        padding: 76px 0;
    }

    .portal-section.soft {
        background: #f6f9fe;
    }

    .portal-heading {
        text-align: center;
        max-width: 780px;
        margin: 0 auto 38px;
    }

    .portal-heading h2 {
        font-size: clamp(28px, 3.4vw, 42px);
        line-height: 1.2;
        color: var(--navy);
        margin: 0 0 14px;
    }

    .portal-heading p {
        color: var(--muted);
        line-height: 1.8;
        margin: 0;
        font-size: 16px;
    }

    /* PORTAL IMAGE CARDS */

    .portal-card-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .portal-card {
        background: #fff;
        border: 1px solid #e2eaf5;
        border-radius: 17px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 100%;
        padding: 0;
        box-shadow: 0 8px 25px #102b5010;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .portal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 32px #102b5018;
    }


    /* PORTAL IMAGE - FULL IMAGE WITHOUT CROPPING */

    .portal-card-image {
        width: 100%;
        aspect-ratio: 15 / 15;
        overflow: hidden;
        background: #ffffff;
    }

    .portal-card-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        object-position: center;
        transition: transform .4s ease;
    }

    .portal-card:hover .portal-card-image img {
        transform: scale(1.02);
    }

    .portal-card-content {
        padding: 23px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .portal-card .num {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eaf4ff;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-weight: 850;
        margin-bottom: 15px;
    }

    .portal-card h3 {
        font-size: 20px;
        line-height: 1.4;
        color: var(--navy);
        margin: 0 0 10px;
    }

    .portal-card p {
        font-size: 14px;
        line-height: 1.75;
        color: #64748b;
        margin: 0 0 18px;
    }

    .portal-card a {
        margin-top: auto;
        color: var(--blue);
        text-decoration: none;
        font-weight: 800;
    }

    .portal-card a:hover {
        color: #063b9b;
    }

    /* CONTENT */

    .portal-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 34px;
        align-items: start;
    }

    .portal-two h2 {
        font-size: 34px;
        line-height: 1.2;
        color: var(--navy);
        margin: 0 0 15px;
    }

    .portal-two p {
        color: #5b6880;
        line-height: 1.85;
    }

    .portal-checks {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px;
        margin-top: 20px;
    }

    .portal-check {
        padding: 14px;
        background: #fff;
        border: 1px solid #e5edf8;
        border-radius: 11px;
        color: #263d61;
        font-weight: 650;
        font-size: 14px;
    }

    /* PROCESS */

    .portal-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .portal-step {
        padding: 22px;
        border-radius: 15px;
        background: #fff;
        border: 1px solid #e2eaf5;
    }

    .portal-step b {
        display: block;
        color: var(--blue);
        font-size: 13px;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .portal-step h3 {
        font-size: 18px;
        color: var(--navy);
        margin: 0 0 8px;
    }

    .portal-step p {
        font-size: 14px;
        line-height: 1.7;
        color: #64748b;
        margin: 0;
    }

    /* CTA */

    .portal-cta {
        padding: 48px;
        border-radius: 22px;
        background: linear-gradient(120deg,
                #06194d,
                #075ee8 70%,
                #08a9dc);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
    }

    .portal-cta h2 {
        font-size: 32px;
        margin: 0 0 10px;
    }

    .portal-cta p {
        margin: 0;
        color: #e1efff;
        line-height: 1.7;
    }

    .portal-cta .portal-btn {
        background: #ffcf24;
        color: #14264b;
        box-shadow: none;
        white-space: nowrap;
    }

    /* RESPONSIVE */

    @media(max-width: 850px) {

        .portal-hero-grid,
        .portal-two {
            grid-template-columns: 1fr;
        }

        .portal-card-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .portal-steps {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 560px) {
        .portal-wrap {
            width: min(100% - 28px, 1160px);
        }

        .portal-hero {
            padding: 58px 0;
        }

        .portal-section {
            padding: 54px 0;
        }

        .portal-card-grid,
        .portal-steps,
        .portal-checks {
            grid-template-columns: 1fr;
        }

        .portal-card-content {
            padding: 19px;
        }

        .portal-card-image {
            aspect-ratio: 16 / 9;
        }

        .portal-cta {
            padding: 28px;
            display: block;
        }

        .portal-cta .portal-btn {
            margin-top: 20px;
        }

        .portal-hero p {
            font-size: 16px;
        }
    }
</style>

<main class="portal-page">

    <!-- HERO SECTION -->

    <section class="portal-hero">
        <div class="portal-wrap portal-hero-grid">

            <div>
                <span class="portal-eyebrow">
                    CUSTOM PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build Powerful Digital Portals.
                    <span>Connect. Engage. Grow.</span>
                </h1>

                <p>
                    Turn your business idea into a connected digital
                    experience. Proximatix Technology plans and develops
                    custom web portals that bring users, information
                    and business workflows together on one platform.
                    Create an organized digital experience for your
                    customers, partners, members and teams with a
                    portal designed around your business requirements.
                </p>

                <div class="portal-actions">
                    <a class="portal-btn" href="/contact">
                        Discuss Your Portal
                    </a>

                    <a class="portal-btn alt" href="#portal-solutions">
                        Explore Portal Solutions
                    </a>
                </div>
            </div>

            <div class="portal-hero-card">
                <strong>
                    One platform. Purpose-built experiences.
                </strong>

                <p>
                    From listings and directories to learning,
                    fundraising and patient-facing experiences,
                    choose a portal concept that fits your audience
                    and operating model.
                </p>

                <div class="portal-mini-grid">
                    <div class="portal-mini">User-focused journeys</div>
                    <div class="portal-mini">Custom workflows</div>
                    <div class="portal-mini">Responsive interfaces</div>
                    <div class="portal-mini">Scalable architecture</div>
                </div>
            </div>

        </div>
    </section>

    <!-- PORTAL SOLUTIONS -->

    <section class="portal-section" id="portal-solutions">
        <div class="portal-wrap">

            <div class="portal-heading">
                <span class="portal-eyebrow">
                    OUR PORTAL SOLUTIONS
                </span>

                <h2>
                    Portal Development for Different Business Needs
                </h2>

                <p>
                    Explore portal concepts designed around specific
                    audiences, content structures and business workflows.
                    Select a solution to learn about its potential
                    features and use cases.
                </p>
            </div>

            <div class="portal-card-grid">

                <?php
                $i = 1;

                foreach ($portalPages as $slug => $portal):

                    if (!is_array($portal) || empty($portal["title"])) {
                        continue;
                    }

                    // Get individual portal URL
                    $detailUrl = $portalUrlMap[$slug] ?? $slug;

                    // Get matching portal image
                    $imageData = $portalImages[$slug] ?? null;

                    if (!$imageData) {
                        continue;
                    }
                ?>

                    <article class="portal-card">

                        <!-- IMAGE FIRST -->

                        <div class="portal-card-image">

                            <img
                                src="<?php echo portalEscape($imageData["image"]); ?>"
                                alt="<?php echo portalEscape($imageData["alt"]); ?>"
                                width="640"
                                height="400"
                                loading="lazy"
                                decoding="async">

                        </div>

                        <!-- CARD CONTENT -->

                        <div class="portal-card-content">

                            <div class="num">
                                <?php
                                echo str_pad(
                                    (string)$i++,
                                    2,
                                    "0",
                                    STR_PAD_LEFT
                                );
                                ?>
                            </div>

                            <h3>
                                <?php
                                echo portalEscape($portal["title"]);
                                ?>
                            </h3>

                            <p>
                                <?php
                                echo portalEscape($portal["desc"] ?? "");
                                ?>
                            </p>

                            <a href="/<?php echo portalEscape($detailUrl); ?>">
                                Explore Solution &rarr;
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- WHY PORTAL -->

    <section class="portal-section soft">
        <div class="portal-wrap portal-two">

            <div>
                <span class="portal-eyebrow">
                    BUILT AROUND YOUR WORKFLOW
                </span>

                <h2>
                    A Portal Should Fit the Way Your Business Works.
                </h2>

                <p>
                    Every portal has a different purpose. We start by
                    understanding the people who will use it, the
                    information they need and the tasks the platform
                    should support. This helps shape a practical
                    feature scope before development begins.
                </p>

                <p>
                    Whether your platform is intended for customers,
                    members, students, businesses, donors or patients,
                    the experience should be clear, accessible and
                    easy to manage.
                </p>
            </div>

            <div>
                <div class="portal-checks">

                    <div class="portal-check">
                        Role-Based User Journeys
                    </div>

                    <div class="portal-check">
                        Search and Discovery
                    </div>

                    <div class="portal-check">
                        Content and Listing Management
                    </div>

                    <div class="portal-check">
                        Enquiry and Communication Flows
                    </div>

                    <div class="portal-check">
                        Admin Management Tools
                    </div>

                    <div class="portal-check">
                        Responsive User Experience
                    </div>

                    <div class="portal-check">
                        Integration Planning
                    </div>

                    <div class="portal-check">
                        Security-Conscious Design
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="portal-section">
        <div class="portal-wrap">

            <div class="portal-heading">
                <span class="portal-eyebrow">
                    HOW WE WORK
                </span>

                <h2>
                    From Portal Idea to Launch
                </h2>

                <p>
                    A structured approach helps align the portal's
                    goals, features and user experience before it
                    goes live.
                </p>
            </div>

            <div class="portal-steps">

                <div class="portal-step">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Discuss your audience, business goals,
                        workflows and essential requirements.
                    </p>
                </div>

                <div class="portal-step">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Organize the sitemap, user journeys,
                        feature scope and technical approach.
                    </p>
                </div>

                <div class="portal-step">
                    <b>03 / BUILD</b>
                    <h3>Develop</h3>
                    <p>
                        Create the interface and portal functionality
                        based on the agreed scope.
                    </p>
                </div>

                <div class="portal-step">
                    <b>04 / LAUNCH</b>
                    <h3>Improve</h3>
                    <p>
                        Test key journeys, prepare deployment
                        and identify future enhancements.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->

    <section class="portal-section soft">
        <div class="portal-wrap">

            <div class="portal-cta">

                <div>
                    <h2>
                        Have a Portal Idea in Mind?
                    </h2>

                    <p>
                        Tell us about your audience and business
                        requirements. Let's discuss a portal
                        experience built around your goals.
                    </p>
                </div>

                <a class="portal-btn" href="/contact">
                    Get in Touch
                </a>

            </div>

        </div>
    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>