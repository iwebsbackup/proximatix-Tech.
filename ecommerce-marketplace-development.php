
<?php
/**
 * Proximatix Technology
 * E-Commerce & Marketplace Development
 */

// ================= SEO META DATA =================

$pageTitle = "E-Commerce Marketplace Development Company | Proximatix";

$pageDescription = "Proximatix provides e-commerce and marketplace development services to build custom online stores, multi-vendor marketplaces, shopping platforms, payment integrations and scalable digital commerce solutions.";

$pageKeywords = "ecommerce marketplace development company, ecommerce website development, multi vendor marketplace development, custom ecommerce development, online shopping platform development, ecommerce software development, marketplace development services, ecommerce development India";

$pageUrl = "https://proximatix.com/ecommerce-marketplace-development";

$pageImage = "https://proximatix.com/assets/ecommerce-marketplace-development.png";

$pageImageAlt = "E-Commerce and Marketplace Development Services by Proximatix";

$pageType = "website";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is e-commerce website development?",
        "answer" => "E-commerce website development involves designing and building online shopping platforms where businesses can display products or services, manage orders and accept supported online payments."
    ],

    [
        "question" => "What is multi-vendor marketplace development?",
        "answer" => "Multi-vendor marketplace development involves building an online platform where multiple sellers can register, manage product listings and receive orders through a centralized marketplace."
    ],

    [
        "question" => "What features should an e-commerce website include?",
        "answer" => "Common e-commerce features include product catalogues, search and filters, customer accounts, shopping carts, checkout, payment integration, order management and administration tools."
    ],

    [
        "question" => "What features are required for a multi-vendor marketplace?",
        "answer" => "A multi-vendor marketplace may include seller registration, vendor dashboards, product management, order handling, commission configuration, customer accounts and marketplace administration."
    ],

    [
        "question" => "How much does e-commerce website development cost?",
        "answer" => "Development cost depends on product complexity, catalogue size, design requirements, payment integrations, shipping workflows, vendor functionality and overall project scope. A project assessment is needed for an accurate estimate."
    ],

    [
        "question" => "How long does it take to build an e-commerce marketplace?",
        "answer" => "The development timeline depends on the number of features, user roles, integrations, design requirements, product workflows and testing scope."
    ],

    [
        "question" => "Can an e-commerce website integrate with payment gateways?",
        "answer" => "Yes. An e-commerce platform can integrate with supported payment providers through their official APIs and documentation to support online checkout and payment workflows."
    ],

    [
        "question" => "Can an e-commerce platform support inventory management?",
        "answer" => "Yes. Inventory features can include product quantities, stock updates, product availability and order-related stock management according to business requirements."
    ],

    [
        "question" => "Can an existing online store be customized?",
        "answer" => "An existing online store can be reviewed and enhanced with suitable design improvements, custom features, integrations, workflows and other functionality depending on its technology and architecture."
    ],

    [
        "question" => "Does Proximatix provide custom marketplace development?",
        "answer" => "Proximatix can discuss custom e-commerce and marketplace requirements, seller and buyer workflows, product management, payment integrations and technical architecture to plan a suitable solution."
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
                    "name" => "E-Commerce Marketplace Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "E-Commerce & Marketplace Development Services",
            "url" => $pageUrl,
            "description" => "Custom e-commerce and marketplace development services, including online store development, multi-vendor marketplaces, product management, order workflows and payment integrations.",
            "serviceType" => [
                "E-Commerce Website Development",
                "Marketplace Development",
                "Multi-Vendor Marketplace Development",
                "Custom Online Store Development",
                "E-Commerce Software Development",
                "Payment Gateway Integration"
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

        <span class="eyebrow">SERVICES • E-COMMERCE & MARKETPLACE DEVELOPMENT</span>

        <h1>
            E-Commerce & Marketplace Development
            <span>Build Powerful Digital Commerce Platforms.</span>
        </h1>

        <p>
            Build custom online stores and
            multi-vendor marketplaces with
            Proximatix. Develop digital commerce
            platforms with product catalogues,
            customer accounts, vendor dashboards,
            order management, payment integrations
            and business-specific workflows.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your E-Commerce Project →
            </a>

            <a class="btn secondary" href="#ecommerce-services">
                Explore Our Services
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
                    ONLINE STORES • MARKETPLACES • DIGITAL COMMERCE
                </span>

                <h2>
                    Build an Online Shopping Experience
                    <span>Designed Around Your Business</span>
                </h2>

            </div>
        </div>

        <p>
            E-commerce has become an important
            channel for businesses that want
            to sell products and services online.
            A well-planned digital commerce
            platform helps businesses organize
            product information, customer
            interactions, orders and payment
            workflows in one place.
        </p>

        <p>
            Depending on the business model,
            an online platform may operate
            as a single-vendor store or a
            multi-vendor marketplace. Each
            model has different requirements
            for product management, customer
            accounts, order processing and
            administration.
        </p>

        <p>
            Proximatix provides custom
            e-commerce and marketplace
            development services to help
            businesses plan and build
            digital shopping platforms
            around their specific requirements.
        </p>

        <p>
            Whether you need a new online
            store, a vendor-based marketplace
            or improvements to an existing
            commerce application, the
            development approach can be
            planned around your product
            catalogue, customer journey
            and business workflows.
        </p>

    </div>
</section>


<!-- ================= E-COMMERCE SERVICES ================= -->

<section class="section light-section" id="ecommerce-services">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">WHAT WE DO</span>

                <h2>
                    Our E-Commerce & Marketplace
                    <span>Development Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Custom E-Commerce Website Development</h3>

                <p>
                    Build online stores with
                    custom product catalogues,
                    customer accounts, shopping
                    carts, checkout and
                    administration functionality.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Multi-Vendor Marketplace Development</h3>

                <p>
                    Develop marketplaces where
                    multiple sellers can register,
                    manage listings and handle
                    orders through a centralized
                    platform.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>Product Catalogue Management</h3>

                <p>
                    Organize product information,
                    categories, images, descriptions,
                    variations and availability
                    through suitable management
                    tools.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Shopping Cart & Checkout Development</h3>

                <p>
                    Build shopping cart and
                    checkout workflows that
                    support product selection,
                    order review and payment
                    initiation.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Payment Gateway Integration</h3>

                <p>
                    Connect online stores
                    with supported payment
                    providers through their
                    official APIs and integration
                    requirements.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Order & Inventory Management</h3>

                <p>
                    Organize order processing,
                    product stock information,
                    availability and relevant
                    administrative workflows.
                </p>
            </article>


            <article class="service-card">
                <b>07</b>

                <h3>Vendor Dashboard Development</h3>

                <p>
                    Provide sellers with
                    suitable tools for managing
                    profiles, product listings,
                    orders and marketplace
                    activities.
                </p>
            </article>


            <article class="service-card">
                <b>08</b>

                <h3>E-Commerce API Integration</h3>

                <p>
                    Connect the platform
                    with supported shipping,
                    payment, accounting and
                    other external business
                    services.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= E-COMMERCE FEATURES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CORE PLATFORM FEATURES</span>

                <h2>
                    Essential Features of
                    <span>an E-Commerce Website</span>
                </h2>

            </div>
        </div>

        <p>
            An e-commerce website should
            provide the functionality required
            to manage products, customers,
            orders and payment workflows.
            The final feature set depends
            on the products being sold
            and the business model.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Product Catalogue</h3>

                <p>
                    Display product names,
                    descriptions, images,
                    categories, pricing and
                    available variations.
                </p>
            </article>


            <article class="service-card">
                <h3>Search & Filters</h3>

                <p>
                    Help customers discover
                    relevant products through
                    search, categories and
                    suitable filtering options.
                </p>
            </article>


            <article class="service-card">
                <h3>Customer Registration</h3>

                <p>
                    Provide customer accounts,
                    login functionality and
                    profile management features.
                </p>
            </article>


            <article class="service-card">
                <h3>Shopping Cart</h3>

                <p>
                    Allow customers to review
                    selected products and
                    manage quantities before
                    checkout.
                </p>
            </article>


            <article class="service-card">
                <h3>Secure Checkout</h3>

                <p>
                    Organize checkout details,
                    order confirmation and
                    supported payment workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Order Tracking</h3>

                <p>
                    Display relevant order
                    information and available
                    order status updates.
                </p>
            </article>


            <article class="service-card">
                <h3>Inventory Management</h3>

                <p>
                    Manage product quantities,
                    availability and stock-related
                    information.
                </p>
            </article>


            <article class="service-card">
                <h3>Admin Dashboard</h3>

                <p>
                    Manage products, customers,
                    orders, content and other
                    online store operations.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= MULTI-VENDOR MARKETPLACE ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">MULTI-VENDOR MARKETPLACE</span>

                <h2>
                    Develop a Multi-Vendor Marketplace
                    <span>with Buyer & Seller Management</span>
                </h2>

            </div>
        </div>

        <p>
            A multi-vendor marketplace allows
            multiple sellers to offer products
            or services through one digital
            platform. Customers can discover
            listings, compare available options
            and place orders through the
            marketplace.
        </p>

        <p>
            Marketplace development requires
            workflows for buyers, sellers
            and platform administrators.
            Each user group may need different
            dashboards, permissions and
            functionality.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Seller Registration</h3>

                <p>
                    Provide seller account
                    creation, profile information
                    and suitable onboarding
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Vendor Dashboard</h3>

                <p>
                    Allow vendors to manage
                    product listings, orders
                    and relevant account
                    information.
                </p>
            </article>


            <article class="service-card">
                <h3>Buyer Accounts</h3>

                <p>
                    Provide customers with
                    account management,
                    product discovery and
                    order-related functionality.
                </p>
            </article>


            <article class="service-card">
                <h3>Commission Management</h3>

                <p>
                    Configure marketplace
                    commission rules and
                    related administrative
                    records according to
                    business requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Order Management</h3>

                <p>
                    Organize marketplace
                    orders, seller assignments
                    and relevant order
                    status workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Marketplace Administration</h3>

                <p>
                    Provide platform-level
                    controls for managing
                    sellers, listings, customers
                    and marketplace settings.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= E-COMMERCE BUSINESS MODELS ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">DIGITAL COMMERCE MODELS</span>

                <h2>
                    E-Commerce Platforms for
                    <span>Different Business Models</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>B2C Online Stores</h3>

                <p>
                    Build online shopping
                    platforms where businesses
                    sell products or services
                    directly to customers.
                </p>
            </article>


            <article class="service-card">
                <h3>B2B E-Commerce Platforms</h3>

                <p>
                    Develop business-focused
                    commerce systems with
                    customer accounts, product
                    catalogues and order
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Multi-Vendor Marketplaces</h3>

                <p>
                    Create platforms where
                    multiple vendors can
                    list and manage products
                    through a shared marketplace.
                </p>
            </article>


            <article class="service-card">
                <h3>Wholesale Commerce Platforms</h3>

                <p>
                    Organize bulk product
                    listings, business enquiries,
                    customer accounts and
                    wholesale order workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Subscription Commerce</h3>

                <p>
                    Develop recurring order
                    and subscription-related
                    shopping workflows where
                    suitable for the business.
                </p>
            </article>


            <article class="service-card">
                <h3>Service Booking Platforms</h3>

                <p>
                    Build digital platforms
                    for service discovery,
                    booking requests and
                    customer management.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= PAYMENT & SHIPPING INTEGRATION ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PAYMENT & SHIPPING INTEGRATION</span>

                <h2>
                    Connect Your Store with
                    <span>Essential Commerce Services</span>
                </h2>

            </div>
        </div>

        <p>
            An e-commerce platform often
            depends on external services
            for payments, shipping, notifications
            and other operational activities.
            Suitable integrations can help
            connect these services with the
            online store.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Payment Gateway Integration</h3>

                <p>
                    Connect supported payment
                    services to checkout workflows
                    and transaction management.
                </p>
            </article>


            <article class="service-card">
                <h3>Shipping Service Integration</h3>

                <p>
                    Connect compatible shipping
                    providers for supported
                    delivery and order workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Order Notifications</h3>

                <p>
                    Provide relevant order
                    confirmations and status
                    notifications through
                    supported communication
                    channels.
                </p>
            </article>


            <article class="service-card">
                <h3>Accounting Integration</h3>

                <p>
                    Connect compatible accounting
                    systems to support selected
                    order and financial workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>CRM Integration</h3>

                <p>
                    Connect customer and
                    order-related information
                    with supported CRM systems.
                </p>
            </article>


            <article class="service-card">
                <h3>Analytics Integration</h3>

                <p>
                    Connect suitable analytics
                    tools to understand website
                    activity and customer
                    interactions.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= TECHNOLOGY STACK ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">TECHNOLOGY & ARCHITECTURE</span>

                <h2>
                    Technologies for E-Commerce
                    <span>Website Development</span>
                </h2>

            </div>
        </div>

        <p>
            Technology selection depends
            on catalogue size, platform
            functionality, expected usage,
            integration requirements and
            future development plans.
            The technology stack should
            support the actual commerce
            workflows of the business.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Frontend Development</h3>

                <p>
                    React.js and other suitable
                    frontend technologies can
                    be used to develop responsive
                    shopping interfaces and
                    customer dashboards.
                </p>
            </article>


            <article class="service-card">
                <h3>Backend Development</h3>

                <p>
                    Node.js, PHP, Python and
                    other backend technologies
                    can support product management,
                    order processing and
                    business logic.
                </p>
            </article>


            <article class="service-card">
                <h3>Database Management</h3>

                <p>
                    MySQL, PostgreSQL, MongoDB
                    and other database systems
                    can support product, customer,
                    seller and order information.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment APIs</h3>

                <p>
                    Integrate supported payment
                    provider APIs according
                    to their official technical
                    documentation.
                </p>
            </article>


            <article class="service-card">
                <h3>Cloud Infrastructure</h3>

                <p>
                    Plan suitable hosting,
                    deployment, backups and
                    monitoring for the
                    e-commerce application.
                </p>
            </article>


            <article class="service-card">
                <h3>Security & Access Management</h3>

                <p>
                    Consider secure authentication,
                    user permissions, protected
                    communication and appropriate
                    application controls.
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
                    Our E-Commerce & Marketplace
                    <span>Development Process</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Business Requirement Discovery</h3>

                <p>
                    Understand the business
                    model, products, target
                    customers and platform
                    requirements.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Planning & Architecture</h3>

                <p>
                    Define product structure,
                    user roles, order workflows,
                    payment requirements and
                    technical architecture.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>UI/UX Design</h3>

                <p>
                    Plan shopping interfaces,
                    product pages, navigation,
                    checkout and user dashboards.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Application Development</h3>

                <p>
                    Build frontend interfaces,
                    backend functionality,
                    database structures and
                    required platform modules.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Integration & Testing</h3>

                <p>
                    Review checkout workflows,
                    payment integrations,
                    order management and
                    supported external services.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Deployment & Improvement</h3>

                <p>
                    Prepare the platform
                    for launch and plan future
                    improvements based on
                    business requirements.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= BUSINESS BENEFITS ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    How E-Commerce Software
                    <span>Can Support Your Business</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Online Product Availability</h3>

                <p>
                    Present product information
                    through an online platform
                    accessible to customers.
                </p>
            </article>


            <article class="service-card">
                <h3>Centralized Order Management</h3>

                <p>
                    Organize order information
                    and related workflows
                    through a centralized system.
                </p>
            </article>


            <article class="service-card">
                <h3>Vendor Management</h3>

                <p>
                    Support seller accounts,
                    product listings and
                    vendor-related activities
                    in marketplace platforms.
                </p>
            </article>


            <article class="service-card">
                <h3>Connected Payment Workflows</h3>

                <p>
                    Integrate supported
                    payment services into
                    customer checkout processes.
                </p>
            </article>


            <article class="service-card">
                <h3>Product & Inventory Visibility</h3>

                <p>
                    Organize product details,
                    availability and inventory
                    information for platform
                    administrators.
                </p>
            </article>


            <article class="service-card">
                <h3>Business Reporting</h3>

                <p>
                    Present relevant order,
                    product and customer
                    information through reports
                    and dashboards.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= ADDITIONAL SEO CONTENT ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CUSTOM E-COMMERCE DEVELOPMENT</span>

                <h2>
                    Plan a Digital Commerce Platform
                    <span>Around Your Business Goals</span>
                </h2>

            </div>
        </div>

        <p>
            E-commerce development should
            begin with a clear understanding
            of the products or services being
            offered, the intended customers
            and the business's order management
            requirements.
        </p>

        <p>
            A single-vendor online store
            generally needs product management,
            customer accounts, checkout,
            payment integration and order
            administration. A multi-vendor
            marketplace introduces additional
            requirements such as seller
            registration, vendor dashboards,
            marketplace commissions and
            seller-related order workflows.
        </p>

        <p>
            Product catalogue planning is
            another important part of the
            development process. Product
            categories, descriptions, images,
            variations and availability
            should be organized to support
            product discovery and management.
        </p>

        <p>
            Payment and shipping integrations
            should be selected according to
            the business location, provider
            availability and operational
            requirements. The implementation
            should follow the official
            documentation of the selected
            service providers.
        </p>

        <p>
            Security and access management
            are important for customer accounts,
            seller dashboards and administrative
            functionality. Appropriate controls
            should be planned for user access
            and application data.
        </p>

        <p>
            Proximatix helps businesses
            plan custom e-commerce websites
            and marketplace applications
            according to their product
            catalogue, business workflows
            and digital commerce objectives.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="ecommerce-faqs">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    E-Commerce & Marketplace
                    <span>Development FAQs</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $faq): ?>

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

<section class="section light-section">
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

                <h3>Fintech Software Development</h3>

                <p>
                    Build financial applications
                    with payment workflows,
                    transaction management and
                    supported payment integrations.
                </p>

                <a href="/fintech-software-development">
                    Explore Fintech Development →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>SaaS Product Development</h3>

                <p>
                    Develop cloud-based software
                    platforms with custom
                    functionality, user management
                    and subscription workflows.
                </p>

                <a href="/saas-product-development">
                    Explore SaaS Development →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>API Development & System Integration</h3>

                <p>
                    Connect e-commerce platforms
                    with compatible payment,
                    shipping and business systems.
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
            LET'S BUILD YOUR DIGITAL COMMERCE PLATFORM
        </span>

        <h2>
            Planning to Build an E-Commerce Website?
            <br>
            <span>Let's Discuss Your Marketplace Idea.</span>
        </h2>

        <p>
            Share your online store or
            marketplace concept, product
            requirements and business goals
            with Proximatix. Let's discuss
            a suitable development approach
            for your digital commerce platform.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your E-Commerce Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
