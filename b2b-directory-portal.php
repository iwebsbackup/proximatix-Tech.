
<?php
/**
 * Proximatix Technology
 * B2B Directory Portal Development Landing Page
 */

// ================= SEO META DATA =================

$pageTitle = "B2B Directory Portal Development Company | Proximatix";

$pageDescription = "Proximatix Technology provides custom B2B directory portal development services. Build a business directory platform with company listings, advanced search, verified profiles, lead generation and admin management.";

$pageKeywords = "B2B directory portal development, B2B directory website development, business directory development company, online business directory portal, B2B marketplace development, business listing website development, company directory portal, custom B2B portal development";

$pageUrl = "https://proximatix.com/portal-development/b2b-directory-portal-development";

$pageImage = "https://proximatix.com/assets/og-b2b-directory-portal.png";

$pageImageAlt = "B2B Directory Portal Development Services by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$b2bImage = "/assets/b2b-directory-portal.jpg";

$b2bImageAlt = "Custom B2B business directory portal with company listings, advanced search and business networking";

// ================= HELPER FUNCTION =================

function b2bEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$b2bFaqs = [

    [
        "question" => "What is B2B directory portal development?",
        "answer" => "B2B directory portal development involves building an online platform where businesses can create company profiles, list products or services, discover other businesses and connect with potential business partners."
    ],

    [
        "question" => "What features can a B2B directory website include?",
        "answer" => "A B2B directory website can include business registration, company profiles, business listings, category management, advanced search, enquiry forms, lead management and an administrative dashboard."
    ],

    [
        "question" => "Can businesses manage their own company profiles?",
        "answer" => "Yes. The portal can provide business accounts that allow registered companies to create, update and manage their company information, products, services and contact details."
    ],

    [
        "question" => "Can the B2B portal include advanced search filters?",
        "answer" => "Yes. Search functionality can be customized with filters such as business category, industry, location, company name, products and services."
    ],

    [
        "question" => "Can a B2B directory portal generate business enquiries?",
        "answer" => "Yes. Enquiry forms, contact requests and lead management workflows can help interested visitors connect with listed businesses."
    ],

    [
        "question" => "Can businesses purchase premium listings?",
        "answer" => "A B2B directory platform can support free and paid listing models, featured business placements and subscription-based membership options according to the business requirements."
    ],

    [
        "question" => "Can administrators verify business profiles?",
        "answer" => "An administrative dashboard can include profile review, business verification workflows, listing moderation and account management features."
    ],

    [
        "question" => "Will the B2B directory work on mobile devices?",
        "answer" => "The portal can be developed with a responsive interface so users can search businesses, browse company profiles and submit enquiries from mobile phones, tablets and desktops."
    ]

];

// ================= FAQ SCHEMA =================

$b2bFaqSchema = [];

foreach ($b2bFaqs as $faq) {

    $b2bFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$b2bSchema = [

    "@context" => "https://schema.org",

    "@graph" => [

        // WEBPAGE SCHEMA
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

        // IMAGE SCHEMA
        [
            "@type" => "ImageObject",
            "@id" => $pageUrl . "#primaryimage",
            "url" => $pageImage,
            "contentUrl" => $pageImage,
            "caption" => $pageImageAlt
        ],

        // BREADCRUMB SCHEMA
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
                    "name" => "B2B Directory Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE SCHEMA
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",

            "name" => "B2B Directory Portal Development",

            "serviceType" => "B2B Business Directory Website and Portal Development",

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

        // FAQ SCHEMA
        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",

            "url" => $pageUrl,

            "name" => "Frequently Asked Questions - B2B Directory Portal Development",

            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],

            "mainEntity" => $b2bFaqSchema,

            "inLanguage" => "en-IN"
        ]

    ]

];

$b2bSchemaJson = json_encode(
    $b2bSchema,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
);

// ================= HEADER =================

require __DIR__ . "/includes/header.php";

// ================= OUTPUT SCHEMA =================

if ($b2bSchemaJson !== false) {
    echo '<script type="application/ld+json">';
    echo $b2bSchemaJson;
    echo '</script>';
}

?>


<style>

.b2b-page {
    --b2b-navy: #101747;
    --b2b-blue: #1765e9;
    --b2b-purple: #712ee2;
    --b2b-orange: #f59e0b;
    --b2b-muted: #667085;

    color: #17233d;
}

.b2b-page * {
    box-sizing: border-box;
}

.b2b-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.b2b-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 10%, #dceaff 0, transparent 35%),
        linear-gradient(135deg, #f4f8ff, #ffffff 60%, #f5f1ff);
}

.b2b-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.b2b-eyebrow {
    display: inline-block;
    color: var(--b2b-blue);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.b2b-hero h1 {
    color: var(--b2b-navy);
    font-size: clamp(37px, 5vw, 57px);
    line-height: 1.12;
    font-weight: 850;
    letter-spacing: -1.3px;
    margin: 0 0 20px;
}

.b2b-hero h1 span {
    display: block;
    color: var(--b2b-blue);
}

.b2b-hero p {
    color: #58657c;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.b2b-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.b2b-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 23px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 750;
    color: #fff;
    background: linear-gradient(100deg, #1765e9, #712ee2);
    box-shadow: 0 8px 22px #1765e926;
    transition: .2s ease;
}

.b2b-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.b2b-btn-outline {
    color: var(--b2b-blue);
    background: #fff;
    border: 1px solid #d9e5fa;
    box-shadow: none;
}

.b2b-btn-outline:hover {
    color: var(--b2b-blue);
}

/* HERO IMAGE */

.b2b-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e4ebf7;
    box-shadow: 0 20px 50px #1765e91a;
}

.b2b-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON */

.b2b-section {
    padding: 76px 0;
}

.b2b-soft {
    background: #f5f8ff;
}

.b2b-heading {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 40px;
}

.b2b-heading h2 {
    color: var(--b2b-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.b2b-heading p {
    color: var(--b2b-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURE GRID */

.b2b-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.b2b-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e7edf7;
    transition: .25s ease;
}

.b2b-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #1765e910;
}

.b2b-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #eaf2ff;
    color: var(--b2b-blue);
    font-size: 23px;
    margin-bottom: 17px;
}

.b2b-feature h3 {
    color: var(--b2b-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.b2b-feature p {
    color: var(--b2b-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* TWO COLUMN */

.b2b-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.b2b-two h2 {
    color: var(--b2b-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.b2b-two p {
    color: var(--b2b-muted);
    font-size: 15px;
    line-height: 1.85;
}

.b2b-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: 17px;
    box-shadow: 0 12px 30px #1765e90a;
}

.b2b-info-card h3 {
    color: var(--b2b-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.b2b-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.b2b-info-card li {
    color: var(--b2b-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* BUSINESS TYPES */

.b2b-business-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.b2b-business {
    padding: 27px;
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: 16px;
}

.b2b-business h3 {
    color: var(--b2b-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.b2b-business p {
    color: var(--b2b-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* WORKFLOW */

.b2b-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.b2b-workflow {
    background: #fff;
    border: 1px solid #e7edf7;
    padding: 22px;
    border-radius: 14px;
}

.b2b-workflow b {
    color: var(--b2b-blue);
    font-size: 13px;
    letter-spacing: 1px;
}

.b2b-workflow h3 {
    color: var(--b2b-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.b2b-workflow p {
    color: var(--b2b-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.b2b-faq-list {
    max-width: 850px;
    margin: auto;
}

.b2b-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: 12px;
    margin-bottom: 13px;
}

.b2b-faq-item h3 {
    color: var(--b2b-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.b2b-faq-item p {
    color: var(--b2b-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.b2b-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #101747, #1765e9 65%, #712ee2);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.b2b-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.b2b-cta p {
    color: #e7efff;
    line-height: 1.7;
    margin: 0;
}

.b2b-cta .b2b-btn {
    background: #fff;
    color: var(--b2b-blue);
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .b2b-hero-grid,
    .b2b-two {
        grid-template-columns: 1fr;
    }

    .b2b-feature-grid,
    .b2b-business-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .b2b-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .b2b-container {
        width: min(100% - 28px, 1160px);
    }

    .b2b-hero {
        padding: 55px 0;
    }

    .b2b-section {
        padding: 55px 0;
    }

    .b2b-feature-grid,
    .b2b-business-grid,
    .b2b-workflow-grid {
        grid-template-columns: 1fr;
    }

    .b2b-hero p {
        font-size: 15px;
    }

    .b2b-cta {
        display: block;
        padding: 28px;
    }

    .b2b-cta .b2b-btn {
        margin-top: 20px;
    }

}

</style>


<main class="b2b-page">

    <!-- HERO SECTION -->

    <section class="b2b-hero">

        <div class="b2b-container b2b-hero-grid">

            <div>

                <span class="b2b-eyebrow">
                    B2B DIRECTORY PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build a Powerful
                    <span>B2B Business Directory Portal.</span>
                </h1>

                <p>
                    Connect businesses, suppliers, manufacturers
                    and service providers through a custom
                    B2B directory platform. Proximatix Technology
                    helps businesses create structured online
                    directories with company profiles, business
                    listings, advanced search, enquiry management
                    and administrative controls.
                </p>

                <div class="b2b-actions">

                    <a href="/contact" class="b2b-btn">
                        Discuss Your Project
                    </a>

                    <a href="#b2b-features" class="b2b-btn b2b-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="b2b-hero-image">

                <img
                    src="<?php echo b2bEscape($b2bImage); ?>"
                    alt="<?php echo b2bEscape($b2bImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="b2b-section">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    CUSTOM BUSINESS DIRECTORY SOLUTIONS
                </span>

                <h2>
                    B2B Directory Website Development for Business Networking
                </h2>

                <p>
                    A business directory portal provides a
                    centralized platform where companies can
                    showcase their products, services and
                    business information. Buyers and business
                    visitors can explore listings, compare
                    available options and send enquiries
                    through an organized digital experience.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="b2b-section b2b-soft" id="b2b-features">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    PORTAL FEATURES
                </span>

                <h2>
                    Essential Features of a B2B Directory Portal
                </h2>

                <p>
                    Create a business listing platform with
                    the features needed to manage company
                    information, discover suppliers and
                    generate business enquiries.
                </p>

            </div>

            <div class="b2b-feature-grid">

                <article class="b2b-feature">
                    <div class="b2b-icon">▣</div>
                    <h3>Business Registration</h3>
                    <p>
                        Allow companies to register and
                        create accounts to manage their
                        business directory presence.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">⌂</div>
                    <h3>Company Profiles</h3>
                    <p>
                        Showcase company descriptions,
                        contact information, industry
                        details, products and services.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">⌕</div>
                    <h3>Advanced Business Search</h3>
                    <p>
                        Help visitors discover businesses
                        through industry, category,
                        location and keyword filters.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">✓</div>
                    <h3>Business Verification</h3>
                    <p>
                        Include configurable business
                        profile review and verification
                        workflows for administrators.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">✉</div>
                    <h3>Business Enquiries</h3>
                    <p>
                        Provide enquiry forms that help
                        potential buyers contact relevant
                        businesses and service providers.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">▤</div>
                    <h3>Product and Service Listings</h3>
                    <p>
                        Let businesses showcase their
                        offerings with descriptions,
                        categories and relevant details.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">♙</div>
                    <h3>Business Dashboard</h3>
                    <p>
                        Give registered businesses a
                        dashboard to manage profiles,
                        listings and enquiries.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">★</div>
                    <h3>Featured Listings</h3>
                    <p>
                        Support featured business
                        placements and configurable
                        promotional listing options.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">⚙</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage users, business listings,
                        categories, enquiries and
                        profile moderation.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- BUSINESS CATEGORIES -->

    <section class="b2b-section">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    INDUSTRY CATEGORIES
                </span>

                <h2>
                    Organize Businesses Across Multiple Industries
                </h2>

                <p>
                    Build category structures that help
                    visitors discover relevant companies,
                    suppliers and service providers.
                </p>

            </div>

            <div class="b2b-business-grid">

                <article class="b2b-business">
                    <h3>Manufacturing Businesses</h3>
                    <p>
                        Organize manufacturers, production
                        companies, industrial suppliers
                        and equipment providers.
                    </p>
                </article>

                <article class="b2b-business">
                    <h3>Wholesale and Distribution</h3>
                    <p>
                        Help buyers discover wholesalers,
                        distributors and product
                        supply businesses.
                    </p>
                </article>

                <article class="b2b-business">
                    <h3>Professional Services</h3>
                    <p>
                        List consulting firms, agencies,
                        business service providers
                        and professional companies.
                    </p>
                </article>

                <article class="b2b-business">
                    <h3>Technology Companies</h3>
                    <p>
                        Showcase IT companies, software
                        developers, technology providers
                        and digital service businesses.
                    </p>
                </article>

                <article class="b2b-business">
                    <h3>Retail and Commerce</h3>
                    <p>
                        Organize retail businesses,
                        suppliers, product sellers
                        and commercial vendors.
                    </p>
                </article>

                <article class="b2b-business">
                    <h3>Healthcare and Education</h3>
                    <p>
                        Create structured listings for
                        healthcare organizations,
                        educational institutions
                        and related service providers.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- SEARCH AND DISCOVERY -->

    <section class="b2b-section b2b-soft">

        <div class="b2b-container b2b-two">

            <div>

                <span class="b2b-eyebrow">
                    BUSINESS DISCOVERY
                </span>

                <h2>
                    Help Buyers Find the Right Businesses Faster
                </h2>

                <p>
                    An effective business directory needs
                    a structured search experience.
                    Visitors should be able to explore
                    relevant companies based on their
                    industry, products, services and
                    location.
                </p>

                <p>
                    Search fields and filters can be
                    customized around your business
                    directory's audience and listing
                    requirements.
                </p>

            </div>

            <div class="b2b-info-card">

                <h3>Potential Search Filters</h3>

                <ul>
                    <li>Business name and keywords</li>
                    <li>Industry and business category</li>
                    <li>City, state and location</li>
                    <li>Products and services</li>
                    <li>Company type</li>
                    <li>Business profile status</li>
                    <li>Featured business listings</li>
                    <li>Relevant supplier categories</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- LEAD GENERATION -->

    <section class="b2b-section">

        <div class="b2b-container b2b-two">

            <div class="b2b-info-card">

                <h3>Potential Lead Management Features</h3>

                <ul>
                    <li>Business enquiry forms</li>
                    <li>Buyer contact requests</li>
                    <li>Enquiry notifications</li>
                    <li>Business enquiry history</li>
                    <li>Lead status management</li>
                    <li>Contact request records</li>
                    <li>Business dashboard access</li>
                </ul>

            </div>

            <div>

                <span class="b2b-eyebrow">
                    BUSINESS ENQUIRIES
                </span>

                <h2>
                    Turn Business Discovery into Meaningful Enquiries
                </h2>

                <p>
                    A B2B directory can do more than
                    display company information.
                    It can provide enquiry workflows
                    that help buyers connect with
                    relevant suppliers and service providers.
                </p>

                <p>
                    Enquiry forms, notification workflows
                    and lead records can be planned
                    according to the business model
                    and operational requirements.
                </p>

            </div>

        </div>

    </section>

    <!-- BUSINESS MODELS -->

    <section class="b2b-section b2b-soft">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    BUSINESS MODEL FLEXIBILITY
                </span>

                <h2>
                    Flexible Listing and Membership Models
                </h2>

                <p>
                    Choose a directory business model
                    that matches your platform objectives
                    and the needs of registered companies.
                </p>

            </div>

            <div class="b2b-feature-grid">

                <article class="b2b-feature">
                    <div class="b2b-icon">◎</div>
                    <h3>Free Business Listings</h3>
                    <p>
                        Allow businesses to create basic
                        directory profiles and publish
                        selected company information.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">★</div>
                    <h3>Premium Memberships</h3>
                    <p>
                        Plan paid membership options
                        with selected additional
                        listing and profile features.
                    </p>
                </article>

                <article class="b2b-feature">
                    <div class="b2b-icon">◆</div>
                    <h3>Featured Business Listings</h3>
                    <p>
                        Provide promotional placement
                        options for businesses seeking
                        greater directory visibility.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="b2b-section">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Business Idea to B2B Directory Launch
                </h2>

                <p>
                    A structured approach helps define
                    directory architecture, business
                    workflows and the features required
                    for your platform.
                </p>

            </div>

            <div class="b2b-workflow-grid">

                <article class="b2b-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Identify your audience,
                        business categories and
                        directory objectives.
                    </p>
                </article>

                <article class="b2b-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan company profiles,
                        listing structures, search
                        and enquiry workflows.
                    </p>
                </article>

                <article class="b2b-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the portal interface
                        and functionality according
                        to the agreed project scope.
                    </p>
                </article>

                <article class="b2b-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review business journeys,
                        test important features
                        and prepare deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section class="b2b-section b2b-soft" id="b2b-faq">

        <div class="b2b-container">

            <div class="b2b-heading">

                <span class="b2b-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    B2B Directory Portal Development FAQs
                </h2>

                <p>
                    Answers to common questions about
                    business directory websites,
                    portal features and development.
                </p>

            </div>

            <div class="b2b-faq-list">

                <?php foreach ($b2bFaqs as $faq): ?>

                    <article class="b2b-faq-item">

                        <h3>
                            <?php echo b2bEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo b2bEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="b2b-section">

        <div class="b2b-container">

            <div class="b2b-cta">

                <div>

                    <h2>
                        Ready to Build Your B2B Directory Portal?
                    </h2>

                    <p>
                        Share your business directory idea,
                        target industries and required
                        features. Let's discuss a custom
                        B2B portal for your business.
                    </p>

                </div>

                <a href="/contact" class="b2b-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
