<?php

$pageTitle = "Enterprise Technology Services | Proximatix";

$pageDescription = "Engineering services for ambitious businesses. Proximatix delivers custom software, AI solutions, cloud modernization and digital transformation built around business outcomes.";

$pageKeywords = "enterprise technology services, enterprise software engineering, AI development services, cloud modernization services, digital transformation consulting, custom application development, technology consulting, enterprise automation, application modernization, software engineering partner, Proximatix.";
$pageUrl = "https://proximatix.com/services";

$pageImage = "https://proximatix.com/assets/og-services.png";

$pageImageAlt = "Proximatix Enterprise Engineering and Technology Services";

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
      "@id": "https://proximatix.com/services#webpage",
      "url": "https://proximatix.com/services",
      "name": "Enterprise Technology Services | Proximatix",
      "description": "Engineering services for ambitious businesses. Proximatix delivers custom software, AI solutions, cloud modernization and digital transformation built around business outcomes.",
      "isPartOf": {
        "@id": "https://proximatix.com/#website"
      },
      "about": {
        "@id": "https://proximatix.com/#organization"
      },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/og-services.png"
      },
      "inLanguage": "en"
    }
  ]
}
</script>


<section class="inner-hero"><div class="container"><span class="eyebrow">SERVICES</span><h1>Engineering Capability Built for <span>Business Outcomes.</span></h1><p>From technology strategy to engineering, deployment and continuous improvement, our services support the complete technology journey.</p></div></section>
<section class="section light-section"><div class="container"><div class="card-grid">
<article id="consulting" class="service-card"><b>01</b><h3>Technology Consulting</h3><p>Align technology investments with business objectives, modernization priorities and long-term growth.</p></article><article id="engineering" class="service-card"><b>02</b><h3>Software Engineering</h3><p>Design and develop secure, scalable web, mobile and enterprise applications.</p></article><article id="product" class="service-card"><b>03</b><h3>Product Engineering</h3><p>Transform ideas into reliable digital products, platforms and technology ecosystems.</p></article><article id="ai-data" class="service-card"><b>04</b><h3>AI & Data</h3><p>Build intelligent applications using AI, automation, analytics and modern data technologies.</p></article><article id="cloud" class="service-card"><b>05</b><h3>Cloud & DevOps</h3><p>Modernize infrastructure, deploy cloud-native applications and improve operational efficiency.</p></article><article id="enterprise" class="service-card"><b>06</b><h3>Enterprise Applications</h3><p>Build and integrate CRM, ERP, HRMS and business-critical enterprise systems.</p></article><article id="transformation" class="service-card"><b>07</b><h3>Digital Transformation</h3><p>Modernize processes, applications and customer experiences through technology.</p></article><article id="managed" class="service-card"><b>08</b><h3>Managed Technology Services</h3><p>Ongoing development, maintenance, support, monitoring and optimization.</p></article>
</div></div></section>
<section class="process section"><div class="container"><div class="center-head"><span class="eyebrow">HOW WE WORK</span><h2>From Business Challenge to <span>Business Impact</span></h2></div><div class="process-grid"><div><span>01</span><h3>Understand</h3><p>Business, processes and objectives.</p></div><div><span>02</span><h3>Strategize</h3><p>Technology architecture and roadmap.</p></div><div><span>03</span><h3>Engineer</h3><p>Design, development and integration.</p></div><div><span>04</span><h3>Deploy</h3><p>Launch and operationalize technology.</p></div><div><span>05</span><h3>Evolve</h3><p>Continuously improve as business grows.</p></div></div></div></section>
<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__.'/includes/footer.php'; ?>

