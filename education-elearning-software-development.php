
<?php
/**
 * Proximatix Technology
 * Education & E-Learning Software Development
 */

// ================= SEO META DATA =================

$pageTitle = "Education & E-Learning Software Development | Proximatix";

$pageDescription = "Proximatix provides education software development services to build custom e-learning platforms, LMS solutions, online course portals, student management systems and digital learning applications.";

$pageKeywords = "elearning software development company, education software development, learning management system development, LMS development company, online learning platform development, student management software, e-learning portal development, education technology solutions India";

$pageUrl = "https://proximatix.com/education-elearning-software-development";

$pageImage = "https://proximatix.com/assets/education-elearning-software-development.png";

$pageImageAlt = "Education and E-Learning Software Development Services by Proximatix";

$pageType = "website";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is e-learning software development?",
        "answer" => "E-learning software development involves building digital platforms and applications that support online education, course delivery, student access, learning activities and educational administration."
    ],

    [
        "question" => "What is a Learning Management System (LMS)?",
        "answer" => "A Learning Management System is a software platform used to organize courses, learning materials, student accounts, assessments and educational activities."
    ],

    [
        "question" => "What features should an e-learning platform include?",
        "answer" => "An e-learning platform may include student registration, course catalogues, video lessons, learning progress, quizzes, assessments, certificates, instructor dashboards and administration tools."
    ],

    [
        "question" => "Can an LMS support multiple user roles?",
        "answer" => "Yes. An LMS can support different roles such as administrators, instructors, students and organization managers, with permissions based on their responsibilities."
    ],

    [
        "question" => "How much does e-learning software development cost?",
        "answer" => "Development cost depends on the number of features, course delivery requirements, user roles, integrations, content management, assessments and overall project scope. A project assessment is needed for an accurate estimate."
    ],

    [
        "question" => "How long does it take to build an e-learning platform?",
        "answer" => "The timeline depends on platform complexity, course functionality, user management, integrations, design requirements and testing scope."
    ],

    [
        "question" => "Can an e-learning platform provide online assessments?",
        "answer" => "Yes. Depending on requirements, an e-learning platform can include quizzes, assignments, tests, result management and assessment-related reporting."
    ],

    [
        "question" => "Can an LMS support online payments?",
        "answer" => "Yes. An LMS can integrate with supported payment providers to manage paid course enrolments, subscriptions or other payment-related workflows."
    ],

    [
        "question" => "Can an education platform be customized?",
        "answer" => "Yes. Education software can be customized according to the institution's courses, student workflows, instructor roles, administration requirements and learning model."
    ],

    [
        "question" => "Does Proximatix provide custom e-learning development?",
        "answer" => "Proximatix can discuss custom e-learning platform requirements, LMS functionality, student management, course delivery, assessments and technical architecture to plan a suitable solution."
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
                    "name" => "Education & E-Learning Software Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Education & E-Learning Software Development",
            "url" => $pageUrl,
            "description" => "Custom education software development services including e-learning platforms, learning management systems, online course portals, student management and digital learning applications.",
            "serviceType" => [
                "Education Software Development",
                "E-Learning Platform Development",
                "Learning Management System Development",
                "Online Course Portal Development",
                "Student Management Software",
                "Educational Application Development"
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

        <span class="eyebrow">SERVICES • EDUCATION & E-LEARNING DEVELOPMENT</span>

        <h1>
            Education & E-Learning Software Development
            <span>Build Smarter Digital Learning Experiences.</span>
        </h1>

        <p>
            Build custom e-learning platforms,
            Learning Management Systems and
            online education portals with
            Proximatix. Develop digital learning
            experiences with course management,
            student dashboards, instructor tools,
            assessments and education workflows.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Education Project →
            </a>

            <a class="btn secondary" href="#education-services">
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
                    DIGITAL EDUCATION • ONLINE LEARNING • LMS
                </span>

                <h2>
                    Transform Learning with
                    <span>Custom Education Software</span>
                </h2>

            </div>
        </div>

        <p>
            Educational institutions, training
            organizations and online educators
            increasingly use digital platforms
            to deliver learning content and
            manage educational activities.
            An organized education application
            can bring courses, students,
            instructors and administration
            together in one digital environment.
        </p>

        <p>
            E-learning software can support
            online course delivery, student
            registration, learning materials,
            quizzes, assessments and progress
            tracking. The functionality depends
            on the institution's learning model
            and the needs of its users.
        </p>

        <p>
            Proximatix provides custom education
            and e-learning software development
            services for businesses and
            institutions planning digital
            learning platforms.
        </p>

        <p>
            Whether you need a Learning
            Management System, online course
            portal, student management system
            or a custom education application,
            the development scope can be
            planned around your courses,
            users and operational requirements.
        </p>

    </div>
</section>


<!-- ================= EDUCATION SERVICES ================= -->

<section class="section light-section" id="education-services">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">WHAT WE DO</span>

                <h2>
                    Our Education & E-Learning
                    <span>Development Services</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Learning Management System Development</h3>

                <p>
                    Build custom LMS platforms
                    to organize courses, students,
                    instructors, learning materials
                    and educational administration.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Online Course Platform Development</h3>

                <p>
                    Develop online course
                    portals with course catalogues,
                    lessons, student accounts
                    and learning access.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>Student Management Software</h3>

                <p>
                    Organize student profiles,
                    enrolments, course assignments
                    and relevant administrative
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Virtual Classroom Solutions</h3>

                <p>
                    Plan digital classroom
                    features and suitable
                    integrations for online
                    teaching and learning sessions.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Online Assessment & Examination Systems</h3>

                <p>
                    Develop quizzes, tests,
                    assignments and assessment
                    workflows with relevant
                    result management features.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Instructor & Faculty Management</h3>

                <p>
                    Provide tools for instructor
                    profiles, course assignments,
                    learning content and
                    teaching-related activities.
                </p>
            </article>


            <article class="service-card">
                <b>07</b>

                <h3>Learning Progress & Reporting</h3>

                <p>
                    Present student progress,
                    course participation and
                    available learning reports
                    through dashboards.
                </p>
            </article>


            <article class="service-card">
                <b>08</b>

                <h3>Education API Integration</h3>

                <p>
                    Connect education platforms
                    with supported payment,
                    communication and external
                    learning services through APIs.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= LMS FEATURES ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CORE PLATFORM FEATURES</span>

                <h2>
                    Essential Features of
                    <span>a Learning Management System</span>
                </h2>

            </div>
        </div>

        <p>
            LMS functionality should be
            selected according to the learning
            model, course structure and user
            requirements. A custom platform
            can include different modules
            for students, instructors and
            administrators.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Student Registration</h3>

                <p>
                    Provide student accounts,
                    registration workflows,
                    profile management and
                    course access.
                </p>
            </article>


            <article class="service-card">
                <h3>Course Management</h3>

                <p>
                    Organize courses, categories,
                    lessons, learning materials
                    and course availability.
                </p>
            </article>


            <article class="service-card">
                <h3>Video & Learning Content</h3>

                <p>
                    Support suitable delivery
                    of video lessons, documents
                    and other digital learning
                    resources.
                </p>
            </article>


            <article class="service-card">
                <h3>Quizzes & Assessments</h3>

                <p>
                    Create quizzes, assignments
                    and tests according to
                    course assessment requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Learning Progress Tracking</h3>

                <p>
                    Display available course
                    progress, lesson completion
                    and student activity information.
                </p>
            </article>


            <article class="service-card">
                <h3>Certificates</h3>

                <p>
                    Support certificate
                    generation and completion
                    records according to
                    course rules.
                </p>
            </article>


            <article class="service-card">
                <h3>Instructor Dashboard</h3>

                <p>
                    Provide instructors with
                    tools to manage courses,
                    learning materials and
                    student activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Admin Dashboard</h3>

                <p>
                    Manage users, courses,
                    content, platform settings
                    and educational administration.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= EDUCATION SOLUTIONS ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">EDUCATION SOLUTIONS</span>

                <h2>
                    Digital Learning Platforms for
                    <span>Different Education Models</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Schools</h3>

                <p>
                    Develop education applications
                    to support student information,
                    course activities, communication
                    and selected administrative
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <h3>Colleges & Universities</h3>

                <p>
                    Build digital platforms
                    for course access, student
                    management, learning resources
                    and academic administration.
                </p>
            </article>


            <article class="service-card">
                <h3>Online Coaching Institutes</h3>

                <p>
                    Organize online courses,
                    study materials, quizzes,
                    student accounts and
                    instructor activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Corporate Training</h3>

                <p>
                    Develop learning platforms
                    for employee training,
                    course assignments,
                    assessments and progress
                    reporting.
                </p>
            </article>


            <article class="service-card">
                <h3>Online Course Creators</h3>

                <p>
                    Build course portals
                    with content management,
                    student enrolment and
                    learning access features.
                </p>
            </article>


            <article class="service-card">
                <h3>Educational Startups</h3>

                <p>
                    Develop custom EdTech
                    products and digital
                    learning applications
                    around a startup's
                    product requirements.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= ONLINE COURSE MANAGEMENT ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">ONLINE COURSE MANAGEMENT</span>

                <h2>
                    Organize Course Content
                    <span>and Student Learning Activities</span>
                </h2>

            </div>
        </div>

        <p>
            Online course management is an
            important part of an e-learning
            platform. Administrators and
            instructors need suitable tools
            to organize course information,
            learning materials and student access.
        </p>

        <p>
            Depending on the platform,
            course content may include
            recorded video lessons, documents,
            presentations, quizzes and
            assignments. Course access
            can be organized through
            suitable enrolment and permission
            workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Course Categories</h3>

                <p>
                    Organize courses into
                    categories, subjects
                    and learning programmes.
                </p>
            </article>


            <article class="service-card">
                <h3>Lesson Management</h3>

                <p>
                    Arrange course lessons
                    and learning materials
                    in a structured sequence.
                </p>
            </article>


            <article class="service-card">
                <h3>Student Enrolment</h3>

                <p>
                    Manage student enrolment,
                    course assignments and
                    access permissions.
                </p>
            </article>


            <article class="service-card">
                <h3>Learning Activities</h3>

                <p>
                    Support quizzes,
                    assignments and other
                    course-related activities.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= ASSESSMENT & REPORTING ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">ASSESSMENT & LEARNING ANALYTICS</span>

                <h2>
                    Track Learning Activities
                    <span>with Assessments and Reports</span>
                </h2>

            </div>
        </div>

        <p>
            Assessment and reporting features
            help educational organizations
            organize tests, assignments,
            results and learning activity
            information. The required
            functionality depends on the
            institution's evaluation model.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Online Quizzes</h3>

                <p>
                    Create quizzes and
                    question sets for
                    course-related assessments.
                </p>
            </article>


            <article class="service-card">
                <h3>Online Tests</h3>

                <p>
                    Organize online test
                    workflows according
                    to assessment requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Assignment Management</h3>

                <p>
                    Support assignment
                    distribution, submissions
                    and instructor review.
                </p>
            </article>


            <article class="service-card">
                <h3>Result Management</h3>

                <p>
                    Organize available assessment
                    results and course-related
                    performance information.
                </p>
            </article>


            <article class="service-card">
                <h3>Student Progress Reports</h3>

                <p>
                    Display course completion,
                    learning progress and
                    relevant student activity.
                </p>
            </article>


            <article class="service-card">
                <h3>Instructor Reports</h3>

                <p>
                    Present course participation
                    and available assessment
                    information to instructors.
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
                    Technologies for Education
                    <span>Software Development</span>
                </h2>

            </div>
        </div>

        <p>
            Technology selection depends
            on platform functionality,
            content delivery requirements,
            user roles, integrations and
            expected usage. The architecture
            should support the educational
            organization's actual workflows.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>Frontend Development</h3>

                <p>
                    React.js and other suitable
                    frontend technologies can
                    be used to develop responsive
                    student portals, instructor
                    dashboards and administration
                    interfaces.
                </p>
            </article>


            <article class="service-card">
                <h3>Backend Development</h3>

                <p>
                    Node.js, PHP, Python and
                    other backend technologies
                    can support course workflows,
                    user management and
                    application functionality.
                </p>
            </article>


            <article class="service-card">
                <h3>Database Management</h3>

                <p>
                    MySQL, PostgreSQL, MongoDB
                    and other database systems
                    can manage student,
                    course and application
                    information.
                </p>
            </article>


            <article class="service-card">
                <h3>Video & Content Integration</h3>

                <p>
                    Integrate suitable video
                    delivery and content
                    services according to
                    platform requirements.
                </p>
            </article>


            <article class="service-card">
                <h3>Cloud Infrastructure</h3>

                <p>
                    Plan hosting, deployment,
                    backups and monitoring
                    for the education platform.
                </p>
            </article>


            <article class="service-card">
                <h3>Security & Access Management</h3>

                <p>
                    Consider authentication,
                    role-based permissions
                    and appropriate protection
                    of user and learning data.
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
                    Our Education Software
                    <span>Development Process</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>

                <h3>Requirement Discovery</h3>

                <p>
                    Understand the institution,
                    learning model, courses,
                    users and educational
                    workflows.
                </p>
            </article>


            <article class="service-card">
                <b>02</b>

                <h3>Planning & Architecture</h3>

                <p>
                    Define platform modules,
                    user roles, course structure,
                    content requirements and
                    technical architecture.
                </p>
            </article>


            <article class="service-card">
                <b>03</b>

                <h3>UI/UX Design</h3>

                <p>
                    Plan student interfaces,
                    instructor dashboards,
                    course pages and
                    administration screens.
                </p>
            </article>


            <article class="service-card">
                <b>04</b>

                <h3>Application Development</h3>

                <p>
                    Develop frontend interfaces,
                    backend functionality,
                    database structures and
                    selected learning modules.
                </p>
            </article>


            <article class="service-card">
                <b>05</b>

                <h3>Testing & Quality Review</h3>

                <p>
                    Review course access,
                    user roles, learning
                    workflows, assessments
                    and supported integrations.
                </p>
            </article>


            <article class="service-card">
                <b>06</b>

                <h3>Deployment & Improvement</h3>

                <p>
                    Prepare the platform
                    for deployment and plan
                    future enhancements
                    according to user needs.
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

                <span class="eyebrow">SECURITY & USER MANAGEMENT</span>

                <h2>
                    Security Considerations
                    <span>for E-Learning Platforms</span>
                </h2>

            </div>
        </div>

        <p>
            Education platforms may store
            student profiles, course records,
            assessment information and
            institutional data. Appropriate
            access controls and data
            protection practices should
            be considered during development.
        </p>

        <div class="card-grid">

            <article class="service-card">
                <h3>User Authentication</h3>

                <p>
                    Provide suitable account
                    authentication and
                    access management
                    functionality.
                </p>
            </article>


            <article class="service-card">
                <h3>Role-Based Permissions</h3>

                <p>
                    Define suitable permissions
                    for students, instructors
                    and administrators.
                </p>
            </article>


            <article class="service-card">
                <h3>Content Access Controls</h3>

                <p>
                    Organize course and
                    learning material access
                    according to enrolment
                    and user permissions.
                </p>
            </article>


            <article class="service-card">
                <h3>Data Backup & Monitoring</h3>

                <p>
                    Plan suitable backups
                    and monitoring for
                    application operations
                    and important information.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= BUSINESS BENEFITS ================= -->

<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">BUSINESS BENEFITS</span>

                <h2>
                    How Education Software
                    <span>Can Support Your Institution</span>
                </h2>

            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <h3>Centralized Course Management</h3>

                <p>
                    Organize courses, lessons
                    and learning materials
                    through a common platform.
                </p>
            </article>


            <article class="service-card">
                <h3>Organized Student Access</h3>

                <p>
                    Manage student accounts,
                    course enrolments and
                    available learning activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Instructor Management</h3>

                <p>
                    Provide instructors with
                    tools to manage courses
                    and student activities.
                </p>
            </article>


            <article class="service-card">
                <h3>Assessment Organization</h3>

                <p>
                    Manage quizzes, tests,
                    assignments and available
                    result information.
                </p>
            </article>


            <article class="service-card">
                <h3>Learning Progress Visibility</h3>

                <p>
                    Display relevant course
                    completion and student
                    activity information.
                </p>
            </article>


            <article class="service-card">
                <h3>Flexible Learning Features</h3>

                <p>
                    Plan digital learning
                    functionality according
                    to the institution's
                    courses and teaching model.
                </p>
            </article>

        </div>

    </div>
</section>


<!-- ================= ADDITIONAL SEO CONTENT ================= -->

<section class="section">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">CUSTOM EDUCATION SOFTWARE</span>

                <h2>
                    Build an E-Learning Platform
                    <span>Around Your Learning Model</span>
                </h2>

            </div>
        </div>

        <p>
            Developing an e-learning platform
            starts with understanding how
            courses are created, delivered
            and managed. Schools, colleges,
            coaching institutes and corporate
            training organizations may have
            different requirements for
            learning content and user access.
        </p>

        <p>
            A Learning Management System
            can provide a structured
            environment for course catalogues,
            student enrolments, instructor
            activities and learning resources.
            The platform should reflect
            the institution's course structure
            and educational workflows.
        </p>

        <p>
            Online assessments may include
            quizzes, assignments, tests
            and result management. These
            features should be planned
            according to the evaluation
            methods used by the institution.
        </p>

        <p>
            Student and instructor dashboards
            can provide access to relevant
            course information and learning
            activities. Role-based access
            helps organize the information
            and functionality available
            to different users.
        </p>

        <p>
            Integrations with payment,
            communication and content
            delivery services can be
            considered where required.
            Integration scope should be
            based on technical compatibility
            and the platform's actual needs.
        </p>

        <p>
            Proximatix helps businesses
            and educational organizations
            explore custom education
            software and e-learning
            application development
            according to their learning
            objectives and technical
            requirements.
        </p>

    </div>
</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section light-section" id="education-faqs">
    <div class="container">

        <div class="section-head">
            <div>

                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>

                <h2>
                    Education & E-Learning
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

                <h3>SaaS Product Development</h3>

                <p>
                    Build cloud-based software
                    products with custom
                    functionality, user management
                    and subscription workflows.
                </p>

                <a href="/saas-product-development">
                    Explore SaaS Development →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Healthcare Software Development</h3>

                <p>
                    Develop custom healthcare
                    applications for patient
                    management, appointments
                    and administration.
                </p>

                <a href="/healthcare-software-development">
                    Explore Healthcare Solutions →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>API Development & System Integration</h3>

                <p>
                    Connect education platforms
                    with compatible external
                    applications and services.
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
            LET'S BUILD YOUR DIGITAL LEARNING PLATFORM
        </span>

        <h2>
            Planning to Build an E-Learning Platform?
            <br>
            <span>Let's Discuss Your Education Project.</span>
        </h2>

        <p>
            Share your education platform
            idea, course requirements,
            student workflows and business
            goals with Proximatix. Let's
            discuss a suitable approach
            for your digital learning solution.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Education Project →
        </a>

    </div>
</section>


<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
