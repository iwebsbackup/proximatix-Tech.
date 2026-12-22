<?php
// 1. DELHI & NCR KE SABHI MAIN AREAS KA ARRAY
$locations = [
    'chandni-chowk'    => ['name' => 'Chandni Chowk',    'region' => 'Central Delhi', 'desc' => 'commercial trading hubs, wholesale market leaders, and local businesses'],
    'connaught-place'  => ['name' => 'Connaught Place',  'region' => 'Central Delhi', 'desc' => 'corporate headquarters, financial firms, and modern enterprises'],
    'nehru-place'      => ['name' => 'Nehru Place',      'region' => 'South Delhi',   'desc' => 'IT hardware giants, software traders, and technology enterprises'],
    'karol-bagh'       => ['name' => 'Karol Bagh',        'region' => 'Central Delhi', 'desc' => 'retail brands, commercial outlets, and growing startups'],
    'okhla'            => ['name' => 'Okhla',             'region' => 'South Delhi',   'desc' => 'industrial hubs, manufacturing units, and corporate offices'],
    'pitampura'        => ['name' => 'Pitampura',        'region' => 'North Delhi',   'desc' => 'commercial centers, educational setups, and service enterprises'],
    'laxmi-nagar'      => ['name' => 'Laxmi Nagar',       'region' => 'East Delhi',    'desc' => 'coaching institutes, professional service firms, and local startups'],
    'saket'            => ['name' => 'Saket',             'region' => 'South Delhi',   'desc' => 'corporate parks, premium retail spaces, and tech companies'],
    'janakpuri'        => ['name' => 'Janakpuri',         'region' => 'West Delhi',    'desc' => 'commercial complexes, startups, and service providers'],
    'dwarka'           => ['name' => 'Dwarka',            'region' => 'West Delhi',    'desc' => 'corporate offices, local enterprises, and modern startups'],
    'south-extension'  => ['name' => 'South Extension',  'region' => 'South Delhi',   'desc' => 'retail brands, commercial enterprises, and corporate offices'],
    'rajouri-garden'   => ['name' => 'Rajouri Garden',   'region' => 'West Delhi',    'desc' => 'retail hotspots, commercial brands, and local businesses'],
    'rohini'           => ['name' => 'Rohini',            'region' => 'North Delhi',   'desc' => 'growing commercial hubs, institutions, and startups'],
    'preet-vihar'      => ['name' => 'Preet Vihar',       'region' => 'East Delhi',    'desc' => 'commercial hubs, corporate offices, and local firms'],
    'paschim-vihar'    => ['name' => 'Paschim Vihar',     'region' => 'West Delhi',    'desc' => 'growing businesses, service providers, and local markets'],
    'shalimar-bagh'    => ['name' => 'Shalimar Bagh',     'region' => 'North Delhi',   'desc' => 'retail hubs, commercial establishments, and enterprises'],
    'green-park'       => ['name' => 'Green Park',        'region' => 'South Delhi',   'desc' => 'corporate offices, startups, and professional agencies'],
    'lajpat-nagar'     => ['name' => 'Lajpat Nagar',      'region' => 'South Delhi',   'desc' => 'commercial markets, retail chains, and business setups'],
    'mayur-vihar'      => ['name' => 'Mayur Vihar',       'region' => 'East Delhi',    'desc' => 'professional agencies, educational hubs, and enterprises'],

    // GURGAON LOCAL AREAS
    'gurgaon'             => ['name' => 'Gurgaon',              'region' => 'Gurgaon NCR',   'desc' => 'corporate tech parks, MNC headquarters, and major startups'],
    'cyber-city-gurgaon'  => ['name' => 'Cyber City Gurgaon',   'region' => 'Gurgaon NCR',   'desc' => 'multinational tech firms, corporate hubs, and IT giants'],
    'golf-course-road'    => ['name' => 'Golf Course Road',     'region' => 'Gurgaon NCR',   'desc' => 'premium corporate offices, financial firms, and tech startups'],
    'sohna-road'          => ['name' => 'Sohna Road Gurgaon',   'region' => 'Gurgaon NCR',   'desc' => 'commercial complexes, IT parks, and growing businesses'],
    'udyog-vihar'         => ['name' => 'Udyog Vihar Gurgaon',  'region' => 'Gurgaon NCR',   'desc' => 'industrial zones, software export houses, and corporate offices'],

    // NOIDA LOCAL AREAS
    'noida'               => ['name' => 'Noida',                'region' => 'Noida NCR',     'desc' => 'IT hubs, software parks, and modern enterprise setups'],
    'noida-sector-62'     => ['name' => 'Noida Sector 62',      'region' => 'Noida NCR',     'desc' => 'major IT parks, software development centers, and educational institutes'],
    'noida-sector-18'     => ['name' => 'Noida Sector 18',      'region' => 'Noida NCR',     'desc' => 'commercial retail hubs, corporate offices, and business centers'],
    'noida-expressway'    => ['name' => 'Noida Expressway',     'region' => 'Noida NCR',     'desc' => 'SEZs, corporate tech towers, and modern IT parks'],
    'greater-noida'       => ['name' => 'Greater Noida',        'region' => 'Noida NCR',     'desc' => 'industrial parks, educational hubs, and expanding enterprises'],

    // FARIDABAD LOCAL AREAS
    'faridabad'           => ['name' => 'Faridabad',            'region' => 'Faridabad NCR', 'desc' => 'industrial setups, manufacturing units, and corporate offices'],
    'mathura-road'        => ['name' => 'Mathura Road',         'region' => 'Faridabad NCR', 'desc' => 'industrial corridors, commercial units, and corporate offices'],
    'faridabad-sector-15' => ['name' => 'Faridabad Sector 15',   'region' => 'Faridabad NCR', 'desc' => 'commercial centers, retail hubs, and service providers'],

    // GHAZIABAD LOCAL AREAS
    'ghaziabad'           => ['name' => 'Ghaziabad',            'region' => 'Ghaziabad NCR', 'desc' => 'growing commercial hubs, industrial zones, and enterprises'],
    'indirapuram'         => ['name' => 'Indirapuram',          'region' => 'Ghaziabad NCR', 'desc' => 'commercial centers, corporate hubs, and IT service providers'],
    'vaishali'            => ['name' => 'Vaishali Ghaziabad',   'region' => 'Ghaziabad NCR', 'desc' => 'business complexes, startups, and commercial markets'],
    'raj-nagar-extension' => ['name' => 'Raj Nagar Extension',   'region' => 'Ghaziabad NCR', 'desc' => 'emerging business hubs, commercial spaces, and growing startups']
];

// 2. URL PARAMETER FETCH KARNA
$locKey = isset($_GET['loc']) && array_key_exists($_GET['loc'], $locations) ? $_GET['loc'] : 'default';

if ($locKey !== 'default') {
    $currentArea = $locations[$locKey]['name'];
    $currentRegion = $locations[$locKey]['region'];
    $areaDesc = $locations[$locKey]['desc'];
    $pageSlug = "software-company-" . $locKey;
} else {
    $currentArea = "Delhi";
    $currentRegion = "Delhi NCR";
    $areaDesc = "enterprises, commercial hubs, and growing startups across Delhi";
    $pageSlug = "software-company-delhi";
}

// 3. OPTIMIZED SEO META TAGS (HIGH CTR & LOCAL RANKING)
// $pageTitle = "Top Software, CRM, ERP & App Development Company in " . $currentArea . " | Proximatix";
// $pageDescription = "Best Software Company in " . $currentArea . ". Proximatix builds custom Mobile Apps, CRM, ERP & Business Automation Solutions for enterprises in " . $currentArea . ". Get Free Demo!";
// $pageKeywords = "software company " . strtolower($currentArea) . ", mobile app development " . strtolower($currentArea) . ", crm software " . strtolower($currentArea) . ", erp solutions " . strtolower($currentArea) . ", it company in " . strtolower($currentArea) . ", Proximatix";
// $pageUrl = "https://proximatix.com/" . $pageSlug;
// $pageImage = "https://proximatix.com/assets/proximatix-logo.png";
// $pageImageAlt = "Best Software, CRM and ERP Development in " . $currentArea . " by Proximatix";
// $pageType = "website";


// 3. OPTIMIZED SEO META TAGS (INDIAN & INTERNATIONAL KEYWORDS MIX)
$pageTitle = "Top Software, CRM, ERP & App Development Company in " . $currentArea . " | Proximatix";
$pageDescription = "Best Software & Offshore Development Company in " . $currentArea . ". Proximatix builds custom Mobile Apps, CRM, ERP & Enterprise Solutions globally. Get Free Demo!";
$pageKeywords = "software company " . strtolower($currentArea) . ", offshore software development company, custom erp development services, hire dedicated mobile app developers, crm software " . strtolower($currentArea) . ", Proximatix";
$pageUrl = "https://proximatix.com/" . $pageSlug;
$pageImage = "https://proximatix.com/assets/proximatix-logo.png";
$pageImageAlt = "Best Software, CRM and ERP Development by Proximatix";
$pageType = "website";

require __DIR__ . "/includes/header.php";
?>

<!-- JSON-LD SCHEMA -->
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [{
                "@type": "Organization",
                "@id": "https://proximatix.com/#organization",
                "name": "Proximatix",
                "url": "https://proximatix.com/"
            },
            {
                "@type": "WebPage",
                "@id": "<?php echo $pageUrl; ?>#webpage",
                "url": "<?php echo $pageUrl; ?>",
                "name": "<?php echo $pageTitle; ?>",
                "description": "<?php echo $pageDescription; ?>",
                "isPartOf": {
                    "@id": "https://proximatix.com/#website"
                }
            },
            {
                "@type": "Service",
                "@id": "<?php echo $pageUrl; ?>#service",
                "name": "Mobile App, CRM, ERP & Software Development Services in <?php echo $currentArea; ?>",
                "url": "<?php echo $pageUrl; ?>",
                "provider": {
                    "@id": "https://proximatix.com/#organization"
                },
                "areaServed": {
                    "@type": "AdministrativeArea",
                    "name": "<?php echo $currentArea; ?>, New Delhi"
                }
            }
        ]
    }
</script>

<!-- HERO SECTION -->
<section class="inner-hero">
    <div class="container">
        <span class="eyebrow">LOCATION • <?php echo strtoupper($currentArea); ?>, NEW DELHI</span>
        <h1>Software, CRM, ERP & Mobile App Development in <span><?php echo $currentArea; ?></span></h1>
        <p>Empowering <?php echo $areaDesc; ?> in <?php echo $currentArea; ?> with custom mobile apps, enterprise CRM/ERP systems, and automated process management software.</p>
        <div class="actions">
            <a class="btn primary" href="/contact">Talk to Our Local Experts →</a>
            <a class="btn secondary" href="#services">Explore Solutions</a>
        </div>
    </div>
</section>

<!-- INTRODUCTION SECTION -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow"><?php echo strtoupper($currentArea); ?> TECH SOLUTIONS</span>
                <h2>Reliable Software, CRM & ERP Company <span>in <?php echo $currentArea; ?></span></h2>
            </div>
        </div>
        <p>Proximatix brings high-performance enterprise software, mobile app development, and process automation solutions right to <?php echo $currentArea; ?>, helping local businesses scale efficiently.</p>
        <p>Whether you need a custom mobile app, dedicated CRM software, ERP solution, or automated process management system, our expert team delivers secure and fast software tailored to your goals.</p>
    </div>
</section>

<!-- SERVICES SECTION -->
<section class="section light-section" id="services">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">OUR SERVICES IN <?php echo strtoupper($currentArea); ?></span>
                <h2>Enterprise Software Solutions for <span><?php echo $currentArea; ?> Businesses</span></h2>
            </div>
        </div>
        <div class="card-grid">
            <article class="service-card">
                <b>01</b>
                <h3>Mobile App Development</h3>
                <p>Building high-performance Android and iOS mobile applications designed for high user engagement and seamless business scaling.</p>
            </article>
            <article class="service-card">
                <b>02</b>
                <h3>Custom CRM Software</h3>
                <p>Tailor-made Customer Relationship Management systems to manage leads, track client pipelines, and boost sales conversions.</p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Enterprise ERP Solutions</h3>
                <p>Robust Enterprise Resource Planning software integrating finance, HR, inventory, and operations into a single unified platform.</p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Process Management Software</h3>
                <p>Custom workflow automation tools designed to eliminate operational bottlenecks and streamline daily business activities.</p>
            </article>
            <article class="service-card">
                <b>05</b>
                <h3>Custom Web Development</h3>
                <p>Building fast, responsive, and SEO-optimized web applications designed for high search visibility and high performance.</p>
            </article>
            <article class="service-card">
                <b>06</b>
                <h3>Cloud Solutions & Maintenance</h3>
                <p>Deploying software on secure cloud environments with proactive monitoring, speed optimization, and regular updates.</p>
            </article>
        </div>
    </div>
</section>

<!-- ALL AREAS INTERNAL LINKING GRID -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">DELHI LOCATIONS WE SERVE</span>
                <h2>Software & ERP Development Across <span>Major Delhi Areas</span></h2>
            </div>
        </div>
        <div class="area-links-grid" style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px;">
            <?php foreach ($locations as $slug => $data): ?>
                <a href="/software-company-<?php echo $slug; ?>" class="btn secondary" style="padding: 8px 16px; font-size: 14px;">
                    Software Company in <?php echo $data['name']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta section">
    <div class="container cta-box">
        <span class="eyebrow">CONNECT WITH OUR <?php echo strtoupper($currentArea); ?> TEAM</span>
        <h2>
            Ready to Build Your Software, CRM or ERP in <?php echo $currentArea; ?>?
            <br>
            <span>Let's Discuss Your Project.</span>
        </h2>
        <p>Share your mobile app development, CRM, ERP, or process management requirements with Proximatix today.</p>
        <a class="btn primary" href="/contact">Talk to Our <?php echo $currentArea; ?> Team →</a>
    </div>
</section>

<?php require __DIR__ . "/includes/inquiry.php"; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>