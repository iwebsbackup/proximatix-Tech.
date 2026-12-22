
<?php

require __DIR__ . "/jobs-data.php";

/* GET JOB SLUG */
$slug = isset($_GET["slug"]) ? trim($_GET["slug"]) : "";

/* CHECK JOB EXISTS */
if (!isset($jobs[$slug])) {

    http_response_code(404);

    $pageTitle = "Job Not Found | Proximatix Careers";
    $pageDescription = "The requested job opportunity could not be found.";
    $pageUrl = "https://proximatix.com/career";
    $pageType = "website";

    require __DIR__ . "/includes/header.php";
    ?>

    <section class="job-not-found">
        <div class="container">
            <span class="eyebrow">CAREERS AT PROXIMATIX</span>
            <h1>Job Not Found</h1>
            <p>This job opportunity may no longer be available.</p>
            <a href="/career" class="job-back-btn">Back to Careers →</a>
        </div>
    </section>

    <?php
    require __DIR__ . "/includes/footer.php";
    exit;
}

/* GET SELECTED JOB */
$job = $jobs[$slug];

/* SEO META INFORMATION */
$pageTitle = $job["title"] . " | Careers at Proximatix";

$pageDescription = $job["summary"];

$pageKeywords = $job["short"] .
    ", Proximatix careers, " .
    $job["dept"] .
    " jobs, career opportunities";

$pageUrl = "https://proximatix.com/career/" . rawurlencode($slug);

$pageImage = "https://proximatix.com/assets/og-career.png";

$pageImageAlt = "Career opportunity: " . $job["title"];

$pageType = "website";

/* LOAD WEBSITE HEADER */
require __DIR__ . "/includes/header.php";

/*
 * DYNAMIC SEO STRUCTURED DATA
 * Applies to every career detail page.
 * Does not invent job salary, location or employment type.
 */

$careerSchema = [
    "@context" => "https://schema.org",
    "@graph" => [

        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,

            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],

            "about" => [
                "@id" => "https://proximatix.com/#organization"
            ],

            "primaryImageOfPage" => [
                "@type" => "ImageObject",
                "url" => $pageImage,
                "caption" => $pageImageAlt
            ],

            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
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
                    "name" => "Careers",
                    "item" => "https://proximatix.com/career"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => $job["short"],
                    "item" => $pageUrl
                ]

            ]
        ]

    ]
];

$careerSchemaJson = json_encode(
    $careerSchema,
    JSON_UNESCAPED_SLASHES
    | JSON_UNESCAPED_UNICODE
    | JSON_PRETTY_PRINT
    | JSON_HEX_TAG
    | JSON_HEX_APOS
    | JSON_HEX_QUOT
    | JSON_HEX_AMP
);

?>

<!-- DYNAMIC STRUCTURED DATA -->
<script type="application/ld+json">
<?= $careerSchemaJson ?: '{}' ?>
</script>


<!-- JOB HERO SECTION -->
<section class="job-hero">

    <div class="container">

        <a href="/career" class="job-back-link">
            ← Back to All Careers
        </a>

        <span class="eyebrow">
            CAREERS AT PROXIMATIX
        </span>

        <h1>
            <?= htmlspecialchars($job["title"], ENT_QUOTES, "UTF-8") ?>
        </h1>

        <p>
            <?= htmlspecialchars($job["summary"], ENT_QUOTES, "UTF-8") ?>
        </p>

        <div class="job-hero-tags">

            <span>
                <?= htmlspecialchars($job["dept"], ENT_QUOTES, "UTF-8") ?>
            </span>

            <span>
                <?= htmlspecialchars($job["experience"], ENT_QUOTES, "UTF-8") ?>
            </span>

        </div>

    </div>

</section>


<!-- JOB DETAILS -->
<section class="job-detail-section">

    <div class="container job-detail-layout">

        <!-- MAIN JOB CONTENT -->
        <main class="job-content">

            <!-- JOB OVERVIEW -->
            <section class="job-content-block">

                <span class="eyebrow">POSITION DETAILS</span>

                <h2>Job Overview</h2>

                <div class="job-overview-grid">

                    <div>
                        <strong>Designation</strong>
                        <p>
                            <?= htmlspecialchars($job["designation"], ENT_QUOTES, "UTF-8") ?>
                        </p>
                    </div>

                    <div>
                        <strong>Department</strong>
                        <p>
                            <?= htmlspecialchars($job["dept"], ENT_QUOTES, "UTF-8") ?>
                        </p>
                    </div>

                    <div>
                        <strong>Education</strong>
                        <p>
                            <?= htmlspecialchars($job["education"], ENT_QUOTES, "UTF-8") ?>
                        </p>
                    </div>

                    <div>
                        <strong>Experience</strong>
                        <p>
                            <?= htmlspecialchars($job["experience"], ENT_QUOTES, "UTF-8") ?>
                        </p>
                    </div>

                </div>

            </section>


            <!-- RESPONSIBILITIES -->
            <section class="job-content-block">

                <h2>Key Responsibilities</h2>

                <p>
                    The selected candidate will be responsible for
                    the following activities:
                </p>

                <ul class="job-list">

                    <?php foreach ($job["responsibilities"] as $item): ?>

                        <li>
                            <?= htmlspecialchars($item, ENT_QUOTES, "UTF-8") ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- ELIGIBILITY -->
            <section class="job-content-block">

                <h2>Minimum Qualification & Experience</h2>

                <div class="job-table-wrap">

                    <table class="job-table">

                        <tbody>

                            <?php foreach ($job["eligibility"] as $row): ?>

                                <tr>

                                    <th scope="row">
                                        <?= htmlspecialchars($row[0], ENT_QUOTES, "UTF-8") ?>
                                    </th>

                                    <td>
                                        <?= htmlspecialchars($row[1], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- PREFERRED SKILLS -->
            <?php if (!empty($job["preferred"])): ?>

                <section class="job-content-block">

                    <h2>Preferred Skills & Experience</h2>

                    <ul class="job-list">

                        <?php foreach ($job["preferred"] as $item): ?>

                            <li>
                                <?= htmlspecialchars($item, ENT_QUOTES, "UTF-8") ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>

            <?php endif; ?>


            <!-- PERFORMANCE KPIs -->
            <?php if (!empty($job["kpis"])): ?>

                <section class="job-content-block">

                    <h2>Performance KPIs</h2>

                    <ul class="job-list">

                        <?php foreach ($job["kpis"] as $item): ?>

                            <li>
                                <?= htmlspecialchars($item, ENT_QUOTES, "UTF-8") ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>

            <?php endif; ?>


            <!-- APPLY SECTION -->
            <section class="job-apply-panel">

                <span class="eyebrow">TAKE THE NEXT STEP</span>

                <h2>
                    Interested in This Opportunity?
                </h2>

                <p>
                    Share your professional profile and resume
                    with the Proximatix recruitment team.
                </p>

                <a
                    class="job-apply-btn"
                    href="mailto:care@proximatix.com?subject=Job%20Application%20-%20<?= rawurlencode($job["short"]) ?>&body=Hello%20Proximatix%20Team%2C%0A%0AI%20would%20like%20to%20apply%20for%20the%20<?= rawurlencode($job["short"]) ?>%20position.%0A%0APlease%20find%20my%20resume%20attached.%0A"
                >
                    Apply by Email →
                </a>

                <p class="job-apply-note">
                    Please attach your updated resume before sending the email.
                </p>

            </section>

        </main>


        <!-- SIDEBAR -->
        <aside class="job-sidebar">

            <h3>Position Summary</h3>

            <div class="job-sidebar-item">
                <strong>Role</strong>
                <p>
                    <?= htmlspecialchars($job["short"], ENT_QUOTES, "UTF-8") ?>
                </p>
            </div>

            <div class="job-sidebar-item">
                <strong>Department</strong>
                <p>
                    <?= htmlspecialchars($job["dept"], ENT_QUOTES, "UTF-8") ?>
                </p>
            </div>

            <div class="job-sidebar-item">
                <strong>Experience</strong>
                <p>
                    <?= htmlspecialchars($job["experience"], ENT_QUOTES, "UTF-8") ?>
                </p>
            </div>

            <div class="job-sidebar-item">
                <strong>Education</strong>
                <p>
                    <?= htmlspecialchars($job["education"], ENT_QUOTES, "UTF-8") ?>
                </p>
            </div>

            <a href="mailto:care@proximatix.com?subject=Career%20Enquiry">
                Career Enquiry ↗
            </a>

        </aside>

    </div>

</section>


<!-- JOB PAGE CSS -->
<style>

/* JOB HERO */

.job-hero {
    padding: 65px 0 58px;

    background:
        radial-gradient(
            ellipse at 85% 10%,
            #e1f4ff 0,
            transparent 38%
        ),
        linear-gradient(
            120deg,
            #f5faff,
            #fff 62%,
            #f5f2ff
        );
}

.job-hero .container {
    max-width: 1000px;
}

.job-back-link {
    display: inline-block;
    margin-bottom: 28px;

    color: #0873d1 !important;
    text-decoration: none;

    font-size: 13px;
    font-weight: 700;
}

.job-hero h1 {
    max-width: 900px;

    margin: 15px 0;

    color: #091b52;

    font-size: clamp(34px, 5vw, 54px);
    line-height: 1.13;
    letter-spacing: -1.5px;
}

.job-hero > .container > p {
    max-width: 820px;

    color: #586783;

    font-size: 16px;
    line-height: 1.75;
}

.job-hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;

    margin-top: 22px;
}

.job-hero-tags span {
    padding: 8px 12px;

    border-radius: 30px;

    background: #eaf5ff;
    color: #086fc4;

    font-size: 12px;
    font-weight: 700;
}


/* JOB DETAIL SECTION */

.job-detail-section {
    padding: 60px 0 85px;
    background: #fff;
}

.job-detail-layout {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        280px;

    gap: 30px;

    align-items: start;
}


/* CONTENT BLOCK */

.job-content-block {
    margin-bottom: 25px;

    padding: 26px;

    border: 1px solid #e4ebf5;
    border-radius: 16px;

    background: #fff;
}

.job-content-block h2 {
    margin: 0 0 18px;

    color: #0b2055;

    font-size: 23px;
}

.job-content-block > p {
    color: #596984;
    line-height: 1.7;
}


/* OVERVIEW */

.job-overview-grid {
    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 20px;
}

.job-overview-grid > div {
    padding: 15px;

    border-radius: 10px;

    background: #f7faff;
}

.job-overview-grid strong {
    color: #20365f;
    font-size: 13px;
}

.job-overview-grid p {
    margin: 7px 0 0;

    color: #586783;

    font-size: 13px;
    line-height: 1.6;
}


/* RESPONSIBILITIES */

.job-list {
    display: grid;
    gap: 11px;

    margin: 0;
    padding-left: 22px;

    color: #586783;

    line-height: 1.7;
}

.job-list li::marker {
    color: #087eea;
}


/* ELIGIBILITY TABLE */

.job-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.job-table {
    width: 100%;
    border-collapse: collapse;
}

.job-table th,
.job-table td {
    padding: 13px 14px;

    border-bottom: 1px solid #e9eef6;

    text-align: left;
    vertical-align: top;

    font-size: 14px;
    line-height: 1.55;
}

.job-table th {
    width: 35%;

    color: #20365f;
    background: #f7faff;
}

.job-table td {
    color: #586783;
}


/* SIDEBAR */

.job-sidebar {
    position: sticky;
    top: 110px;

    padding: 23px;

    border: 1px solid #e1eaf5;
    border-radius: 15px;

    background: #f8fbff;
}

.job-sidebar h3 {
    margin: 0 0 20px;

    color: #0b2055;
    font-size: 20px;
}

.job-sidebar-item {
    margin-bottom: 17px;
}

.job-sidebar-item strong {
    color: #20365f;
    font-size: 13px;
}

.job-sidebar-item p {
    margin: 5px 0 0;

    color: #596984;

    font-size: 13px;
    line-height: 1.6;
}

.job-sidebar > a {
    display: block;

    margin-top: 20px;
    padding: 12px;

    border-radius: 9px;

    background: #edf6ff;

    color: #0873d1 !important;

    text-align: center;
    text-decoration: none;

    font-weight: 800;
}


/* APPLY SECTION */

.job-apply-panel {
    padding: 30px;

    border-radius: 16px;

    background: linear-gradient(
        110deg,
        #071b50,
        #152e75
    );

    color: #fff;
}

.job-apply-panel h2 {
    margin: 12px 0;

    font-size: 25px;
}

.job-apply-panel > p {
    color: #dce8ff;
    line-height: 1.7;
}

.job-apply-btn {
    display: inline-block;

    margin: 12px 0;

    padding: 13px 20px;

    border-radius: 9px;

    background: linear-gradient(
        100deg,
        #087eea,
        #6415e8
    );

    color: #fff !important;

    text-decoration: none;
    font-weight: 800;
}

.job-apply-btn:hover {
    opacity: .9;
}

.job-apply-note {
    font-size: 12px;
}


/* 404 PAGE */

.job-not-found {
    padding: 100px 0;
    text-align: center;
}

.job-not-found h1 {
    color: #091b52;
}

.job-not-found p {
    color: #586783;
}

.job-back-btn {
    display: inline-block;
    margin-top: 20px;
    color: #0873d1 !important;
    font-weight: 700;
}


/* RESPONSIVE */

@media(max-width: 800px) {

    .job-detail-layout {
        grid-template-columns: 1fr;
    }

    .job-sidebar {
        position: static;
        grid-row: 1;
    }

    .job-content-block {
        padding: 21px;
    }

    .job-detail-section {
        padding: 45px 0 65px;
    }

}

@media(max-width: 520px) {

    .job-overview-grid {
        grid-template-columns: 1fr;
    }

    .job-table th,
    .job-table td {
        padding: 9px;
        font-size: 12px;
    }

}

</style>


<?php require __DIR__ . "/includes/footer.php"; ?>
