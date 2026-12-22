<?php
$pageTitle = "Industry-Specific Technology Solutions | Proximatix";
$pageDescription = "Proximatix delivers industry-focused technology solutions, custom software, AI automation and digital transformation to help enterprises modernize operations and scale their business.";
$pageKeywords = "industry-specific technology solutions, enterprise digital transformation, industry technology consulting, custom enterprise software, AI business solutions, business process automation, digital engineering services, enterprise modernization, industry cloud solutions, Proximatix.";
$pageUrl = "https://proximatix.com/industries";
$pageImage = "https://proximatix.com/assets/og-industries.png";
$pageImageAlt = "Proximatix Industry-Specific Technology Solutions";
$pageType = "website";

require __DIR__ . "/includes/header.php";
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://proximatix.com/#organization",
      "name": "Proximatix Technology",
      "url": "https://proximatix.com/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/proximatix-logo.png"
      }
    },
    {
      "@type": "WebSite",
      "@id": "https://proximatix.com/#website",
      "url": "https://proximatix.com/",
      "name": "Proximatix Technology",
      "publisher": {
        "@id": "https://proximatix.com/#organization"
      },
      "inLanguage": "en"
    },
    {
      "@type": "CollectionPage",
      "@id": "https://proximatix.com/industries#webpage",
      "url": "https://proximatix.com/industries",
      "name": "Industry-Specific Technology Solutions | Proximatix",
      "description": "Proximatix delivers industry-focused technology solutions, custom software, AI automation and digital transformation to help enterprises modernize operations and scale their business.",
      "isPartOf": {
        "@id": "https://proximatix.com/#website"
      },
      "about": {
        "@id": "https://proximatix.com/#organization"
      },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/og-industries.png"
      },
      "inLanguage": "en"
    }
  ]
}
</script>



<section class="inner-hero"><div class="container"><span class="eyebrow">INDUSTRIES</span><h1>Technology Built for <span>Your Industry.</span></h1><p>Industry-aware digital solutions that connect business processes, people, data and technology.</p></div></section>
<section class="section"><div class="container"><div class="industry-grid">
<a href="industry-manufacturing.php"><strong>Manufacturing</strong><small>Production • Inventory • ERP • IoT • BI</small></a><a href="industry-healthcare.php"><strong>Healthcare</strong><small>Digital care • Platforms • Operations</small></a><a href="industry-education.php"><strong>Education</strong><small>Learning • Administration • EdTech</small></a><a href="industry-logistics.php"><strong>Logistics & Supply Chain</strong><small>Visibility • Automation • Operations</small></a><a href="industry-finance.php"><strong>Financial Services</strong><small>Data • Enterprise systems • Digital operations</small></a><a href="industry-retail.php"><strong>Retail & E-commerce</strong><small>Commerce • Customer experience</small></a><a href="industry-professional.php"><strong>Professional Services</strong><small>Workflow • Business applications</small></a><a href="industry-technology.php"><strong>Startups & Technology Companies</strong><small>Products • Platforms • SaaS</small></a>
</div></div></section>
<section class="section light-section"><div class="container narrow"><span class="eyebrow">INDUSTRY-FIRST APPROACH</span><h2>Understand the Industry. Then <span>Engineer the Technology.</span></h2><p>Every industry has different processes, regulations, customers and operational realities. Proximatix approaches technology through the business context first, then designs the digital solution around it.</p></div></section>
<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__.'/includes/footer.php'; ?>
