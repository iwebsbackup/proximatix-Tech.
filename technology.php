<?php
$pageTitle = "Enterprise Technology Expertise | Proximatix";
$pageDescription = "Proximatix delivers enterprise technology expertise across application engineering, data platforms, cloud infrastructure and emerging technologies to support scalable business outcomes.";
$pageKeywords = "enterprise technology solutions, enterprise application engineering, cloud infrastructure services, data engineering solutions, frontend development, emerging technology consulting, enterprise software modernization, digital engineering services, scalable technology platforms, Proximatix";
$pageUrl = "https://proximatix.com/technology";
$pageImage = "https://proximatix.com/assets/og-technology.png";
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
      "@id": "https://proximatix.com/technology#webpage",
      "url": "https://proximatix.com/technology",
      "name": "Enterprise Technology Expertise | Proximatix",
      "description": "Proximatix delivers enterprise technology expertise across application engineering, data platforms, cloud infrastructure and emerging technologies to support scalable business outcomes.",
      "isPartOf": {
        "@id": "https://proximatix.com/#website"
      },
      "about": {
        "@id": "https://proximatix.com/#organization"
      },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/og-technology.png"
      },
      "inLanguage": "en"
    }
  ]
}
</script>


<section class="inner-hero"><div class="container"><span class="eyebrow">TECHNOLOGY</span><h1>Technology Expertise Aligned to <span>Business Outcomes.</span></h1><p>Modern engineering capabilities across applications, frontend, data, cloud, infrastructure and emerging technology.</p></div></section>
<section class="section light-section"><div class="container"><div class="card-grid">
<article id="application" class="service-card"><b>APPLICATION DEVELOPMENT</b><h3>Application Development</h3><p>PHP • .NET / C# • Java / Spring Boot • Python / Django • Node.js • Flutter</p><a class="text-link" href="contact.php">Discuss an Application →</a></article>
<article id="frontend" class="service-card"><b>FRONTEND</b><h3>Frontend Engineering</h3><p>HTML • CSS • JavaScript • Bootstrap • jQuery • AJAX</p><a class="text-link" href="contact.php">Discuss a Digital Experience →</a></article>
<article id="data" class="service-card"><b>DATA</b><h3>Data & Analytics</h3><p>MySQL • SQL Server • MongoDB • Firebase • Data & Analytics</p><a class="text-link" href="contact.php">Discuss Data →</a></article>
<article id="cloud" class="service-card"><b>CLOUD & INFRASTRUCTURE</b><h3>Cloud & Infrastructure</h3><p>AWS • Cloud Infrastructure • DevOps • APIs • Microservices</p><a class="text-link" href="contact.php">Discuss Cloud →</a></article>
<article id="emerging" class="service-card"><b>EMERGING TECHNOLOGY</b><h3>Emerging Technology</h3><p>Artificial Intelligence • Generative AI • Machine Learning • IoT • Automation</p><a class="text-link" href="contact.php">Explore an Emerging-Tech Use Case →</a></article>
</div></div></section>
<section class="tech-band section"><div class="container tech-flex"><div><span class="eyebrow">OUR PRINCIPLE</span><h2>Technology Should Be <span>Purposeful.</span></h2><p>We select technologies based on business requirements, scalability, maintainability, integration needs and long-term value—not simply because they are new.</p></div><div class="tech-pills"><span>Cloud</span><span>AI</span><span>Data</span><span>APIs</span><span>Mobile</span><span>Web</span><span>Enterprise</span><span>Automation</span><span>IoT</span></div></div></section>
<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__.'/includes/footer.php'; ?>
