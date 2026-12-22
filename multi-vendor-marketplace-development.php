
<?php
/**
 * Proximatix Technology
 * Multi Vendor Marketplace Development
 */

// ================= SEO META DATA =================

$pageTitle = "Multi Vendor Marketplace Development Company | Proximatix";

$pageDescription = "Proximatix provides multi vendor marketplace development services to build scalable online marketplaces with vendor dashboards, product management, payment integration, order management and custom features.";

$pageKeywords = "multi vendor marketplace development, multi vendor marketplace development company, marketplace development services, multi vendor ecommerce development, custom marketplace development, online marketplace development, vendor marketplace software, marketplace website development";

$pageUrl = "https://proximatix.com/multi-vendor-marketplace-development";

$pageImage = "https://proximatix.com/assets/multi-vendor-marketplace-development.png";

$pageImageAlt = "Multi Vendor Marketplace Development Services by Proximatix";

$pageType = "website";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is multi vendor marketplace development?",
        "answer" => "Multi vendor marketplace development is the process of building an online platform where multiple sellers or vendors can register, list products or services, manage orders and sell to customers through a shared marketplace."
    ],

    [
        "question" => "What features should a multi vendor marketplace have?",
        "answer" => "Common features include vendor registration, seller dashboards, product management, customer accounts, shopping carts, payment integration, order management, commission management, reviews and an administration panel."
    ],

    [
        "question" => "How much does multi vendor marketplace development cost?",
        "answer" => "The development cost depends on marketplace complexity, vendor features, payment integrations, product management, custom functionality, technology stack and project scope. A detailed requirement assessment helps determine the estimated cost."
    ],

    [
        "question" => "How long does it take to develop a multi vendor marketplace?",
        "answer" => "The development timeline depends on the number of features, design requirements, vendor workflows, integrations, testing and deployment requirements. A focused marketplace MVP generally requires less effort than a feature-rich enterprise platform."
    ],

    [
        "question" => "Can vendors manage their own products and orders?",
        "answer" => "Yes. A multi vendor marketplace can provide individual vendor dashboards where sellers can manage products, inventory, pricing, orders and other permitted activities."
    ],

    [
        "question" => "Can a multi vendor marketplace support multiple payment methods?",
        "answer" => "Yes. A marketplace can integrate suitable payment gateways and payment workflows. Vendor payouts, platform commissions and payment settlements should be designed according to the selected payment provider and business requirements."
    ],

    [
        "question" => "Which technologies are used for marketplace development?",
        "answer" => "Marketplace development may use React.js, Node.js, PHP, Laravel, MySQL, MongoDB and other technologies depending on application requirements, integrations and scalability needs."
    ],

    [
        "question" => "Does Proximatix provide custom multi vendor marketplace development?",
        "answer" => "Proximatix can discuss custom marketplace development requirements, including vendor management, customer experiences, product management, payment integration, administration and business-specific workflows."
    ]

];


// ================= FAQ SCHEMA =================

$faqSchemaItems = [];

foreach ($faqs as $faq) {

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

$structuredData = [

    "@context" => "https://schema.org",

    "@graph" => [

        [
            "@type" => "Organization",
            "@id" => "https://proximatix.com/#organization",
            "name" => "Proximatix",
            "url" => "https://proximatix.com/"
        ],

        [
            "@type" => "WebSite",
            "@id" => "https://proximatix.com/#website",
            "url" => "https://proximatix.com/",
            "name" => "Proximatix",
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
            ]
        ],

        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "keywords" => $pageKeywords,
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],
            "about" => [
                "@id" => $pageUrl . "#service"
            ],
            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
            ],
            "primaryImageOfPage" => [
                "@type" => "ImageObject",
                "url" => $pageImage
            ],
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "inLanguage" => "en-IN"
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
                    "name" => "Services",
                    "item" => "https://proximatix.com/services"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Multi Vendor Marketplace Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Multi Vendor Marketplace Development Services",
            "url" => $pageUrl,
            "description" => "Custom multi vendor marketplace development services for building online platforms with vendor management, product listings, customer experiences, order management and payment integrations.",
            "serviceType" => [
                "Multi Vendor Marketplace Development",
                "Online Marketplace Development",
                "Marketplace Website Development",
                "Vendor Management Software",
                "E-commerce Marketplace Development",
                "Custom Marketplace Software"
            ],
            "provider" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "India"
            ],
            "image" => $pageImage
        ],

        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",
            "mainEntity" => $faqSchemaItems
        ]

    ]

];


$schemaJson = json_encode(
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

<?php if ($schemaJson): ?>
<script type="application/ld+json">
<?php echo $schemaJson; ?>
</script>
<?php endif; ?>


<!-- ================= HERO SECTION ================= -->

<section class="inner-hero">
    <div class="container">

        <span class="eyebrow">E-COMMERCE • MARKETPLACE DEVELOPMENT</span>

        <h1>
            Multi Vendor Marketplace Development
            <span>Build a Powerful Online Marketplace.</span>
        </h1>

        <p>
            Build a scalable online marketplace where
            multiple vendors can sell products and
            services through one platform. Proximatix
            helps businesses develop custom marketplace
            solutions with vendor dashboards, product
            management, order processing and payment
            integrations.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Marketplace Project →
            </a>

            <a class="btn secondary" href="#marketplace-services">
                Explore Marketplace Services
            </a>

        </div>

    </div>
</section>


<!-- ================= INTRODUCTION ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">
                    CONNECT • SELL • GROW
                </span>

                <h2>
                    Build a Multi Vendor Marketplace
                    <span>for Your Digital Business</span>
                </h2>

            </div>
        </div>

        <p>
            Online marketplaces bring multiple sellers
            and customers together through a shared
            digital platform. Unlike a traditional
            online store managed by a single seller,
            a multi vendor marketplace allows different
            vendors to register, list their products
            or services and manage their own operations.
        </p>

        <p>
            A well-designed marketplace needs more
            than product listings and shopping carts.
            It requires vendor management, customer
            accounts, order processing, commission
            management, payment workflows and
            administrative controls.
        </p>

        <p>
            Proximatix helps businesses explore
            custom multi vendor marketplace development
            based on their business model, target
            audience, product categories and
            operational requirements.
        </p>

        <p>
            Whether you want to build a B2B marketplace,
            B2C platform, service marketplace or
            niche e-commerce platform, the right
            architecture can support your marketplace
            operations and future development.
        </p>

    </div>
</section>


<!-- ================= MARKETPLACE SERVICES ================= -->

<section class="section light-section" id="marketplace-services">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">WHAT WE DO</span>

                <h2>
                    Our Multi Vendor Marketplace
                    <span>Development Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Custom Marketplace Development</h3>

                <p>
                    Build marketplace platforms
                    designed around your business
                    model, customer requirements
                    and vendor workflows.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>

                <h3>Vendor Management System</h3>

                <p>
                    Develop vendor registration,
                    profile management, seller
                    dashboards and vendor
                    activity management.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>

                <h3>Product & Inventory Management</h3>

                <p>
                    Enable vendors to manage
                    product listings, pricing,
                    categories, inventory and
                    product information.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>

                <h3>Order Management System</h3>

                <p>
                    Manage customer orders,
                    order status, fulfilment
                    workflows, cancellations
                    and returns.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>

                <h3>Payment Gateway Integration</h3>

                <p>
                    Integrate suitable payment
                    providers and support
                    payment workflows based
                    on marketplace requirements.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>

                <h3>Commission & Payout Management</h3>

                <p>
                    Configure marketplace
                    commission rules, vendor
                    earnings and supported
                    settlement workflows.
                </p>
            </article>

            <article class="service-card">
                <b>07</b>

                <h3>Marketplace Admin Panel</h3>

                <p>
                    Manage vendors, customers,
                    products, orders, categories,
                    platform settings and
                    marketplace operations.
                </p>
            </article>

            <article class="service-card">
                <b>08</b>

                <h3>Marketplace Maintenance</h3>

                <p>
                    Support application updates,
                    feature improvements, bug
                    fixing and ongoing technical
                    requirements.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= MARKETPLACE FEATURES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PLATFORM FUNCTIONALITY</span>

                <h2>
                    Essential Features of a
                    <span>Multi Vendor Marketplace</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Vendor Registration</h3>

                <p>
                    Allow sellers to register,
                    submit business details and
                    create marketplace accounts
                    subject to approval.
                </p>
            </article>

            <article class="service-card">
                <h3>Individual Vendor Dashboard</h3>

                <p>
                    Provide vendors with a
                    dedicated dashboard to
                    manage their products,
                    orders and business activity.
                </p>
            </article>

            <article class="service-card">
                <h3>Product Listings</h3>

                <p>
                    Allow sellers to add
                    product descriptions,
                    images, pricing, categories
                    and relevant attributes.
                </p>
            </article>

            <article class="service-card">
                <h3>Customer Accounts</h3>

                <p>
                    Enable customers to register,
                    manage profiles, save
                    addresses and review
                    their orders.
                </p>
            </article>

            <article class="service-card">
                <h3>Search & Filters</h3>

                <p>
                    Help customers discover
                    relevant products and
                    vendors through search,
                    categories and filters.
                </p>
            </article>

            <article class="service-card">
                <h3>Shopping Cart & Checkout</h3>

                <p>
                    Provide cart management
                    and checkout workflows
                    for customer purchases.
                </p>
            </article>

            <article class="service-card">
                <h3>Reviews & Ratings</h3>

                <p>
                    Allow customers to share
                    feedback and ratings
                    according to marketplace
                    review policies.
                </p>
            </article>

            <article class="service-card">
                <h3>Reports & Analytics</h3>

                <p>
                    Provide relevant information
                    about orders, sales, vendors
                    and marketplace activity.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= MARKETPLACE TYPES ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">MARKETPLACE BUSINESS MODELS</span>

                <h2>
                    Types of Online Marketplaces
                    <span>You Can Build</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>B2B Marketplace</h3>

                <p>
                    Build platforms where
                    businesses can discover
                    suppliers, compare products
                    and manage business enquiries.
                </p>
            </article>

            <article class="service-card">
                <h3>B2C Marketplace</h3>

                <p>
                    Create platforms where
                    multiple sellers offer
                    products directly to
                    individual customers.
                </p>
            </article>

            <article class="service-card">
                <h3>C2C Marketplace</h3>

                <p>
                    Develop platforms that
                    allow individual users
                    to list products or
                    services for other users.
                </p>
            </article>

            <article class="service-card">
                <h3>Service Marketplace</h3>

                <p>
                    Connect service providers
                    with customers through
                    listings, enquiries,
                    bookings and reviews.
                </p>
            </article>

            <article class="service-card">
                <h3>Rental Marketplace</h3>

                <p>
                    Build platforms for
                    listing, discovering
                    and requesting rental
                    products or properties.
                </p>
            </article>

            <article class="service-card">
                <h3>Niche Marketplace</h3>

                <p>
                    Create specialized
                    marketplaces for selected
                    industries, products,
                    services or communities.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= VENDOR MANAGEMENT ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">VENDOR OPERATIONS</span>

                <h2>
                    Simplify Seller Operations with
                    <span>Vendor Management Features</span>
                </h2>

            </div>
        </div>

        <p>
            Vendor management is a core part of
            multi vendor marketplace development.
            Each seller needs suitable tools to
            manage products, track orders and
            review marketplace activity, while
            administrators need controls to
            manage the overall platform.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Vendor Onboarding</h3>

                <p>
                    Manage seller registration,
                    profile information and
                    account approval workflows.
                </p>
            </article>

            <article class="service-card">
                <h3>Seller Product Management</h3>

                <p>
                    Allow vendors to create,
                    edit and manage their
                    product catalogues.
                </p>
            </article>

            <article class="service-card">
                <h3>Inventory Tracking</h3>

                <p>
                    Track available product
                    quantities and support
                    inventory updates.
                </p>
            </article>

            <article class="service-card">
                <h3>Vendor Order Management</h3>

                <p>
                    Help sellers view and
                    process orders assigned
                    to their marketplace accounts.
                </p>
            </article>

            <article class="service-card">
                <h3>Vendor Earnings</h3>

                <p>
                    Display relevant sales,
                    commission and earnings
                    information for sellers.
                </p>
            </article>

            <article class="service-card">
                <h3>Vendor Performance Reports</h3>

                <p>
                    Review seller activity,
                    order information and
                    marketplace performance.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= PAYMENT & COMMISSION ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PAYMENTS • COMMISSIONS • SETTLEMENTS</span>

                <h2>
                    Marketplace Payment &
                    <span>Commission Management</span>
                </h2>

            </div>
        </div>

        <p>
            Payment workflows in a multi vendor
            marketplace need to account for
            customer payments, platform commissions,
            vendor earnings, refunds and settlement
            requirements. These processes should
            be planned according to the marketplace
            business model and selected payment provider.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Payment Gateway Integration</h3>

                <p>
                    Connect supported payment
                    providers for customer
                    checkout and transaction
                    processing.
                </p>
            </article>

            <article class="service-card">
                <h3>Commission Configuration</h3>

                <p>
                    Define platform commission
                    rules based on vendor,
                    product category or
                    transaction requirements.
                </p>
            </article>

            <article class="service-card">
                <h3>Vendor Payout Workflows</h3>

                <p>
                    Organize vendor settlement
                    information and supported
                    payout processes.
                </p>
            </article>

            <article class="service-card">
                <h3>Refund Management</h3>

                <p>
                    Support refund and
                    cancellation workflows
                    based on marketplace
                    policies.
                </p>
            </article>

            <article class="service-card">
                <h3>Transaction Records</h3>

                <p>
                    Maintain relevant payment,
                    order and commission
                    information for
                    administrative review.
                </p>
            </article>

            <article class="service-card">
                <h3>Payment Reports</h3>

                <p>
                    Provide transaction and
                    settlement reports to
                    support marketplace
                    operations.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= TECHNOLOGY STACK ================= -->

<section class="section" id="technology-stack">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">TECHNOLOGY & DEVELOPMENT</span>

                <h2>
                    Technologies Used for
                    <span>Marketplace Development</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Frontend Technologies</h3>

                <p>
                    React.js, JavaScript, HTML5,
                    CSS3 and Bootstrap can support
                    responsive marketplace
                    interfaces.
                </p>
            </article>

            <article class="service-card">
                <h3>Backend Technologies</h3>

                <p>
                    Node.js, Express.js, PHP
                    and Laravel can support
                    backend application logic
                    and marketplace workflows.
                </p>
            </article>

            <article class="service-card">
                <h3>Database Technologies</h3>

                <p>
                    MySQL, PostgreSQL and MongoDB
                    can support marketplace
                    records, vendor information
                    and product data.
                </p>
            </article>

            <article class="service-card">
                <h3>Payment Integrations</h3>

                <p>
                    Integrate suitable payment
                    gateway services according
                    to business, regional and
                    provider requirements.
                </p>
            </article>

            <article class="service-card">
                <h3>Cloud & Hosting</h3>

                <p>
                    Plan suitable hosting,
                    deployment and infrastructure
                    for marketplace operations.
                </p>
            </article>

            <article class="service-card">
                <h3>API & Third-Party Integration</h3>

                <p>
                    Connect marketplace
                    functionality with external
                    services and business
                    applications through APIs.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= DEVELOPMENT PROCESS ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Our Multi Vendor Marketplace
                    <span>Development Process</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Business Requirement Analysis</h3>

                <p>
                    Understand the marketplace
                    business model, target users,
                    vendor workflows and
                    project objectives.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>

                <h3>Marketplace Planning</h3>

                <p>
                    Define essential features,
                    user roles, commission
                    rules, integrations and
                    development scope.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>

                <h3>UI/UX Design</h3>

                <p>
                    Design customer interfaces,
                    vendor dashboards,
                    administration screens
                    and user workflows.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>

                <h3>Development & Integration</h3>

                <p>
                    Develop frontend, backend,
                    database structures,
                    vendor features and
                    payment integrations.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>

                <h3>Testing & Quality Assurance</h3>

                <p>
                    Test user registration,
                    vendor workflows, product
                    management, orders and
                    payment processes.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>

                <h3>Deployment & Improvements</h3>

                <p>
                    Prepare the marketplace
                    for deployment and plan
                    future enhancements based
                    on business requirements.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= MARKETPLACE BENEFITS ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    Benefits of Building a
                    <span>Multi Vendor Marketplace</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Multiple Seller Participation</h3>

                <p>
                    Bring different vendors
                    together on one digital
                    platform.
                </p>
            </article>

            <article class="service-card">
                <h3>Centralized Administration</h3>

                <p>
                    Manage vendors, customers,
                    orders and platform
                    settings from a central
                    administration panel.
                </p>
            </article>

            <article class="service-card">
                <h3>Expanded Product Selection</h3>

                <p>
                    Support product and
                    service listings from
                    multiple marketplace
                    sellers.
                </p>
            </article>

            <article class="service-card">
                <h3>Organized Vendor Workflows</h3>

                <p>
                    Provide sellers with
                    dedicated tools for
                    product and order
                    management.
                </p>
            </article>

            <article class="service-card">
                <h3>Flexible Business Models</h3>

                <p>
                    Support different
                    marketplace categories,
                    commission structures
                    and seller arrangements.
                </p>
            </article>

            <article class="service-card">
                <h3>Future Platform Expansion</h3>

                <p>
                    Plan additional features
                    and integrations as
                    marketplace requirements
                    evolve.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section light-section" id="marketplace-faqs">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Multi Vendor Marketplace
                    <span>Development FAQs</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $index => $faq): ?>

                <article class="service-card">

                    <h3>
                        <?php echo htmlspecialchars(
                            $faq["question"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars(
                            $faq["answer"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- ================= RELATED SERVICES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">RELATED DEVELOPMENT SERVICES</span>

                <h2>
                    Explore More
                    <span>Proximatix Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>E-commerce Development</h3>

                <p>
                    Build online shopping
                    platforms with product
                    catalogues, cart functionality
                    and checkout workflows.
                </p>

                <a href="/ecommerce-development">
                    Explore E-commerce Development →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Custom Software Development</h3>

                <p>
                    Develop business applications
                    designed around your
                    requirements and workflows.
                </p>

                <a href="/custom-software-development">
                    Explore Custom Software →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>API Development & Integration</h3>

                <p>
                    Connect marketplace systems
                    with external applications
                    and third-party platforms.
                </p>

                <a href="/api-development-integration">
                    Explore API Development →
                </a>

            </article>

        </div>

    </div>
</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">
            BUILD YOUR ONLINE MARKETPLACE
        </span>

        <h2>
            Ready to Build Your Multi Vendor Marketplace?
            <br>
            <span>Let's Discuss Your Business Idea.</span>
        </h2>

        <p>
            Share your marketplace concept,
            vendor requirements, business
            model and desired features with
            Proximatix. Let's discuss a
            practical marketplace development
            approach for your business.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Marketplace Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; 