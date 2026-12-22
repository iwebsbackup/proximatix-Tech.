
<?php

// 1. DATABASE CONFIGURATION
$dbHost = 'localhost';
$dbName = 'gmtfindi1_proximatix_db';
$dbUser = 'gmtfindi1_accountprefix_proximatix_db
';
$dbPass = 'Proxi@12345';

$siteUrl = 'https://proximatix.com';
$defaultImage = $siteUrl . '/assets/og-solutions.png';

// 2. DATABASE CONNECTION
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Solution database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to load this page right now. Please try again later.');
}

// 3. GET SLUG FROM URL
// Example: /crm -> slug = crm
$slug = $_GET['slug'] ?? '';

if (
    !is_string($slug) ||
    !preg_match('/^[a-z0-9-]{1,150}$/', $slug)
) {
    $slug = '';
}

// 4. FETCH SOLUTION FROM DATABASE
$solution = false;

if ($slug !== '') {
    $stmt = $pdo->prepare(
        'SELECT
            id,
            slug,
            category,
            title,
            meta_title,
            meta_description,
            meta_keywords,
            og_image,
            content
         FROM solutions
         WHERE slug = :slug
           AND is_active = 1
         LIMIT 1'
    );

    $stmt->execute(['slug' => $slug]);
    $solution = $stmt->fetch();
}

// 5. 404 PAGE WHEN SOLUTION DOES NOT EXIST
if (!$solution) {
    http_response_code(404);

    $pageTitle = 'Solution Not Found | Proximatix';
    $pageDescription = 'The requested solution could not be found on Proximatix.';
    $pageKeywords = '';
    $pageUrl = $siteUrl . '/solutions.php';
    $pageImage = $defaultImage;
    $pageImageAlt = 'Proximatix Technology Solutions';
    $pageType = 'website';

    require __DIR__ . '/includes/header.php';
    ?>

    <section class="section">
        <div class="container">
            <h1>Solution Not Found</h1>
            <p>The solution you requested may have been removed or is unavailable.</p>
            <a class="btn primary" href="/solutions.php">
                View All Solutions
            </a>
        </div>
    </section>

    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

// 6. PAGE-SPECIFIC SEO METADATA
$pageTitle = trim($solution['meta_title'] ?? '');

if ($pageTitle === '') {
    $pageTitle = $solution['title'] . ' | Proximatix';
}

$pageDescription = trim($solution['meta_description'] ?? '');
$pageKeywords = trim($solution['meta_keywords'] ?? '');

$pageUrl = $siteUrl . '/' . $solution['slug'];

$pageImage = trim($solution['og_image'] ?? '');

if ($pageImage === '') {
    $pageImage = $defaultImage;
}

// Only allow absolute HTTP(S) image URLs.
if (!filter_var($pageImage, FILTER_VALIDATE_URL) ||
    !in_array(strtolower((string) parse_url($pageImage, PHP_URL_SCHEME)), ['http', 'https'], true)
) {
    $pageImage = $defaultImage;
}

$pageImageAlt = $solution['title'] . ' | Proximatix';
$pageType = 'website';

// 7. SCHEMA.ORG STRUCTURED DATA
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => $pageUrl . '#webpage',
    'url' => $pageUrl,
    'name' => $pageTitle,
    'description' => $pageDescription,
    'inLanguage' => 'en',
    'isPartOf' => [
        '@type' => 'WebSite',
        '@id' => $siteUrl . '/#website',
        'name' => 'Proximatix Technology',
        'url' => $siteUrl . '/'
    ],
    'about' => [
        '@type' => 'Organization',
        '@id' => $siteUrl . '/#organization',
        'name' => 'Proximatix Technology',
        'url' => $siteUrl . '/'
    ],
    'primaryImageOfPage' => [
        '@type' => 'ImageObject',
        'url' => $pageImage
    ],
    'breadcrumb' => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => $siteUrl . '/'
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Solutions',
                'item' => $siteUrl . '/solutions.php'
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $solution['title'],
                'item' => $pageUrl
            ]
        ]
    ]
];

$schemaJson = json_encode(
    $schema,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
);

// Helper for safely displaying text.
function solutionEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// 8. LOAD EXISTING SITE HEADER
// This header uses the SEO variables set above.
require __DIR__ . '/includes/header.php';
?>

<script type="application/ld+json"><?= $schemaJson ?></script>

<!-- Do not add another <main> here:
     includes/header.php already opens <main>. -->

<div class="solution-detail-page">

    <section class="inner-hero">
        <div class="container">

            <span class="eyebrow">
                <?= solutionEscape($solution['category']) ?>
            </span>

            <h1>
                <?= solutionEscape($solution['title']) ?>
            </h1>

            <p>
                <?= solutionEscape($pageDescription) ?>
            </p>

            <div class="actions">
                <a class="btn primary" href="/contact.php">
                    Discuss Your Requirement →
                </a>

                <a class="btn secondary" href="/solutions.php">
                    Explore All Solutions
                </a>
            </div>

        </div>
    </section>

    <section class="section light-section">
        <div class="container">

            <div class="section-head">
                <div>
                    <span class="eyebrow">
                        <?= solutionEscape($solution['category']) ?>
                    </span>

                    <h2>
                        Discover Our
                        <span><?= solutionEscape($solution['title']) ?></span>
                    </h2>
                </div>
            </div>

            <article class="service-card">

                <?php if (!empty($solution['og_image'])): ?>
                    <img
                        src="<?= solutionEscape($pageImage) ?>"
                        alt="<?= solutionEscape($pageImageAlt) ?>"
                        loading="eager"
                        style="display:block;width:100%;max-width:100%;height:auto;border-radius:12px;margin-bottom:24px;"
                    >
                <?php endif; ?>

                <div class="solution-content">
                    <?php
                    // Database content is displayed as plain text.
                    // HTML entered into the database will not execute.
                    echo nl2br(
                        solutionEscape($solution['content'] ?? '')
                    );
                    ?>
                </div>

            </article>

        </div>
    </section>

    <section class="cta section">
        <div class="container cta-box">

            <span class="eyebrow">BUILD WHAT COMES NEXT</span>

            <h2>
                Have a Business Challenge?
                <br>
                <span>Let's Engineer the Solution.</span>
            </h2>

            <p>
                Tell us what you are trying to achieve and our team can help
                explore the right technology solution.
            </p>

            <a class="btn primary" href="/contact.php">
                Start a Conversation →
            </a>

        </div>
    </section>

</div>
<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
