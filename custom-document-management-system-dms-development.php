<?php

/**
 * Proximatix
 * Custom Document Management System (DMS) Development
 */

// ================= SEO META DATA =================

$pageTitle = "Custom Document Management System (DMS) Development | Proximatix";

$pageDescription = "Proximatix provides custom document management system development services to help businesses organize, store, search, share and manage documents with access controls and workflow automation.";

$pageKeywords = "custom document management system, DMS development services, document management software, document management system development, enterprise document management, document workflow software, secure document storage";

$pageUrl = "https://proximatix.com/custom-document-management-system-dms-development";

$pageImage = "https://proximatix.com/assets/custom-document-management-system-dms-development.png";

$pageImageAlt = "Custom Document Management System Development by Proximatix";

$pageType = "article";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is a document management system (DMS)?",
        "answer" => "A document management system is software that helps businesses store, organize, search, access and manage digital documents through a centralized platform."
    ],

    [
        "question" => "What features can a custom DMS include?",
        "answer" => "A custom DMS can include document upload, folders, metadata, search, version history, access permissions, approval workflows, document sharing and reporting."
    ],

    [
        "question" => "Can a DMS manage different document formats?",
        "answer" => "A DMS can be configured to manage supported document formats such as PDFs, office files and images, depending on the application requirements."
    ],

    [
        "question" => "Can users search for documents?",
        "answer" => "Yes. Search can be configured to find documents using available information such as document names, metadata, categories or other indexed fields."
    ],

    [
        "question" => "Can a DMS include document approval workflows?",
        "answer" => "Yes. A custom DMS can include configured review, approval, rejection and notification workflows for business documents."
    ],

    [
        "question" => "Can the system track document versions?",
        "answer" => "Version management can maintain document revisions and relevant version details, depending on the selected workflow and storage design."
    ],

    [
        "question" => "Can users have different document access permissions?",
        "answer" => "Yes. Role-based permissions can be configured to control which users can view, upload, edit, download, share or approve documents."
    ],

    [
        "question" => "Can a DMS integrate with other business applications?",
        "answer" => "Integrations with other business applications can be considered based on available APIs, data formats and project requirements."
    ],

    [
        "question" => "How much does custom DMS development cost?",
        "answer" => "The cost depends on document volume, user roles, storage requirements, workflow complexity, integrations and security needs. A requirement assessment is needed to estimate the project scope and budget."
    ],

    [
        "question" => "Does Proximatix develop custom document management systems?",
        "answer" => "Proximatix can discuss your document workflows, user access requirements and business processes to explore a custom document management solution."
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
                    "name" => "Custom Document Management System",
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
            DOCUMENT STORAGE • WORKFLOWS • ACCESS CONTROL
        </span>

        <h1>
            Custom Document Management System
            <span>(DMS) Development</span>
        </h1>

        <p>
            Organize, store, search, share and manage
            business documents through a centralized
            platform designed around your document
            workflows and access requirements.
        </p>

        <div class="actions">
            <a class="btn primary" href="/contact.php">
                Discuss Your DMS Project →
            </a>

            <a class="btn secondary" href="#dms-features">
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
                <span class="eyebrow">
                    CENTRALIZED DOCUMENT MANAGEMENT
                </span>

                <h2>
                    Manage Business Documents
                    <span>Through One Connected Platform</span>
                </h2>
            </div>
        </div>

        <p>
            Businesses create and use documents across
            teams, departments and operational
            processes. When files are stored in
            separate locations, finding the correct
            document and managing access can become
            difficult.
        </p>

        <p>
            A custom document management system can
            bring document storage, organization,
            search, version history and approval
            workflows into one platform.
        </p>

        <p>
            The system can be configured around your
            document categories, user roles, review
            processes and information management needs.
        </p>

        <p>
            Proximatix can discuss your document
            workflows and requirements to explore
            a custom DMS solution for your business.
        </p>

    </div>
</section>


<!-- ================= WHAT IS DMS ================= -->

<section class="section light-section" id="what-is-dms">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">UNDERSTANDING DOCUMENT MANAGEMENT</span>

                <h2>
                    What Is a Document Management System?
                    <span>And How Does It Work?</span>
                </h2>
            </div>
        </div>

        <p>
            A document management system (DMS) is
            software used to organize and manage
            digital documents throughout their
            business lifecycle.
        </p>

        <p>
            A DMS can help users upload documents,
            categorize files, search for information,
            manage revisions and route documents
            through review or approval workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Document Storage</h3>
                <p>
                    Store business documents in
                    organized locations with
                    configured access controls.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Document Organization</h3>
                <p>
                    Categorize files using folders,
                    tags, metadata or other
                    configured attributes.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Document Search</h3>
                <p>
                    Find files using document names,
                    categories and supported
                    searchable fields.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Document Workflows</h3>
                <p>
                    Route documents through
                    configured review, approval
                    and sharing processes.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= BENEFITS ================= -->

<section class="section" id="dms-benefits">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    Why Businesses Use
                    <span>Document Management Software</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Centralized Documents</h3>
                <p>
                    Keep business documents organized
                    in a central system rather than
                    scattered across separate locations.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Faster Document Retrieval</h3>
                <p>
                    Find documents using configured
                    search, categories and metadata.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Controlled Access</h3>
                <p>
                    Configure who can view, edit,
                    download, share or approve
                    selected documents.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Organized Document Reviews</h3>
                <p>
                    Coordinate document review
                    and approval steps through
                    configured workflows.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Version History</h3>
                <p>
                    Maintain document revisions
                    and relevant version details
                    where required.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Document Activity Visibility</h3>
                <p>
                    Review configured activity
                    records and document-related
                    workflow status.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= KEY FEATURES ================= -->

<section class="section light-section" id="dms-features">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">SOFTWARE FEATURES</span>

                <h2>
                    Essential Features of
                    <span>a Custom DMS Platform</span>
                </h2>
            </div>
        </div>

        <p>
            The modules included in a document
            management system should be selected
            according to document types, user roles,
            storage needs and business workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Document Upload</h3>
                <p>
                    Upload supported files and
                    maintain relevant document
                    information.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Folders and Categories</h3>
                <p>
                    Organize documents by folders,
                    departments, categories or
                    configured labels.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Metadata Management</h3>
                <p>
                    Maintain searchable details
                    such as document type, date,
                    owner or reference number.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Document Search</h3>
                <p>
                    Search documents using
                    available names, categories
                    and indexed fields.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Version Control</h3>
                <p>
                    Maintain revisions and
                    relevant version details
                    for managed documents.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Approval Workflows</h3>
                <p>
                    Configure review, approval,
                    rejection and document
                    status workflows.
                </p>
            </article>

            <article class="service-card">
                <b>07</b>
                <h3>Access Permissions</h3>
                <p>
                    Configure document access
                    according to user roles
                    and permissions.
                </p>
            </article>

            <article class="service-card">
                <b>08</b>
                <h3>Document Sharing</h3>
                <p>
                    Support controlled document
                    sharing based on configured
                    access rules.
                </p>
            </article>

            <article class="service-card">
                <b>09</b>
                <h3>Notifications and Reminders</h3>
                <p>
                    Configure notifications for
                    reviews, approvals and
                    document-related actions.
                </p>
            </article>

            <article class="service-card">
                <b>10</b>
                <h3>Activity Records</h3>
                <p>
                    Maintain relevant records
                    of document updates and
                    workflow actions.
                </p>
            </article>

            <article class="service-card">
                <b>11</b>
                <h3>Reports and Dashboard</h3>
                <p>
                    Review document counts,
                    workflow status and other
                    available system information.
                </p>
            </article>

            <article class="service-card">
                <b>12</b>
                <h3>Data Import and Export</h3>
                <p>
                    Support agreed document
                    migration, import and
                    export requirements.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DOCUMENT WORKFLOW ================= -->

<section class="section" id="dms-workflow">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">DOCUMENT WORKFLOW AUTOMATION</span>

                <h2>
                    Manage Document Reviews
                    <span>and Approval Processes</span>
                </h2>
            </div>
        </div>

        <p>
            Document workflows can help teams
            coordinate how files are submitted,
            reviewed, approved and shared.
            The workflow can be configured
            according to the organization's
            document handling process.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Document Submission</h3>
                <p>
                    Allow authorized users to
                    submit documents for
                    review or processing.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Review Assignment</h3>
                <p>
                    Assign documents to
                    designated reviewers
                    or departments.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Approval Status</h3>
                <p>
                    Track configured workflow
                    stages and document
                    approval status.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Workflow Notifications</h3>
                <p>
                    Notify relevant users
                    about assigned reviews
                    and pending actions.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= VERSION CONTROL ================= -->

<section class="section light-section" id="dms-version-control">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">DOCUMENT VERSION MANAGEMENT</span>

                <h2>
                    Maintain Document Revisions
                    <span>and Version History</span>
                </h2>
            </div>
        </div>

        <p>
            Version management can help users
            keep track of document revisions
            and identify the version associated
            with a workflow or record.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Revision History</h3>
                <p>
                    Maintain details of
                    document revisions and
                    related updates.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Version Details</h3>
                <p>
                    Record version information
                    and relevant document
                    metadata.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Document Review</h3>
                <p>
                    Support review processes
                    using the configured
                    document version.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Version Access</h3>
                <p>
                    Configure who can view
                    or manage document
                    versions.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= SEARCH AND RETRIEVAL ================= -->

<section class="section" id="dms-search">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">DOCUMENT SEARCH AND RETRIEVAL</span>

                <h2>
                    Find Business Documents
                    <span>with Organized Search</span>
                </h2>
            </div>
        </div>

        <p>
            Search features can help users locate
            documents using available file names,
            metadata, categories and indexed
            information.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Keyword Search</h3>
                <p>
                    Search using document names
                    and supported searchable
                    fields.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Category Filters</h3>
                <p>
                    Narrow results using
                    configured document
                    categories or attributes.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Metadata Filters</h3>
                <p>
                    Filter documents using
                    available dates, owners
                    or other metadata.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Document Preview</h3>
                <p>
                    Provide previews for
                    supported file types
                    where required.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= SECURITY ================= -->

<section class="section light-section" id="dms-security">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">SECURITY AND ACCESS CONTROL</span>

                <h2>
                    Security Considerations
                    <span>for Document Management Software</span>
                </h2>
            </div>
        </div>

        <p>
            A document management system may contain
            internal business files and confidential
            information. Security requirements should
            be considered during planning and
            implementation.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>User Authentication</h3>
                <p>
                    Apply suitable authentication
                    for administrators and
                    authorized users.
                </p>
            </article>

            <article class="service-card">
                <h3>Role-Based Permissions</h3>
                <p>
                    Configure who can view,
                    upload, edit, share or
                    approve documents.
                </p>
            </article>

            <article class="service-card">
                <h3>Document Access Controls</h3>
                <p>
                    Apply configured access
                    rules to folders,
                    documents and workflows.
                </p>
            </article>

            <article class="service-card">
                <h3>Activity Records</h3>
                <p>
                    Maintain relevant records
                    of document actions and
                    administrative changes.
                </p>
            </article>

            <article class="service-card">
                <h3>Backup and Recovery</h3>
                <p>
                    Plan appropriate backup
                    and recovery procedures
                    for managed documents.
                </p>
            </article>

            <article class="service-card">
                <h3>Storage Planning</h3>
                <p>
                    Select storage and retention
                    approaches according to
                    document volume and needs.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= INTEGRATIONS ================= -->

<section class="section" id="dms-integrations">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">SOFTWARE INTEGRATION</span>

                <h2>
                    Connect Your DMS
                    <span>with Business Applications</span>
                </h2>
            </div>
        </div>

        <p>
            Depending on the project requirements,
            a DMS can be designed to exchange
            information with supported business
            applications through APIs or
            configured data workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>CRM Systems</h3>
                <p>
                    Connect selected customer
                    records and related
                    business documents.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>ERP Platforms</h3>
                <p>
                    Link relevant operational
                    records and documents
                    where required.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Business Applications</h3>
                <p>
                    Explore integrations with
                    supported internal
                    business tools.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Email and Notifications</h3>
                <p>
                    Configure document-related
                    reminders and workflow
                    notifications.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DEVELOPMENT PROCESS ================= -->

<section class="section light-section" id="dms-development-process">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Document Management System
                    <span>Development Process</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Requirement Analysis</h3>
                <p>
                    Understand document types,
                    users, storage needs and
                    business workflows.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Solution Planning</h3>
                <p>
                    Define modules, access
                    permissions, workflows
                    and integration needs.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>UI/UX Design</h3>
                <p>
                    Plan interfaces for
                    document users,
                    reviewers and administrators.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Software Development</h3>
                <p>
                    Develop the agreed
                    document storage,
                    search and workflow modules.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Testing and Validation</h3>
                <p>
                    Test document access,
                    search, workflows and
                    supported file handling.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Deployment and Support</h3>
                <p>
                    Deploy the application
                    and provide agreed
                    maintenance and support.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= DEVELOPMENT COST ================= -->

<section class="section" id="dms-development-cost">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">PROJECT PLANNING</span>

                <h2>
                    Factors That Affect
                    <span>Custom DMS Development Cost</span>
                </h2>
            </div>
        </div>

        <p>
            The cost of custom DMS development
            depends on document volume, required
            modules, user roles, storage
            requirements, integrations and
            workflow complexity.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Document Volume</h3>
                <p>
                    The expected number and
                    size of documents influence
                    storage and processing needs.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Required Features</h3>
                <p>
                    Search, version history,
                    approvals and sharing
                    affect the project scope.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>User Roles and Permissions</h3>
                <p>
                    Different access levels
                    and approval rules influence
                    implementation requirements.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Storage and Integrations</h3>
                <p>
                    Storage choices and
                    external system connections
                    affect technical scope.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Migration Requirements</h3>
                <p>
                    Moving existing files
                    and metadata may add
                    project effort.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Hosting and Maintenance</h3>
                <p>
                    Hosting, backup planning
                    and ongoing support should
                    be considered.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ================= PROXIMATIX DMS SOLUTIONS ================= -->

<section class="section light-section" id="proximatix-dms-solutions">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">CUSTOM BUSINESS SOFTWARE</span>

                <h2>
                    Custom Document Management System
                    <span>Development by Proximatix</span>
                </h2>
            </div>
        </div>

        <p>
            Proximatix can discuss your document
            storage, access, search and workflow
            requirements to explore a custom
            document management solution.
        </p>

        <p>
            Whether you need centralized document
            storage, approval workflows, version
            management, document search or
            role-based access, the platform should
            be planned around your actual
            business processes.
        </p>

        <p>
            Share your requirements with
            Proximatix to explore a suitable
            custom DMS solution for your business.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="dms-faqs">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Document Management System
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
                <h3>Custom Software Development</h3>
                <p>
                    Develop business applications
                    around specific operational
                    requirements and workflows.
                </p>
                <a href="/solutions/custom-software">
                    Explore Custom Software →
                </a>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Workflow Management Software</h3>
                <p>
                    Organize business tasks,
                    approvals and processes
                    through digital workflows.
                </p>
                <a href="/solutions/workflow">
                    Explore Workflow Solutions →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Enterprise Portal Development</h3>
                <p>
                    Provide authorized users
                    access to business tools,
                    records and resources.
                </p>
                <a href="/solutions">
                    Explore Business Solutions →
                </a>
            </article>

        </div>
    </div>
</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">
            DOCUMENT MANAGEMENT SYSTEM DEVELOPMENT
        </span>

        <h2>
            Ready to Organize Your Business Documents?
            <br>
            <span>Let's Discuss Your DMS Requirements.</span>
        </h2>

        <p>
            Share your document storage,
            search, access control and workflow
            requirements with Proximatix.
            Let's explore a practical software
            solution for your business.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your DMS Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>