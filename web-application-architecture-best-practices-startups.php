<?php
$pageTitle = "Web Application Architecture Best Practices for Scalable Startups | Proximatix";

$pageDescription = "Explore web application architecture best practices for startups, including scalable design, security, database planning, performance, testing and deployment.";

$pageKeywords = "web application architecture best practices for startups, scalable web application architecture, startup software architecture, web app scalability, software architecture";

$pageUrl = "https://proximatix.com/blog/web-application-architecture-best-practices-startups";

$pageImage = "https://proximatix.com/assets/blog/web-application-architecture-best-practices-startups.png";

$pageImageAlt = "Web application architecture best practices for scalable startups";

$pageType = "article";

$faqs = [
    [
        "question" => "What is web application architecture?",
        "answer" => "Web application architecture describes how an application’s frontend, backend, database, integrations and infrastructure work together to deliver its features."
    ],
    [
        "question" => "What architecture is best for a startup web application?",
        "answer" => "The right architecture depends on the product, team, expected usage and business goals. Many startups can begin with a well-structured monolithic application and evolve it as requirements grow."
    ],
    [
        "question" => "Should a startup use microservices from the beginning?",
        "answer" => "Not necessarily. Microservices add operational and coordination complexity. A startup should consider them when clear service boundaries, scaling needs or team structure justify the additional complexity."
    ],
    [
        "question" => "How can a startup make its web application scalable?",
        "answer" => "Use clear application boundaries, efficient database queries, caching where useful, monitoring, automated testing and infrastructure that can scale with demand. Measure performance before adding complexity."
    ],
    [
        "question" => "Why is security important in web application architecture?",
        "answer" => "Security needs to be considered throughout design and development. Authentication, authorization, input validation, secure configuration, dependency updates and careful data handling help reduce common risks."
    ],
    [
        "question" => "How often should a startup review its application architecture?",
        "answer" => "Review architecture when product requirements, traffic, team structure, operational needs or technical constraints change significantly. Regular monitoring can help identify when an adjustment is needed."
    ],
    [
        "question" => "What should be documented in a web application architecture?",
        "answer" => "Document the main components, data flows, external integrations, deployment process, security decisions, key dependencies and important architectural trade-offs."
    ]
];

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
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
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
                    "name" => "Blog",
                    "item" => "https://proximatix.com/blog"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Web Application Architecture Best Practices for Scalable Startups",
                    "item" => $pageUrl
                ]
            ]
        ],
        [
            "@type" => "BlogPosting",
            "@id" => $pageUrl . "#article",
            "headline" => $pageTitle,
            "description" => $pageDescription,
            "image" => $pageImage,
            "mainEntityOfPage" => [
                "@id" => $pageUrl . "#webpage"
            ],
            "author" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "datePublished" => "2026-11-26",
            "dateModified" => "2026-11-26",
            "inLanguage" => "en-IN"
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

require __DIR__ . "/includes/header.php";
?>

<?php if ($schemaJson): ?>
<script type="application/ld+json">
    <?php echo $schemaJson; ?>
</script>
<?php endif; ?>


<!-- HERO SECTION -->
<section class="inner-hero">
    <div class="container">

        <span class="eyebrow">WEB APPLICATION DEVELOPMENT</span>

        <h1>
            Web Application Architecture
            <span>Best Practices for Scalable Startups</span>
        </h1>

        <p>
            Build a strong foundation for your startup’s web application.
            Learn how to plan architecture, manage data, protect users,
            improve performance and prepare your product for growth.
        </p>

        <div class="actions">
            <a class="btn primary" href="/contact.php">
                Discuss Your Web Application →
            </a>

            <a class="btn secondary" href="#architecture-checklist">
                View Architecture Checklist
            </a>
        </div>

    </div>
</section>


<!-- INTRODUCTION -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">A FOUNDATION FOR GROWTH</span>
                <h2>
                    Build an Application
                    <span>That Can Evolve With Your Startup</span>
                </h2>
            </div>
        </div>

        <p>
            A startup’s web application needs to support current business
            goals while leaving room for future changes. Architecture
            decisions influence how the product is developed, tested,
            secured, deployed and maintained.
        </p>

        <p>
            A complex architecture is not automatically a better one.
            The goal is to choose an approach that fits the product,
            the development team and the expected operating needs.
        </p>

        <p>
            By keeping components understandable, data flows clear and
            quality practices consistent, startups can reduce avoidable
            rework and make future improvements easier to manage.
        </p>

    </div>
</section>


<!-- ARCHITECTURE BASICS -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">ARCHITECTURE BASICS</span>
                <h2>
                    Understand the Main
                    <span>Parts of a Web Application</span>
                </h2>
            </div>
        </div>

        <p>
            A typical web application includes several connected parts.
            Their exact design depends on the product, but understanding
            their responsibilities helps teams make better architecture
            decisions.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Frontend</h3>
                <p>
                    The interface users interact with. It presents
                    information, collects input and communicates with
                    backend services.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Backend</h3>
                <p>
                    Handles business rules, user requests, permissions,
                    integrations and the application’s core operations.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Database and Storage</h3>
                <p>
                    Stores application data and supports the queries,
                    relationships and access patterns required by the product.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Infrastructure and Integrations</h3>
                <p>
                    Includes hosting, deployment, monitoring and external
                    services that help the application operate.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- START SIMPLE -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 01</span>
                <h2>
                    Start With the
                    <span>Simplest Architecture That Fits</span>
                </h2>
            </div>
        </div>

        <p>
            Startups often need to validate product ideas and deliver
            improvements quickly. A simple, well-organized architecture
            can help teams focus on product value without taking on
            unnecessary operational work.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Consider a Modular Monolith</h3>
                <p>
                    A modular monolith can keep an application in one
                    deployable unit while separating features into clear
                    modules with defined responsibilities.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Avoid Premature Complexity</h3>
                <p>
                    Do not introduce additional services, queues or
                    infrastructure layers unless they solve a real
                    product or engineering need.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Keep Modules Understandable</h3>
                <p>
                    Organize code around meaningful business capabilities
                    so developers can find, test and change functionality
                    with less confusion.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Plan for Gradual Evolution</h3>
                <p>
                    Keep boundaries clear so parts of the application can
                    be improved or separated later if growth creates a
                    clear reason to do so.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- CLEAR BOUNDARIES -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 02</span>
                <h2>
                    Define Clear
                    <span>Component Responsibilities</span>
                </h2>
            </div>
        </div>

        <p>
            Clear boundaries make an application easier to understand,
            maintain and test. Each component should have a focused
            responsibility and communicate with other components through
            deliberate interfaces.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Separate Business Logic</h3>
                <p>
                    Keep important business rules separate from interface
                    code and infrastructure-specific details where practical.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Use Consistent Interfaces</h3>
                <p>
                    Define predictable ways for components to exchange
                    information, including API contracts and shared data
                    structures.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Limit Unnecessary Dependencies</h3>
                <p>
                    Avoid tightly coupling unrelated features. Changes
                    in one area should not unexpectedly break many others.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Document Important Decisions</h3>
                <p>
                    Record key architecture choices, constraints and
                    trade-offs so the team can understand why they were made.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- DATABASE DESIGN -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 03</span>
                <h2>
                    Design the
                    <span>Data Layer Carefully</span>
                </h2>
            </div>
        </div>

        <p>
            Database choices affect application reliability, performance
            and the effort required to maintain data over time. Choose
            a data model based on the information the product manages
            and how the application needs to use it.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Understand Data Relationships</h3>
                <p>
                    Identify the main entities, their relationships and
                    the rules that keep information consistent.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Plan Queries and Indexes</h3>
                <p>
                    Understand common query patterns and use appropriate
                    indexes. Review query performance as real usage grows.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Manage Database Changes</h3>
                <p>
                    Use a consistent migration process to make schema
                    changes traceable and easier to deploy safely.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Protect and Back Up Data</h3>
                <p>
                    Define access controls, backup practices and a
                    recovery approach appropriate for the importance
                    of the application’s data.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- SCALABILITY -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 04</span>
                <h2>
                    Prepare for Growth
                    <span>Without Overengineering</span>
                </h2>
            </div>
        </div>

        <p>
            Scalability means the application can handle changing demand
            while continuing to meet its performance and reliability needs.
            Start with realistic expectations and use monitoring to guide
            future improvements.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Measure Before Optimizing</h3>
                <p>
                    Track response times, errors and resource usage.
                    Use evidence to identify the parts of the application
                    that need attention.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Use Caching Where Appropriate</h3>
                <p>
                    Cache frequently requested information when it is
                    safe and useful, and define how cached data is updated
                    or invalidated.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Keep Long Tasks Out of Requests</h3>
                <p>
                    Consider background processing for work that does not
                    need to finish during a user’s immediate request.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Plan Infrastructure Capacity</h3>
                <p>
                    Choose hosting and deployment options that can be
                    adjusted as traffic, data volume and operational
                    requirements change.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- SECURITY -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 05</span>
                <h2>
                    Build Security
                    <span>Into the Architecture</span>
                </h2>
            </div>
        </div>

        <p>
            Security should be considered from the start rather than
            added only before launch. Identify the information the
            application handles, who should access it and which risks
            are relevant to the product.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Authentication and Authorization</h3>
                <p>
                    Verify user identity and enforce permissions on the
                    backend. Give users and services only the access they need.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Validate User Input</h3>
                <p>
                    Validate and safely handle input on the server side.
                    Do not rely only on frontend validation for protection.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Protect Secrets and Configuration</h3>
                <p>
                    Keep credentials and sensitive configuration out of
                    source code and restrict access to production settings.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Review Dependencies and Updates</h3>
                <p>
                    Track application dependencies and apply relevant
                    security updates through a controlled process.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- PERFORMANCE -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 06</span>
                <h2>
                    Design for
                    <span>Reliable Application Performance</span>
                </h2>
            </div>
        </div>

        <p>
            Performance affects how users experience the product and
            how efficiently the application uses its resources. Establish
            useful performance measures and review them as features and
            usage change.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Keep Frontend Assets Efficient</h3>
                <p>
                    Review asset sizes, loading behavior and unnecessary
                    frontend work to improve the user experience.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Optimize Backend Requests</h3>
                <p>
                    Avoid repeated work, inefficient queries and
                    unnecessary network calls in common application flows.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Set Useful Performance Targets</h3>
                <p>
                    Define response-time and reliability goals that reflect
                    user needs and the application’s purpose.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Monitor Real Usage</h3>
                <p>
                    Use logs and monitoring to understand errors,
                    slow requests and resource constraints after launch.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- TESTING AND DEPLOYMENT -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 07</span>
                <h2>
                    Establish Reliable
                    <span>Testing and Deployment Practices</span>
                </h2>
            </div>
        </div>

        <p>
            A dependable release process helps the team deliver changes
            with more confidence. Build testing and deployment practices
            into everyday development instead of treating them as final
            project tasks.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Automate Important Tests</h3>
                <p>
                    Test critical business rules, APIs and user workflows.
                    Add automated checks for areas where regressions would
                    have a significant impact.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Use Separate Environments</h3>
                <p>
                    Keep development, testing and production environments
                    appropriately separated to reduce deployment risk.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Make Releases Repeatable</h3>
                <p>
                    Use a consistent deployment process with review,
                    verification and a plan for responding to release issues.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Prepare for Recovery</h3>
                <p>
                    Understand how to restore data, investigate incidents
                    and recover service if a deployment or infrastructure
                    issue occurs.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- MONITORING -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BEST PRACTICE 08</span>
                <h2>
                    Monitor the Application
                    <span>After It Goes Live</span>
                </h2>
            </div>
        </div>

        <p>
            Monitoring helps the team understand how the application behaves
            in production. Use it to identify issues, prioritize improvements
            and make informed decisions about future architecture changes.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Application Logs</h3>
                <p>
                    Capture useful diagnostic information while avoiding
                    unnecessary sensitive data in logs.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Error Tracking</h3>
                <p>
                    Track application errors and make it easier for the
                    team to investigate recurring problems.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Performance Monitoring</h3>
                <p>
                    Observe response times, resource use and slow operations
                    to find bottlenecks that affect users.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Operational Alerts</h3>
                <p>
                    Set meaningful alerts for important service problems
                    so the team can respond when action is needed.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ARCHITECTURE CHECKLIST -->
<section class="section" id="architecture-checklist">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">STARTUP ARCHITECTURE CHECKLIST</span>
                <h2>
                    Review These Areas
                    <span>Before Your Application Launch</span>
                </h2>
            </div>
        </div>

        <p>
            Use this checklist to review whether your startup has considered
            the core architecture areas needed for its current product stage.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Application Structure</h3>
                <p>
                    Components have clear responsibilities and the
                    architecture fits the product’s current needs.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Data Design</h3>
                <p>
                    Data relationships, access patterns, migrations,
                    backups and recovery needs have been considered.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Security</h3>
                <p>
                    Authentication, authorization, input validation,
                    configuration and sensitive data handling are addressed.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Performance and Scalability</h3>
                <p>
                    The team has identified performance goals and has a
                    plan to measure and respond to changing demand.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Testing and Deployment</h3>
                <p>
                    Important workflows are tested and releases follow
                    a repeatable process.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Monitoring and Support</h3>
                <p>
                    Logs, error tracking, operational monitoring and
                    post-launch responsibilities are defined.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- COMMON MISTAKES -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">COMMON ARCHITECTURE MISTAKES</span>
                <h2>
                    Avoid Decisions That
                    <span>Add Unnecessary Complexity</span>
                </h2>
            </div>
        </div>

        <p>
            Architecture should support the product and the team.
            These common mistakes can make an application harder to
            build, operate or change.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Choosing Tools Before Requirements</h3>
                <p>
                    Select technologies based on product needs, team
                    capabilities and operational requirements rather
                    than trends alone.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Splitting Services Too Early</h3>
                <p>
                    Avoid introducing distributed systems complexity
                    before the product or team has a clear reason for it.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Ignoring Testing and Monitoring</h3>
                <p>
                    Plan for testing and production visibility from the
                    beginning so issues can be found and investigated.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Leaving Ownership Unclear</h3>
                <p>
                    Define who maintains each component, manages
                    deployments and responds to production issues.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- FAQ SECTION -->
<section class="section" id="web-architecture-faqs">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>
                <h2>
                    Web Application Architecture
                    <span>FAQs for Startups</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $index => $faq): ?>
                <article class="service-card">

                    <b><?php echo sprintf("%02d", $index + 1); ?></b>

                    <h3>
                        <?php
                        echo htmlspecialchars(
                            $faq["question"],
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>
                    </h3>

                    <p>
                        <?php
                        echo htmlspecialchars(
                            $faq["answer"],
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>
                    </p>

                </article>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- RELATED SERVICES -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">RELATED TECHNOLOGY SERVICES</span>
                <h2>
                    Explore More
                    <span>Proximatix Services</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Custom Software Development</h3>
                <p>
                    Explore software solutions designed around your
                    business workflows, requirements and goals.
                </p>
                <a href="/custom-business-software">
                    Explore Custom Software →
                </a>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Digital Platforms</h3>
                <p>
                    Develop digital platforms that support customer
                    experiences, business operations and online services.
                </p>
                <a href="/digital-platforms">
                    Explore Digital Platforms →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Business Process Automation</h3>
                <p>
                    Identify opportunities to streamline repetitive
                    processes and improve operational workflows.
                </p>
                <a href="/business-process-automation">
                    Explore Automation →
                </a>
            </article>

        </div>
    </div>
</section>


<!-- CALL TO ACTION -->
<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">WEB APPLICATION DEVELOPMENT</span>

        <h2>
            Building a Web Application for Your Startup?
            <br>
            <span>Let's Discuss Your Project.</span>
        </h2>

        <p>
            Share your product goals, technical requirements and growth
            plans with Proximatix. Let's discuss an application approach
            aligned with your startup’s needs.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Web Application →
        </a>

    </div>
</section>


<!-- INQUIRY FORM -->
<?php require __DIR__ . "/includes/inquiry.php"; ?>


<!-- FOOTER -->
<?php require __DIR__ . "/includes/footer.php"; ?>