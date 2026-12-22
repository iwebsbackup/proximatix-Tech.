
<?php
/**
 * Proximatix Technology
 * Fintech & Payment Gateway Integration
 */

// ================= SEO META DATA =================

$pageTitle = "Fintech Software Development Company | Proximatix";

$pageDescription = "Proximatix provides fintech software development services, payment gateway integration and custom financial application development for businesses. Build secure digital payment solutions and financial platforms.";

$pageKeywords = "fintech app development company, fintech software development, payment gateway integration, financial software development, fintech application development, digital payment solutions, payment integration services, fintech development India";

$pageUrl = "https://proximatix.com/fintech-software-development";

$pageImage = "https://proximatix.com/assets/fintech-software-development.png";

$pageImageAlt = "Fintech Software Development and Payment Gateway Integration by Proximatix";

$pageType = "website";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is fintech software development?",
        "answer" => "Fintech software development involves building digital applications and platforms for financial services, digital payments, transaction management, financial workflows and related business operations."
    ],

    [
        "question" => "What is payment gateway integration?",
        "answer" => "Payment gateway integration connects a website or application with a payment service provider so that it can initiate and process supported online payment transactions."
    ],

    [
        "question" => "What features should a fintech application include?",
        "answer" => "Depending on its purpose, a fintech application may include user registration, authentication, payment processing, transaction history, dashboards, notifications, reporting and administrative controls."
    ],

    [
        "question" => "How much does fintech application development cost?",
        "answer" => "Fintech development cost depends on application complexity, payment integrations, security requirements, user roles, transaction workflows, infrastructure and compliance-related requirements. A project assessment is needed for an accurate estimate."
    ],

    [
        "question" => "Which payment gateways can be integrated?",
        "answer" => "Payment gateway selection depends on the business location, supported payment methods, provider availability and project requirements. Integration should follow the selected provider's official APIs and documentation."
    ],

    [
        "question" => "Is security important in fintech software?",
        "answer" => "Yes. Financial applications require careful attention to authentication, authorization, secure communication, transaction validation, data protection, monitoring and appropriate security controls."
    ],

    [
        "question" => "Can fintech software support recurring payments?",
        "answer" => "Recurring payment functionality may be implemented when supported by the selected payment provider, business model and applicable authorization requirements."
    ],

    [
        "question" => "Can fintech applications integrate with business systems?",
        "answer" => "Yes. Fintech applications can connect with compatible accounting systems, CRM platforms, ERP software and other business applications through supported APIs and integration methods."
    ],

    [
        "question" => "How long does fintech software development take?",
        "answer" => "The timeline depends on application complexity, transaction workflows, integrations, security requirements, testing and deployment scope."
    ],

    [
        "question" => "Does Proximatix provide custom fintech development?",
        "answer" => "Proximatix can discuss custom fintech application requirements, payment gateway integration, transaction workflows, dashboards and technical architecture to plan a suitable software solution."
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
                    "name" => "Fintech Software Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Fintech & Payment Gateway Integration",
            "url" => $pageUrl,
            "description" => "Custom fintech software development and payment gateway integration services for businesses, including digital payment workflows, financial applications, transaction management and system integrations.",
            "serviceType" => [
                "Fintech Software Development",
                "Financial Application Development",
                "Payment Gateway Integration",
                "Digital Payment Solutions",
                "Financial System Integration"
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

        <span class="eyebrow">SERVICES • FINTECH SOFTWARE DEVELOPMENT</span>

        <h1>
            Fintech Software Development
            <span>Powering Secure Digital Financial Solutions.</span>
        </h1>

        <p>
            Build custom financial applications
            and connected payment experiences
            with fintech software development
            services from Proximatix. Develop
            digital payment workflows, financial
            dashboards, transaction management
            systems and payment gateway
            integrations around your business needs.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Fintech Project →
            </a>

            <a class="btn secondary" href="#fintech-services">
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
                    FINANCIAL TECHNOLOGY • PAYMENTS • INTEGRATION
                </span>

                <h2>
                    Develop Digital Financial Products
                    <span>for Connected Business Operations</span>
                </h2>

            </div>
        </div>

        <p>
            Financial technology is changing how
            businesses manage payments, transactions
            and financial services. Customers
            increasingly interact with digital
            platforms for online payments,
            account-related activities and
            financial information.
        </p>

        <p>
            Businesses that want to introduce
            digital financial services need
            applications that support their
            specific workflows, user requirements
            and integration needs. These systems
            may include payment processing,
            transaction records, administrative
            dashboards and financial reporting.
        </p>

        <p>
            Proximatix provides fintech software
            development and payment gateway
            integration services to help businesses
            plan and build custom digital solutions.
            Development can be organized around
            the application's purpose, selected
            service providers and technical
            requirements.
        </p>

        <p>
            Whether you are building a payment
            platform, integrating online payments
            into an existing website or developing
            a custom financial application,
            the solution should be designed
            with security, reliability and
            appropriate controls in mind.
        </p>

    </div>
</section>


<!-- ================= FINTECH SERVICES ================= -->

<section class="section light-section" id="fintech-services">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">WHAT WE DO</span>

                <h2>
                    Our Fintech Software
                    <span>Development Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Custom Fintech Application Development</h3>

                <p>
                    Develop custom financial
                    applications with user
                    management, dashboards,
                    transaction workflows and
                    business-specific functionality.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Payment Gateway Integration</h3>

                <p>
                    Connect websites and
                    applications with supported
                    payment gateway providers
                    to enable online payment
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>Digital Payment Solutions</h3>

                <p>
                    Develop application features
                    for digital payment initiation,
                    payment status tracking and
                    transaction-related workflows.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Transaction Management Systems</h3>

                <p>
                    Organize transaction records,
                    payment references, status
                    information and administrative
                    transaction workflows.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Financial Dashboards & Reporting</h3>

                <p>
                    Build dashboards and reports
                    to present relevant payment
                    activity, transaction summaries
                    and business information.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Payment API Integration</h3>

                <p>
                    Integrate compatible payment
                    APIs and related services
                    according to the selected
                    provider's technical
                    documentation.
                </p>
            </article>


            <article class="service-card">
                <b>07</b>

                <h3>Recurring Payment Workflows</h3>

                <p>
                    Implement recurring payment
                    functionality where supported
                    by the selected payment provider
                    and business requirements.
                </p>
            </article>


            <article class="service-card">
                <b>08</b>

                <h3>Financial System Integration</h3>

                <p>
                    Connect compatible financial
                    applications with accounting,
                    CRM, ERP and other business
                    systems through APIs.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= PAYMENT GATEWAY ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PAYMENT GATEWAY INTEGRATION</span>

                <h2>
                    Connect Your Application
                    <span>with Online Payment Services</span>
                </h2>

            </div>
        </div>

        <p>
            Payment gateway integration allows
            a website or application to connect
            with a supported payment provider.
            It helps businesses initiate payment
            requests, receive transaction updates
            and manage payment-related workflows.
        </p>

        <p>
            The integration process depends
            on the selected provider, supported
            payment methods, business location
            and application requirements.
            Implementation should follow the
            provider's official APIs,
            documentation and security guidelines.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Payment Initiation</h3>

                <p>
                    Connect application checkout
                    workflows with the selected
                    payment service provider.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment Status Updates</h3>

                <p>
                    Handle supported transaction
                    status responses and payment
                    confirmation workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Transaction Records</h3>

                <p>
                    Organize payment references,
                    transaction details and
                    relevant application records.
                </p>
            </article>


            <article class="service-card">
                <h3>Refund & Cancellation Workflows</h3>

                <p>
                    Implement supported refund
                    or cancellation processes
                    according to provider APIs
                    and business rules.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment Notifications</h3>

                <p>
                    Provide relevant payment
                    updates through supported
                    email, SMS or in-app
                    notification services.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment Reconciliation Support</h3>

                <p>
                    Organize transaction
                    information to support
                    payment review and
                    reconciliation workflows.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= FINTECH APPLICATION FEATURES ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CORE PLATFORM FEATURES</span>

                <h2>
                    Essential Features of
                    <span>a Fintech Application</span>
                </h2>

            </div>
        </div>

        <p>
            Fintech application requirements
            vary according to the financial
            service, business model and
            intended users. A custom platform
            may include the following features
            depending on its purpose.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>User Registration & Authentication</h3>

                <p>
                    Provide account creation,
                    login and suitable
                    authentication workflows
                    for application users.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment Processing</h3>

                <p>
                    Connect the application
                    with supported payment
                    providers for online
                    transaction workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Transaction History</h3>

                <p>
                    Display relevant payment
                    records, transaction references
                    and available status information.
                </p>
            </article>


            <article class="service-card">
                <h3>User Dashboard</h3>

                <p>
                    Present account-related
                    information, payment activity
                    and available application
                    functionality in one interface.
                </p>
            </article>


            <article class="service-card">
                <h3>Admin Panel</h3>

                <p>
                    Provide administrative
                    functionality for managing
                    users, transactions and
                    platform operations.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment Notifications</h3>

                <p>
                    Send relevant notifications
                    about payment requests,
                    transaction updates and
                    supported account activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Reports & Analytics</h3>

                <p>
                    Organize payment summaries,
                    transaction information
                    and business reporting
                    through dashboards.
                </p>
            </article>


            <article class="service-card">
                <h3>Role-Based Access</h3>

                <p>
                    Define permissions for
                    administrators, business
                    users and other authorized
                    platform roles.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= FINTECH USE CASES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FINTECH USE CASES</span>

                <h2>
                    Financial Software Solutions
                    <span>for Different Business Models</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Payment Platforms</h3>

                <p>
                    Build digital platforms
                    for payment initiation,
                    transaction tracking and
                    supported payment workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Online Businesses & E-Commerce</h3>

                <p>
                    Integrate payment services
                    into online stores and
                    marketplaces to support
                    customer checkout processes.
                </p>
            </article>


            <article class="service-card">
                <h3>Subscription-Based Businesses</h3>

                <p>
                    Organize subscription
                    payment workflows and
                    recurring billing features
                    where supported.
                </p>
            </article>


            <article class="service-card">
                <h3>Financial Management Platforms</h3>

                <p>
                    Develop dashboards and
                    workflows for organizing
                    financial information and
                    business transactions.
                </p>
            </article>


            <article class="service-card">
                <h3>Digital Service Providers</h3>

                <p>
                    Add online payment
                    functionality to service
                    booking, invoicing and
                    customer applications.
                </p>
            </article>


            <article class="service-card">
                <h3>Enterprise Financial Workflows</h3>

                <p>
                    Connect compatible
                    financial applications
                    with internal business
                    systems and reporting tools.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= TECHNOLOGY STACK ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">TECHNOLOGY & ARCHITECTURE</span>

                <h2>
                    Technologies for Fintech
                    <span>Software Development</span>
                </h2>

            </div>
        </div>

        <p>
            Fintech technology selection
            depends on application functionality,
            payment provider requirements,
            transaction workflows, security
            needs and infrastructure.
            The architecture should support
            the intended business operations.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Frontend Development</h3>

                <p>
                    React.js and other suitable
                    frontend technologies can
                    be used to build responsive
                    financial dashboards,
                    checkout interfaces and
                    user portals.
                </p>
            </article>


            <article class="service-card">
                <h3>Backend Development</h3>

                <p>
                    Node.js, PHP, Python and
                    other backend technologies
                    can support transaction
                    workflows, application
                    logic and API integrations.
                </p>
            </article>


            <article class="service-card">
                <h3>Database Management</h3>

                <p>
                    MySQL, PostgreSQL, MongoDB
                    and other database systems
                    can be selected according
                    to data structure and
                    transaction requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Payment APIs</h3>

                <p>
                    Integrate supported payment
                    provider APIs according
                    to their official technical
                    documentation and requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Cloud Infrastructure</h3>

                <p>
                    Plan hosting, deployment,
                    backups, monitoring and
                    infrastructure requirements
                    for the financial application.
                </p>
            </article>


            <article class="service-card">
                <h3>Security & Authentication</h3>

                <p>
                    Consider secure authentication,
                    access controls, protected
                    communication and appropriate
                    application safeguards.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= SECURITY ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">SECURITY & TRANSACTION CONTROL</span>

                <h2>
                    Security Considerations
                    <span>for Fintech Applications</span>
                </h2>

            </div>
        </div>

        <p>
            Financial applications may process
            sensitive account information,
            payment references and transaction
            data. Security should therefore
            be considered throughout the
            product planning and development
            process.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Secure Authentication</h3>

                <p>
                    Use suitable authentication
                    and account protection
                    methods to manage
                    application access.
                </p>
            </article>


            <article class="service-card">
                <h3>Transaction Validation</h3>

                <p>
                    Validate payment requests,
                    provider responses and
                    transaction status changes
                    according to the integration
                    requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Access Management</h3>

                <p>
                    Define role-based permissions
                    to control which users can
                    access financial and
                    administrative functionality.
                </p>
            </article>


            <article class="service-card">
                <h3>Secure Communication</h3>

                <p>
                    Use appropriate secure
                    communication methods
                    when transferring application
                    and transaction information.
                </p>
            </article>


            <article class="service-card">
                <h3>Monitoring & Logging</h3>

                <p>
                    Maintain suitable application
                    logs and monitoring processes
                    to support operational
                    visibility and investigation.
                </p>
            </article>


            <article class="service-card">
                <h3>Data Protection</h3>

                <p>
                    Apply appropriate controls
                    to protect sensitive data
                    and limit unnecessary
                    information exposure.
                </p>
            </article>

        </div>

        <p>
            Financial services may be subject
            to specific regulatory, licensing
            and security requirements.
            These requirements depend on
            the product, service provider
            and operating jurisdiction.
            Technical development alone
            does not establish regulatory
            compliance or authorization.
        </p>

    </div>
</section>


<!-- ================= DEVELOPMENT PROCESS ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Our Fintech Software
                    <span>Development Process</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Requirement Discovery</h3>

                <p>
                    Understand the financial
                    product, business model,
                    target users and required
                    payment workflows.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Planning & Architecture</h3>

                <p>
                    Define application modules,
                    payment provider requirements,
                    data structures and technical
                    architecture.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>UI/UX Design</h3>

                <p>
                    Plan user-friendly dashboards,
                    payment interfaces, account
                    screens and administrative
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Application Development</h3>

                <p>
                    Build frontend interfaces,
                    backend workflows, database
                    functionality and required
                    application modules.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Payment Integration & Testing</h3>

                <p>
                    Integrate the selected
                    payment service and test
                    supported transaction
                    workflows and responses.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Deployment & Improvement</h3>

                <p>
                    Prepare the application
                    for deployment and plan
                    future improvements based
                    on business requirements.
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
                    How Fintech Software
                    <span>Can Support Your Business</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Connected Payment Workflows</h3>

                <p>
                    Integrate supported payment
                    services into websites
                    and business applications.
                </p>
            </article>


            <article class="service-card">
                <h3>Centralized Transaction Records</h3>

                <p>
                    Organize payment references,
                    transaction information
                    and relevant status records.
                </p>
            </article>


            <article class="service-card">
                <h3>Improved Business Visibility</h3>

                <p>
                    Present relevant payment
                    and operational information
                    through dashboards and reports.
                </p>
            </article>


            <article class="service-card">
                <h3>Custom Financial Functionality</h3>

                <p>
                    Develop features around
                    your business model and
                    financial application needs.
                </p>
            </article>


            <article class="service-card">
                <h3>System Integration</h3>

                <p>
                    Connect compatible financial
                    services with existing
                    business software and tools.
                </p>
            </article>


            <article class="service-card">
                <h3>Flexible Application Architecture</h3>

                <p>
                    Plan application components
                    around current requirements
                    and expected future
                    functionality.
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

                <span class="eyebrow">CUSTOM FINTECH DEVELOPMENT</span>

                <h2>
                    Build Financial Applications
                    <span>with the Right Integration Strategy</span>
                </h2>

            </div>
        </div>

        <p>
            Developing a fintech application
            requires a clear understanding
            of the financial workflows that
            the product needs to support.
            Payment initiation, transaction
            status handling, reporting and
            administrative access may all
            form part of the application scope.
        </p>

        <p>
            Payment gateway integration
            should begin with the selection
            of a suitable payment provider.
            The provider's supported payment
            methods, API capabilities,
            onboarding requirements and
            technical documentation should
            be reviewed before implementation.
        </p>

        <p>
            Transaction handling also needs
            careful planning. Applications
            should process provider responses
            correctly, maintain relevant
            transaction records and handle
            supported payment status changes.
        </p>

        <p>
            Financial dashboards can help
            businesses review transaction
            activity and related operational
            information. The exact reporting
            features should be selected
            according to the business model.
        </p>

        <p>
            Security, access permissions,
            data handling and applicable
            regulatory requirements should
            be considered throughout the
            project. Requirements may vary
            depending on the financial service
            and operating jurisdiction.
        </p>

        <p>
            Proximatix helps businesses
            plan custom fintech applications
            and payment integrations according
            to their product goals, technical
            requirements and intended users.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="fintech-faqs">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Fintech Software Development
                    <span>FAQs</span>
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

                <h3>SaaS Product Development</h3>

                <p>
                    Build cloud-based software
                    platforms with custom
                    functionality, user management
                    and subscription workflows.
                </p>

                <a href="/saas-product-development">
                    Explore SaaS Development →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>E-Commerce Marketplace Development</h3>

                <p>
                    Develop online marketplaces
                    with product listings,
                    customer accounts and
                    integrated payment workflows.
                </p>

                <a href="/ecommerce-marketplace-development">
                    Explore E-Commerce Development →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>API Development & System Integration</h3>

                <p>
                    Connect financial applications
                    with compatible external
                    services and business systems.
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
            LET'S BUILD YOUR FINTECH SOLUTION
        </span>

        <h2>
            Planning to Develop a Fintech Application?
            <br>
            <span>Let's Discuss Your Requirements.</span>
        </h2>

        <p>
            Share your financial product idea,
            payment integration requirements
            and business goals with Proximatix.
            Let's discuss a suitable software
            development approach for your
            digital financial solution.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Fintech Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
