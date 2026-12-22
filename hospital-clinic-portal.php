<?php
/**
 * Proximatix Technology
 * Hospital & Clinic Portal Development
 */

// ================= SEO META DATA =================

$pageTitle = "Hospital & Clinic Portal Development | Healthcare Software Solutions | Proximatix";

$pageDescription = "Proximatix Technology develops custom hospital and clinic portals with online appointment booking, doctor management, patient records, healthcare services, telemedicine integration and administrative dashboards.";

$pageKeywords = "hospital portal development, clinic portal development, hospital website development, healthcare portal development, hospital management system, clinic management software, doctor appointment booking system, patient management system, healthcare software development";

$pageUrl = "https://proximatix.com/portal-development/hospital-clinic-portal-development";

$pageImage = "https://proximatix.com/assets/og-hospital-clinic-portal.png";

$pageImageAlt = "Hospital and Clinic Portal Development Solutions by Proximatix Technology";

$pageType = "website";

// ================= PAGE IMAGE =================

$hospitalImage = "/assets/hospital-clinic-portal.jpg";

$hospitalImageAlt = "Hospital and clinic portal with doctor profiles, online appointments and patient services";

// ================= HELPER =================

function hospitalEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ================= FAQ DATA =================

$hospitalFaqs = [

    [
        "question" => "What is hospital and clinic portal development?",
        "answer" => "Hospital and clinic portal development involves building digital platforms that help healthcare organizations present their services, manage patient interactions, organize appointments and provide access to relevant healthcare information."
    ],

    [
        "question" => "What features can a hospital portal include?",
        "answer" => "A hospital portal can include doctor profiles, department information, appointment booking, patient registration, healthcare service listings, patient dashboards and administrative management features."
    ],

    [
        "question" => "Can patients book appointments online?",
        "answer" => "Yes. An appointment booking module can allow patients to select doctors, view available appointment slots and submit booking requests, depending on the configured scheduling workflow."
    ],

    [
        "question" => "Can the portal manage doctor information?",
        "answer" => "Yes. Doctor management features can organize doctor profiles, qualifications, specializations, department associations, availability and appointment-related information."
    ],

    [
        "question" => "Can a hospital portal include patient dashboards?",
        "answer" => "A patient dashboard can provide access to relevant profile information, appointment details, notifications and other approved services based on the portal requirements."
    ],

    [
        "question" => "Can telemedicine be integrated into the portal?",
        "answer" => "Telemedicine functionality can be integrated through suitable third-party video consultation services or other supported solutions, depending on technical and operational requirements."
    ],

    [
        "question" => "Can the portal support multiple hospital departments?",
        "answer" => "Yes. A portal can organize multiple departments, specialties, doctors, services and related information within a centralized platform."
    ],

    [
        "question" => "Will the hospital portal work on mobile devices?",
        "answer" => "The portal can be developed with responsive layouts so patients, doctors and administrative users can access relevant features from smartphones, tablets and desktop devices."
    ]

];

// ================= FAQ SCHEMA =================

$hospitalFaqSchema = [];

foreach ($hospitalFaqs as $faq) {

    $hospitalFaqSchema[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];

}

// ================= STRUCTURED DATA =================

$hospitalSchema = [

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
                    "name" => "Hospital & Clinic Portal Development",
                    "item" => $pageUrl
                ]

            ]
        ],

        // SERVICE SCHEMA
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Hospital & Clinic Portal Development",
            "serviceType" => "Hospital Website and Healthcare Portal Development",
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
            "url" => $pageUrl . "#hospital-faq",
            "name" => "Hospital and Clinic Portal Development FAQs",

            "isPartOf" => [
                "@id" => $pageUrl . "#webpage"
            ],

            "mainEntity" => $hospitalFaqSchema,
            "inLanguage" => "en-IN"
        ]

    ]

];

// ================= JSON ENCODING =================

$hospitalSchemaJson = json_encode(
    $hospitalSchema,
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
if ($hospitalSchemaJson !== false) {
    echo $hospitalSchemaJson;
}
?>
</script>

<style>

.hospital-page {
    --hospital-navy: #10264d;
    --hospital-blue: #1765e9;
    --hospital-cyan: #16a8d5;
    --hospital-muted: #667085;
    color: #17233d;
}

.hospital-page * {
    box-sizing: border-box;
}

.hospital-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

/* HERO */

.hospital-hero {
    padding: 76px 0;
    background:
        radial-gradient(circle at 85% 10%, #dff4ff 0, transparent 36%),
        linear-gradient(135deg, #eff8ff, #ffffff 58%, #f1f7ff);
}

.hospital-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.hospital-eyebrow {
    display: inline-block;
    color: var(--hospital-blue);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 17px;
}

.hospital-hero h1 {
    color: var(--hospital-navy);
    font-size: clamp(36px, 5vw, 55px);
    line-height: 1.13;
    font-weight: 850;
    letter-spacing: -1px;
    margin: 0 0 20px;
}

.hospital-hero h1 span {
    display: block;
    color: var(--hospital-blue);
}

.hospital-hero p {
    color: #58657c;
    font-size: 16px;
    line-height: 1.85;
    margin: 0 0 25px;
}

.hospital-actions {
    display: flex;
    gap: 13px;
    flex-wrap: wrap;
}

.hospital-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 23px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 750;
    color: #fff;
    background: linear-gradient(100deg, #1765e9, #16a8d5);
    box-shadow: 0 8px 22px #1765e926;
    transition: .2s ease;
}

.hospital-btn:hover {
    transform: translateY(-2px);
    color: #fff;
}

.hospital-btn-outline {
    color: var(--hospital-blue);
    background: #fff;
    border: 1px solid #dce8ff;
    box-shadow: none;
}

.hospital-btn-outline:hover {
    color: var(--hospital-blue);
}

/* HERO IMAGE */

.hospital-hero-image {
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e2eaf5;
    box-shadow: 0 20px 50px #1765e91a;
}

.hospital-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* COMMON SECTION */

.hospital-section {
    padding: 76px 0;
}

.hospital-soft {
    background: #f4f8ff;
}

.hospital-heading {
    text-align: center;
    max-width: 820px;
    margin: 0 auto 40px;
}

.hospital-heading h2 {
    color: var(--hospital-navy);
    font-size: clamp(28px, 3.5vw, 40px);
    line-height: 1.25;
    margin: 0 0 15px;
}

.hospital-heading p {
    color: var(--hospital-muted);
    font-size: 16px;
    line-height: 1.8;
    margin: 0;
}

/* FEATURES */

.hospital-feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.hospital-feature {
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    border: 1px solid #e3eaf5;
    transition: .25s ease;
}

.hospital-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px #1765e910;
}

.hospital-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #eaf4ff;
    color: var(--hospital-blue);
    font-size: 23px;
    margin-bottom: 17px;
}

.hospital-feature h3 {
    color: var(--hospital-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.hospital-feature p {
    color: var(--hospital-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* TWO COLUMN */

.hospital-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: center;
}

.hospital-two h2 {
    color: var(--hospital-navy);
    font-size: 34px;
    line-height: 1.25;
    margin: 0 0 17px;
}

.hospital-two p {
    color: var(--hospital-muted);
    font-size: 15px;
    line-height: 1.85;
}

.hospital-info-card {
    padding: 30px;
    background: #fff;
    border: 1px solid #e3eaf5;
    border-radius: 17px;
    box-shadow: 0 12px 30px #1765e90a;
}

.hospital-info-card h3 {
    color: var(--hospital-navy);
    font-size: 23px;
    margin: 0 0 15px;
}

.hospital-info-card ul {
    padding-left: 20px;
    margin: 0;
}

.hospital-info-card li {
    color: var(--hospital-muted);
    line-height: 1.8;
    padding: 5px 0;
}

/* HEALTHCARE USE CASES */

.hospital-usecase-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.hospital-usecase {
    padding: 27px;
    background: #fff;
    border: 1px solid #e3eaf5;
    border-radius: 16px;
}

.hospital-usecase h3 {
    color: var(--hospital-navy);
    font-size: 19px;
    margin: 0 0 10px;
}

.hospital-usecase p {
    color: var(--hospital-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* WORKFLOW */

.hospital-workflow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.hospital-workflow {
    background: #fff;
    border: 1px solid #e3eaf5;
    padding: 22px;
    border-radius: 14px;
}

.hospital-workflow b {
    color: var(--hospital-blue);
    font-size: 13px;
    letter-spacing: 1px;
}

.hospital-workflow h3 {
    color: var(--hospital-navy);
    font-size: 18px;
    margin: 12px 0 8px;
}

.hospital-workflow p {
    color: var(--hospital-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* FAQ */

.hospital-faq-list {
    max-width: 850px;
    margin: auto;
}

.hospital-faq-item {
    padding: 21px 23px;
    background: #fff;
    border: 1px solid #e3eaf5;
    border-radius: 12px;
    margin-bottom: 13px;
}

.hospital-faq-item h3 {
    color: var(--hospital-navy);
    font-size: 17px;
    margin: 0 0 9px;
}

.hospital-faq-item p {
    color: var(--hospital-muted);
    font-size: 14px;
    line-height: 1.75;
    margin: 0;
}

/* CTA */

.hospital-cta {
    padding: 48px;
    border-radius: 22px;
    background: linear-gradient(115deg, #10264d, #1765e9 65%, #16a8d5);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.hospital-cta h2 {
    font-size: 32px;
    margin: 0 0 10px;
}

.hospital-cta p {
    color: #e8f3ff;
    line-height: 1.7;
    margin: 0;
}

.hospital-cta .hospital-btn {
    background: #fff;
    color: var(--hospital-blue);
    box-shadow: none;
    white-space: nowrap;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .hospital-hero-grid,
    .hospital-two {
        grid-template-columns: 1fr;
    }

    .hospital-feature-grid,
    .hospital-usecase-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .hospital-workflow-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media(max-width: 560px) {

    .hospital-container {
        width: min(100% - 28px, 1160px);
    }

    .hospital-hero {
        padding: 55px 0;
    }

    .hospital-section {
        padding: 55px 0;
    }

    .hospital-feature-grid,
    .hospital-usecase-grid,
    .hospital-workflow-grid {
        grid-template-columns: 1fr;
    }

    .hospital-hero p {
        font-size: 15px;
    }

    .hospital-cta {
        display: block;
        padding: 28px;
    }

    .hospital-cta .hospital-btn {
        margin-top: 20px;
    }

}

</style>

<main class="hospital-page">

    <!-- HERO SECTION -->

    <section class="hospital-hero">

        <div class="hospital-container hospital-hero-grid">

            <div>

                <span class="hospital-eyebrow">
                    HOSPITAL & CLINIC PORTAL DEVELOPMENT
                </span>

                <h1>
                    Transform Healthcare
                    <span>with Digital Solutions.</span>
                </h1>

                <p>
                    Build a connected digital healthcare experience
                    with a custom hospital and clinic portal.
                    Proximatix Technology develops healthcare
                    platforms that help hospitals, clinics and
                    healthcare organizations manage doctor
                    information, appointment requests, patient
                    interactions and healthcare services through
                    organized digital workflows.
                </p>

                <div class="hospital-actions">

                    <a href="/contact" class="hospital-btn">
                        Discuss Your Project
                    </a>

                    <a href="#hospital-features" class="hospital-btn hospital-btn-outline">
                        Explore Features
                    </a>

                </div>

            </div>

            <div class="hospital-hero-image">

                <img
                    src="<?php echo hospitalEscape($hospitalImage); ?>"
                    alt="<?php echo hospitalEscape($hospitalImageAlt); ?>"
                    width="900"
                    height="1600"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="hospital-section">

        <div class="hospital-container">

            <div class="hospital-heading">

                <span class="hospital-eyebrow">
                    DIGITAL HEALTHCARE SOLUTIONS
                </span>

                <h2>
                    Hospital and Clinic Portal Development for Connected Healthcare
                </h2>

                <p>
                    Healthcare organizations need digital platforms
                    that make essential information and services
                    easier to access. A well-designed hospital
                    portal can bring doctor profiles, departments,
                    appointment workflows, patient information
                    and healthcare services together in one
                    organized digital environment.
                </p>

            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section class="hospital-section hospital-soft" id="hospital-features">

        <div class="hospital-container">

            <div class="hospital-heading">

                <span class="hospital-eyebrow">
                    PLATFORM FEATURES
                </span>

                <h2>
                    Essential Features of a Hospital and Clinic Portal
                </h2>

                <p>
                    Develop a healthcare platform with features
                    that support patients, doctors, healthcare
                    staff and administrative teams.
                </p>

            </div>

            <div class="hospital-feature-grid">

                <article class="hospital-feature">
                    <div class="hospital-icon">▣</div>
                    <h3>Online Appointment Booking</h3>
                    <p>
                        Allow patients to submit appointment
                        requests, select doctors and explore
                        available scheduling options.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">⚕</div>
                    <h3>Doctor Profiles</h3>
                    <p>
                        Organize doctor information,
                        qualifications, specializations,
                        departments and availability details.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">✚</div>
                    <h3>Hospital Departments</h3>
                    <p>
                        Present departments, medical
                        specialties, healthcare services
                        and related information.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">♙</div>
                    <h3>Patient Management</h3>
                    <p>
                        Organize patient profiles,
                        registration details and
                        relevant service interactions
                        through controlled access.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">▤</div>
                    <h3>Patient Records</h3>
                    <p>
                        Support authorized access to
                        relevant patient information
                        and records based on the
                        agreed system requirements.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">▣</div>
                    <h3>Telemedicine Integration</h3>
                    <p>
                        Connect suitable video
                        consultation services to
                        support remote patient-doctor
                        interactions.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">▧</div>
                    <h3>Healthcare Service Listings</h3>
                    <p>
                        Display medical services,
                        facilities, treatment information
                        and other relevant healthcare
                        offerings.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">◉</div>
                    <h3>Notifications and Updates</h3>
                    <p>
                        Provide relevant appointment
                        updates, service notifications
                        and important information
                        through configured channels.
                    </p>
                </article>

                <article class="hospital-feature">
                    <div class="hospital-icon">⚙</div>
                    <h3>Admin Dashboard</h3>
                    <p>
                        Manage doctors, departments,
                        appointment requests, services
                        and portal content through
                        administrative tools.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- PATIENT EXPERIENCE -->

    <section class="hospital-section">

        <div class="hospital-container hospital-two">

            <div>

                <span class="hospital-eyebrow">
                    PATIENT EXPERIENCE
                </span>

                <h2>
                    Make Healthcare Information and Services Easier to Access
                </h2>

                <p>
                    A digital hospital portal can provide
                    patients with a convenient way to
                    explore healthcare services, discover
                    doctors, review department information
                    and submit appointment requests.
                </p>

                <p>
                    With a clear navigation structure
                    and responsive interface, patients
                    can access relevant information
                    from their preferred devices.
                </p>

            </div>

            <div class="hospital-info-card">

                <h3>Patient-Facing Capabilities</h3>

                <ul>
                    <li>Online patient registration</li>
                    <li>Doctor and specialist discovery</li>
                    <li>Department and service information</li>
                    <li>Appointment request submission</li>
                    <li>Appointment status information</li>
                    <li>Patient profile management</li>
                    <li>Healthcare notifications</li>
                    <li>Responsive mobile access</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- DOCTOR MANAGEMENT -->

    <section class="hospital-section hospital-soft">

        <div class="hospital-container hospital-two">

            <div class="hospital-info-card">

                <h3>Doctor Management Capabilities</h3>

                <ul>
                    <li>Doctor profile creation and updates</li>
                    <li>Qualifications and specialization details</li>
                    <li>Department associations</li>
                    <li>Consultation availability information</li>
                    <li>Appointment request management</li>
                    <li>Doctor dashboard and access controls</li>
                </ul>

            </div>

            <div>

                <span class="hospital-eyebrow">
                    DOCTOR MANAGEMENT
                </span>

                <h2>
                    Organize Doctors, Specialties and Appointment Workflows
                </h2>

                <p>
                    A doctor management module can
                    help healthcare organizations
                    maintain structured information
                    about doctors, their qualifications,
                    specializations and associated
                    departments.
                </p>

                <p>
                    Depending on the required workflow,
                    doctors and authorized staff can
                    access relevant appointment
                    information through dedicated
                    interfaces.
                </p>

            </div>

        </div>

    </section>

    <!-- USE CASES -->

    <section class="hospital-section">

        <div class="hospital-container">

            <div class="hospital-heading">

                <span class="hospital-eyebrow">
                    HEALTHCARE USE CASES
                </span>

                <h2>
                    Digital Portal Solutions for Different Healthcare Organizations
                </h2>

                <p>
                    Build a platform around the
                    services, workflows and operational
                    needs of your healthcare organization.
                </p>

            </div>

            <div class="hospital-usecase-grid">

                <article class="hospital-usecase">
                    <h3>Multi-Specialty Hospitals</h3>
                    <p>
                        Organize multiple departments,
                        doctor profiles, healthcare
                        services and patient
                        appointment workflows.
                    </p>
                </article>

                <article class="hospital-usecase">
                    <h3>Clinics and Medical Practices</h3>
                    <p>
                        Present clinic information,
                        doctor availability, services
                        and appointment request
                        facilities.
                    </p>
                </article>

                <article class="hospital-usecase">
                    <h3>Diagnostic Centres</h3>
                    <p>
                        Organize diagnostic services,
                        centre information, patient
                        enquiries and relevant
                        booking workflows.
                    </p>
                </article>

                <article class="hospital-usecase">
                    <h3>Dental Clinics</h3>
                    <p>
                        Present dental services,
                        dentist profiles, clinic
                        information and appointment
                        requests.
                    </p>
                </article>

                <article class="hospital-usecase">
                    <h3>Specialty Healthcare Centres</h3>
                    <p>
                        Organize specialty services,
                        healthcare professionals,
                        consultation information
                        and patient interactions.
                    </p>
                </article>

                <article class="hospital-usecase">
                    <h3>Healthcare Networks</h3>
                    <p>
                        Create centralized digital
                        access to information across
                        multiple healthcare locations
                        and service units.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- SECURITY -->

    <section class="hospital-section hospital-soft">

        <div class="hospital-container hospital-two">

            <div>

                <span class="hospital-eyebrow">
                    SECURITY AND ACCESS CONTROL
                </span>

                <h2>
                    Build Healthcare Portals with Security-Conscious Architecture
                </h2>

                <p>
                    Healthcare platforms may handle
                    sensitive patient information.
                    Therefore, access control, secure
                    communication and appropriate
                    data handling should be considered
                    during the development process.
                </p>

                <p>
                    The security approach should be
                    planned according to the platform's
                    functionality, applicable legal
                    requirements and the organization's
                    operational policies.
                </p>

            </div>

            <div class="hospital-info-card">

                <h3>Security Considerations</h3>

                <ul>
                    <li>Role-based access permissions</li>
                    <li>Secure authentication workflows</li>
                    <li>Controlled access to patient information</li>
                    <li>Secure communication using HTTPS</li>
                    <li>Input validation and data protection</li>
                    <li>Appropriate backup and recovery planning</li>
                    <li>Audit and activity logging where required</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- DEVELOPMENT PROCESS -->

    <section class="hospital-section">

        <div class="hospital-container">

            <div class="hospital-heading">

                <span class="hospital-eyebrow">
                    OUR DEVELOPMENT APPROACH
                </span>

                <h2>
                    From Healthcare Requirements to a Digital Portal
                </h2>

                <p>
                    A structured development approach
                    helps align portal functionality
                    with the requirements of healthcare
                    organizations and their users.
                </p>

            </div>

            <div class="hospital-workflow-grid">

                <article class="hospital-workflow">
                    <b>01 / DISCOVER</b>
                    <h3>Understand</h3>
                    <p>
                        Understand your healthcare
                        services, users, departments
                        and business requirements.
                    </p>
                </article>

                <article class="hospital-workflow">
                    <b>02 / PLAN</b>
                    <h3>Define</h3>
                    <p>
                        Plan portal features,
                        user roles, appointment
                        workflows and information
                        architecture.
                    </p>
                </article>

                <article class="hospital-workflow">
                    <b>03 / DEVELOP</b>
                    <h3>Build</h3>
                    <p>
                        Develop the portal interface,
                        required modules and
                        integrations according
                        to the agreed scope.
                    </p>
                </article>

                <article class="hospital-workflow">
                    <b>04 / TEST</b>
                    <h3>Prepare to Launch</h3>
                    <p>
                        Review important workflows,
                        test platform functionality
                        and prepare deployment.
                    </p>
                </article>

            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section class="hospital-section hospital-soft" id="hospital-faq">

        <div class="hospital-container">

            <div class="hospital-heading">

                <span class="hospital-eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    Hospital and Clinic Portal Development FAQs
                </h2>

                <p>
                    Find answers to common questions
                    about healthcare portal features,
                    appointment systems and
                    digital hospital platforms.
                </p>

            </div>

            <div class="hospital-faq-list">

                <?php foreach ($hospitalFaqs as $faq): ?>

                    <article class="hospital-faq-item">

                        <h3>
                            <?php echo hospitalEscape($faq["question"]); ?>
                        </h3>

                        <p>
                            <?php echo hospitalEscape($faq["answer"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="hospital-section">

        <div class="hospital-container">

            <div class="hospital-cta">

                <div>

                    <h2>
                        Build a Better Digital Healthcare Experience
                    </h2>

                    <p>
                        Tell us about your hospital,
                        clinic or healthcare platform
                        requirements. Let's discuss
                        a digital solution aligned
                        with your organization's needs.
                    </p>

                </div>

                <a href="/contact" class="hospital-btn">
                    Discuss Your Project
                </a>

            </div>

        </div>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
