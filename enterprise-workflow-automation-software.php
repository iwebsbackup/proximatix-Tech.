<?php

/**
 * Proximatix
 * Enterprise Workflow Automation Software Development
 */

// ================= SEO META DATA =================

$pageTitle = "Enterprise Workflow Automation Software Development | Proximatix";

$pageDescription = "Proximatix develops custom enterprise workflow automation software to help businesses manage approvals, tasks, notifications, process tracking and connected business workflows.";

$pageKeywords = "enterprise workflow automation software, workflow automation software development, business process automation, custom workflow management system, enterprise workflow software, workflow automation solutions";

$pageUrl = "https://proximatix.com/enterprise-workflow-automation-software";

$pageImage = "https://proximatix.com/assets/enterprise-workflow-automation-software.png";

$pageImageAlt = "Enterprise Workflow Automation Software Development by Proximatix";

$pageType = "article";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is enterprise workflow automation software?",
        "answer" => "Enterprise workflow automation software helps businesses organize and automate repeatable processes such as task assignments, approvals, notifications, status updates and process tracking."
    ],

    [
        "question" => "What workflows can be automated?",
        "answer" => "Depending on business requirements, workflows can include purchase approvals, employee onboarding, leave requests, service requests, document reviews, customer operations and internal task management."
    ],

    [
        "question" => "Can workflow automation software support multiple departments?",
        "answer" => "Yes. A custom platform can support workflows across departments, teams, branches and business units, with access and routing rules configured according to organizational requirements."
    ],

    [
        "question" => "Can approval workflows be customized?",
        "answer" => "Yes. Approval stages, approver roles, routing conditions and escalation rules can be configured according to the organization's business policies."
    ],

    [
        "question" => "Can the software send notifications and reminders?",
        "answer" => "The system can be configured to send notifications or reminders for assigned tasks, pending approvals, due dates and selected workflow events."
    ],

    [
        "question" => "Can workflow automation software integrate with existing business systems?",
        "answer" => "Integration with existing business tools, databases or enterprise systems can be assessed and scoped according to available APIs, technical requirements and project needs."
    ],

    [
        "question" => "Can managers track workflow progress?",
        "answer" => "A workflow platform can provide status views, activity records and reports so authorized users can review task progress, pending actions and completed workflow steps."
    ],

    [
        "question" => "How much does custom workflow automation software cost?",
        "answer" => "The cost depends on workflow complexity, number of modules, user roles, integrations, reporting requirements and overall project scope. A requirement assessment is needed to estimate the budget."
    ],

    [
        "question" => "Can workflow automation software be developed for our existing process?",
        "answer" => "A custom solution can be planned around your existing business process after reviewing its steps, roles, rules, exceptions and technical requirements."
    ],

    [
        "question" => "Does Proximatix develop enterprise workflow automation software?",
        "answer" => "Proximatix can discuss your business processes, automation goals and system requirements to explore a custom enterprise workflow automation software solution."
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
                    "name" => "Enterprise Workflow Automation Software",
                    "item" => $pageUrl
                ]
            ]
        ],

        [
            "@type" => "Article",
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
            ENTERPRISE WORKFLOWS • BUSINESS PROCESS AUTOMATION
        </span>

        <h1>
            Enterprise Workflow
            <span>Automation Software Development</span>
        </h1>

        <p>
            Streamline business processes, manage approvals,
            assign tasks and track workflow progress through
            a centralized software platform designed around
            your enterprise requirements.
        </p>

        <div class="actions">
            <a class="btn primary" href="/contact.php">
                Discuss Your Automation Project →
            </a>

            <a class="btn secondary" href="#workflow-features">
                Explore Software Features
            </a>
        </div>

    </div>
</section>


<!-- ================= INTRODUCTION ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">CONNECTED BUSINESS PROCESSES</span>

                <h2>
                    Manage Business Workflows
                    <span>Through One Connected Platform</span>
                </h2>
            </div>
        </div>

        <p>
            Enterprise teams coordinate tasks, approvals,
            documents, notifications and process updates
            across multiple departments. Managing these
            activities through separate tools can make it
            harder to maintain consistent records and visibility.
        </p>

        <p>
            Custom workflow automation software can bring
            business processes into a centralized platform
            where tasks, responsibilities, approval steps
            and workflow status can be managed together.
        </p>

        <p>
            The system can be configured around your
            organizational structure, business rules,
            user roles and existing operational processes.
        </p>

        <p>
            Proximatix can discuss your workflow requirements
            and automation goals to explore a custom software solution.
        </p>

    </div>
</section>


<!-- ================= WHAT IS WORKFLOW AUTOMATION ================= -->

<section class="section light-section" id="what-is-workflow-automation">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">UNDERSTANDING WORKFLOW AUTOMATION</span>

                <h2>
                    What Is Enterprise Workflow
                    <span>Automation Software?</span>
                </h2>
            </div>
        </div>

        <p>
            Enterprise workflow automation software is a
            business platform used to organize and manage
            repeatable processes. It can define how work
            moves between people, teams and departments.
        </p>

        <p>
            Depending on the organization's requirements,
            the platform can support task assignment,
            approval routing, notifications, status tracking
            and workflow reporting.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Task Management</h3>
                <p>
                    Assign tasks, define responsibilities
                    and maintain task status across
                    business processes.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Approval Routing</h3>
                <p>
                    Route requests through configured
                    approval stages and authorized users.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Process Tracking</h3>
                <p>
                    Review workflow stages, pending
                    actions and completed activities.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Notifications</h3>
                <p>
                    Notify users about assigned tasks,
                    due dates and selected workflow events.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= BENEFITS ================= -->

<section class="section" id="workflow-benefits">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    Why Businesses Use
                    <span>Workflow Automation Software</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Centralized Process Records</h3>
                <p>
                    Keep workflow details, task assignments
                    and process updates organized.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Structured Approvals</h3>
                <p>
                    Configure approval steps according
                    to business rules and user roles.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Task Visibility</h3>
                <p>
                    Help authorized users review
                    assigned tasks and pending actions.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Process Consistency</h3>
                <p>
                    Apply defined workflow steps
                    across recurring business activities.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Department Coordination</h3>
                <p>
                    Support workflows that involve
                    multiple teams or departments.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Workflow Reporting</h3>
                <p>
                    Review available task, approval,
                    status and process information.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= KEY FEATURES ================= -->

<section class="section light-section" id="workflow-features">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">SOFTWARE FEATURES</span>

                <h2>
                    Essential Features of
                    <span>Enterprise Workflow Automation Software</span>
                </h2>
            </div>
        </div>

        <p>
            Workflow modules should be selected according
            to your business processes, user roles,
            approval rules and operational requirements.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Workflow Builder</h3>
                <p>
                    Define process stages, task sequences
                    and workflow conditions.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Task Assignment</h3>
                <p>
                    Assign tasks to users or teams
                    according to configured rules.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Approval Management</h3>
                <p>
                    Configure approval levels,
                    approver roles and request statuses.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Conditional Routing</h3>
                <p>
                    Route workflow items based on
                    agreed business conditions.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Notifications and Reminders</h3>
                <p>
                    Configure alerts for assignments,
                    due dates and workflow events.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Due Dates and Escalations</h3>
                <p>
                    Track due dates and define
                    escalation rules where required.
                </p>
            </article>

            <article class="service-card">
                <b>07</b>
                <h3>Document Management</h3>
                <p>
                    Associate relevant documents
                    with workflow items and requests.
                </p>
            </article>

            <article class="service-card">
                <b>08</b>
                <h3>Role-Based Access</h3>
                <p>
                    Configure access for employees,
                    managers, approvers and administrators.
                </p>
            </article>

            <article class="service-card">
                <b>09</b>
                <h3>Activity History</h3>
                <p>
                    Maintain relevant records of
                    workflow actions and status changes.
                </p>
            </article>

            <article class="service-card">
                <b>10</b>
                <h3>Workflow Dashboard</h3>
                <p>
                    Review workflow status, pending
                    tasks and available process data.
                </p>
            </article>

            <article class="service-card">
                <b>11</b>
                <h3>Reports and Exports</h3>
                <p>
                    Review workflow information
                    and export supported reports.
                </p>
            </article>

            <article class="service-card">
                <b>12</b>
                <h3>System Integrations</h3>
                <p>
                    Assess connections with existing
                    business tools and enterprise systems.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= WORKFLOW EXAMPLES ================= -->

<section class="section" id="workflow-examples">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BUSINESS WORKFLOW EXAMPLES</span>

                <h2>
                    Processes That Can Be
                    <span>Managed Through Workflow Automation</span>
                </h2>
            </div>
        </div>

        <p>
            Workflow automation can be applied to repeatable
            business processes that involve defined steps,
            responsibilities, decisions or approvals.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Purchase Approvals</h3>
                <p>
                    Manage purchase requests, approval
                    steps and related status updates.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Employee Onboarding</h3>
                <p>
                    Coordinate onboarding tasks,
                    document collection and team actions.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Leave and HR Requests</h3>
                <p>
                    Organize employee requests,
                    manager reviews and decision records.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Service Requests</h3>
                <p>
                    Assign service requests, track
                    progress and maintain resolution records.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Document Reviews</h3>
                <p>
                    Route documents through review,
                    feedback and approval stages.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Internal Task Coordination</h3>
                <p>
                    Coordinate tasks across teams,
                    due dates and workflow stages.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= APPROVAL WORKFLOWS ================= -->

<section class="section light-section" id="workflow-approvals">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">APPROVAL AND ROUTING RULES</span>

                <h2>
                    Configure Workflow Approvals
                    <span>Around Your Business Rules</span>
                </h2>
            </div>
        </div>

        <p>
            Approval workflows can be configured around
            your organization's policies, reporting structure
            and process requirements.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Approval Levels</h3>
                <p>
                    Configure one or more approval
                    stages for selected processes.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Approver Assignment</h3>
                <p>
                    Assign approvers according to
                    roles, teams or agreed conditions.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Approval Status</h3>
                <p>
                    Maintain pending, approved,
                    rejected or other configured statuses.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Approval History</h3>
                <p>
                    Keep relevant records of decisions
                    and workflow updates.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DASHBOARDS AND REPORTING ================= -->

<section class="section" id="workflow-reporting">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">WORKFLOW REPORTS AND DASHBOARDS</span>

                <h2>
                    Review Workflow Progress
                    <span>Through Business Reports</span>
                </h2>
            </div>
        </div>

        <p>
            Reporting features can help authorized users
            review workflow activity, pending actions,
            completed tasks and available process data.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Task Status Reports</h3>
                <p>
                    Review assigned, pending,
                    completed and overdue tasks.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Approval Reports</h3>
                <p>
                    Review approval status and
                    recorded workflow decisions.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Department Reports</h3>
                <p>
                    Review available workflow
                    information by team or department.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Process Activity</h3>
                <p>
                    Review recorded workflow events
                    and process status changes.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DEVELOPMENT PROCESS ================= -->

<section class="section light-section" id="workflow-development-process">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Workflow Automation Software
                    <span>Development Process</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Requirement Analysis</h3>
                <p>
                    Understand your current processes,
                    workflow steps, users and business rules.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Solution Planning</h3>
                <p>
                    Define modules, workflow stages,
                    user roles and integration requirements.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>UI/UX Design</h3>
                <p>
                    Plan interfaces for employees,
                    managers, approvers and administrators.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Software Development</h3>
                <p>
                    Develop the agreed workflow,
                    task, approval and reporting modules.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Testing and Validation</h3>
                <p>
                    Test workflow routing, permissions,
                    notifications and process scenarios.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Deployment and Support</h3>
                <p>
                    Deploy the application and provide
                    agreed maintenance and support.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= SECURITY ================= -->

<section class="section" id="workflow-security">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">SECURITY AND ACCESS CONTROL</span>

                <h2>
                    Security Considerations
                    <span>for Enterprise Workflow Software</span>
                </h2>
            </div>
        </div>

        <p>
            Enterprise workflow platforms may contain
            internal requests, employee information,
            documents and business records. Security
            requirements should be considered during planning
            and development.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>User Authentication</h3>
                <p>
                    Apply suitable authentication
                    for authorized users.
                </p>
            </article>

            <article class="service-card">
                <h3>Role-Based Permissions</h3>
                <p>
                    Configure access to workflow
                    records and system functions by role.
                </p>
            </article>

            <article class="service-card">
                <h3>Business Data Protection</h3>
                <p>
                    Apply appropriate practices to
                    protect workflow and business information.
                </p>
            </article>

            <article class="service-card">
                <h3>Activity Records</h3>
                <p>
                    Maintain relevant records of
                    important workflow and administrative changes.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DEVELOPMENT COST ================= -->

<section class="section light-section" id="workflow-development-cost">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">PROJECT PLANNING</span>

                <h2>
                    Factors That Affect
                    <span>Workflow Automation Software Cost</span>
                </h2>
            </div>
        </div>

        <p>
            The cost of custom workflow automation software
            depends on workflow complexity, number of modules,
            user roles, integrations and overall project scope.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Workflow Complexity</h3>
                <p>
                    The number of process stages,
                    conditions and exceptions affects scope.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Required Modules</h3>
                <p>
                    Task management, approvals,
                    notifications and reporting influence scope.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>User Roles and Departments</h3>
                <p>
                    Different permissions, teams
                    and organizational structures affect complexity.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Integrations</h3>
                <p>
                    Connections with existing business
                    systems add technical requirements.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Reporting Requirements</h3>
                <p>
                    Custom dashboards, reports and
                    data exports influence the project scope.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Hosting and Maintenance</h3>
                <p>
                    Hosting, backups and ongoing
                    technical support should be considered.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= PROXIMATIX SOLUTIONS ================= -->

<section class="section" id="proximatix-workflow-solutions">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">CUSTOM BUSINESS SOFTWARE</span>

                <h2>
                    Enterprise Workflow Automation Software
                    <span>by Proximatix</span>
                </h2>
            </div>
        </div>

        <p>
            Proximatix can discuss your business processes,
            workflow requirements, approval hierarchy and
            automation goals.
        </p>

        <p>
            Whether you need task assignment, approval routing,
            process tracking, notifications or workflow reports,
            the platform should be planned around your actual
            business operations.
        </p>

        <p>
            Share your requirements with Proximatix to explore
            a custom enterprise workflow automation software solution.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section light-section" id="workflow-faqs">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Enterprise Workflow Automation Software
                    <span>FAQs</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $index => $faq): ?>

                <article class="service-card">

                    <b>
                        <?php echo sprintf("%02d", $index + 1); ?>
                    </b>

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
                <span class="eyebrow">RELATED BUSINESS SOLUTIONS</span>

                <h2>
                    Explore More
                    <span>Proximatix Services</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Custom Business Software</h3>
                <p>
                    Develop business applications
                    around specific operational
                    requirements and workflows.
                </p>
                <a href="/solutions">
                    Explore Business Solutions →
                </a>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Business Process Automation</h3>
                <p>
                    Organize repeatable business
                    processes and automate selected
                    operational activities.
                </p>
                <a href="/business-process-automation">
                    Explore Process Automation →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Custom Web Application Development</h3>
                <p>
                    Build web applications around
                    your business processes,
                    users and system requirements.
                </p>
                <a href="/custom-web-application-development">
                    Explore Web Applications →
                </a>
            </article>

        </div>
    </div>
</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">
            ENTERPRISE WORKFLOW AUTOMATION SOFTWARE
        </span>

        <h2>
            Ready to Streamline Your Business Workflows?
            <br>
            <span>Let's Discuss Your Automation Requirements.</span>
        </h2>

        <p>
            Share your workflow steps, approval requirements
            and business automation goals with Proximatix.
            Let's explore a practical software solution
            for your organization.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Workflow Automation Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>