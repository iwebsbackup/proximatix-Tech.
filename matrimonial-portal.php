<?php
/**
 * Proximatix Technology
 * Matrimonial Portal Development Landing Page
 */

// ================= SEO META DATA =================

$pageTitle = "Matrimonial Portal Development Company | Custom Matrimony Website | Proximatix";

$pageDescription = "Build a custom matrimonial website with Proximatix Technology. Develop a matchmaking portal with bride and groom profiles, advanced search, privacy controls, membership plans and admin management.";

$pageKeywords = "matrimonial portal development, matrimony website development, matrimonial website development company, matchmaking portal development, custom matrimony software, online matrimony website, marriage bureau website development, matrimonial web portal";

$pageUrl = "https://proximatix.com/portal-development/matrimonial-portal-development";

$pageImage = "https://proximatix.com/assets/og-matrimonial-portal.png";

$pageImageAlt = "Matrimonial Portal Development Services by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$matrimonialImage = "/assets/matrimonial-portal.jpg";

$matrimonialImageAlt = "Custom matrimonial portal development with online matchmaking and profile discovery";

// ================= HELPER FUNCTION =================

function matrimonialEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$matrimonialFaqs = [

    [
        "question" => "What is matrimonial portal development?",
        "answer" => "Matrimonial portal development involves creating an online platform where individuals or families can register, create profiles, search for potential life partners and connect based on their preferences."
    ],

    [
        "question" => "What features can a matrimonial website include?",
        "answer" => "A matrimonial website can include user registration, bride and groom profiles, profile search, partner preferences, photo management, interest requests, membership plans and administrative controls."
    ],

    [
        "question" => "Can users create and manage their own profiles?",
        "answer" => "Yes. The platform can provide user accounts where members can create, update and manage their personal profiles and partner preferences."
    ],

    [
        "question" => "Can the portal include advanced matchmaking search?",
        "answer" => "Yes. Search filters can be designed around age, location, education, profession, lifestyle preferences and other profile attributes relevant to the platform."
    ],

    [
        "question" => "Can profile privacy be controlled?",
        "answer" => "Privacy settings can be developed to control which profile details are visible to other members and how contact information is shared."
    ],

    [
        "question" => "Can a matrimonial portal have paid memberships?",
        "answer" => "Yes. The business model can include free and paid membership options, subscription plans and premium features based on the platform requirements."
    ],

    [
        "question" => "Can administrators manage member profiles?",
        "answer" => "An administrative dashboard can help manage member accounts, profile reviews, reported content, membership information and other platform activities."
    ],

    [
        "question" => "Will the matrimonial website work on mobile devices?",
        "answer" => "The website can be developed with a responsive design so members can browse profiles, update preferences and use important features on mobile phones, tablets and desktops."
    ]

];

// ================= FAQ SCHEMA =================

$matrimonialFaqSchema = [];

foreach ($matrimonialFaqs as $faq) {

    $matrimonialFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$matrimonialSchema = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "inLanguage" => "en-IN",
            "isPartOf" => ["@id" => "https://proximatix.com/#website"],
            "about" => ["@id" => "https://proximatix.com/#organization"],
            "primaryImageOfPage" => ["@id" => $pageUrl . "#primaryimage"],
            "breadcrumb" => ["@id" => $pageUrl . "#breadcrumb"],
            "mainEntity" => ["@id" => $pageUrl . "#service"]
        ],
        [
            "@type" => "ImageObject",
            "@id" => $pageUrl . "#primaryimage",
            "url" => $pageImage,
            "contentUrl" => $pageImage,
            "caption" => $pageImageAlt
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
                    "item" => "https://proximatix.com/portal-development"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Matrimonial Portal Development",
                    "item" => $pageUrl
                ]
            ]
        ],
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Matrimonial Portal Development",
            "serviceType" => "Matrimonial Website and Matchmaking Portal Development",
            "description" => $pageDescription,
            "url" => $pageUrl,
            "mainEntityOfPage" => ["@id" => $pageUrl . "#webpage"],
            "provider" => ["@id" => "https://proximatix.com/#organization"],
            "areaServed" => [
                "@type" => "Country",
                "name" => "India"
            ],
            "image" => ["@id" => $pageUrl . "#primaryimage"]
        ],
        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",
            "url" => $pageUrl . "#mt-faq",
            "name" => "Matrimonial Portal Development FAQs",
            "isPartOf" => ["@id" => $pageUrl . "#webpage"],
            "mainEntity" => $matrimonialFaqSchema,
            "inLanguage" => "en-IN"
        ]
    ]
];

$matrimonialSchemaJson = json_encode(
    $matrimonialSchema,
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
<?= $matrimonialSchemaJson !== false ? $matrimonialSchemaJson : "{}" ?>
</script>

<style>

.matrimonial-page {
    --mt-navy: #101747;
    --mt-blue: #175ee8;
    --mt-purple: #7628d9;
    --mt-pink: #e72d83;
    --mt-muted: #667085;
    color: #17233d;
}

.matrimonial-page * {
    box-sizing: border-box;
}

.mt-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.mt-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 15%, #fce7f3 0, transparent 35%),
        linear-gradient(135deg, #fff7fb, #ffffff 58%, #f1f5ff);
}

.mt-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.mt-eyebrow {
    display: inline-block;
    color: var(--mt-pink);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.mt-hero h1 {
    font-size: clamp(37px, 5vw, 58px);
    line-height: 1.12;
    color: var(--mt-navy);
    font-weight: 850;
    letter-spacing: -1.4px;
    margin: 0 0 20px;
}

.mt-hero h1 span {
    display: block;
    color: var(--mt-purple);
}

.mt-hero p {
    color: #58657c;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.mt-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.mt-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 23px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 750;
    color: #fff;
    background: linear-gradient(100deg, #7628d9, #e72d83);
    box-shadow: 0 8px 22px #7628d926;
    transition: .2s ease;
}

.mt-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.mt-btn-outline {
    color: var(--mt-purple);
    background: #fff;
    border: 1px solid #e7d5f8;
    box-shadow: none;
}

.mt-btn-outline:hover {
    color: var(--mt-purple);
}

/* HERO IMAGE */

.mt-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #f0dce9;
    box-shadow: 0 20px 50px #7628d91a;
}

.mt-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON */

.mt-section {
    padding: 76px 0;
}

.mt-soft {
    background: #fff7fb;
}

.mt-heading {
    text-align: center;
    max-width: 790px;
    margin: 0 auto 40px;
}

.mt-heading h2 {
    color: var(--mt-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.mt-heading p {
    color: var(--mt-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURE CARDS */

.mt-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.mt-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #f0e4f0;
    transition: .25s ease;
}

.mt-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #7628d910;
}

.mt-feature-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #f5eaff;
    color: var(--mt-purple);
    font-size: 23px;
    margin-bottom: 17px;
}

.mt-feature h3 {
    color: var(--mt-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.mt-feature p {
    color: var(--mt-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* MATCHMAKING */

.mt-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.mt-two h2 {
    color: var(--mt-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.mt-two p {
    color: var(--mt-muted);
    font-size: 15px;
    line-height: 1.85;
}

.mt-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #f0e4f0;
    border-radius: 17px;
    box-shadow: 0 12px 30px #7628d90a;
}

.mt-info-card h3 {
    color: var(--mt-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.mt-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.mt-info-card li {
    color: var(--mt-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* PROFILE TYPES */

.mt-profile-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.mt-profile {
    padding: 28px;
    background: #fff;
    border: 1px solid #f0e4f0;
    border-radius: 16px;
    text-align: center;
}

.mt-profile-icon {
    width: 60px;
    height: 60px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    margin: 0 auto 17px;
    background: #f8e9f7;
    color: var(--mt-pink);
    font-size: 27px;
}

.mt-profile h3 {
    color: var(--mt-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.mt-profile p {
    color: var(--mt-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* WORKFLOW */

.mt-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.mt-workflow {
    background: #fff;
    border: 1px solid #f0e4f0;
    padding: 22px;
    border-radius: 14px;
}

.mt-workflow b {
    color: var(--mt-pink);
    font-size: 13px;
    letter-spacing: 1px;
}

.mt-workflow h3 {
    color: var(--mt-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.mt-workflow p {
    color: var(--mt-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.mt-faq-list {
    max-width: 850px;
    margin: auto;
}

.mt-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #f0e4f0;
    border-radius: 12px;
    margin-bottom: 13px;
}

.mt-faq-item h3 {
    color: var(--mt-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.mt-faq-item p {
    color: var(--mt-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.mt-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #241052, #7628d9 65%, #e72d83);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.mt-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.mt-cta p {
    color: #f8eaff;
    line-height: 1.7;
    margin: 0;
}

.mt-cta .mt-btn {
    background: #fff;
    color: #7628d9;
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .mt-hero-grid,
    .mt-two {
        grid-template-columns: 1fr;
    }

    .mt-feature-grid,
    .mt-profile-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .mt-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .mt-container {
        width: min(100% - 28px, 1160px);
    }

    .mt-hero {
        padding: 55px 0;
    }

    .mt-section {
        padding: 55px 0;
    }

    .mt-feature-grid,
    .mt-profile-grid,
    .mt-workflow-grid {
        grid-template-columns: 1fr;
    }

    .mt-hero p {
        font-size: 15px;
    }

    .mt-cta {
        display: block;
        padding: 28px;
    }

    .mt-cta .mt-btn {
        margin-top: 20px;
    }

}

</style>

<main class="matrimonial-page">

    <!-- HERO SECTION -->

    <section class="mt-hero">

        <div class="mt-container mt-hero-grid">

            <div>

                <span class="mt-eyebrow">
                    MATRIMONIAL PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build Your Own Matrimonial Website.
                    <span>Connect Hearts. Create Relationships.</span>
                </h1>

                <p>
                    Create a digital matchmaking platform where
                    individuals and families can discover
                    compatible life partners. Proximatix
                    Technology helps businesses plan custom
                    matrimonial portals with member profiles,
                    partner preferences, advanced search,
                    privacy controls and profile management
                    workflows.
                </p>

                <div class="mt-actions">

                    <a href="/contact" class="mt-btn">
                        Discuss Your Project
                    </a>

                    <a href="#mt-features" class="mt-btn mt-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="mt-hero-image">

                <img
                    src="<?php echo matrimonialEscape($matrimonialImage); ?>"
                    alt="<?php echo matrimonialEscape($matrimonialImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="mt-section">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    CUSTOM MATRIMONIAL WEBSITE
                </span>

                <h2>
                    Matrimonial Website Development for Modern Matchmaking Businesses
                </h2>

                <p>
                    A matrimonial portal brings profile discovery
                    and partner search together in one organized
                    platform. Members can create profiles, share
                    relevant information, define partner
                    preferences and explore potential matches
                    through a structured online experience.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="mt-section mt-soft" id="mt-features">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    PORTAL FEATURES
                </span>

                <h2>
                    Essential Features of a Matrimonial Portal
                </h2>

                <p>
                    Build a matchmaking platform around
                    your audience, membership model and
                    profile discovery requirements.
                </p>

            </div>

            <div class="mt-feature-grid">

                <article class="mt-feature">
                    <div class="mt-feature-icon">♙</div>
                    <h3>Member Registration</h3>
                    <p>
                        Provide a structured registration
                        process for individuals and families
                        who want to create matrimonial profiles.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">♡</div>
                    <h3>Profile Creation</h3>
                    <p>
                        Allow members to add personal details,
                        education, profession, interests
                        and relevant profile information.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">⌕</div>
                    <h3>Advanced Profile Search</h3>
                    <p>
                        Help members discover profiles using
                        filters such as age, location,
                        education and profession.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">♡</div>
                    <h3>Partner Preferences</h3>
                    <p>
                        Let members define their preferred
                        partner criteria and use them
                        during profile discovery.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">✉</div>
                    <h3>Interest Requests</h3>
                    <p>
                        Enable members to express interest
                        in profiles and manage incoming
                        or outgoing requests.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">▣</div>
                    <h3>Photo Management</h3>
                    <p>
                        Support profile photographs and
                        configurable visibility options
                        based on privacy requirements.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">♙</div>
                    <h3>Member Dashboard</h3>
                    <p>
                        Provide members with a place to
                        manage profiles, preferences,
                        interests and account information.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">♧</div>
                    <h3>Privacy Controls</h3>
                    <p>
                        Define how personal information,
                        photographs and contact details
                        are shared with other members.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">▤</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage member accounts, profile
                        reviews, reported content and
                        membership information.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- PROFILE TYPES -->

    <section class="mt-section">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    MEMBER EXPERIENCE
                </span>

                <h2>
                    A Structured Profile Experience for Every Member
                </h2>

                <p>
                    Organize member information in a way
                    that makes profile discovery and
                    partner preferences easier to manage.
                </p>

            </div>

            <div class="mt-profile-grid">

                <article class="mt-profile">

                    <div class="mt-profile-icon">♙</div>

                    <h3>Bride Profiles</h3>

                    <p>
                        Profile sections for personal
                        information, education, profession,
                        interests and partner preferences.
                    </p>

                </article>

                <article class="mt-profile">

                    <div class="mt-profile-icon">♙</div>

                    <h3>Groom Profiles</h3>

                    <p>
                        Organized profile details to
                        help members share information
                        and explore compatible matches.
                    </p>

                </article>

                <article class="mt-profile">

                    <div class="mt-profile-icon">♧</div>

                    <h3>Family-Managed Profiles</h3>

                    <p>
                        Support profile management
                        workflows for family members
                        where the platform requires them.
                    </p>

                </article>

            </div>

        </div>

    </section>

    <!-- SEARCH AND MATCHMAKING -->

    <section class="mt-section mt-soft">

        <div class="mt-container mt-two">

            <div>

                <span class="mt-eyebrow">
                    PROFILE DISCOVERY
                </span>

                <h2>
                    Make Partner Search More Organized and Relevant
                </h2>

                <p>
                    Profile discovery is an important part
                    of a matrimonial platform. A structured
                    search experience helps members narrow
                    down profiles according to their
                    preferences and requirements.
                </p>

                <p>
                    Search filters and profile attributes
                    can be customized according to the
                    audience and business model of your
                    matrimonial website.
                </p>

            </div>

            <div class="mt-info-card">

                <h3>Potential Search Filters</h3>

                <ul>
                    <li>Age range</li>
                    <li>Location and city</li>
                    <li>Education and qualification</li>
                    <li>Profession and occupation</li>
                    <li>Profile preferences</li>
                    <li>Family and lifestyle information</li>
                    <li>Community preferences where applicable</li>
                    <li>Profile visibility settings</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- MEMBERSHIP MODEL -->

    <section class="mt-section">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    BUSINESS FLEXIBILITY
                </span>

                <h2>
                    Membership Models for Matrimonial Businesses
                </h2>

                <p>
                    Plan membership features around your
                    business requirements, member experience
                    and platform access policies.
                </p>

            </div>

            <div class="mt-feature-grid">

                <article class="mt-feature">
                    <div class="mt-feature-icon">◎</div>
                    <h3>Free Membership</h3>
                    <p>
                        Provide basic registration and
                        selected profile discovery
                        capabilities to members.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">★</div>
                    <h3>Premium Membership</h3>
                    <p>
                        Plan subscription-based access
                        to selected premium features
                        and profile interactions.
                    </p>
                </article>

                <article class="mt-feature">
                    <div class="mt-feature-icon">◇</div>
                    <h3>Membership Management</h3>
                    <p>
                        Organize membership plans,
                        subscription status and
                        member account information.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- PRIVACY -->

    <section class="mt-section mt-soft">

        <div class="mt-container mt-two">

            <div class="mt-info-card">

                <h3>Privacy-Focused Capabilities</h3>

                <ul>
                    <li>Configurable profile visibility</li>
                    <li>Photo access preferences</li>
                    <li>Controlled contact information sharing</li>
                    <li>Member account management</li>
                    <li>Profile review and moderation</li>
                    <li>Report and block workflows</li>
                    <li>Administrative access controls</li>
                </ul>

            </div>

            <div>

                <span class="mt-eyebrow">
                    PRIVACY AND CONTROL
                </span>

                <h2>
                    Build Trust Through Better Profile Privacy
                </h2>

                <p>
                    Matrimonial platforms handle personal
                    profile information. Privacy controls
                    should therefore be considered during
                    the planning and development process.
                </p>

                <p>
                    Proximatix can help define profile
                    visibility, member permissions,
                    moderation workflows and access
                    controls according to your platform
                    requirements.
                </p>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="mt-section">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Matchmaking Idea to Matrimonial Website Launch
                </h2>

                <p>
                    A structured development approach
                    helps define member journeys,
                    platform features and project scope.
                </p>

            </div>

            <div class="mt-workflow-grid">

                <article class="mt-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Identify your audience,
                        matchmaking model and
                        business objectives.
                    </p>
                </article>

                <article class="mt-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan profile fields,
                        membership rules,
                        search and privacy controls.
                    </p>
                </article>

                <article class="mt-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the website interface
                        and portal functionality
                        according to the agreed scope.
                    </p>
                </article>

                <article class="mt-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review member journeys,
                        test key features and
                        prepare deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section class="mt-section mt-soft" id="mt-faq">

        <div class="mt-container">

            <div class="mt-heading">

                <span class="mt-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Matrimonial Portal Development FAQs
                </h2>

                <p>
                    Find answers to common questions
                    about matrimonial website features
                    and development.
                </p>

            </div>

            <div class="mt-faq-list">

                <?php foreach ($matrimonialFaqs as $faq): ?>

                    <article class="mt-faq-item">

                        <h3>
                            <?php echo matrimonialEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo matrimonialEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="mt-section">

        <div class="mt-container">

            <div class="mt-cta">

                <div>

                    <h2>
                        Ready to Build Your Matrimonial Portal?
                    </h2>

                    <p>
                        Share your matchmaking business idea,
                        target audience and required features.
                        Let's discuss a custom matrimonial
                        website for your business.
                    </p>

                </div>

                <a href="/contact" class="mt-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
