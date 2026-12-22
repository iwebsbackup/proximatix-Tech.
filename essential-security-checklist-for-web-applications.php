<?php

/**
 * Proximatix
 * Essential Security Checklist for Custom Web Applications
 */

// ================= SEO META DATA =================

$pageTitle = "Essential Security Checklist for Custom Web Applications | Proximatix";

$pageDescription = "Use this essential security checklist for custom web applications. Learn about authentication, access control, data protection, secure APIs, testing, monitoring and deployment security.";

$pageKeywords = "web application security checklist, custom web application security, web app security best practices, secure web development, application security testing, API security, data protection";

$pageUrl = "https://proximatix.com/blog/essential-security-checklist-for-web-applications";

$pageImage = "https://proximatix.com/assets/blog/essential-security-checklist-for-web-applications.png";

$pageImageAlt = "Security checklist for custom web applications";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is a web application security checklist?",
        "answer" => "A web application security checklist is a set of security practices used to review an application's authentication, access controls, data handling, APIs, dependencies, deployment and monitoring before and after launch."
    ],

    [
        "question" => "Why is security important for custom web applications?",
        "answer" => "Custom applications may handle business records, customer information and internal workflows. Security controls help reduce the risk of unauthorized access, data exposure, service disruption and other security incidents."
    ],

    [
        "question" => "What are the most important web application security measures?",
        "answer" => "Important measures include strong authentication, role-based access control, input validation, secure session handling, HTTPS, safe database queries, API protection, dependency updates, security testing and monitoring."
    ],

    [
        "question" => "How can I protect a web application from SQL injection?",
        "answer" => "Use parameterized queries or prepared statements, validate input, apply least-privilege database permissions and avoid building SQL queries by concatenating untrusted user input."
    ],

    [
        "question" => "Is HTTPS enough to secure a web application?",
        "answer" => "No. HTTPS protects data while it travels between a user's browser and the application, but it does not replace authentication, authorization, secure coding, data protection, monitoring or other application security controls."
    ],

    [
        "question" => "How often should a web application be security tested?",
        "answer" => "Security testing should be part of development and release processes. Applications should also be reviewed after significant changes, new integrations, security incidents or updates to important dependencies."
    ],

    [
        "question" => "What should be checked before deploying a web application?",
        "answer" => "Before deployment, review access permissions, HTTPS configuration, secrets management, dependency updates, error handling, backups, logging, security tests and the process for responding to incidents."
    ],

    [
        "question" => "Can a small business use the same security checklist as a large company?",
        "answer" => "The core security principles apply to businesses of all sizes. The depth of controls should reflect the application's data, business impact, regulatory requirements and technical complexity."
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
                    "name" => "Blog",
                    "item" => "https://proximatix.com/blog"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Essential Security Checklist for Custom Web Applications",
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
            "datePublished" => "2026-11-25",
            "dateModified" => "2026-11-25",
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

        <span class="eyebrow">
            WEB APPLICATION SECURITY
        </span>

        <h1>
            Essential Security Checklist
            <span>for Custom Web Applications</span>
        </h1>

        <p>
            Protect your web application, business
            data and users with a practical security
            checklist. Review authentication,
            access controls, secure coding, APIs,
            testing and deployment before launch.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Web Application →
            </a>

            <a class="btn secondary" href="#security-checklist">
                Explore the Security Checklist
            </a>

        </div>

    </div>

</section>


<!-- ================= INTRODUCTION ================= -->

<section class="section" id="security-checklist">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    APPLICATION SECURITY
                </span>

                <h2>
                    Build Security Into Your
                    <span>Custom Web Application</span>
                </h2>

            </div>

        </div>

        <p>
            Custom web applications often manage
            important business operations, customer
            information and internal workflows.
            If security is overlooked during
            development, an application may expose
            sensitive data or allow unauthorized
            actions.
        </p>

        <p>
            Application security is not a single
            feature that can be added just before
            launch. It involves secure design,
            development practices, configuration,
            testing and ongoing maintenance.
        </p>

        <p>
            A practical security checklist helps
            teams review the controls that protect
            users, data and application services.
            It also gives developers and business
            stakeholders a shared way to track
            security requirements.
        </p>

        <p>
            The right controls depend on the type
            of application, the data it handles,
            its users and its business impact.
            Use this checklist as a starting point
            and adapt it to your application's
            specific risks and requirements.
        </p>

    </div>

</section>


<!-- ================= SECURITY BENEFITS ================= -->

<section class="section light-section" id="security-benefits">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    WHY SECURITY MATTERS
                </span>

                <h2>
                    Benefits of a Strong
                    <span>Application Security Process</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Protect Business Data</h3>

                <p>
                    Apply suitable controls to
                    help prevent unauthorized
                    access to customer records,
                    business information and
                    internal data.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Protect User Accounts</h3>

                <p>
                    Use secure authentication,
                    session handling and account
                    recovery processes to reduce
                    the risk of account misuse.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Reduce Application Risks</h3>

                <p>
                    Identify and address common
                    security weaknesses during
                    development and testing,
                    rather than after release.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Support Business Continuity</h3>

                <p>
                    Prepare for security incidents
                    with monitoring, backups and
                    a documented response process.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Improve Customer Confidence</h3>

                <p>
                    Demonstrate that the
                    application is designed
                    and maintained with
                    appropriate security
                    practices.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Support Compliance Needs</h3>

                <p>
                    Identify applicable legal,
                    contractual and industry
                    requirements and include
                    them in the application's
                    security plan.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= AUTHENTICATION ================= -->

<section class="section" id="authentication">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 01
                </span>

                <h2>
                    Secure Authentication
                    <span>and User Accounts</span>
                </h2>

            </div>

        </div>

        <p>
            Authentication verifies a user's
            identity before allowing access
            to an account. The authentication
            process should be designed to
            reduce the risk of unauthorized
            access and account compromise.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Use Secure Password Handling</h3>

                <p>
                    Store passwords using a
                    suitable password-hashing
                    algorithm with unique salts.
                    Never store passwords as
                    plain text or reversible
                    encrypted values.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Apply Multi-Factor Authentication</h3>

                <p>
                    Offer or require multi-factor
                    authentication for sensitive
                    accounts and privileged users
                    based on the application's
                    risk level.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Protect Login Attempts</h3>

                <p>
                    Apply suitable rate limits
                    and monitoring to reduce
                    automated login attempts
                    and suspicious account
                    activity.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Secure Password Recovery</h3>

                <p>
                    Use time-limited, single-use
                    recovery tokens and avoid
                    revealing whether a specific
                    account exists.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Manage Sessions Securely</h3>

                <p>
                    Use secure session settings,
                    regenerate session identifiers
                    after authentication and
                    provide a way to end
                    active sessions.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Review Account Lifecycle</h3>

                <p>
                    Define secure processes
                    for account creation,
                    verification, disabling
                    and deletion.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= ACCESS CONTROL ================= -->

<section class="section light-section" id="access-control">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 02
                </span>

                <h2>
                    Apply Proper
                    <span>Access Controls</span>
                </h2>

            </div>

        </div>

        <p>
            After authentication, the application
            must determine what each user is
            allowed to view or do. Access control
            should be enforced on the server,
            not only through the user interface.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Use Role-Based Permissions</h3>

                <p>
                    Define roles such as
                    administrator, manager
                    and standard user, then
                    assign only the permissions
                    each role requires.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Follow Least Privilege</h3>

                <p>
                    Give users, services
                    and system accounts
                    only the access needed
                    to perform their
                    assigned responsibilities.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Check Resource Ownership</h3>

                <p>
                    Verify that users can
                    access or modify only
                    the records and resources
                    they are authorized
                    to manage.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Protect Administrative Actions</h3>

                <p>
                    Restrict sensitive
                    administrative functions
                    and require appropriate
                    authorization for
                    privileged operations.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Review Permissions Regularly</h3>

                <p>
                    Remove outdated access
                    and review permissions
                    when user roles or
                    responsibilities change.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Test Access Restrictions</h3>

                <p>
                    Test direct URLs,
                    API requests and
                    record identifiers
                    to verify that access
                    checks cannot be bypassed.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= INPUT AND OUTPUT VALIDATION ================= -->

<section class="section" id="input-validation">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 03
                </span>

                <h2>
                    Validate Input and
                    <span>Handle Output Safely</span>
                </h2>

            </div>

        </div>

        <p>
            Applications receive data from
            forms, URLs, APIs, files and
            external services. Treat data
            from outside the application
            as untrusted until it has been
            validated and handled safely.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Validate Server-Side Input</h3>

                <p>
                    Check data types, formats,
                    lengths and allowed values
                    on the server before
                    processing user input.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Use Context-Aware Output Encoding</h3>

                <p>
                    Encode untrusted data
                    appropriately before
                    displaying it in HTML,
                    attributes, scripts or
                    other output contexts.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Prevent SQL Injection</h3>

                <p>
                    Use prepared statements
                    or parameterized queries.
                    Avoid constructing database
                    queries by concatenating
                    untrusted input.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Protect Against Cross-Site Scripting</h3>

                <p>
                    Apply appropriate output
                    encoding, safe rendering
                    practices and content
                    security controls to
                    reduce script injection risks.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Validate Uploaded Files</h3>

                <p>
                    Check file type, size
                    and content where
                    appropriate. Store uploads
                    safely and avoid executing
                    untrusted files.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Handle Errors Safely</h3>

                <p>
                    Show users clear,
                    non-sensitive error
                    messages and keep
                    technical diagnostic
                    details out of public
                    responses.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= API AND DATABASE SECURITY ================= -->

<section class="section light-section" id="api-database-security">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 04
                </span>

                <h2>
                    Protect APIs and
                    <span>Database Connections</span>
                </h2>

            </div>

        </div>

        <p>
            APIs and databases often connect
            the application's most important
            components. Protect these
            connections with authentication,
            authorization and secure data
            handling practices.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Authenticate API Requests</h3>

                <p>
                    Require appropriate
                    authentication for
                    protected API endpoints
                    and validate credentials
                    securely.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Authorize Every Sensitive Action</h3>

                <p>
                    Check whether the
                    requesting user or
                    service has permission
                    to perform the requested
                    operation.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Use Rate Limits</h3>

                <p>
                    Apply suitable request
                    limits to reduce abuse
                    and help protect
                    resource-intensive
                    endpoints.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Restrict Database Permissions</h3>

                <p>
                    Use separate database
                    accounts where appropriate
                    and grant only the
                    permissions required
                    by each application
                    component.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Protect Sensitive API Data</h3>

                <p>
                    Avoid returning unnecessary
                    fields, internal details
                    or sensitive information
                    in API responses.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Review API Errors and Logs</h3>

                <p>
                    Avoid exposing stack
                    traces, secrets or
                    internal infrastructure
                    details in API error
                    responses and logs.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= DATA PROTECTION ================= -->

<section class="section" id="data-protection">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 05
                </span>

                <h2>
                    Protect Sensitive
                    <span>Business and Customer Data</span>
                </h2>

            </div>

        </div>

        <p>
            Identify what information the
            application collects and stores.
            Apply data protection measures
            according to its sensitivity,
            business purpose and applicable
            requirements.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Collect Only Necessary Data</h3>

                <p>
                    Avoid collecting or
                    retaining information
                    that the application
                    does not need for
                    its stated purpose.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Encrypt Data in Transit</h3>

                <p>
                    Use HTTPS with
                    appropriate TLS
                    configuration to
                    protect data while
                    it travels between
                    clients and servers.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Protect Stored Data</h3>

                <p>
                    Apply suitable
                    protections for
                    sensitive stored
                    information, including
                    encryption where
                    appropriate.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Manage Secrets Securely</h3>

                <p>
                    Keep passwords,
                    API keys and other
                    secrets out of source
                    code and public
                    repositories. Use
                    an appropriate secrets
                    management process.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Set Data Retention Rules</h3>

                <p>
                    Define how long
                    information should
                    be retained and
                    how it will be
                    securely removed
                    when no longer needed.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Protect Backups</h3>

                <p>
                    Restrict access to
                    backups, protect
                    backup storage and
                    periodically verify
                    that recovery procedures
                    work as expected.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= CONFIGURATION AND DEPENDENCIES ================= -->

<section class="section light-section" id="configuration-security">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 06
                </span>

                <h2>
                    Secure Configuration,
                    <span>Dependencies and Deployment</span>
                </h2>

            </div>

        </div>

        <p>
            Security depends not only on
            application code but also on
            the environment in which it
            runs. Review configuration,
            third-party packages and
            deployment settings regularly.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Use Secure Environment Settings</h3>

                <p>
                    Disable development
                    features in production
                    and review server,
                    framework and application
                    configuration.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Keep Dependencies Updated</h3>

                <p>
                    Review third-party
                    libraries and frameworks,
                    apply security updates
                    and remove packages
                    that are no longer needed.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Protect Deployment Credentials</h3>

                <p>
                    Restrict access to
                    deployment systems
                    and use secure methods
                    to manage credentials
                    and release permissions.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Configure Security Headers</h3>

                <p>
                    Review appropriate
                    HTTP security headers
                    for the application's
                    architecture and
                    browser-based features.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Separate Environments</h3>

                <p>
                    Keep development,
                    testing and production
                    environments appropriately
                    separated, including
                    their data and credentials.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Review Cloud and Server Access</h3>

                <p>
                    Restrict administrative
                    access to hosting,
                    cloud resources and
                    infrastructure management
                    tools.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= TESTING AND MONITORING ================= -->

<section class="section" id="security-testing">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CHECKLIST 07
                </span>

                <h2>
                    Test, Monitor and
                    <span>Maintain Application Security</span>
                </h2>

            </div>

        </div>

        <p>
            Security reviews should continue
            after launch. Testing and
            monitoring help teams identify
            weaknesses, detect unusual
            activity and respond to issues
            as the application changes.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Perform Security Testing</h3>

                <p>
                    Include security checks
                    in development and release
                    workflows. Test important
                    features and access
                    restrictions before launch.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Review Vulnerabilities</h3>

                <p>
                    Assess the application,
                    dependencies and hosting
                    environment for known
                    weaknesses and prioritize
                    fixes based on risk.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Monitor Important Events</h3>

                <p>
                    Record relevant security
                    events such as failed
                    logins, permission changes
                    and sensitive administrative
                    actions.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Protect Application Logs</h3>

                <p>
                    Restrict access to logs
                    and avoid recording
                    passwords, tokens or
                    unnecessary sensitive
                    information.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Prepare an Incident Response Plan</h3>

                <p>
                    Define how the team
                    will report, investigate,
                    contain and recover from
                    a security incident.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Review Security After Changes</h3>

                <p>
                    Reassess security when
                    adding major features,
                    integrations or changes
                    to authentication and
                    data handling.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= FINAL SECURITY CHECKLIST ================= -->

<section class="section light-section" id="final-checklist">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    PRE-LAUNCH REVIEW
                </span>

                <h2>
                    Final Security Checklist
                    <span>Before Your Application Goes Live</span>
                </h2>

            </div>

        </div>

        <p>
            Review these areas before
            releasing a custom web
            application to production.
            The checklist should be
            adapted to the application's
            risks and requirements.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <h3>Authentication and Access</h3>

                <p>
                    Confirm secure login,
                    account recovery,
                    session handling and
                    server-side permission checks.
                </p>

            </article>


            <article class="service-card">

                <h3>Input and Data Handling</h3>

                <p>
                    Review input validation,
                    output encoding, safe
                    database queries and
                    sensitive data protection.
                </p>

            </article>


            <article class="service-card">

                <h3>APIs and Infrastructure</h3>

                <p>
                    Check API authorization,
                    database permissions,
                    secrets, dependencies
                    and production configuration.
                </p>

            </article>


            <article class="service-card">

                <h3>Testing and Recovery</h3>

                <p>
                    Complete security testing,
                    verify backups, review
                    monitoring and document
                    incident response steps.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="faq">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Web Application Security
                    <span>FAQs</span>
                </h2>

            </div>

        </div>

        <?php foreach ($faqs as $faq): ?>

            <div class="faq-item">

                <h3>
                    <?php echo htmlspecialchars($faq["question"], ENT_QUOTES, "UTF-8"); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($faq["answer"], ENT_QUOTES, "UTF-8"); ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- ================= CTA SECTION ================= -->

<section class="section light-section">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    BUILD WITH SECURITY IN MIND
                </span>

                <h2>
                    Planning a Custom
                    <span>Web Application?</span>
                </h2>

            </div>

        </div>

        <p>
            Proximatix can help you plan
            and develop custom web
            applications with security
            considerations built into
            the development process.
        </p>


            <a class="btn primary" href="/contact.php">
                Discuss Your Project →
            </a>

        

    </div>

</section>

<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>