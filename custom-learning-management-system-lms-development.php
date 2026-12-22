<?php

/**
 * Proximatix Technology
 * Custom Learning Management System (LMS) Development
 */

// ================= SEO META DATA =================

$pageTitle = "Custom Learning Management System (LMS) Development | Proximatix";

$pageDescription = "Explore custom Learning Management System (LMS) development for businesses and educational institutions. Manage courses, learners, assessments, training workflows and learning reports.";

$pageKeywords = "custom learning management system development, LMS development, custom LMS software, learning management software, online learning platform development, corporate training LMS, e-learning software development";

$pageUrl = "https://proximatix.com/custom-learning-management-system-lms-development";

$pageImage = "https://proximatix.com/assets/custom-learning-management-system-lms-development.png";

$pageImageAlt = "Custom Learning Management System LMS Development by Proximatix";

$pageType = "article";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is a custom Learning Management System (LMS)?",
        "answer" => "A custom Learning Management System is a digital platform developed around an organization's learning and training requirements. It can include course management, learner accounts, assessments, progress tracking and reporting."
    ],

    [
        "question" => "Why choose custom LMS development?",
        "answer" => "Custom LMS development allows an organization to define its learning workflows, user roles, features and integrations. It can be useful when existing platforms do not fully support the organization's requirements."
    ],

    [
        "question" => "Can an LMS support corporate employee training?",
        "answer" => "Yes. A corporate LMS can support employee onboarding, internal training, compliance learning, skill development and training progress tracking, depending on the organization's requirements."
    ],

    [
        "question" => "Can an LMS include online courses and assessments?",
        "answer" => "Yes. An LMS can include course content, learning materials, quizzes, assessments and completion records. The exact features depend on the intended learning process and project scope."
    ],

    [
        "question" => "Can an LMS integrate with existing business systems?",
        "answer" => "Depending on available APIs and technical requirements, an LMS can integrate with selected business applications, communication tools, identity systems and other learning platforms."
    ],

    [
        "question" => "Can an LMS provide learning reports?",
        "answer" => "Yes. An LMS can provide reports on learner enrollment, course progress, assessment results and completion status, depending on the data and reporting requirements."
    ],

    [
        "question" => "How much does custom LMS development cost?",
        "answer" => "The development cost depends on the required features, user roles, integrations, content workflows, reporting needs and application complexity. A project assessment is needed to estimate scope and budget."
    ],

    [
        "question" => "Does Proximatix develop custom LMS software?",
        "answer" => "Proximatix can discuss your learning objectives, user workflows, platform requirements and integration needs to explore a suitable custom LMS solution."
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
                    "name" => "Solutions",
                    "item" => "https://proximatix.com/"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Custom LMS Development",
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
            DIGITAL LEARNING • LMS DEVELOPMENT
        </span>

        <h1>
            Custom Learning Management System
            <span>(LMS) Development for Modern Learning.</span>
        </h1>

        <p>
            Build a learning platform around your organization's
            training goals. Manage courses, learners, assessments
            and learning progress through a centralized
            Learning Management System.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your LMS Project →
            </a>

            <a class="btn secondary" href="#lms-features">
                Explore LMS Features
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
                    LEARNING • TRAINING • DIGITAL PLATFORMS
                </span>

                <h2>
                    Build a Learning Platform
                    <span>Designed Around Your Requirements</span>
                </h2>

            </div>
        </div>

        <p>
            Organizations use digital learning platforms
            to deliver courses, manage learners and organize
            training activities. A Learning Management System
            can bring learning content, assessments and
            progress information into one place.
        </p>

        <p>
            Different organizations follow different learning
            workflows. Educational institutions may need course
            and assessment management, while businesses may
            require employee onboarding and internal training.
        </p>

        <p>
            Custom LMS development allows a platform to be
            planned around these requirements, including
            user roles, learning activities, reporting and
            integrations with existing applications.
        </p>

        <p>
            Proximatix can discuss your learning objectives
            and platform requirements to explore a suitable
            custom Learning Management System solution.
        </p>

    </div>

</section>


<!-- ================= WHAT IS LMS ================= -->

<section class="section light-section" id="what-is-lms">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">UNDERSTANDING LMS SOFTWARE</span>

                <h2>
                    What Is a Learning Management System?
                    <span>And How Does It Work?</span>
                </h2>

            </div>
        </div>

        <p>
            A Learning Management System (LMS) is a software
            platform used to create, organize, deliver and
            track learning activities. It can provide access
            to courses, learning materials, assessments
            and progress records.
        </p>

        <p>
            A custom LMS can be developed around an
            organization's learning structure, including
            its course categories, user permissions,
            enrollment process and reporting requirements.
        </p>

        <p>
            For example, an administrator can publish a course,
            enroll learners and assign learning activities.
            Learners can access the course, complete tasks
            and view their progress. Authorized users can
            then review completion and assessment reports.
        </p>

        <h3>Common Components of LMS Software</h3>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Course Management</h3>
                <p>
                    Organize courses, modules, learning
                    materials and course access
                    according to the learning plan.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Learner Management</h3>
                <p>
                    Manage learner profiles, enrollment,
                    user groups and access permissions
                    through a centralized platform.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Assessments</h3>
                <p>
                    Support quizzes, assignments,
                    assessment activities and
                    learner result records.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Learning Reports</h3>
                <p>
                    Review course participation,
                    learner progress and completion
                    information through reports.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= WHY CUSTOM LMS ================= -->

<section class="section" id="lms-benefits">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">BUSINESS AND LEARNING BENEFITS</span>

                <h2>
                    Why Choose Custom LMS Development?
                    <span>For Your Learning Operations</span>
                </h2>

            </div>
        </div>

        <p>
            Standard learning platforms may not always
            match an organization's course structure,
            user roles or internal training process.
            Custom LMS development can help align the
            platform with specific learning workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Learning Workflows</h3>
                <p>
                    Configure course delivery,
                    enrollment and learning activities
                    around your organization's process.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Centralized Learning</h3>
                <p>
                    Organize courses, resources,
                    learner records and training
                    information in one platform.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Progress Visibility</h3>
                <p>
                    Track learner activity,
                    assessment results and course
                    completion where required.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Role-Based Access</h3>
                <p>
                    Provide appropriate access
                    for learners, instructors,
                    managers and administrators.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Reporting and Insights</h3>
                <p>
                    Prepare reports that help
                    authorized teams review
                    participation and learning progress.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Flexible Expansion</h3>
                <p>
                    Plan the platform for future
                    courses, user groups and
                    additional learning features.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= LMS FEATURES ================= -->

<section class="section light-section" id="lms-features">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">LMS SOFTWARE FEATURES</span>

                <h2>
                    Essential Features of
                    <span>a Custom Learning Management System</span>
                </h2>

            </div>
        </div>

        <p>
            LMS features should be selected according to
            the learning objectives, user groups and
            operational requirements of the organization.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Course and Content Management</h3>
                <p>
                    Create and organize courses,
                    modules, learning materials
                    and course categories.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Learner Enrollment</h3>
                <p>
                    Manage learner registration,
                    course enrollment and access
                    to assigned learning content.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Quizzes and Assessments</h3>
                <p>
                    Configure quizzes, assignments
                    and assessment activities
                    according to course requirements.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Progress Tracking</h3>
                <p>
                    Track course activity,
                    completed modules and
                    learner progress records.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Certificates and Completion</h3>
                <p>
                    Manage course completion
                    records and certificates
                    where required by the program.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Instructor Management</h3>
                <p>
                    Manage instructor profiles,
                    assigned courses and
                    relevant teaching activities.
                </p>
            </article>

            <article class="service-card">
                <b>07</b>
                <h3>Learning Dashboard</h3>
                <p>
                    Display course activity,
                    learner progress and
                    key learning information.
                </p>
            </article>

            <article class="service-card">
                <b>08</b>
                <h3>Notifications and Reminders</h3>
                <p>
                    Send configured course updates,
                    enrollment notifications and
                    learning reminders.
                </p>
            </article>

            <article class="service-card">
                <b>09</b>
                <h3>Reports and Analytics</h3>
                <p>
                    Generate reports on learner
                    activity, course completion
                    and assessment performance.
                </p>
            </article>

            <article class="service-card">
                <b>10</b>
                <h3>Responsive User Interface</h3>
                <p>
                    Provide a user interface
                    designed for desktop,
                    tablet and mobile screens.
                </p>
            </article>

            <article class="service-card">
                <b>11</b>
                <h3>User Roles and Permissions</h3>
                <p>
                    Configure access for learners,
                    instructors, managers and
                    platform administrators.
                </p>
            </article>

            <article class="service-card">
                <b>12</b>
                <h3>Learning Content Access</h3>
                <p>
                    Organize access to supported
                    learning resources according
                    to course and user permissions.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= CORPORATE LMS ================= -->

<section class="section" id="corporate-lms">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CORPORATE LEARNING</span>

                <h2>
                    Corporate Training LMS Development
                    <span>for Employee Learning</span>
                </h2>

            </div>
        </div>

        <p>
            Businesses may use an LMS to organize employee
            onboarding, internal training, compliance
            learning and professional development programs.
            A corporate LMS can provide a structured way
            to assign training and review completion.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Employee Onboarding</h3>
                <p>
                    Organize onboarding courses,
                    introductory materials and
                    employee learning activities.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Training Assignments</h3>
                <p>
                    Assign courses to employees
                    or groups according to
                    business training needs.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Training Completion</h3>
                <p>
                    Review course completion
                    and training records for
                    assigned employees.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Manager Reports</h3>
                <p>
                    Provide relevant learning
                    reports to authorized
                    managers and training teams.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= EDUCATION LMS ================= -->

<section class="section light-section" id="education-lms">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">EDUCATION AND E-LEARNING</span>

                <h2>
                    LMS for Educational Institutions
                    <span>and Online Learning Providers</span>
                </h2>

            </div>
        </div>

        <p>
            Educational institutions and online learning
            providers may need tools to manage course
            content, learner enrollment, assessments
            and learning records. A custom LMS can be
            planned around the institution's course
            structure and teaching process.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Online Course Delivery</h3>
                <p>
                    Organize course materials,
                    learning modules and access
                    for enrolled learners.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Student and Learner Records</h3>
                <p>
                    Maintain learner profiles,
                    enrollment details and
                    relevant learning records.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Assignments and Tests</h3>
                <p>
                    Support learning activities,
                    quizzes and assessment
                    records based on course needs.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Course Progress Reports</h3>
                <p>
                    Review learner participation,
                    assessment information and
                    course completion status.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= LMS DEVELOPMENT PROCESS ================= -->

<section class="section" id="lms-development-process">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">OUR DEVELOPMENT APPROACH</span>

                <h2>
                    Custom LMS Development
                    <span>Process</span>
                </h2>

            </div>
        </div>

        <p>
            Developing an LMS begins with understanding
            the learning objectives, user groups,
            content structure and reporting requirements.
            These details help define the appropriate
            platform scope and development approach.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Requirement Analysis</h3>
                <p>
                    Understand learning goals,
                    user roles, course structure
                    and required workflows.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Solution Planning</h3>
                <p>
                    Define platform modules,
                    application structure,
                    integrations and priorities.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>UI/UX Design</h3>
                <p>
                    Plan learner, instructor
                    and administrator interfaces
                    around their key tasks.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Software Development</h3>
                <p>
                    Develop the agreed LMS
                    features, workflows,
                    database and integrations.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Testing and Validation</h3>
                <p>
                    Test course access,
                    assessments, user permissions
                    and reporting workflows.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Deployment and Support</h3>
                <p>
                    Deploy the platform and
                    provide agreed maintenance
                    and technical support.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= LMS INTEGRATIONS ================= -->

<section class="section light-section" id="lms-integrations">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PLATFORM INTEGRATION</span>

                <h2>
                    LMS Integration with
                    <span>Existing Business and Learning Systems</span>
                </h2>

            </div>
        </div>

        <p>
            An LMS may need to exchange information
            with other applications used by an
            organization. Integration options depend
            on the systems involved, available APIs
            and project requirements.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>HR and Employee Systems</h3>
                <p>
                    Connect relevant employee
                    information with corporate
                    training workflows.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Single Sign-On</h3>
                <p>
                    Explore supported authentication
                    integrations to simplify
                    access for platform users.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Communication Tools</h3>
                <p>
                    Connect supported tools
                    for learning notifications
                    and course communication.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Existing Learning Platforms</h3>
                <p>
                    Assess available integration
                    methods for connecting the LMS
                    with other learning systems.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= LMS SECURITY ================= -->

<section class="section" id="lms-security">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">SECURITY AND ACCESS CONTROL</span>

                <h2>
                    Security Considerations
                    <span>for LMS Applications</span>
                </h2>

            </div>
        </div>

        <p>
            Learning platforms may store user profiles,
            course activity and assessment records.
            Access control and data protection should
            be considered during the design and
            development process.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>User Authentication</h3>
                <p>
                    Apply appropriate authentication
                    and account protection mechanisms
                    for platform users.
                </p>
            </article>

            <article class="service-card">
                <h3>Role-Based Permissions</h3>
                <p>
                    Restrict access to course
                    management, learner records
                    and reports according to roles.
                </p>
            </article>

            <article class="service-card">
                <h3>Data Protection</h3>
                <p>
                    Apply suitable practices
                    to protect learner information
                    and learning records.
                </p>
            </article>

            <article class="service-card">
                <h3>Backup and Recovery</h3>
                <p>
                    Plan appropriate backup
                    and recovery procedures
                    for platform data.
                </p>
            </article>

        </div>

    </div>

</section>


<!-- ================= LMS DEVELOPMENT COST ================= -->

<section class="section light-section" id="lms-development-cost">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">PROJECT PLANNING</span>

                <h2>
                    Factors That Affect
                    <span>Custom LMS Development Cost</span>
                </h2>

            </div>
        </div>

        <p>
            The cost of custom LMS development depends
            on the required features, platform complexity
            and technical requirements. A basic course
            platform and a multi-user enterprise LMS
            may require different levels of planning
            and development.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Required Features</h3>
                <p>
                    Course management, assessments,
                    certificates, dashboards and
                    reporting affect project scope.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>User Roles and Workflows</h3>
                <p>
                    The number of user types,
                    permissions and learning
                    workflows influences development effort.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Integrations</h3>
                <p>
                    Connections with HR systems,
                    authentication tools and
                    other platforms can add
                    technical requirements.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Content and Reporting</h3>
                <p>
                    Learning content formats,
                    custom reports and dashboards
                    influence the application scope.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Security Requirements</h3>
                <p>
                    Authentication, permissions,
                    data protection and audit
                    requirements affect implementation.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Hosting and Maintenance</h3>
                <p>
                    Hosting infrastructure,
                    backups and ongoing support
                    should be considered in planning.
                </p>
            </article>

        </div>

        <p>
            A detailed requirement assessment helps
            define the project scope, expected timeline
            and development budget before implementation.
        </p>

    </div>

</section>


<!-- ================= PROXIMATIX LMS SOLUTIONS ================= -->

<section class="section" id="proximatix-lms-solutions">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CUSTOM LEARNING SOFTWARE</span>

                <h2>
                    Custom LMS Development
                    <span>by Proximatix</span>
                </h2>

            </div>
        </div>

        <p>
            Proximatix works with organizations to
            understand their learning objectives,
            user requirements and platform workflows.
            The solution can be planned around the
            organization's course structure,
            training process and reporting needs.
        </p>

        <p>
            Whether you need a corporate training LMS,
            an online course platform or a learning
            system for an educational institution,
            the development approach should reflect
            your actual requirements.
        </p>

        <p>
            Discuss your LMS requirements with
            Proximatix to explore a suitable
            custom learning platform.
        </p>

    </div>

</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section light-section" id="lms-faqs">

    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Learning Management System
                    <span>Development FAQs</span>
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
                <h3>HRMS Software Development</h3>
                <p>
                    Organize employee information,
                    HR workflows and workforce
                    management activities.
                </p>
                <a href="/solutions/hrms">
                    Explore HRMS Solutions →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Business Portal Development</h3>
                <p>
                    Build digital portals that
                    support user access, information
                    sharing and business workflows.
                </p>
                <a href="/solutions/customer-portals">
                    Explore Portal Solutions →
                </a>
            </article>

        </div>

    </div>

</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">

    <div class="container cta-box">

        <span class="eyebrow">
            CUSTOM LEARNING MANAGEMENT SYSTEM
        </span>

        <h2>
            Ready to Build Your
            Learning Platform?
            <br>
            <span>Let's Discuss Your LMS Requirements.</span>
        </h2>

        <p>
            Share your learning objectives,
            course structure and platform
            requirements with Proximatix.
            Let's explore a practical custom
            LMS solution for your organization.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your LMS Project →
        </a>

    </div>

</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>