<?php
/**
 * Proximatix Technology
 * NGO Fundraising Portal Development
 */

// ================= SEO META DATA =================

$pageTitle = "NGO Fundraising Portal Development | Donation Website Solutions | Proximatix";

$pageDescription = "Build a custom NGO fundraising portal with Proximatix Technology. Develop donation websites with fundraising campaigns, donor management, secure payment integration, impact tracking and volunteer management.";

$pageKeywords = "NGO fundraising portal development, NGO website development, fundraising website development, donation portal development, charity website development, nonprofit portal development, online donation platform, donor management system, fundraising software development";

$pageUrl = "https://proximatix.com/portal-development/ngo-fundraising-portal-development";

$pageImage = "https://proximatix.com/assets/og-ngo-fundraising-portal.png";

$pageImageAlt = "NGO Fundraising Portal Development Services by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$ngoImage = "/assets/ngo-fundraising-portal.jpg";

$ngoImageAlt = "Custom NGO fundraising portal with donation campaigns, donor engagement and impact tracking";

// ================= HELPER FUNCTION =================

function ngoEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$ngoFaqs = [

    [
        "question" => "What is NGO fundraising portal development?",
        "answer" => "NGO fundraising portal development involves creating an online platform where nonprofit organizations can present their causes, publish fundraising campaigns, receive donations and manage donor information."
    ],

    [
        "question" => "What features can an NGO fundraising website include?",
        "answer" => "An NGO fundraising website can include donation forms, campaign management, donor profiles, payment integration, donation records, impact updates, volunteer registration and an administrative dashboard."
    ],

    [
        "question" => "Can donors contribute to specific fundraising campaigns?",
        "answer" => "Yes. The platform can allow donors to explore campaigns and select the causes or fundraising initiatives they want to support."
    ],

    [
        "question" => "Can the portal support online payment integration?",
        "answer" => "Yes. Payment gateway integration can be planned to support online donations through the payment methods offered by the selected payment provider."
    ],

    [
        "question" => "Can NGOs manage donor information?",
        "answer" => "A donor management module can help organizations maintain donor profiles, donation histories, campaign contributions and relevant communication records."
    ],

    [
        "question" => "Can the website display fundraising progress?",
        "answer" => "Yes. Campaign pages can include fundraising targets, collected amounts, progress indicators and campaign updates based on available donation records."
    ],

    [
        "question" => "Can volunteers register through the NGO website?",
        "answer" => "Yes. A volunteer registration module can collect relevant information from people interested in supporting the organization's activities and initiatives."
    ],

    [
        "question" => "Will the NGO fundraising portal work on mobile devices?",
        "answer" => "The portal can be developed with a responsive interface so visitors can explore campaigns, submit donations and access important information from mobile phones, tablets and desktops."
    ]

];

// ================= FAQ SCHEMA DATA =================

$ngoFaqSchema = [];

foreach ($ngoFaqs as $faq) {
    $ngoFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];
}

// ================= STRUCTURED DATA =================

$ngoSchema = [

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
                    "name" => "NGO Fundraising Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "NGO Fundraising Portal Development",
            "serviceType" => "NGO Fundraising Website and Donation Portal Development",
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
            "url" => $pageUrl . "#ngo-faq",
            "name" => "NGO Fundraising Portal Development FAQs",

            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],

            "mainEntity" => $ngoFaqSchema,
            "inLanguage" => "en-IN"
        ]

    ]

];

// ================= JSON ENCODING =================

$ngoSchemaJson = json_encode(
    $ngoSchema,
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

<?php if ($ngoSchemaJson !== false): ?>
<script type="application/ld+json">
<?php echo $ngoSchemaJson; ?>
</script>
<?php endif; ?>

<style>

.ngo-page {
    --ngo-navy: #10264d;
    --ngo-blue: #1765e9;
    --ngo-green: #16a36a;
    --ngo-muted: #667085;

    color: #17233d;
}

.ngo-page * {
    box-sizing: border-box;
}

.ngo-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.ngo-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 10%, #d9f6e8 0, transparent 35%),
        linear-gradient(135deg, #f2fbf6, #ffffff 60%, #eff6ff);
}

.ngo-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.ngo-eyebrow {
    display: inline-block;
    color: var(--ngo-green);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.ngo-hero h1 {
    color: var(--ngo-navy);
    font-size: clamp(37px, 5vw, 57px);
    line-height: 1.12;
    font-weight: 850;
    letter-spacing: -1.3px;
    margin: 0 0 20px;
}

.ngo-hero h1 span {
    display: block;
    color: var(--ngo-green);
}

.ngo-hero p {
    color: #58657c;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.ngo-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.ngo-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 23px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 750;
    color: #fff;
    background: linear-gradient(100deg, #16a36a, #1765e9);
    box-shadow: 0 8px 22px #16a36a26;
    transition: .2s ease;
}

.ngo-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.ngo-btn-outline {
    color: var(--ngo-green);
    background: #fff;
    border: 1px solid #ccebdc;
    box-shadow: none;
}

.ngo-btn-outline:hover {
    color: var(--ngo-green);
}

/* HERO IMAGE */

.ngo-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #dcefe4;
    box-shadow: 0 20px 50px #16a36a1a;
}

.ngo-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON */

.ngo-section {
    padding: 76px 0;
}

.ngo-soft {
    background: #f2fbf6;
}

.ngo-heading {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 40px;
}

.ngo-heading h2 {
    color: var(--ngo-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.ngo-heading p {
    color: var(--ngo-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURE GRID */

.ngo-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.ngo-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e0eee6;
    transition: .25s ease;
}

.ngo-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #16a36a10;
}

.ngo-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #e6f7ed;
    color: var(--ngo-green);
    font-size: 23px;
    margin-bottom: 17px;
}

.ngo-feature h3 {
    color: var(--ngo-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.ngo-feature p {
    color: var(--ngo-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* TWO COLUMN */

.ngo-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.ngo-two h2 {
    color: var(--ngo-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.ngo-two p {
    color: var(--ngo-muted);
    font-size: 15px;
    line-height: 1.85;
}

.ngo-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e0eee6;
    border-radius: 17px;
    box-shadow: 0 12px 30px #16a36a0a;
}

.ngo-info-card h3 {
    color: var(--ngo-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.ngo-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.ngo-info-card li {
    color: var(--ngo-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* CAMPAIGN CARDS */

.ngo-campaign-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.ngo-campaign {
    padding: 27px;
    background: #fff;
    border: 1px solid #e0eee6;
    border-radius: 16px;
}

.ngo-campaign h3 {
    color: var(--ngo-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.ngo-campaign p {
    color: var(--ngo-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* WORKFLOW */

.ngo-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.ngo-workflow {
    background: #fff;
    border: 1px solid #e0eee6;
    padding: 22px;
    border-radius: 14px;
}

.ngo-workflow b {
    color: var(--ngo-green);
    font-size: 13px;
    letter-spacing: 1px;
}

.ngo-workflow h3 {
    color: var(--ngo-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.ngo-workflow p {
    color: var(--ngo-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.ngo-faq-list {
    max-width: 850px;
    margin: auto;
}

.ngo-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e0eee6;
    border-radius: 12px;
    margin-bottom: 13px;
}

.ngo-faq-item h3 {
    color: var(--ngo-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.ngo-faq-item p {
    color: var(--ngo-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.ngo-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #103e35, #16a36a 65%, #1765e9);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.ngo-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.ngo-cta p {
    color: #e7fff0;
    line-height: 1.7;
    margin: 0;
}

.ngo-cta .ngo-btn {
    background: #fff;
    color: var(--ngo-green);
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .ngo-hero-grid,
    .ngo-two {
        grid-template-columns: 1fr;
    }

    .ngo-feature-grid,
    .ngo-campaign-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ngo-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .ngo-container {
        width: min(100% - 28px, 1160px);
    }

    .ngo-hero {
        padding: 55px 0;
    }

    .ngo-section {
        padding: 55px 0;
    }

    .ngo-feature-grid,
    .ngo-campaign-grid,
    .ngo-workflow-grid {
        grid-template-columns: 1fr;
    }

    .ngo-hero p {
        font-size: 15px;
    }

    .ngo-cta {
        display: block;
        padding: 28px;
    }

    .ngo-cta .ngo-btn {
        margin-top: 20px;
    }

}

</style>

<main class="ngo-page">

    <!-- HERO SECTION -->

    <section class="ngo-hero">

        <div class="ngo-container ngo-hero-grid">

            <div>

                <span class="ngo-eyebrow">
                    NGO FUNDRAISING PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build a Powerful
                    <span>Fundraising Portal for Your Cause.</span>
                </h1>

                <p>
                    Bring your mission closer to supporters
                    with a custom NGO fundraising platform.
                    Proximatix Technology helps organizations
                    plan digital donation experiences with
                    fundraising campaigns, donor management,
                    online payment integration, impact updates
                    and volunteer engagement workflows.
                </p>

                <div class="ngo-actions">

                    <a href="/contact" class="ngo-btn">
                        Discuss Your Project
                    </a>

                    <a href="#ngo-features" class="ngo-btn ngo-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="ngo-hero-image">

                <img
                    src="<?php echo ngoEscape($ngoImage); ?>"
                    alt="<?php echo ngoEscape($ngoImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="ngo-section">

        <div class="ngo-container">

            <div class="ngo-heading">

                <span class="ngo-eyebrow">
                    DIGITAL FUNDRAISING SOLUTIONS
                </span>

                <h2>
                    NGO Fundraising Website Development for Nonprofit Organizations
                </h2>

                <p>
                    A fundraising portal provides a central
                    online space where nonprofit organizations
                    can communicate their mission, showcase
                    initiatives, publish campaigns and accept
                    contributions. It can also help teams
                    organize donor information and share
                    updates about their activities.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="ngo-section ngo-soft" id="ngo-features">

        <div class="ngo-container">

            <div class="ngo-heading">

                <span class="ngo-eyebrow">
                    PORTAL FEATURES
                </span>

                <h2>
                    Essential Features of an NGO Fundraising Portal
                </h2>

                <p>
                    Create a digital platform with the
                    capabilities needed to manage campaigns,
                    donations, supporters and organizational
                    activities.
                </p>

            </div>

            <div class="ngo-feature-grid">

                <article class="ngo-feature">
                    <div class="ngo-icon">♥</div>
                    <h3>Online Donation Forms</h3>
                    <p>
                        Provide donation forms that allow
                        supporters to contribute to
                        organizational causes and campaigns.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">◎</div>
                    <h3>Fundraising Campaigns</h3>
                    <p>
                        Create campaign pages with
                        descriptions, fundraising goals,
                        updates and donation options.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">♙</div>
                    <h3>Donor Management</h3>
                    <p>
                        Organize donor profiles, contribution
                        histories and relevant communication
                        information.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">↗</div>
                    <h3>Payment Integration</h3>
                    <p>
                        Integrate a suitable payment gateway
                        to support online contributions
                        through available payment methods.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">▥</div>
                    <h3>Fundraising Progress</h3>
                    <p>
                        Display campaign targets, collected
                        amounts and progress indicators
                        using available donation records.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">✉</div>
                    <h3>Donor Communication</h3>
                    <p>
                        Support donation acknowledgements,
                        campaign notifications and
                        supporter communication workflows.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">♧</div>
                    <h3>Volunteer Registration</h3>
                    <p>
                        Allow interested supporters to
                        register their details and express
                        interest in volunteering.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">♡</div>
                    <h3>Impact Updates</h3>
                    <p>
                        Share campaign updates, project
                        activities, progress reports
                        and organizational stories.
                    </p>
                </article>

                <article class="ngo-feature">
                    <div class="ngo-icon">⚙</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage campaigns, donations,
                        donor records, volunteer details
                        and website content.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- CAMPAIGN TYPES -->

    <section class="ngo-section">

        <div class="ngo-container">

            <div class="ngo-heading">

                <span class="ngo-eyebrow">
                    FUNDRAISING CAMPAIGNS
                </span>

                <h2>
                    Organize Different Causes Through Dedicated Campaign Pages
                </h2>

                <p>
                    Give every fundraising initiative its
                    own page with relevant information,
                    contribution options and progress updates.
                </p>

            </div>

            <div class="ngo-campaign-grid">

                <article class="ngo-campaign">
                    <h3>Education and Scholarships</h3>
                    <p>
                        Create fundraising campaigns
                        supporting education access,
                        learning resources and
                        scholarship initiatives.
                    </p>
                </article>

                <article class="ngo-campaign">
                    <h3>Healthcare and Medical Support</h3>
                    <p>
                        Present campaigns for healthcare
                        assistance, medical support
                        and community health initiatives.
                    </p>
                </article>

                <article class="ngo-campaign">
                    <h3>Food and Community Support</h3>
                    <p>
                        Organize donation initiatives
                        focused on food distribution,
                        essential supplies and
                        community assistance.
                    </p>
                </article>

                <article class="ngo-campaign">
                    <h3>Child Welfare</h3>
                    <p>
                        Showcase initiatives focused
                        on child development, welfare,
                        education and protection.
                    </p>
                </article>

                <article class="ngo-campaign">
                    <h3>Environment and Sustainability</h3>
                    <p>
                        Publish campaigns for
                        environmental awareness,
                        conservation and
                        sustainability projects.
                    </p>
                </article>

                <article class="ngo-campaign">
                    <h3>Emergency Relief</h3>
                    <p>
                        Create dedicated fundraising
                        pages for eligible relief
                        and community response initiatives.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- DONATION MANAGEMENT -->

    <section class="ngo-section ngo-soft">

        <div class="ngo-container ngo-two">

            <div>

                <span class="ngo-eyebrow">
                    DONATION MANAGEMENT
                </span>

                <h2>
                    Organize Donations and Supporter Information in One Place
                </h2>

                <p>
                    A structured donation management
                    workflow helps an NGO maintain
                    contribution records and understand
                    how supporters engage with different
                    fundraising initiatives.
                </p>

                <p>
                    Donation records and donor profiles
                    can be connected to campaign
                    management and administrative
                    reporting according to the
                    organization's requirements.
                </p>

            </div>

            <div class="ngo-info-card">

                <h3>Potential Donation Management Features</h3>

                <ul>
                    <li>Donor profile management</li>
                    <li>Donation history and records</li>
                    <li>Campaign-wise contribution tracking</li>
                    <li>Payment transaction references</li>
                    <li>Donation acknowledgement workflows</li>
                    <li>Donation reports and summaries</li>
                    <li>Donor communication records</li>
                    <li>Administrative access controls</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- PAYMENT AND TRANSPARENCY -->

    <section class="ngo-section">

        <div class="ngo-container ngo-two">

            <div class="ngo-info-card">

                <h3>Potential Reporting Capabilities</h3>

                <ul>
                    <li>Campaign fundraising progress</li>
                    <li>Donation collection summaries</li>
                    <li>Campaign-wise contribution records</li>
                    <li>Donor engagement information</li>
                    <li>Project and activity updates</li>
                    <li>Administrative reports</li>
                </ul>

            </div>

            <div>

                <span class="ngo-eyebrow">
                    PAYMENT AND REPORTING
                </span>

                <h2>
                    Make Donation Management More Organized and Transparent
                </h2>

                <p>
                    Online payment integration can make
                    it easier for supporters to contribute
                    through a convenient digital process.
                    The platform can maintain transaction
                    references and donation records
                    for administrative review.
                </p>

                <p>
                    Reporting features can help NGOs
                    communicate campaign progress
                    and share relevant updates with
                    their supporters.
                </p>

            </div>

        </div>

    </section>

    <!-- VOLUNTEER MANAGEMENT -->

    <section class="ngo-section ngo-soft">

        <div class="ngo-container ngo-two">

            <div>

                <span class="ngo-eyebrow">
                    VOLUNTEER ENGAGEMENT
                </span>

                <h2>
                    Connect Volunteers with Your Organization's Initiatives
                </h2>

                <p>
                    Supporters can contribute to an NGO
                    in different ways beyond financial
                    donations. A volunteer registration
                    module can help organizations collect
                    relevant information from people
                    interested in participating in
                    their activities.
                </p>

                <p>
                    Volunteer information, registration
                    records and participation workflows
                    can be organized through a dedicated
                    administrative interface.
                </p>

            </div>

            <div class="ngo-info-card">

                <h3>Volunteer Portal Features</h3>

                <ul>
                    <li>Volunteer registration forms</li>
                    <li>Volunteer profile information</li>
                    <li>Area of interest selection</li>
                    <li>Availability information</li>
                    <li>Volunteer application records</li>
                    <li>Administrative review workflows</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="ngo-section">

        <div class="ngo-container">

            <div class="ngo-heading">

                <span class="ngo-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Social Cause to Digital Fundraising Platform
                </h2>

                <p>
                    A structured development process
                    helps define the organization's
                    objectives, donation workflows
                    and platform requirements.
                </p>

            </div>

            <div class="ngo-workflow-grid">

                <article class="ngo-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Identify your mission,
                        target supporters and
                        fundraising objectives.
                    </p>
                </article>

                <article class="ngo-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan campaigns, donation
                        forms, payment workflows
                        and donor management.
                    </p>
                </article>

                <article class="ngo-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the website
                        interface and portal
                        functionality according
                        to the agreed scope.
                    </p>
                </article>

                <article class="ngo-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review donation journeys,
                        test important features
                        and prepare deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section class="ngo-section ngo-soft" id="ngo-faq">

        <div class="ngo-container">

            <div class="ngo-heading">

                <span class="ngo-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    NGO Fundraising Portal Development FAQs
                </h2>

                <p>
                    Answers to common questions about
                    NGO websites, online donations
                    and fundraising platform features.
                </p>

            </div>

            <div class="ngo-faq-list">

                <?php foreach ($ngoFaqs as $faq): ?>

                    <article class="ngo-faq-item">

                        <h3>
                            <?php echo ngoEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo ngoEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="ngo-section">

        <div class="ngo-container">

            <div class="ngo-cta">

                <div>

                    <h2>
                        Ready to Build Your NGO Fundraising Portal?
                    </h2>

                    <p>
                        Share your organization's mission,
                        fundraising model and required
                        features. Let's discuss a custom
                        digital platform for your cause.
                    </p>

                </div>

                <a href="/contact" class="ngo-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
