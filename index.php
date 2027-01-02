<?php
$pageTitle = "Proximatix | Enterprise AI, Cloud and Digital Engineering";
$pageDescription = "Proximatix delivers enterprise technology consulting, AI solutions, cloud modernization, custom software engineering, industrial IoT, and digital transformation to help businesses scale securely and efficiently.";
$pageKeywords = "enterprise technology consulting, AI development company, digital transformation services, cloud modernization, custom software engineering, enterprise software solutions, industrial IoT solutions, predictive maintenance, engineering services, enterprise automation, ERP CRM integration, digital product development.";
$pageUrl = "https://proximatix.com/";
$pageImage = "https://proximatix.com/assets/og-index.png";
$pageImageAlt = "Proximatix Technology — Technology, Engineering and Digital Transformation";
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
      "name": "Proximatix",
      "url": "https://proximatix.com/",
      "description": "Proximatix provides technology consulting, custom software engineering, AI solutions, cloud modernization, and digital transformation services for businesses.",
      "logo": {
        "@type": "ImageObject",
        "url": "https://proximatix.com/assets/proximatix-logo.png"
      }
    },
    {
      "@type": "WebSite",
      "@id": "https://proximatix.com/#website",
      "url": "https://proximatix.com/",
      "name": "Proximatix",
      "publisher": {
        "@id": "https://proximatix.com/#organization"
      },
      "inLanguage": "en"
    },
    {
      "@type": "WebPage",
      "@id": "https://proximatix.com/#webpage",
      "url": "https://proximatix.com/",
      "name": "Proximatix | Enterprise AI, Cloud & Digital Engineering",
      "description": "Explore enterprise technology consulting, AI solutions, custom software engineering, cloud modernization, and digital transformation services from Proximatix.",
      "isPartOf": {
        "@id": "https://proximatix.com/#website"
      },
      "about": {
        "@id": "https://proximatix.com/#organization"
      },
      "inLanguage": "en"
    }
  ]
}
</script>


<section class="hero">
  <div class="hero-glow"></div>
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">TECHNOLOGY • ENGINEERING • TRANSFORMATION</span>
      <h1>Technology That <span>Moves Business Forward.</span></h1>
      <p class="hero-text">We design, engineer and transform digital solutions for organizations ready to build what comes next.</p>
      <div class="actions">
        <a class="btn primary" href="services.php">Explore Our Capabilities <span>→</span></a>
        <a class="btn secondary" href="contact.php">Talk to Our Experts</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="orb orb-a"></div><div class="orb orb-b"></div>
      <div class="ecosystem">
        <div class="core">PX</div>
        <div class="node n1">AI</div><div class="node n2">CLOUD</div>
        <div class="node n3">DATA</div><div class="node n4">API</div>
        <div class="line l1"></div><div class="line l2"></div><div class="line l3"></div><div class="line l4"></div>
      </div>
    </div>
  </div>
</section>

<section class="cap-strip">
  <div class="container strip-grid">
    <span>Consulting</span><i>•</i><span>Engineering</span><i>•</i><span>AI</span><i>•</i><span>Cloud</span><i>•</i><span>Enterprise</span><i>•</i><span>Digital Platforms</span>
  </div>
</section>

<section class="statement section">
  <div class="container narrow">
    <span class="eyebrow">THE PROXIMATIX PERSPECTIVE</span>
    <h2>Companies That Will Win the Next 10 Years Will Be <span>Technology Companies.</span></h2>
    <p>Technology is no longer an IT function operating behind the business. It is becoming the infrastructure through which businesses compete, serve customers and create new opportunities.</p>
    <p>Proximatix helps organizations turn technology into a strategic advantage.</p>
  </div>
</section>

<!-- SERVICES SECTION WITH PREMIUM ENTERPRISE VISUALS -->
<section class="section light-section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">WHAT WE DO</span>
        <h2>From Strategy to <span>Engineering to Scale</span></h2>
      </div>
      <a class="text-link" href="services.php">Explore Services →</a>
    </div>

    <div class="card-grid six">

      <!-- Card 01: Technology Consulting -->
      <article class="service-card">
        <div class="card-top-row">
          <b>01</b>
          <span class="card-tag">Strategy</span>
        </div>
        <div class="card-media">
          <img src="/assets/technology-consultings.png" alt="Technology Consulting &amp; Architecture Roadmap" loading="lazy">
        </div>
        <h3>Technology Consulting</h3>
        <p>Strategy, architecture and technology advisory to map out scalable digital transformation roadmaps.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

      <!-- Card 02: Software Engineering -->
      <article class="service-card">
        <div class="card-top-row">
          <b>02</b>
          <span class="card-tag">Engineering</span>
        </div>
        <div class="card-media">
          <img src="/assets/software-engineerings.png" alt="Custom Software Engineering &amp; Application Development" loading="lazy">
        </div>
        <h3>Software Engineering</h3>
        <p>Full-stack web, mobile and robust enterprise applications built with modern architectural integrity.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

      <!-- Card 03: AI & Automation -->
      <article class="service-card">
        <div class="card-top-row">
          <b>03</b>
          <span class="card-tag">Applied AI</span>
        </div>
        <div class="card-media">
          <img src="/assets/ai-automations.png" alt="AI, Machine Learning &amp; Intelligent Workflows" loading="lazy">
        </div>
        <h3>AI &amp; Automation</h3>
        <p>AI-powered agentic systems, predictive intelligence, and automated enterprise workflows.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

      <!-- Card 04: Cloud & Modernization -->
      <article class="service-card">
        <div class="card-top-row">
          <b>04</b>
          <span class="card-tag">Cloud &amp; DevOps</span>
        </div>
        <div class="card-media">
          <img src="/assets/cloud-modernizations.png" alt="Cloud Infrastructure &amp; Application Modernization" loading="lazy">
        </div>
        <h3>Cloud &amp; Modernization</h3>
        <p>Cloud migration, multi-region architecture, Kubernetes, and automated CI/CD pipeline modernization.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

      <!-- Card 05: Enterprise Solutions -->
      <article class="service-card">
        <div class="card-top-row">
          <b>05</b>
          <span class="card-tag">Core Systems</span>
        </div>
        <div class="card-media">
          <img src="/assets/enterprise-solutions.png" alt="Enterprise ERP, CRM &amp; HRMS Systems" loading="lazy">
        </div>
        <h3>Enterprise Solutions</h3>
        <p>Custom ERP, CRM, HRMS, and interconnected transactional business platforms built for high-scale operations.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

      <!-- Card 06: Digital Platforms -->
      <article class="service-card">
        <div class="card-top-row">
          <b>06</b>
          <span class="card-tag">Ecosystems</span>
        </div>
        <div class="card-media">
          <img src="/assets/digital-platforms.png" alt="Digital Platforms &amp; Multi-Channel Ecosystems" loading="lazy">
        </div>
        <h3>Digital Platforms</h3>
        <p>Customer, partner, commerce, and unified B2B/B2C digital experience platforms with real-time sync.</p>
        <a class="card-learn-more" href="services.php">Learn more →</a>
      </article>

    </div>
  </div>
</section>

<style>
  /* Card Layout & Media Styling */
.card-grid.six {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 24px;
  margin-top: 32px;
}

.card-grid.six .service-card {
  display: flex;
  flex-direction: column;
  background: #ffffff;
  border: 1px solid rgba(59, 74, 232, 0.10);
  border-radius: 16px;
  padding: 24px;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  position: relative;
  overflow: hidden;
}

.card-grid.six .service-card:hover {
  transform: translateY(-6px);
  border-color: rgba(79, 70, 229, 0.25);
  box-shadow: 0 20px 40px rgba(24, 32, 92, 0.08);
}

.card-top-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.card-top-row b {
  font-size: 14px;
  color: #7c3aed;
  font-weight: 700;
  letter-spacing: 0.05em;
}

.card-tag {
  font-size: 11px;
  font-weight: 600;
  color: #3b82f6;
  background: rgba(59, 130, 246, 0.08);
  padding: 3px 10px;
  border-radius: 999px;
  letter-spacing: 0.03em;
}

.card-media {
  width: 100%;
  aspect-ratio: 16 / 9;
  border-radius: 10px;
  overflow: hidden;
  margin-bottom: 18px;
  background: #f8fafc;
  border: 1px solid rgba(0, 0, 0, 0.04);
}

.card-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.service-card:hover .card-media img {
  transform: scale(1.04);
}

.service-card h3 {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 10px 0;
  line-height: 1.35;
}

.service-card p {
  font-size: 13.5px;
  color: #64748b;
  line-height: 1.55;
  margin: 0 0 16px 0;
  flex-grow: 1;
}

.card-learn-more {
  font-size: 13.5px;
  font-weight: 600;
  color: #4f46e5;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  transition: gap 0.2s ease;
}

.service-card:hover .card-learn-more {
  color: #2563eb;
  gap: 8px;
}
</style>

<section class="section industries-section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">INDUSTRIES</span><h2>Technology Built for <span>Your Industry</span></h2></div>
      <a class="text-link" href="industries.php">View Industries →</a>
    </div>
    <div class="industry-grid">
      <a href="industries.php"><strong>Manufacturing</strong><small>Operations • ERP • IoT</small></a>
      <a href="industries.php"><strong>Healthcare</strong><small>Digital care • Platforms</small></a>
      <a href="industries.php"><strong>Education</strong><small>Learning • Administration</small></a>
      <a href="industries.php"><strong>Logistics</strong><small>Supply chain • Automation</small></a>
      <a href="industries.php"><strong>Financial Services</strong><small>Data • Enterprise systems</small></a>
      <a href="industries.php"><strong>Retail & E-commerce</strong><small>Commerce • Customer experience</small></a>
      <a href="industries.php"><strong>Professional Services</strong><small>Workflow • Business apps</small></a>
      <a href="industries.php"><strong>Technology</strong><small>Products • Platforms • SaaS</small></a>
    </div>
  </div>
</section>

<section class="process section">
  <div class="container">
    <div class="center-head"><span class="eyebrow">HOW WE WORK</span><h2>From Business Challenge to <span>Business Impact</span></h2></div>
    <div class="process-grid">
      <div><span>01</span><h3>Understand</h3><p>We understand your business, processes and objectives.</p></div>
      <div><span>02</span><h3>Strategize</h3><p>We define the technology architecture and transformation roadmap.</p></div>
      <div><span>03</span><h3>Engineer</h3><p>Our teams design, develop and integrate the solution.</p></div>
      <div><span>04</span><h3>Deploy</h3><p>We help launch and operationalize the technology.</p></div>
      <div><span>05</span><h3>Evolve</h3><p>We continuously improve the platform as your business grows.</p></div>
    </div>
  </div>
</section>

<section class="tech-band section">
  <div class="container tech-flex">
    <div><span class="eyebrow">TECHNOLOGY ECOSYSTEM</span><h2>Built Across the <span>Modern Technology Stack</span></h2></div>
    <div class="tech-pills"><span>Cloud</span><span>AI</span><span>Data</span><span>APIs</span><span>Mobile</span><span>Web</span><span>Enterprise</span><span>Automation</span><span>IoT</span></div>
  </div>
</section>

<section class="case section">
  <div class="container">
    <div class="section-head"><div><span class="eyebrow">CASE STUDIES</span><h2>Technology <span>in Action</span></h2></div><a class="text-link" href="insights.php">View Insights →</a></div>
    <div class="case-grid">
      <article><span>MANUFACTURING</span><h3>Manufacturing Management Platform</h3><p>ERP + Inventory + CRM</p><small>Web • API • Cloud</small></article>
      <article><span>HEALTHCARE</span><h3>Healthcare Management Platform</h3><p>Connected digital workflows and business operations.</p><small>Platform • Data • Integration</small></article>
      <article><span>EDUCATION</span><h3>Education Technology Platform</h3><p>Digital learning and administration experiences.</p><small>Web • Mobile • Cloud</small></article>
    </div>
  </div>
</section>

<section class="insight section">
  <div class="container">
    <div class="center-head"><span class="eyebrow">INSIGHTS</span><h2>Ideas Shaping the <span>Next Decade</span></h2></div>
    <div class="article-grid">
      <article><small>TECHNOLOGY TRENDS</small><h3>Why Companies That Will Win the Next 10 Years Will Be Technology Companies</h3><a href="insights.php">Read article →</a></article>
      <article><small>DIGITAL TRANSFORMATION</small><h3>How Indian Businesses Can Modernize Legacy Software</h3><a href="insights.php">Read article →</a></article>
      <article><small>AI & AUTOMATION</small><h3>AI Agents vs Traditional Business Automation</h3><a href="insights.php">Read article →</a></article>
    </div>
  </div>
</section>

<section class="cta section">
  <div class="container cta-box">
    <span class="eyebrow">LET'S BUILD WHAT COMES NEXT</span>
    <h2>Have a Business Challenge?<br><span>Let's Engineer the Solution.</span></h2>
    <p>Tell us what you're trying to achieve. We'll help you explore the technology, architecture and execution path.</p>
    <a class="btn primary" href="contact.php">Start a Conversation →</a>
  </div>
</section>
<?php require __DIR__ . "/includes/inquiry.php"; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>