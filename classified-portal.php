<?php
/**
 * Proximatix Technology
 * Classified Portal Development Landing Page
 */

// ================= SEO META DATA =================

$pageTitle = "Classified Portal Development Company | Custom Classified Website | Proximatix";

$pageDescription = "Build a custom classified portal with Proximatix Technology. Create a listing website for vehicles, property, mobiles, electronics, jobs and services with advanced search and ad management.";

$pageKeywords = "classified portal development, classified website development company, online classified website, classified ads portal development, custom classified website, buy and sell portal, online listing portal development, classified software development";

$pageUrl = "https://proximatix.com/portal-development/classified-portal-development";

$pageImage = "https://proximatix.com/assets/og-classified-portal.png";

$pageImageAlt = "Classified Portal Development Services by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$classifiedImage = "/assets/classified-portal.jpg";

$classifiedImageAlt = "Custom classified website portal with product listings and category search";

// ================= HELPER FUNCTION =================

function classifiedEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$classifiedFaqs = [

    [
        "question" => "What is classified portal development?",
        "answer" => "Classified portal development involves building an online platform where users can publish advertisements, browse listings and connect with interested buyers or service providers."
    ],

    [
        "question" => "What categories can a classified website support?",
        "answer" => "A classified portal can support categories such as property, vehicles, mobiles, electronics, jobs, furniture, fashion and local services, depending on the business requirements."
    ],

    [
        "question" => "Can users post their own advertisements?",
        "answer" => "Yes. A classified portal can include user registration, listing submission, image uploads and listing management features for registered users."
    ],

    [
        "question" => "Can a classified portal include advanced search filters?",
        "answer" => "Yes. Search and filtering can be planned around listing categories, location, price range, product attributes and other relevant information."
    ],

    [
        "question" => "Can administrators manage advertisements?",
        "answer" => "An administrative dashboard can be developed to review listings, manage users, organize categories and moderate advertisements according to defined platform rules."
    ],

    [
        "question" => "Will the classified website be mobile-friendly?",
        "answer" => "The website can be developed with a responsive interface so users can browse listings, submit advertisements and access important features across mobile phones, tablets and desktops."
    ],

    [
        "question" => "Can the classified portal be customized for my business?",
        "answer" => "Yes. Categories, listing fields, user roles, enquiry workflows and other portal features can be planned according to your business model and requirements."
    ]

];

// ================= FAQ SCHEMA =================

$classifiedFaqSchema = [];

foreach ($classifiedFaqs as $faq) {

    $classifiedFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$classifiedSchema = [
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
                    "name" => "Classified Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Classified Portal Development",
            "serviceType" => "Classified Website and Online Listing Portal Development",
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
            "url" => $pageUrl . "#cl-faq",
            "name" => "Classified Portal Development FAQs",
            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],
            "mainEntity" => $classifiedFaqSchema,
            "inLanguage" => "en-IN"
        ]

    ]
];

$classifiedSchemaJson = json_encode(
    $classifiedSchema,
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
<?= $classifiedSchemaJson !== false ? $classifiedSchemaJson : "{}" ?>
</script>

<style>

.classified-page {
    --cl-navy: #071b55;
    --cl-blue: #075ee8;
    --cl-cyan: #08a9dc;
    --cl-muted: #64748b;
    color: #17233d;
}

.classified-page * {
    box-sizing: border-box;
}

.cl-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO SECTION */

.cl-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 20%, #e5e2ff 0, transparent 35%),
        linear-gradient(135deg, #f4f8ff, #fff 60%, #eff5ff);
}

.cl-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.cl-eyebrow {
    display: inline-block;
    color: var(--cl-blue);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.cl-hero h1 {
    font-size: clamp(37px, 5vw, 59px);
    line-height: 1.1;
    color: var(--cl-navy);
    font-weight: 850;
    letter-spacing: -1.5px;
    margin: 0 0 20px;
}

.cl-hero h1 span {
    display: block;
    color: var(--cl-blue);
}

.cl-hero p {
    color: #53627b;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.cl-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.cl-btn {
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

.cl-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.cl-btn-outline {
    background: #fff;
    color: var(--cl-blue);
    border: 1px solid #cfe0f7;
    box-shadow: none;
}

/* HERO IMAGE */

.cl-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e1eaf6;
    box-shadow: 0 20px 50px #0c39731a;
}

.cl-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON SECTIONS */

.cl-section {
    padding: 76px 0;
}

.cl-soft {
    background: #f6f9fe;
}

.cl-heading {
    text-align: center;
    max-width: 790px;
    margin: 0 auto 40px;
}

.cl-heading h2 {
    color: var(--cl-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.cl-heading p {
    color: var(--cl-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURES */

.cl-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.cl-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e3ebf6;
    transition: .25s ease;
}

.cl-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #102b5010;
}

.cl-feature-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #eaf4ff;
    color: var(--cl-blue);
    font-size: 23px;
    margin-bottom: 17px;
}

.cl-feature h3 {
    color: var(--cl-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.cl-feature p {
    color: var(--cl-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CATEGORIES */

.cl-category-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.cl-category {
    padding: 23px 16px;
    background: #fff;
    border: 1px solid #e3ebf6;
    border-radius: 14px;
    text-align: center;
    transition: .2s ease;
}

.cl-category:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px #102b5010;
}

.cl-category h3 {
    font-size: 17px;
    color: var(--cl-navy);
    margin: 0 0 8px;
}

.cl-category p {
    color: var(--cl-muted);
    font-size: 13px;
    line-height: 1.65;
    margin: 0;
}

/* TWO COLUMN CONTENT */

.cl-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.cl-two h2 {
    color: var(--cl-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.cl-two p {
    color: var(--cl-muted);
    font-size: 15px;
    line-height: 1.85;
}

.cl-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e3ebf6;
    border-radius: 17px;
    box-shadow: 0 12px 30px #102b500a;
}

.cl-info-card h3 {
    color: var(--cl-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.cl-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.cl-info-card li {
    color: var(--cl-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* WORKFLOW */

.cl-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.cl-workflow {
    background: #fff;
    border: 1px solid #e3ebf6;
    padding: 22px;
    border-radius: 14px;
}

.cl-workflow b {
    color: var(--cl-blue);
    font-size: 13px;
    letter-spacing: 1px;
}

.cl-workflow h3 {
    color: var(--cl-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.cl-workflow p {
    color: var(--cl-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.cl-faq-list {
    max-width: 850px;
    margin: auto;
}

.cl-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e4ebf5;
    border-radius: 12px;
    margin-bottom: 13px;
}

.cl-faq-item h3 {
    color: var(--cl-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.cl-faq-item p {
    color: var(--cl-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.cl-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #06194d, #075ee8 72%, #08a9dc);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.cl-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.cl-cta p {
    color: #e1efff;
    line-height: 1.7;
    margin: 0;
}

.cl-cta .cl-btn {
    background: #ffcf24;
    color: #14264b;
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .cl-hero-grid,
    .cl-two {
        grid-template-columns: 1fr;
    }

    .cl-feature-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .cl-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .cl-category-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .cl-container {
        width: min(100% - 28px, 1160px);
    }

    .cl-hero {
        padding: 55px 0;
    }

    .cl-section {
        padding: 55px 0;
    }

    .cl-feature-grid,
    .cl-workflow-grid,
    .cl-category-grid {
        grid-template-columns: 1fr;
    }

    .cl-hero p {
        font-size: 15px;
    }

    .cl-cta {
        display: block;
        padding: 28px;
    }

    .cl-cta .cl-btn {
        margin-top: 20px;
    }

}

</style>

<main class="classified-page">

    <!-- HERO SECTION -->

    <section class="cl-hero">

        <div class="cl-container cl-hero-grid">

            <div>

                <span class="cl-eyebrow">
                    CLASSIFIED PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build Your Own Classified Website.
                    <span>List. Discover. Connect.</span>
                </h1>

                <p>
                    Create a digital marketplace where people can
                    publish advertisements, explore products and
                    services, and connect with interested buyers.
                    Proximatix Technology helps businesses plan
                    custom classified portals with organized
                    categories, searchable listings, user accounts
                    and advertisement management workflows.
                </p>

                <div class="cl-actions">

                    <a href="/contact" class="cl-btn">
                        Discuss Your Project
                    </a>

                    <a href="#cl-features" class="cl-btn cl-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="cl-hero-image">

                <img
                    src="<?php echo classifiedEscape($classifiedImage); ?>"
                    alt="<?php echo classifiedEscape($classifiedImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="cl-section">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    CUSTOM CLASSIFIED WEBSITE
                </span>

                <h2>
                    Classified Website Development for Online Listing Businesses
                </h2>

                <p>
                    A classified website brings listings from
                    different categories together in one searchable
                    platform. It gives users a convenient way to
                    publish advertisements, discover relevant
                    products or services and contact interested
                    sellers or service providers.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="cl-section cl-soft" id="cl-features">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    PORTAL FEATURES
                </span>

                <h2>
                    Essential Features of a Classified Portal
                </h2>

                <p>
                    Design a listing platform around your
                    audience, advertisement categories and
                    business requirements.
                </p>

            </div>

            <div class="cl-feature-grid">

                <article class="cl-feature">
                    <div class="cl-feature-icon">▤</div>
                    <h3>Advertisement Listings</h3>
                    <p>
                        Allow users to publish listings with
                        titles, descriptions, images, prices
                        and relevant category information.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">⌕</div>
                    <h3>Advanced Search and Filters</h3>
                    <p>
                        Help visitors find relevant listings
                        using categories, location, price
                        range and other useful filters.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">＋</div>
                    <h3>User Listing Submission</h3>
                    <p>
                        Provide a structured process for
                        registered users to submit and
                        manage their advertisements.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">♙</div>
                    <h3>User Accounts and Profiles</h3>
                    <p>
                        Support user registration, login,
                        account details and personal
                        listing management.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">✉</div>
                    <h3>Buyer and Seller Enquiries</h3>
                    <p>
                        Enable visitors to contact listing
                        owners and express interest through
                        enquiry forms or contact options.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">▣</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage users, categories, submitted
                        advertisements and listing moderation
                        through an admin interface.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">✓</div>
                    <h3>Listing Approval</h3>
                    <p>
                        Add review and approval workflows
                        to help administrators moderate
                        advertisements before publication.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">☆</div>
                    <h3>Featured Advertisements</h3>
                    <p>
                        Support featured listing placements
                        and promotional visibility options
                        where required by the business model.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">▥</div>
                    <h3>Listing Management</h3>
                    <p>
                        Organize listing status, categories,
                        descriptions, images and updates
                        in a structured workflow.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- CLASSIFIED CATEGORIES -->

    <section class="cl-section">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    LISTING CATEGORIES
                </span>

                <h2>
                    Multiple Categories. One Classified Platform.
                </h2>

                <p>
                    Organize different listing types within
                    a single platform so users can browse
                    the categories relevant to them.
                </p>

            </div>

            <div class="cl-category-grid">

                <article class="cl-category">
                    <h3>Property</h3>
                    <p>
                        Residential and commercial properties,
                        rentals and plots.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Vehicles</h3>
                    <p>
                        Cars, bikes, commercial vehicles
                        and other listings.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Mobiles</h3>
                    <p>
                        Smartphones, accessories
                        and mobile devices.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Electronics</h3>
                    <p>
                        Computers, laptops, appliances
                        and electronic products.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Jobs</h3>
                    <p>
                        Job advertisements and
                        employment opportunities.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Furniture</h3>
                    <p>
                        Home, office and
                        other furniture listings.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Fashion</h3>
                    <p>
                        Clothing, accessories
                        and lifestyle products.
                    </p>
                </article>

                <article class="cl-category">
                    <h3>Local Services</h3>
                    <p>
                        Professional services,
                        repairs and local businesses.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- USER EXPERIENCE -->

    <section class="cl-section cl-soft">

        <div class="cl-container cl-two">

            <div>

                <span class="cl-eyebrow">
                    CONNECT BUYERS AND SELLERS
                </span>

                <h2>
                    Create a Better Listing Experience for Every User
                </h2>

                <p>
                    A successful classified platform should
                    make it easy for users to publish listings,
                    search for relevant advertisements and
                    connect with the right people.
                </p>

                <p>
                    The portal can be structured with different
                    user roles, listing workflows and management
                    capabilities based on your business model.
                </p>

            </div>

            <div class="cl-info-card">

                <h3>Potential Platform Capabilities</h3>

                <ul>
                    <li>User registration and login</li>
                    <li>Post and edit advertisements</li>
                    <li>Upload listing photographs</li>
                    <li>Category and location management</li>
                    <li>Search and filtering options</li>
                    <li>Buyer and seller communication</li>
                    <li>Listing moderation and approval</li>
                    <li>Featured listing management</li>
                    <li>Administrative controls</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- BUSINESS MODEL -->

    <section class="cl-section">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    BUSINESS FLEXIBILITY
                </span>

                <h2>
                    Build a Classified Platform Around Your Business Model
                </h2>

                <p>
                    Different classified businesses need
                    different workflows. The portal can be
                    planned around the way you want users
                    to publish, discover and manage listings.
                </p>

            </div>

            <div class="cl-feature-grid">

                <article class="cl-feature">
                    <div class="cl-feature-icon">◎</div>
                    <h3>Free Listing Model</h3>
                    <p>
                        Allow users to publish advertisements
                        under a free listing structure
                        defined by the platform.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">★</div>
                    <h3>Paid Listing Options</h3>
                    <p>
                        Plan paid advertisement placements,
                        listing packages and promotional
                        options where required.
                    </p>
                </article>

                <article class="cl-feature">
                    <div class="cl-feature-icon">↗</div>
                    <h3>Featured Promotions</h3>
                    <p>
                        Give selected advertisements
                        additional visibility through
                        featured placement options.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="cl-section cl-soft">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Classified Website Idea to Launch
                </h2>

                <p>
                    A structured approach helps define
                    the platform requirements, user
                    journeys and development scope.
                </p>

            </div>

            <div class="cl-workflow-grid">

                <article class="cl-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Identify your target audience,
                        categories and business objectives.
                    </p>
                </article>

                <article class="cl-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan the listing structure,
                        user roles and required features.
                    </p>
                </article>

                <article class="cl-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the interface and
                        portal functionality according
                        to the agreed scope.
                    </p>
                </article>

                <article class="cl-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review key user journeys,
                        test functionality and prepare
                        deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ SECTION -->

    <section class="cl-section" id="cl-faq">

        <div class="cl-container">

            <div class="cl-heading">

                <span class="cl-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Classified Portal Development FAQs
                </h2>

                <p>
                    Answers to common questions about
                    classified website features and
                    development.
                </p>

            </div>

            <div class="cl-faq-list">

                <?php foreach ($classifiedFaqs as $faq): ?>

                    <article class="cl-faq-item">

                        <h3>
                            <?php echo classifiedEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo classifiedEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="cl-section cl-soft">

        <div class="cl-container">

            <div class="cl-cta">

                <div>

                    <h2>
                        Ready to Build Your Classified Portal?
                    </h2>

                    <p>
                        Share your platform idea, listing
                        categories and business requirements.
                        Let's discuss a custom classified
                        website for your audience.
                    </p>

                </div>

                <a href="/contact" class="cl-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
