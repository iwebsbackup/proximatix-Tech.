
<?php
/**
 * Proximatix Technology
 * Healthcare & Clinic Software Solutions
 */

// ================= SEO META DATA =================

$pageTitle = "Healthcare Software Development Services | Proximatix";

$pageDescription = "Proximatix provides healthcare software development services for hospitals, clinics and healthcare businesses. Build custom healthcare applications, patient portals, appointment systems and clinic management software.";

$pageKeywords = "healthcare software development services, healthcare software development company, hospital management software, clinic management software, healthcare application development, patient portal development, medical software development, healthcare IT solutions India";

$pageUrl = "https://proximatix.com/healthcare-software-development";

$pageImage = "https://proximatix.com/assets/healthcare-software-development.png";

$pageImageAlt = "Healthcare and Clinic Software Development Solutions by Proximatix";

$pageType = "website";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is healthcare software development?",
        "answer" => "Healthcare software development involves designing and building digital applications for hospitals, clinics, healthcare providers and related businesses. These applications can support appointments, patient management, administration, communication and operational workflows."
    ],

    [
        "question" => "What features should hospital management software include?",
        "answer" => "Hospital management software may include patient registration, appointment scheduling, doctor management, staff management, billing, reports, administrative dashboards and other features based on hospital requirements."
    ],

    [
        "question" => "What is clinic management software?",
        "answer" => "Clinic management software helps clinics organize patient records, appointments, doctor schedules, billing and day-to-day administrative activities through a centralized digital system."
    ],

    [
        "question" => "Can healthcare software include a patient portal?",
        "answer" => "Yes. A patient portal can provide suitable features such as appointment requests, profile management, access to permitted information, notifications and communication with healthcare providers."
    ],

    [
        "question" => "How much does healthcare software development cost?",
        "answer" => "Healthcare software development cost depends on the required modules, user roles, integrations, security requirements, complexity and deployment scope. A project assessment is needed to prepare a meaningful estimate."
    ],

    [
        "question" => "How long does it take to develop hospital management software?",
        "answer" => "The development timeline depends on the number of modules, workflows, integrations, design requirements and testing scope. A focused clinic application generally has a different scope from a comprehensive hospital management platform."
    ],

    [
        "question" => "Can healthcare software integrate with other systems?",
        "answer" => "Healthcare applications can integrate with suitable third-party systems and services through supported APIs and integration methods. Compatibility and technical requirements should be assessed before implementation."
    ],

    [
        "question" => "Is healthcare software security important?",
        "answer" => "Yes. Healthcare applications may handle sensitive patient and operational information. Authentication, role-based access, secure data handling, backups and appropriate security controls should be considered throughout development."
    ],

    [
        "question" => "Can healthcare software be customized for different hospitals?",
        "answer" => "Yes. Healthcare software can be customized according to a hospital's departments, workflows, user roles, reporting requirements and operational processes."
    ],

    [
        "question" => "Does Proximatix provide custom healthcare software development?",
        "answer" => "Proximatix can discuss healthcare software requirements, clinic workflows, patient-facing features, administrative modules, integrations and technical architecture to plan a custom development solution."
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
                    "name" => "Healthcare Software Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Healthcare & Clinic Software Solutions",
            "url" => $pageUrl,
            "description" => "Custom healthcare software development services for hospitals, clinics and healthcare businesses, including patient portals, appointment management, clinic administration and hospital workflows.",
            "serviceType" => [
                "Healthcare Software Development",
                "Hospital Management Software Development",
                "Clinic Management Software Development",
                "Patient Portal Development",
                "Healthcare Application Development"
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

        <span class="eyebrow">SERVICES • HEALTHCARE SOFTWARE DEVELOPMENT</span>

        <h1>
            Healthcare & Clinic Software Solutions
            <span>Built for Better Healthcare Operations.</span>
        </h1>

        <p>
            Improve healthcare operations with
            custom software development solutions
            for hospitals, clinics and healthcare
            businesses. Proximatix helps plan and
            build digital platforms for patient
            management, appointments, administration,
            reporting and connected workflows.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Healthcare Project →
            </a>

            <a class="btn secondary" href="#healthcare-services">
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
                    DIGITAL HEALTHCARE • SOFTWARE • AUTOMATION
                </span>

                <h2>
                    Build Connected Healthcare Systems
                    <span>for Modern Hospitals and Clinics</span>
                </h2>

            </div>
        </div>

        <p>
            Hospitals, clinics and healthcare
            organizations manage multiple
            activities every day, including
            patient registration, appointments,
            doctor schedules, billing,
            administration and communication.
            Managing these activities through
            disconnected tools can make
            information handling and coordination
            more difficult.
        </p>

        <p>
            Healthcare software helps organize
            these workflows through centralized
            digital systems. Depending on the
            requirements, a solution may include
            patient management, appointment
            scheduling, staff administration,
            billing and reporting functionality.
        </p>

        <p>
            Proximatix provides custom healthcare
            software development services for
            businesses looking to build or improve
            their digital healthcare platforms.
            Solutions can be planned around
            specific operational needs and
            intended users.
        </p>

        <p>
            Whether you need clinic management
            software, a hospital administration
            platform, a patient portal or a
            custom healthcare application,
            the development scope can be
            organized according to your
            business requirements.
        </p>

    </div>
</section>


<!-- ================= HEALTHCARE SERVICES ================= -->

<section class="section light-section" id="healthcare-services">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">WHAT WE DO</span>

                <h2>
                    Our Healthcare Software
                    <span>Development Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Hospital Management Software</h3>

                <p>
                    Develop centralized hospital
                    management applications to
                    organize patient information,
                    administration, departments,
                    staff and operational workflows.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Clinic Management Software</h3>

                <p>
                    Build digital systems for
                    clinic registration, doctor
                    schedules, patient records,
                    appointments and daily
                    administrative activities.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>Patient Portal Development</h3>

                <p>
                    Create patient-facing platforms
                    with suitable account access,
                    appointment requests, profile
                    management and communication
                    functionality.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Appointment Management Systems</h3>

                <p>
                    Organize appointment requests,
                    doctor availability, scheduling
                    workflows and appointment-related
                    notifications.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Doctor & Staff Management</h3>

                <p>
                    Manage doctor profiles,
                    staff information, schedules,
                    department assignments and
                    relevant administrative
                    responsibilities.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Healthcare Billing & Administration</h3>

                <p>
                    Develop suitable billing,
                    invoice management and
                    administrative workflows
                    according to organizational
                    requirements.
                </p>
            </article>


            <article class="service-card">
                <b>07</b>

                <h3>Healthcare Reporting & Dashboards</h3>

                <p>
                    Organize relevant operational
                    information through dashboards,
                    reports and administrative
                    data views.
                </p>
            </article>


            <article class="service-card">
                <b>08</b>

                <h3>Healthcare API Integration</h3>

                <p>
                    Connect healthcare applications
                    with suitable external systems
                    and services through supported
                    APIs and integration methods.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= HEALTHCARE FEATURES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CORE PLATFORM FEATURES</span>

                <h2>
                    Essential Features of
                    <span>Healthcare Management Software</span>
                </h2>

            </div>
        </div>

        <p>
            Healthcare software requirements
            differ between hospitals, clinics
            and healthcare providers. A custom
            application can include selected
            modules according to the organization's
            size, workflows and operational needs.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Patient Registration</h3>

                <p>
                    Organize patient profiles,
                    registration details and
                    relevant administrative
                    information in a centralized
                    application.
                </p>
            </article>


            <article class="service-card">
                <h3>Appointment Scheduling</h3>

                <p>
                    Manage appointment requests,
                    doctor availability, scheduling
                    and appointment status.
                </p>
            </article>


            <article class="service-card">
                <h3>Doctor Management</h3>

                <p>
                    Maintain doctor profiles,
                    schedules, departments
                    and relevant professional
                    information.
                </p>
            </article>


            <article class="service-card">
                <h3>Patient Records</h3>

                <p>
                    Organize permitted patient
                    information and related
                    records with suitable
                    access permissions.
                </p>
            </article>


            <article class="service-card">
                <h3>Billing & Invoice Management</h3>

                <p>
                    Support billing workflows,
                    invoice generation and
                    payment-related administrative
                    activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Staff & Department Management</h3>

                <p>
                    Manage employee information,
                    department assignments and
                    relevant organizational
                    responsibilities.
                </p>
            </article>


            <article class="service-card">
                <h3>Reports & Analytics</h3>

                <p>
                    Display relevant operational
                    data and administrative
                    reports through centralized
                    dashboards.
                </p>
            </article>


            <article class="service-card">
                <h3>Notifications & Communication</h3>

                <p>
                    Support suitable appointment
                    reminders, account notifications
                    and communication workflows.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= HEALTHCARE SOLUTIONS ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">HEALTHCARE SOLUTIONS</span>

                <h2>
                    Software Solutions for
                    <span>Different Healthcare Organizations</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Hospitals</h3>

                <p>
                    Develop applications to
                    support patient registration,
                    department administration,
                    appointments, billing and
                    hospital workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Clinics & Medical Practices</h3>

                <p>
                    Organize clinic operations
                    through appointment management,
                    doctor schedules, patient
                    information and administrative
                    functionality.
                </p>
            </article>


            <article class="service-card">
                <h3>Diagnostic Centres</h3>

                <p>
                    Plan suitable systems for
                    registration, service requests,
                    administrative tracking and
                    relevant reporting workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Healthcare Networks</h3>

                <p>
                    Support connected workflows
                    across multiple healthcare
                    locations with suitable
                    account and access management.
                </p>
            </article>


            <article class="service-card">
                <h3>Speciality Healthcare Centres</h3>

                <p>
                    Build custom applications
                    around the specific scheduling,
                    administrative and patient
                    management requirements
                    of speciality centres.
                </p>
            </article>


            <article class="service-card">
                <h3>Digital Health Startups</h3>

                <p>
                    Develop focused healthcare
                    applications and patient-facing
                    digital products according
                    to the startup's product scope.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= PATIENT PORTAL ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PATIENT DIGITAL EXPERIENCE</span>

                <h2>
                    Patient Portal Development
                    <span>for Better Digital Access</span>
                </h2>

            </div>
        </div>

        <p>
            A patient portal provides a digital
            interface through which patients
            can access selected services and
            information provided by a healthcare
            organization. It can help organize
            patient-facing interactions and
            reduce dependence on disconnected
            communication processes.
        </p>

        <p>
            Depending on the healthcare
            organization's requirements,
            a patient portal may include
            account registration, profile
            management, appointment requests,
            notifications and access to
            permitted information.
        </p>

        <p>
            User permissions and data access
            should be planned carefully.
            Patients, doctors, administrators
            and other authorized users may
            require different levels of
            application access.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Patient Account Management</h3>

                <p>
                    Provide suitable account
                    registration, login and
                    profile management features.
                </p>
            </article>


            <article class="service-card">
                <h3>Online Appointment Requests</h3>

                <p>
                    Allow patients to submit
                    appointment requests through
                    supported scheduling workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Digital Notifications</h3>

                <p>
                    Provide relevant appointment
                    reminders and account-related
                    notifications.
                </p>
            </article>


            <article class="service-card">
                <h3>Secure Information Access</h3>

                <p>
                    Organize access to permitted
                    patient information through
                    appropriate authentication
                    and authorization controls.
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
                    Technologies for Healthcare
                    <span>Software Development</span>
                </h2>

            </div>
        </div>

        <p>
            Healthcare application technology
            should be selected according to
            functionality, user access,
            data management, integrations
            and infrastructure requirements.
            Security and appropriate data
            handling should remain important
            considerations throughout development.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Frontend Development</h3>

                <p>
                    React.js and other suitable
                    frontend technologies can
                    be considered for responsive
                    dashboards, patient portals
                    and administrative interfaces.
                </p>
            </article>


            <article class="service-card">
                <h3>Backend Development</h3>

                <p>
                    Node.js, PHP, Python and
                    other backend technologies
                    can support application
                    workflows, APIs and
                    business logic.
                </p>
            </article>


            <article class="service-card">
                <h3>Database Management</h3>

                <p>
                    MySQL, PostgreSQL, MongoDB
                    and other database systems
                    can be selected according
                    to the application's
                    data requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>API & System Integration</h3>

                <p>
                    Supported APIs can connect
                    healthcare applications
                    with suitable external
                    platforms and services.
                </p>
            </article>


            <article class="service-card">
                <h3>Cloud Infrastructure</h3>

                <p>
                    Suitable hosting and
                    infrastructure can support
                    deployment, backups,
                    monitoring and application
                    operations.
                </p>
            </article>


            <article class="service-card">
                <h3>Security & Access Management</h3>

                <p>
                    Authentication, role-based
                    permissions, secure data
                    handling and access controls
                    should be considered
                    throughout development.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= DEVELOPMENT PROCESS ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Our Healthcare Software
                    <span>Development Process</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Requirement Discovery</h3>

                <p>
                    Understand the healthcare
                    organization's workflows,
                    users, departments and
                    application objectives.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Planning & Architecture</h3>

                <p>
                    Define application modules,
                    user roles, data requirements,
                    integrations and technical
                    architecture.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>UI/UX Design</h3>

                <p>
                    Plan user-friendly interfaces
                    for patients, doctors,
                    administrators and other
                    authorized users.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Software Development</h3>

                <p>
                    Build the frontend, backend,
                    database and selected
                    application modules according
                    to the approved scope.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Testing & Quality Review</h3>

                <p>
                    Review application workflows,
                    user permissions, functionality
                    and supported integrations
                    before release.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Deployment & Improvement</h3>

                <p>
                    Prepare the application
                    for deployment and plan
                    future improvements based
                    on organizational needs.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= SECURITY ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">SECURITY & DATA MANAGEMENT</span>

                <h2>
                    Security Considerations
                    <span>for Healthcare Applications</span>
                </h2>

            </div>
        </div>

        <p>
            Healthcare applications may handle
            sensitive patient information,
            operational records and administrative
            data. Appropriate security controls
            should therefore be considered
            from the planning stage.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Authentication</h3>

                <p>
                    Use suitable authentication
                    methods to control access
                    to application accounts.
                </p>
            </article>


            <article class="service-card">
                <h3>Role-Based Access</h3>

                <p>
                    Organize permissions for
                    patients, doctors, staff
                    members and administrators.
                </p>
            </article>


            <article class="service-card">
                <h3>Secure Data Handling</h3>

                <p>
                    Consider appropriate
                    safeguards for storing,
                    processing and transmitting
                    sensitive information.
                </p>
            </article>


            <article class="service-card">
                <h3>Backup & Monitoring</h3>

                <p>
                    Plan suitable data backup,
                    system monitoring and
                    operational review processes.
                </p>
            </article>

        </div>

        <p>
            Applicable healthcare, privacy
            and data protection requirements
            should be reviewed for the intended
            deployment location and use case.
            Compliance should not be assumed
            without a dedicated assessment.
        </p>

    </div>
</section>


<!-- ================= BUSINESS BENEFITS ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    How Healthcare Software
                    <span>Can Support Your Organization</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Organized Patient Information</h3>

                <p>
                    Manage relevant patient
                    information through
                    centralized digital records
                    and suitable access controls.
                </p>
            </article>


            <article class="service-card">
                <h3>Appointment Coordination</h3>

                <p>
                    Organize scheduling,
                    doctor availability and
                    appointment-related workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Administrative Visibility</h3>

                <p>
                    Provide relevant operational
                    information through reports
                    and administrative dashboards.
                </p>
            </article>


            <article class="service-card">
                <h3>Connected Workflows</h3>

                <p>
                    Connect selected application
                    modules and supported systems
                    to organize business processes.
                </p>
            </article>


            <article class="service-card">
                <h3>Improved Information Access</h3>

                <p>
                    Give authorized users
                    access to relevant information
                    according to their roles.
                </p>
            </article>


            <article class="service-card">
                <h3>Customizable Functionality</h3>

                <p>
                    Plan application features
                    according to the specific
                    needs of hospitals, clinics
                    and healthcare providers.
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

                <span class="eyebrow">CUSTOM HEALTHCARE SOFTWARE</span>

                <h2>
                    Plan Healthcare Technology
                    <span>Around Real Operational Needs</span>
                </h2>

            </div>
        </div>

        <p>
            Healthcare software projects should
            begin with a clear understanding
            of the organization's existing
            processes. Hospitals and clinics
            may have different requirements
            depending on their departments,
            staff structure, patient workflows
            and administrative operations.
        </p>

        <p>
            A clinic application may focus on
            patient registration, appointment
            scheduling and doctor availability.
            A larger hospital platform may
            require multiple modules for
            departments, staff administration,
            billing, reporting and other
            operational activities.
        </p>

        <p>
            Patient-facing portals require
            additional attention to user
            experience, account access and
            information permissions. The
            application should provide patients
            with suitable functionality while
            ensuring that information is
            available only to authorized users.
        </p>

        <p>
            Integrations should also be planned
            according to the technical
            compatibility and requirements
            of the systems involved. A clear
            integration scope helps define
            responsibilities and development
            priorities.
        </p>

        <p>
            Proximatix helps businesses explore
            custom healthcare application
            development based on their product
            objectives, technical requirements
            and operational workflows.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="healthcare-faqs">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Healthcare Software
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

                <h3>SaaS Product Development</h3>

                <p>
                    Build cloud-based software
                    products with custom
                    functionality, subscription
                    management and scalable
                    application architecture.
                </p>

                <a href="/saas-product-development">
                    Explore SaaS Development →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>API Development & System Integration</h3>

                <p>
                    Connect healthcare applications
                    with suitable external
                    platforms and business systems.
                </p>

                <a href="/api-development-integration">
                    Explore API Development →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Legacy Software Modernization</h3>

                <p>
                    Modernize existing software
                    systems and plan improvements
                    to application architecture
                    and workflows.
                </p>

                <a href="/legacy-software-modernization">
                    Explore Software Modernization →
                </a>

            </article>

        </div>

    </div>
</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">
            LET'S BUILD YOUR HEALTHCARE SOLUTION
        </span>

        <h2>
            Planning to Develop Healthcare Software?
            <br>
            <span>Let's Discuss Your Requirements.</span>
        </h2>

        <p>
            Share your hospital, clinic or
            healthcare application requirements
            with Proximatix. Let's discuss
            a suitable software development
            approach for your organization.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Healthcare Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
