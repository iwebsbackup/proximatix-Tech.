<?php $pageTitle = $pageTitle ?? 'Proximatix Technology'; ?>
<!doctype html>
<html lang="en">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5DZT84FQ');
    </script>
    <!-- End Google Tag Manager -->


    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta name="description" content="Proximatix Technology — technology consulting, engineering, AI, cloud, enterprise solutions and digital transformation.">
<title><?= htmlspecialchars($pageTitle) ?> | Proximatix Technology</title> -->

    <?php
    $pageDescription = $pageDescription ?? 'Proximatix Technology — technology consulting, engineering, AI, cloud, enterprise solutions and digital transformation.';
    $pageUrl = $pageUrl ?? 'https://proximatix.com/';
    $pageImage = $pageImage ?? 'https://proximatix.com/assets/og-index.png';
    $pageImageAlt = $pageImageAlt ?? 'Proximatix Technology digital solutions';
    $pageType = $pageType ?? 'website';
    ?>


    <?php if (!empty($pageKeywords)): ?>
        <meta name="keywords" content="<?= htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>


    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link rel="canonical" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">

    <meta property="og:type" content="<?= htmlspecialchars($pageType, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="Proximatix Technology">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($pageImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($pageImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:alt" content="<?= htmlspecialchars($pageImageAlt, ENT_QUOTES, 'UTF-8') ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($pageImage, ENT_QUOTES, 'UTF-8') ?>">


    <!-- <link rel="stylesheet" href="assets/style.css"> -->
    <link rel="stylesheet" href="/assets/style.css?v=20261104-map">

    <!-- Website Favicon -->
    <link rel="icon" type="image/png" href="/assets/favicon.png?v=3">
    <link rel="shortcut icon" href="/assets/favicon.png?v=3">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-SSM9GP27EY"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-SSM9GP27EY');
    </script>

</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5DZT84FQ"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div class="top-accent"></div>
    <header class="site-header">
        <nav class="nav container">
            <!-- <a class="brand" href="index.php"><img src="assets/proximatix-logo.png" alt="Proximatix Technology"></a> -->
            <a class="brand" href="/">
                <img src="/assets/proximatix-logo.png" alt="Proximatix Technology">
            </a>
            <button class="menu-btn" type="button" aria-label="Open navigation">☰</button>


            <div class="nav-links">

                <div class="nav-item has-menu">
                    <a href="/solutions">Solutions <span class="chev">⌄</span></a>
                    <div class="mega-menu">
                        <div>
                            <small>BUSINESS APPLICATIONS</small>
                            <a href="/customer-relationship-management">CRM Solutions</a>
                            <a href="/enterprise-resource-planning">ERP Solutions</a>
                            <a href="/human-resource-management-system">HRMS</a>
                            <a href="/business-process-automation">Workflow Automation</a>
                            <a href="/custom-business-software">Custom Business Software</a>
                        </div>

                        <div>
                            <small>DIGITAL PLATFORMS</small>
                            <a href="/customer-portal-development">Customer Portals</a>
                            <a href="/partner-portal-development">Partner Portals</a>
                            <a href="/ecommerce-platform-development">E-commerce Platforms</a>
                            <a href="/marketplace-platform-development">Marketplace Platforms</a>
                            <a href="/saas-platform-development">SaaS Platforms</a>
                            <a href="/progressive-web-app-development">PWA Solutions</a>
                        </div>

                        <div>
                            <small>AI &amp; INTELLIGENCE</small>
                            <a href="/generative-ai-development">Generative AI</a>
                            <a href="/ai-agent-development">AI Agents</a>
                            <a href="/business-intelligence-development">Business Intelligence</a>
                            <a href="/predictive-analytics-solutions">Predictive Analytics</a>
                            <a href="/business-process-automation">Business Process Automation</a>
                        </div>

                        <div>
                            <small>MODERNIZATION</small>
                            <a href="/legacy-application-modernization/">Legacy Modernization</a>
                            <a href="/enterprise-application-modernization">Application Modernization</a>
                            <a href="/api-integration-services">API Integration</a>
                            <a href="/cloud-migration-services">Cloud Migration</a>
                            <a href="/digital-transformation-services">Digital Transformation</a>
                        </div>
                    </div>
                </div>

                <div class="nav-item has-menu">
                    <a href="/services">Services <span class="chev">⌄</span></a>
                    <div class="simple-menu">
                        <a href="/technology-strategy-consulting">Technology Consulting</a>
                        <a href="/software-engineering">Software Engineering</a>
                        <a href="/digital-product-development-services">Product Engineering</a>
                        <a href="/artificial-intelligence-data-analytics">AI &amp; Data</a>
                        <a href="/cloud-devops-engineering">Cloud &amp; DevOps</a>
                        <a href="/enterprise-application-development">Enterprise Applications</a>
                        <a href="/digital-business-transformation">Digital Transformation</a>
                        <a href="/managed-technology-it-services">Managed Technology Services</a>
                    </div>
                </div>

                <div class="nav-item has-menu">
                    <a href="/industries">Industries <span class="chev">⌄</span></a>
                    <div class="simple-menu">
                        <a href="/manufacturing-software-solutions">Manufacturing</a>
                        <a href="/healthcare-digital-solutions">Healthcare</a>
                        <a href="/education-technology-solutions">Education</a>
                        <a href="/logistics-management-solutions">Logistics &amp; Supply Chain</a>
                        <a href="/financial-technology-solutions">Finance</a>
                        <a href="/retail-business-solutions">Retail &amp; E-commerce</a>
                        <a href="/professional-services-software">Professional Services</a>
                        <a href="/startup-technology-services">Startups &amp; Technology Companies</a>

                    </div>
                </div>

                <div class="nav-item has-menu">
                    <a href="/technology">Technology <span class="chev">⌄</span></a>
                    <div class="simple-menu">
                        <a href="/application-development">Application Development</a>
                        <a href="/frontend-application-development">Frontend</a>
                        <a href="/data-engineering">Data</a>
                        <a href="/cloud-computing-solutions">Cloud &amp; Infrastructure</a>
                        <a href="/advanced-technology-solutions">Emerging Technology</a>
                    </div>
                </div>

                <div class="nav-item">
                    <a href="/insights">Insights</a>
                </div>

                <div class="nav-item">
                    <a href="/about">About</a>
                </div>

                <a class="nav-cta" href="/contact">Contact Us</a>

            </div>
        </nav>
    </header>
    <main>

        <!-- <div class="nav-links">
<div class="nav-item has-menu"><a href="solutions.php">Solutions <span class="chev">⌄</span></a><div class="mega-menu">
<div><small>BUSINESS APPLICATIONS</small><a href="solutions.php#crm">CRM Solutions</a><a href="solutions.php#erp">ERP Solutions</a><a href="solutions.php#hrms">HRMS</a><a href="solutions.php#workflow">Workflow Automation</a><a href="solutions.php#custom-software">Custom Business Software</a></div>
<div><small>DIGITAL PLATFORMS</small><a href="solutions.php#customer-portals">Customer Portals</a><a href="solutions.php#partner-portals">Partner Portals</a><a href="solutions.php#ecommerce">E-commerce Platforms</a><a href="solutions.php#marketplace">Marketplace Platforms</a><a href="solutions.php#saas">SaaS Platforms</a><a href="solutions.php#pwa">PWA Solutions</a></div>
<div><small>AI & INTELLIGENCE</small><a href="solutions.php#genai">Generative AI</a><a href="solutions.php#agents">AI Agents</a><a href="solutions.php#bi">Business Intelligence</a><a href="solutions.php#predictive">Predictive Analytics</a><a href="solutions.php#automation">Process Automation</a></div>
<div><small>MODERNIZATION</small><a href="solutions.php#legacy">Legacy Modernization</a><a href="solutions.php#application-modernization">Application Modernization</a><a href="solutions.php#api">API Integration</a><a href="solutions.php#cloud-migration">Cloud Migration</a><a href="solutions.php#transformation">Digital Transformation</a></div>
</div></div>
<div class="nav-item has-menu"><a href="services.php">Services <span class="chev">⌄</span></a><div class="simple-menu"><a href="services.php#consulting">Technology Consulting</a><a href="services.php#engineering">Software Engineering</a><a href="services.php#product">Product Engineering</a><a href="services.php#ai-data">AI & Data</a><a href="services.php#cloud">Cloud & DevOps</a><a href="services.php#enterprise">Enterprise Applications</a><a href="services.php#transformation">Digital Transformation</a><a href="services.php#managed">Managed Technology Services</a></div></div>
<div class="nav-item has-menu"><a href="industries.php">Industries <span class="chev">⌄</span></a><div class="simple-menu"><a href="industry-manufacturing.php">Manufacturing</a><a href="industry-healthcare.php">Healthcare</a><a href="industry-education.php">Education</a><a href="industry-logistics.php">Logistics & Supply Chain</a><a href="industry-finance.php">Financial Services</a><a href="industry-retail.php">Retail & E-commerce</a><a href="industry-professional.php">Professional Services</a><a href="industry-technology.php">Startups & Technology Companies</a></div></div>
<div class="nav-item has-menu"><a href="technology.php">Technology <span class="chev">⌄</span></a><div class="simple-menu"><a href="technology.php#application">Application Development</a><a href="technology.php#frontend">Frontend</a><a href="technology.php#data">Data</a><a href="technology.php#cloud">Cloud & Infrastructure</a><a href="technology.php#emerging">Emerging Technology</a></div></div>
<div class="nav-item"><a href="insights.php">Insights</a></div><div class="nav-item"><a href="about.php">About</a></div><a class="nav-cta" href="contact.php">Contact Us</a>
</div></nav></header><main> -->
