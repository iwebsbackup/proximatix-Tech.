<?php
/**
 * Proximatix Technology
 * Education Portal Development Landing Page
 */

// ================= SEO META DATA =================

$pageTitle = "Education Portal Development Company | Online Learning Platforms | Proximatix";

$pageDescription = "Proximatix Technology provides custom education portal development solutions with online courses, student management, admission systems, LMS, live classes, digital certificates and learning progress tracking.";

$pageKeywords = "education portal development, education website development, online learning portal development, LMS development company, school management portal, college management system, student management system, e-learning website development, online course platform development";

$pageUrl = "https://proximatix.com/portal-development/education-portal-development";

$pageImage = "https://proximatix.com/assets/og-education-portal.png";

$pageImageAlt = "Education Portal Development Solutions by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$educationImage = "/assets/education-portal.jpg";

$educationImageAlt = "Custom education portal with online courses, student dashboard and digital learning features";

// ================= HELPER FUNCTION =================

function educationEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$educationFaqs = [

    [
        "question" => "What is education portal development?",
        "answer" => "Education portal development involves creating a digital platform where educational institutions, training providers and organizations can manage courses, students, learning resources and academic activities."
    ],

    [
        "question" => "What features can an education portal include?",
        "answer" => "An education portal can include student registration, admission management, online courses, learning materials, live classes, assessments, progress tracking, digital certificates and administrative dashboards."
    ],

    [
        "question" => "Can an education portal support online courses?",
        "answer" => "Yes. An online learning platform can provide course listings, lesson content, learning resources, student enrollment and course progress tracking."
    ],

    [
        "question" => "Can students access their own dashboard?",
        "answer" => "Yes. A student dashboard can provide access to enrolled courses, learning materials, schedules, assessments, progress information and relevant academic updates."
    ],

    [
        "question" => "Can the portal support live classes?",
        "answer" => "Live class functionality can be integrated using suitable video conferencing services or third-party platforms, depending on the project requirements."
    ],

    [
        "question" => "Can an education portal manage admissions?",
        "answer" => "Yes. An admission management module can support application forms, student information, document submissions, application status and administrative review workflows."
    ],

    [
        "question" => "Can the platform generate digital certificates?",
        "answer" => "A certificate module can be developed to generate digital certificates for eligible students after completion of specified courses or learning requirements."
    ],

    [
        "question" => "Will the education portal work on mobile devices?",
        "answer" => "The portal can be developed with a responsive design so students, teachers and administrators can access relevant features from smartphones, tablets and desktop devices."
    ]

];

// ================= FAQ SCHEMA =================

$educationFaqSchema = [];

foreach ($educationFaqs as $faq) {

    $educationFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$educationSchema = [

    "@context" => "https://schema.org",

    "@graph" => [

        // WEBPAGE SCHEMA
        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "inLanguage" => "en-IN",

            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],

            "about" => [
                "@id" => "https://proximatix.com/#organization"
            ],

            "primaryImageOfPage" => [
                "@id" => $pageUrl . "#primaryimage"
            ],

            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
            ],

            "mainEntity" => [
                "@id" => $pageUrl . "#service"
            ]
        ],

        // IMAGE OBJECT SCHEMA
        [
            "@type" => "ImageObject",
            "@id" => $pageUrl . "#primaryimage",
            "url" => $pageImage,
            "contentUrl" => $pageImage,
            "caption" => $pageImageAlt
        ],

        // BREADCRUMB SCHEMA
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
                    "name" => "Portal Development",
                    "item" => "https://proximatix.com/portal-development"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "Education Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE SCHEMA
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Education Portal Development",
            "serviceType" => "Education Website and Online Learning Portal Development",
            "description" => $pageDescription,
            "url" => $pageUrl,

            "mainEntityOfPage" => [
                "@id" => $pageUrl . "#webpage"
            ],

            "provider" => [
                "@id" => "https://proximatix.com/#organization"
            ],

            "areaServed" => [
                "@type" => "Country",
                "name" => "India"
            ],

            "image" => [
                "@id" => $pageUrl . "#primaryimage"
            ]
        ],

        // FAQ SCHEMA
        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",
            "url" => $pageUrl . "#education-faq",
            "name" => "Education Portal Development FAQs",

            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],

            "mainEntity" => $educationFaqSchema,
            "inLanguage" => "en-IN"
        ]

    ]

];

// ================= JSON ENCODING =================

$educationSchemaJson = json_encode(
    $educationSchema,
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

<script type="application/ld+json">
<?php
if ($educationSchemaJson !== false) {
    echo $educationSchemaJson;
}
?>
</script>

<style>

.education-page {
    --edu-navy: #10264d;
    --edu-blue: #1765e9;
    --edu-purple: #7138d9;
    --edu-muted: #667085;

    color: #17233d;
}

.education-page * {
    box-sizing: border-box;
}

.edu-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.edu-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 10%, #e9e0ff 0, transparent 35%),
        linear-gradient(135deg, #f2f7ff, #ffffff 60%, #f6f2ff);
}

.edu-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.edu-eyebrow {
    display: inline-block;
    color: var(--edu-purple);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.edu-hero h1 {
    color: var(--edu-navy);
    font-size: clamp(37px, 5vw, 57px);
    line-height: 1.12;
    font-weight: 850;
    letter-spacing: -1.3px;
    margin: 0 0 20px;
}

.edu-hero h1 span {
    display: block;
    color: var(--edu-blue);
}

.edu-hero p {
    color: #58657c;
    font-size: 17px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.edu-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.edu-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 23px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 750;
    color: #fff;
    background: linear-gradient(100deg, #1765e9, #7138d9);
    box-shadow: 0 8px 22px #1765e926;
    transition: .2s ease;
}

.edu-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.edu-btn-outline {
    color: var(--edu-blue);
    background: #fff;
    border: 1px solid #dce5ff;
    box-shadow: none;
}

.edu-btn-outline:hover {
    color: var(--edu-blue);
}

/* HERO IMAGE */

.edu-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e2e6f5;
    box-shadow: 0 20px 50px #1765e91a;
}

.edu-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON */

.edu-section {
    padding: 76px 0;
}

.edu-soft {
    background: #f5f7ff;
}

.edu-heading {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 40px;
}

.edu-heading h2 {
    color: var(--edu-navy);
    font-size: clamp(28px, 3.5vw, 41px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.edu-heading p {
    color: var(--edu-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURES */

.edu-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.edu-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e3e9f8;
    transition: .25s ease;
}

.edu-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #1765e910;
}

.edu-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #edf2ff;
    color: var(--edu-blue);
    font-size: 23px;
    margin-bottom: 17px;
}

.edu-feature h3 {
    color: var(--edu-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.edu-feature p {
    color: var(--edu-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* TWO COLUMN */

.edu-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.edu-two h2 {
    color: var(--edu-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.edu-two p {
    color: var(--edu-muted);
    font-size: 15px;
    line-height: 1.85;
}

.edu-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e3e9f8;
    border-radius: 17px;
    box-shadow: 0 12px 30px #1765e90a;
}

.edu-info-card h3 {
    color: var(--edu-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.edu-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.edu-info-card li {
    color: var(--edu-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* LEARNING TYPES */

.edu-learning-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.edu-learning {
    padding: 27px;
    background: #fff;
    border: 1px solid #e3e9f8;
    border-radius: 16px;
}

.edu-learning h3 {
    color: var(--edu-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.edu-learning p {
    color: var(--edu-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* WORKFLOW */

.edu-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.edu-workflow {
    background: #fff;
    border: 1px solid #e3e9f8;
    padding: 22px;
    border-radius: 14px;
}

.edu-workflow b {
    color: var(--edu-purple);
    font-size: 13px;
    letter-spacing: 1px;
}

.edu-workflow h3 {
    color: var(--edu-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.edu-workflow p {
    color: var(--edu-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.edu-faq-list {
    max-width: 850px;
    margin: auto;
}

.edu-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e3e9f8;
    border-radius: 12px;
    margin-bottom: 13px;
}

.edu-faq-item h3 {
    color: var(--edu-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.edu-faq-item p {
    color: var(--edu-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.edu-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #10264d, #1765e9 65%, #7138d9);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.edu-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.edu-cta p {
    color: #e8edff;
    line-height: 1.7;
    margin: 0;
}

.edu-cta .edu-btn {
    background: #fff;
    color: var(--edu-blue);
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .edu-hero-grid,
    .edu-two {
        grid-template-columns: 1fr;
    }

    .edu-feature-grid,
    .edu-learning-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .edu-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .edu-container {
        width: min(100% - 28px, 1160px);
    }

    .edu-hero {
        padding: 55px 0;
    }

    .edu-section {
        padding: 55px 0;
    }

    .edu-feature-grid,
    .edu-learning-grid,
    .edu-workflow-grid {
        grid-template-columns: 1fr;
    }

    .edu-hero p {
        font-size: 15px;
    }

    .edu-cta {
        display: block;
        padding: 28px;
    }

    .edu-cta .edu-btn {
        margin-top: 20px;
    }

}

</style>

<div class="education-page">

    <!-- HERO SECTION -->

    <section class="edu-hero">

        <div class="edu-container edu-hero-grid">

            <div>

                <span class="edu-eyebrow">
                    EDUCATION PORTAL DEVELOPMENT
                </span>

                <h1>
                    Build a Smarter
                    <span>Digital Learning Experience.</span>
                </h1>

                <p>
                    Transform the way students learn and
                    institutions manage education with a
                    custom education portal. Proximatix
                    Technology develops digital learning
                    platforms with online courses, student
                    management, admission workflows,
                    learning resources, assessments and
                    academic progress tracking.
                </p>

                <div class="edu-actions">

                    <a href="/contact" class="edu-btn">
                        Discuss Your Project
                    </a>

                    <a href="#education-features" class="edu-btn edu-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="edu-hero-image">

                <img
                    src="<?php echo educationEscape($educationImage); ?>"
                    alt="<?php echo educationEscape($educationImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="edu-section">

        <div class="edu-container">

            <div class="edu-heading">

                <span class="edu-eyebrow">
                    DIGITAL EDUCATION SOLUTIONS
                </span>

                <h2>
                    Education Portal Development for Modern Learning Institutions
                </h2>

                <p>
                    A well-structured education portal
                    provides a centralized digital
                    environment for students, teachers,
                    administrators and educational
                    organizations. It can simplify
                    course access, student communication,
                    admission activities and learning
                    management through organized
                    digital workflows.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="edu-section edu-soft" id="education-features">

        <div class="edu-container">

            <div class="edu-heading">

                <span class="edu-eyebrow">
                    PLATFORM FEATURES
                </span>

                <h2>
                    Essential Features of an Education Portal
                </h2>

                <p>
                    Build a learning platform with the
                    tools needed to manage academic
                    activities, courses, students
                    and digital learning experiences.
                </p>

            </div>

            <div class="edu-feature-grid">

                <article class="edu-feature">
                    <div class="edu-icon">▶</div>
                    <h3>Online Courses</h3>
                    <p>
                        Organize online courses with
                        structured lessons, learning
                        materials, course categories
                        and enrollment options.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">♙</div>
                    <h3>Student Management</h3>
                    <p>
                        Manage student profiles,
                        enrollment details, academic
                        information and student records
                        through a centralized system.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">▤</div>
                    <h3>Admission Management</h3>
                    <p>
                        Support online applications,
                        admission forms, document
                        submissions and application
                        status tracking.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">▣</div>
                    <h3>Learning Management System</h3>
                    <p>
                        Organize lessons, course
                        resources, learning activities
                        and student access through
                        an LMS-based structure.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">◉</div>
                    <h3>Live Classes and Webinars</h3>
                    <p>
                        Connect learners and instructors
                        through suitable live class
                        and online meeting integrations.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">✓</div>
                    <h3>Digital Certificates</h3>
                    <p>
                        Generate digital certificates
                        for eligible learners after
                        successful completion of
                        defined learning requirements.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">▥</div>
                    <h3>Progress Tracking</h3>
                    <p>
                        Track course completion,
                        learning activities, assessment
                        results and student progress.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">▧</div>
                    <h3>Examination and Assessments</h3>
                    <p>
                        Support quizzes, assignments,
                        online assessments and
                        evaluation workflows based
                        on institutional needs.
                    </p>
                </article>

                <article class="edu-feature">
                    <div class="edu-icon">⚙</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage students, courses,
                        teachers, admissions, content
                        and platform activities
                        through administrative tools.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- USER DASHBOARDS -->

    <section class="edu-section">

        <div class="edu-container edu-two">

            <div>

                <span class="edu-eyebrow">
                    ROLE-BASED ACCESS
                </span>

                <h2>
                    Dedicated Dashboards for Students, Teachers and Administrators
                </h2>

                <p>
                    Different users need different tools
                    to complete their academic and
                    administrative activities. A
                    role-based education portal can
                    organize access according to
                    user responsibilities.
                </p>

                <p>
                    Students can access learning
                    resources, teachers can manage
                    course activities, and administrators
                    can oversee platform operations
                    through dedicated interfaces.
                </p>

            </div>

            <div class="edu-info-card">

                <h3>Potential Dashboard Capabilities</h3>

                <ul>
                    <li>Student profile and course dashboard</li>
                    <li>Teacher and instructor workspace</li>
                    <li>Course and lesson management</li>
                    <li>Admission and enrollment records</li>
                    <li>Assignment and assessment management</li>
                    <li>Learning progress information</li>
                    <li>Administrative reports</li>
                    <li>User roles and access permissions</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- LEARNING PLATFORMS -->

    <section class="edu-section edu-soft">

        <div class="edu-container">

            <div class="edu-heading">

                <span class="edu-eyebrow">
                    EDUCATION USE CASES
                </span>

                <h2>
                    Digital Learning Platforms for Different Educational Needs
                </h2>

                <p>
                    Education portals can be planned
                    around the learning model, audience
                    and operational requirements
                    of an organization.
                </p>

            </div>

            <div class="edu-learning-grid">

                <article class="edu-learning">
                    <h3>School Education Portals</h3>
                    <p>
                        Manage student information,
                        academic updates, learning
                        resources, school activities
                        and parent communication.
                    </p>
                </article>

                <article class="edu-learning">
                    <h3>College and University Portals</h3>
                    <p>
                        Support admission workflows,
                        course information, student
                        dashboards and academic
                        communication.
                    </p>
                </article>

                <article class="edu-learning">
                    <h3>Online Course Platforms</h3>
                    <p>
                        Publish courses, organize
                        lessons, manage enrollment
                        and provide digital
                        learning experiences.
                    </p>
                </article>

                <article class="edu-learning">
                    <h3>Coaching Institute Portals</h3>
                    <p>
                        Organize batches, schedules,
                        study materials, assessments
                        and student performance
                        information.
                    </p>
                </article>

                <article class="edu-learning">
                    <h3>Corporate Training Portals</h3>
                    <p>
                        Support employee learning,
                        training modules, course
                        assignments and progress
                        reporting.
                    </p>
                </article>

                <article class="edu-learning">
                    <h3>Skill Development Platforms</h3>
                    <p>
                        Provide structured learning
                        programs, assessments,
                        certifications and
                        progress tracking.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- ADMISSION MANAGEMENT -->

    <section class="edu-section">

        <div class="edu-container edu-two">

            <div class="edu-info-card">

                <h3>Admission Workflow Features</h3>

                <ul>
                    <li>Online admission application forms</li>
                    <li>Student registration and profiles</li>
                    <li>Document submission workflows</li>
                    <li>Application status tracking</li>
                    <li>Admission review and approval</li>
                    <li>Course and program selection</li>
                    <li>Administrative application records</li>
                </ul>

            </div>

            <div>

                <span class="edu-eyebrow">
                    ADMISSION MANAGEMENT
                </span>

                <h2>
                    Simplify Student Admissions with Digital Workflows
                </h2>

                <p>
                    An admission management module
                    can help educational institutions
                    organize applications and student
                    registration through a structured
                    online process.
                </p>

                <p>
                    From application submission to
                    administrative review, the platform
                    can provide a central place to
                    manage admission-related
                    information and activities.
                </p>

            </div>

        </div>

    </section>

    <!-- LMS -->

    <section class="edu-section edu-soft">

        <div class="edu-container edu-two">

            <div>

                <span class="edu-eyebrow">
                    LEARNING MANAGEMENT SYSTEM
                </span>

                <h2>
                    Create Organized and Accessible Online Learning Experiences
                </h2>

                <p>
                    A Learning Management System
                    helps organize courses, lessons,
                    learning materials, assignments
                    and student activities within
                    a structured digital environment.
                </p>

                <p>
                    Depending on the project scope,
                    an LMS can include learner
                    dashboards, instructor tools,
                    assessments, course progress
                    and learning reports.
                </p>

            </div>

            <div class="edu-info-card">

                <h3>Potential LMS Capabilities</h3>

                <ul>
                    <li>Course and lesson organization</li>
                    <li>Video and document learning resources</li>
                    <li>Student enrollment and access</li>
                    <li>Quizzes and assignments</li>
                    <li>Course completion tracking</li>
                    <li>Instructor content management</li>
                    <li>Learning reports and analytics</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="edu-section">

        <div class="edu-container">

            <div class="edu-heading">

                <span class="edu-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Educational Requirements to a Digital Learning Platform
                </h2>

                <p>
                    A structured development approach
                    helps align platform features
                    with the needs of students,
                    educators and institutions.
                </p>

            </div>

            <div class="edu-workflow-grid">

                <article class="edu-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Identify your educational
                        model, target users and
                        platform objectives.
                    </p>
                </article>

                <article class="edu-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan user roles, courses,
                        admissions, dashboards
                        and learning workflows.
                    </p>
                </article>

                <article class="edu-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the portal interface
                        and required functionality
                        according to the agreed scope.
                    </p>
                </article>

                <article class="edu-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review important workflows,
                        test platform features
                        and prepare deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section class="edu-section edu-soft" id="education-faq">

        <div class="edu-container">

            <div class="edu-heading">

                <span class="edu-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Education Portal Development FAQs
                </h2>

                <p>
                    Answers to common questions
                    about online learning platforms,
                    education websites and
                    student management systems.
                </p>

            </div>

            <div class="edu-faq-list">

                <?php foreach ($educationFaqs as $faq): ?>

                    <article class="edu-faq-item">

                        <h3>
                            <?php echo educationEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo educationEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="edu-section">

        <div class="edu-container">

            <div class="edu-cta">

                <div>

                    <h2>
                        Ready to Build Your Education Portal?
                    </h2>

                    <p>
                        Share your educational goals,
                        target audience and required
                        features. Let's discuss a
                        custom digital learning
                        platform for your organization.
                    </p>

                </div>

                <a href="/contact" class="edu-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</div>

<?php require __DIR__ . "/includes/footer.php"; ?>