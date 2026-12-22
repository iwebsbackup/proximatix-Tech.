<?php
/**
 * Proximatix Technology
 * Real Estate & Properties Portal Development
 */

// ================= SEO META DATA =================

$pageTitle = "Real Estate Portal Development Company | Property Website Solutions | Proximatix";

$pageDescription = "Build a custom real estate portal with Proximatix Technology. Get property listing, buy, sell, rent, advanced search, agent profiles and enquiry management features.";

$pageKeywords = "real estate portal development, real estate website development company, property portal development, property listing website, real estate web development, property management portal, buy sell rent website, real estate software development";

$pageUrl = "https://proximatix.com/portal-development/real-estate-portal-development";

$pageImage = "https://proximatix.com/assets/og-real-estate-portal.png";

$pageImageAlt = "Real Estate and Property Portal Development by Proximatix Technology";

$pageType = "website";

// ================= PAGE DATA =================

$realEstateImage = "/assets/real-estate-portal.jpg";

$realEstateImageAlt = "Custom real estate portal showing property listings, search and property discovery";

// ================= HELPER FUNCTION =================

function realEstateEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$realEstateFaqs = [

    [
        "question" => "What is real estate portal development?",
        "answer" => "Real estate portal development involves building a website where buyers, sellers, property agents and developers can publish, discover and manage property listings and enquiries."
    ],

    [
        "question" => "What features can a real estate portal include?",
        "answer" => "A real estate portal can include property listings, advanced search filters, property details, agent profiles, enquiry forms, location-based discovery and administrative management."
    ],

    [
        "question" => "Can you develop a portal for buying, selling and renting properties?",
        "answer" => "Yes. A custom property portal can be planned to support properties for sale, rental listings and property discovery based on the required business workflow."
    ],

    [
        "question" => "Can property agents and owners manage their listings?",
        "answer" => "The portal can be designed with separate user roles and listing management workflows so property owners, agents and administrators can manage relevant information."
    ],

    [
        "question" => "Will the real estate portal work on mobile devices?",
        "answer" => "The portal interface can be developed responsively so users can browse property listings and interact with important features on mobile phones, tablets and desktops."
    ],

    [
        "question" => "Can the portal be customized for my real estate business?",
        "answer" => "Yes. Features, user roles, property categories, enquiry workflows and portal functionality can be planned around your business requirements."
    ]

];

// ================= FAQ SCHEMA =================

$faqSchemaItems = [];

foreach ($realEstateFaqs as $faq) {

    $faqSchemaItems[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$realEstateSchema = [

    "@context" => "https://schema.org",

    "@graph" => [

        // WEBPAGE
        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "inLanguage" => "en-IN",
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],
            "about" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "primaryImageOfPage" => [
                "@id" => $pageUrl . "#primaryimage"
            ],
            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
            ],
            "mainEntity" => [
                "@id" => $pageUrl . "#service"
            ]
        ],

        // IMAGE OBJECT
        [
            "@type" => "ImageObject",
            "@id" => $pageUrl . "#primaryimage",
            "url" => $pageImage,
            "contentUrl" => $pageImage,
            "caption" => $pageImageAlt
        ],

        // BREADCRUMB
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
                    "item" => "https://proximatix.com/portal-development"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Real Estate Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Real Estate Portal Development",
            "serviceType" => "Real Estate Website and Property Portal Development",
            "description" => $pageDescription,
            "url" => $pageUrl,
            "mainEntityOfPage" => [
                "@id" => $pageUrl . "#webpage"
            ],
            "provider" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "India"
            ],
            "image" => [
                "@id" => $pageUrl . "#primaryimage"
            ]
        ],

        // FAQ PAGE
        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",
            "url" => $pageUrl . "#re-faq",
            "name" => "Real Estate Portal Development FAQs",
            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],
            "mainEntity" => $faqSchemaItems,
            "inLanguage" => "en-IN"
        ]

    ]

];

$realEstateSchemaJson = json_encode(
    $realEstateSchema,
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
<?= $realEstateSchemaJson !== false ? $realEstateSchemaJson : "{}" ?>
</script>

<style>
.realestate-page {
    --re-navy: #071b55;
    --re-blue: #075ee8;
    --re-cyan: #08a9dc;
    --re-muted: #64748b;
    color: #17233d;
}

.realestate-page * {
    box-sizing: border-box;
}

.re-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.re-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 20%, #dff5ff 0, transparent 35%),
        linear-gradient(135deg, #f4f8ff, #fff 60%, #eef8ff);
}

.re-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.re-eyebrow {
    display: inline-block;
    color: var(--re-blue);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.re-hero h1 {
    font-size: clamp(37px, 5vw, 59px);
    line-height: 1.1;
    color: var(--re-navy);
    font-weight: 850;
    letter-spacing: -1.5px;
    margin: 0 0 20px;
}

.re-hero h1 span {
    color: var(--re-blue);
    display: block;
}

.re-hero p {
    color: #53627b;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.re-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.re-btn {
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

.re-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.re-btn-outline {
    background: #fff;
    color: var(--re-blue);
    border: 1px solid #cfe0f7;
    box-shadow: none;
}

/* HERO IMAGE */

.re-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e1eaf6;
    box-shadow: 0 20px 50px #0c39731a;
}

.re-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON SECTION */

.re-section {
    padding: 76px 0;
}

.re-soft {
    background: #f6f9fe;
}

.re-heading {
    text-align: center;
    max-width: 790px;
    margin: 0 auto 40px;
}

.re-heading h2 {
    color: var(--re-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.re-heading p {
    color: var(--re-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURES */

.re-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.re-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e3ebf6;
    transition: .25s ease;
}

.re-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #102b5010;
}

.re-feature-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #eaf4ff;
    color: var(--re-blue);
    font-size: 23px;
    margin-bottom: 17px;
}

.re-feature h3 {
    color: var(--re-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.re-feature p {
    color: var(--re-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* TWO COLUMN CONTENT */

.re-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.re-two h2 {
    color: var(--re-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.re-two p {
    color: var(--re-muted);
    font-size: 15px;
    line-height: 1.85;
}

.re-points {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
    margin-top: 22px;
}

.re-point {
    background: #fff;
    border: 1px solid #e4edf8;
    border-radius: 11px;
    padding: 15px;
    color: #263d61;
    font-size: 14px;
    font-weight: 650;
}

.re-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e3ebf6;
    border-radius: 17px;
    box-shadow: 0 12px 30px #102b500a;
}

.re-info-card h3 {
    color: var(--re-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.re-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.re-info-card li {
    color: var(--re-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* PROPERTY TYPES */

.re-property-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.re-property {
    padding: 23px 15px;
    background: #fff;
    border: 1px solid #e3ebf6;
    border-radius: 14px;
    text-align: center;
}

.re-property h3 {
    font-size: 17px;
    color: var(--re-navy);
    margin: 0 0 8px;
}

.re-property p {
    color: var(--re-muted);
    font-size: 13px;
    line-height: 1.65;
    margin: 0;
}

/* PROCESS */

.re-process-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.re-process {
    background: #fff;
    border: 1px solid #e3ebf6;
    padding: 22px;
    border-radius: 14px;
}

.re-process b {
    color: var(--re-blue);
    font-size: 13px;
    letter-spacing: 1px;
}

.re-process h3 {
    color: var(--re-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.re-process p {
    color: var(--re-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.re-faq-list {
    max-width: 850px;
    margin: auto;
}

.re-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e4ebf5;
    border-radius: 12px;
    margin-bottom: 13px;
}

.re-faq-item h3 {
    color: var(--re-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.re-faq-item p {
    color: var(--re-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.re-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #06194d, #075ee8 72%, #08a9dc);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.re-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.re-cta p {
    color: #e1efff;
    line-height: 1.7;
    margin: 0;
}

.re-cta .re-btn {
    background: #ffcf24;
    color: #14264b;
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .re-hero-grid,
    .re-two {
        grid-template-columns: 1fr;
    }

    .re-feature-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .re-process-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .re-property-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 560px) {
    .re-container {
        width: min(100% - 28px, 1160px);
    }

    .re-hero {
        padding: 55px 0;
    }

    .re-section {
        padding: 55px 0;
    }

    .re-feature-grid,
    .re-process-grid,
    .re-property-grid,
    .re-points {
        grid-template-columns: 1fr;
    }

    .re-hero p {
        font-size: 15px;
    }

    .re-cta {
        display: block;
        padding: 28px;
    }

    .re-cta .re-btn {
        margin-top: 20px;
    }
}
</style>

<main class="realestate-page">

    <!-- HERO SECTION -->

    <section class="re-hero">
        <div class="re-container re-hero-grid">

            <div>
                <span class="re-eyebrow">
                    REAL ESTATE PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build Your Real Estate Portal.
                    <span>Buy. Sell. Rent.</span>
                </h1>

                <p>
                    Bring property buyers, sellers, agents and developers
                    together with a custom real estate portal. Proximatix
                    Technology helps businesses plan property platforms
                    with searchable listings, detailed property pages,
                    enquiry management and user-friendly discovery
                    experiences.
                </p>

                <div class="re-actions">
                    <a href="/contact" class="re-btn">
                        Discuss Your Project
                    </a>

                    <a href="#re-features" class="re-btn re-btn-outline">
                        Explore Features
                    </a>
                </div>
            </div>

            <div class="re-hero-image">
                <img
                    src="<?php echo realEstateEscape($realEstateImage); ?>"
                    alt="<?php echo realEstateEscape($realEstateImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >
            </div>

        </div>
    </section>

    <!-- INTRODUCTION -->

    <section class="re-section">
        <div class="re-container">

            <div class="re-heading">
                <span class="re-eyebrow">
                    CUSTOM PROPERTY PLATFORM
                </span>

                <h2>
                    Real Estate Website Development for Modern Property Businesses
                </h2>

                <p>
                    A well-planned property portal makes it easier for
                    users to discover properties, compare available
                    options and connect with the right people. It can
                    also give agents, owners and administrators a
                    structured way to manage property information
                    and incoming enquiries.
                </p>
            </div>

        </div>
    </section>

    <!-- KEY FEATURES -->

    <section class="re-section re-soft" id="re-features">
        <div class="re-container">

            <div class="re-heading">
                <span class="re-eyebrow">
                    PORTAL FEATURES
                </span>

                <h2>
                    Essential Features of a Real Estate Portal
                </h2>

                <p>
                    Build a property platform around the needs of
                    buyers, sellers, agents and administrators.
                    Select the features that fit your business model.
                </p>
            </div>

            <div class="re-feature-grid">

                <article class="re-feature">
                    <div class="re-feature-icon">⌂</div>
                    <h3>Property Listings</h3>
                    <p>
                        Organize property listings with photographs,
                        descriptions, prices, locations and important
                        property details.
                    </p>
                </article>

                <article class="re-feature">
                    <div class="re-feature-icon">⌕</div>
                    <h3>Advanced Property Search</h3>
                    <p>
                        Help users discover properties through filters
                        such as location, property type, budget,
                        configuration and listing category.
                    </p>
                </article>

                <article class="re-feature">
                    <div class="re-feature-icon">⇄</div>
                    <h3>Buy, Sell and Rent</h3>
                    <p>
                        Support property discovery for buyers,
                        property owners, sellers and tenants through
                        dedicated listing categories.
                    </p>
                </article>

                <article class="re-feature">
                    <div class="re-feature-icon">♙</div>
                    <h3>Agent and Owner Profiles</h3>
                    <p>
                        Create profiles for property agents and owners
                        with relevant contact and listing information.
                    </p>
                </article>

                <article class="re-feature">
                    <div class="re-feature-icon">✉</div>
                    <h3>Property Enquiry Management</h3>
                    <p>
                        Capture enquiries from interested visitors
                        and organize follow-up workflows for the
                        relevant business team.
                    </p>
                </article>

                <article class="re-feature">
                    <div class="re-feature-icon">▤</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage property listings, users, categories,
                        content and portal activity through an
                        administrative interface.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- PROPERTY CATEGORIES -->

    <section class="re-section">
        <div class="re-container">

            <div class="re-heading">
                <span class="re-eyebrow">
                    PROPERTY CATEGORIES
                </span>

                <h2>
                    Organize Different Types of Property Listings
                </h2>

                <p>
                    Structure your portal around the property
                    categories and listing types relevant to
                    your target audience.
                </p>
            </div>

            <div class="re-property-grid">

                <article class="re-property">
                    <h3>Residential Properties</h3>
                    <p>
                        Apartments, flats, houses, villas
                        and residential plots.
                    </p>
                </article>

                <article class="re-property">
                    <h3>Commercial Properties</h3>
                    <p>
                        Offices, shops, retail spaces
                        and commercial buildings.
                    </p>
                </article>

                <article class="re-property">
                    <h3>Land and Plots</h3>
                    <p>
                        Residential plots, commercial land
                        and other land listings.
                    </p>
                </article>

                <article class="re-property">
                    <h3>Rental Properties</h3>
                    <p>
                        Homes, apartments, offices
                        and spaces available for rent.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- USER WORKFLOWS -->

    <section class="re-section re-soft">
        <div class="re-container re-two">

            <div>
                <span class="re-eyebrow">
                    CONNECT EVERY USER
                </span>

                <h2>
                    Create Useful Experiences for Buyers, Sellers and Agents
                </h2>

                <p>
                    A real estate portal can bring multiple user
                    journeys into one organized platform. Buyers
                    can explore listings, sellers can share property
                    details, agents can manage relevant enquiries
                    and administrators can oversee platform content.
                </p>

                <p>
                    The exact roles, permissions and workflows
                    can be defined according to your business
                    requirements.
                </p>

                <div class="re-points">
                    <div class="re-point">Buyer Experience</div>
                    <div class="re-point">Seller Experience</div>
                    <div class="re-point">Agent Management</div>
                    <div class="re-point">Admin Controls</div>
                </div>
            </div>

            <div class="re-info-card">
                <h3>Potential Portal Capabilities</h3>

                <ul>
                    <li>User registration and account management</li>
                    <li>Property submission and listing updates</li>
                    <li>Property photographs and detailed descriptions</li>
                    <li>Search, filters and property discovery</li>
                    <li>Contact and enquiry forms</li>
                    <li>Listing approval and content moderation</li>
                    <li>Property category management</li>
                    <li>Enquiry tracking and administration</li>
                </ul>
            </div>

        </div>
    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="re-section">
        <div class="re-container">

            <div class="re-heading">
                <span class="re-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Property Portal Idea to Digital Platform
                </h2>

                <p>
                    A structured development approach helps
                    define the portal scope, user journeys
                    and technical requirements.
                </p>
            </div>

            <div class="re-process-grid">

                <article class="re-process">
                    <b>01 / DISCOVER</b>
                    <h3>Understand Requirements</h3>
                    <p>
                        Identify your business goals, target users,
                        property categories and essential workflows.
                    </p>
                </article>

                <article class="re-process">
                    <b>02 / PLAN</b>
                    <h3>Plan the Experience</h3>
                    <p>
                        Define the portal structure, user journeys,
                        feature scope and interface requirements.
                    </p>
                </article>

                <article class="re-process">
                    <b>03 / DEVELOP</b>
                    <h3>Build the Platform</h3>
                    <p>
                        Develop the portal interface and agreed
                        functionality based on the project scope.
                    </p>
                </article>

                <article class="re-process">
                    <b>04 / TEST</b>
                    <h3>Prepare for Launch</h3>
                    <p>
                        Review important user journeys, test
                        functionality and prepare deployment.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->

    <section class="re-section re-soft" id="re-faq">
        <div class="re-container">

            <div class="re-heading">
                <span class="re-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Real Estate Portal Development FAQs
                </h2>

                <p>
                    Find answers to common questions about
                    property portal features and development.
                </p>
            </div>

            <div class="re-faq-list">

                <?php foreach ($realEstateFaqs as $faq): ?>

                    <article class="re-faq-item">

                        <h3>
                            <?php echo realEstateEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo realEstateEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- CTA SECTION -->

    <section class="re-section">
        <div class="re-container">

            <div class="re-cta">

                <div>
                    <h2>
                        Ready to Build Your Real Estate Portal?
                    </h2>

                    <p>
                        Share your property business idea,
                        target audience and required features.
                        Let's discuss a portal designed around
                        your requirements.
                    </p>
                </div>

                <a href="/contact" class="re-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>
    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
