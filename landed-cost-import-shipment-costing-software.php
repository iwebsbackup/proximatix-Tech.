<?php
$pageTitle = "Landed Cost & Import Shipment Costing Software | Proximatix";

$pageDescription = "Build custom landed cost and import shipment costing software covering freight, duties, insurance, allocation rules, variance alerts and audit reports.";

$pageKeywords = "landed cost software, import shipment costing India, total landed cost calculator system, freight duty allocation software, SKU landed cost tracker";

$pageUrl = "https://proximatix.com/landed-cost-import-shipment-costing-software";

$pageImage = "https://proximatix.com/assets/landed-cost-import-shipment-costing-software.png";

$pageImageAlt = "Custom landed cost and import shipment costing software by Proximatix";

$pageType = "website";

$faqs = [
    [
        "question" => "Why do SKU landed costs drift after import shipments clear customs?",
        "answer" => "Drift happens when ocean/air freight, insurance, customs duties, port demurrage, CHA fees and inland haulage are booked across different dates without allocation rules."
    ],
    [
        "question" => "What cost components should a landed cost calculation capture?",
        "answer" => "Track invoice value, FX rate, basic customs duty, cess/non-recoverable taxes, freight, insurance, port charges, inspection fees and inland delivery."
    ],
    [
        "question" => "How should landed cost software handle provisional vs. final invoices?",
        "answer" => "Allow provisional cost rollups at GRN so inventory moves quickly, then re-allocate variances when final freight or duty bills post."
    ],
    [
        "question" => "Can the system compare estimated vs. actual landed cost by PO or lane?",
        "answer" => "Yes, finance and sourcing can review variance bridges by supplier, port, incoterm, container or SKU before approving future quotes."
    ],
    [
        "question" => "How should access be split across procurement, logistics, finance and admins?",
        "answer" => "Procurement logs PO terms, logistics updates shipment charges, finance validates allocations and locks periods, and admins govern rules and audit logs."
    ],
    [
        "question" => "When should a business build custom landed cost software?",
        "answer" => "Consider a custom system when multi-port imports, split shipments, FX adjustments and margin audits outgrow spreadsheets."
    ]
];

$faqSchemaItems = [];

foreach ($faqs as $faq) {
    $faqSchemaItems[] = [
        "@type" => "Question",
        "name" => $faq["question"],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $faq["answer"]
        ]
    ];
}

$structuredData = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "Organization",
            "@id" => "https://proximatix.com/#organization",
            "name" => "Proximatix",
            "url" => "https://proximatix.com/"
        ],
        [
            "@type" => "WebSite",
            "@id" => "https://proximatix.com/#website",
            "url" => "https://proximatix.com/",
            "name" => "Proximatix",
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
            ]
        ],
        [
            "@type" => "WebPage",
            "@id" => $pageUrl . "#webpage",
            "url" => $pageUrl,
            "name" => $pageTitle,
            "description" => $pageDescription,
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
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
                    "name" => "Landed Cost & Import Shipment Costing Software",
                    "item" => $pageUrl
                ]
            ]
        ],
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Landed Cost & Import Shipment Costing Software",
            "description" => $pageDescription,
            "provider" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "areaServed" => "IN",
            "url" => $pageUrl
        ],
        [
            "@type" => "FAQPage",
            "@id" => $pageUrl . "#faq",
            "mainEntity" => $faqSchemaItems
        ]
    ]
];

$schemaJson = json_encode(
    $structuredData,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
);

require __DIR__ . "/includes/header.php";
?>

<?php if ($schemaJson): ?>
<script type="application/ld+json">
    <?php echo $schemaJson; ?>
</script>
<?php endif; ?>


<!-- HERO SECTION -->
<section class="inner-hero">
    <div class="container">

        <span class="eyebrow">IMPORT &amp; SKU COSTING CONTROLS</span>

        <h1>
            Landed Cost &amp; Import Shipment Costing
            <span>Software</span>
        </h1>

        <p>
            Allocate freight, customs duties, insurance, port fees and
            variance adjustments to every imported shipment and SKU in one
            custom finance platform.
        </p>

        <div class="actions">
            <a class="btn primary" href="/contact.php">
                Discuss Landed Cost Software →
            </a>

            <a class="btn secondary" href="#landed-cost-features">
                Explore Key Features
            </a>
        </div>

    </div>
</section>


<!-- OVERVIEW -->
<section class="section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">TRUE MARGIN VISIBILITY</span>
                <h2>
                    Stop Calculating Import Costs From Delayed Post-Close
                    <span>Sheets</span>
                </h2>
            </div>
        </div>

        <p>
            When freight bills, BOE challans and inland delivery charges
            arrive weeks after goods are received, teams misprice SKUs,
            underestimate working capital and lose margin visibility.
        </p>

        <p>
            Proximatix builds custom landed cost and import shipment
            costing software aligned with your allocation bases, FX locks,
            reconciliation rules and audit exports.
        </p>

    </div>
</section>


<!-- FEATURES -->
<section class="section light-section" id="landed-cost-features">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">CORE MODULES</span>
                <h2>
                    Key Features of Custom Landed Cost &amp; Shipment Costing
                    <span>Software</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Shipment &amp; PO Cost Aggregation</h3>
                <p>
                    Roll up invoices, BOE duties, freight, insurance,
                    demurrage and CHA fees per container or airway bill.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Flexible Allocation Rules</h3>
                <p>
                    Distribute ancillary charges by value, weight, volume,
                    units or custom incoterm rules across SKU lines.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Provisional-to-Actual Adjustments</h3>
                <p>
                    Book initial estimates at receipt and reconcile true-up
                    variances when final supplier bills clear.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>FX Rate &amp; Hedge Snapshots</h3>
                <p>
                    Preserve booking, BOE and settlement exchange rates to
                    explain currency-driven cost shifts.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>Lane &amp; Variance Alerts</h3>
                <p>
                    Flag shipments exceeding expected landed cost bands
                    before margin erosion compounds.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>SKU &amp; Audit Cost Reports</h3>
                <p>
                    Export unit landed-cost bridges, open accruals and
                    period-end reconciliation trails.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- FAQ SECTION -->
<section class="section" id="landed-cost-faqs">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>
                <h2>
                    Landed Cost &amp; Import Shipment Costing Software
                    <span>FAQs</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $index => $faq): ?>
                <article class="service-card">

                    <b><?php echo sprintf("%02d", $index + 1); ?></b>

                    <h3>
                        <?php
                        echo htmlspecialchars(
                            $faq["question"],
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>
                    </h3>

                    <p>
                        <?php
                        echo htmlspecialchars(
                            $faq["answer"],
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>
                    </p>

                </article>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- RELATED SERVICES -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">RELATED SOLUTIONS</span>
                <h2>
                    Explore More From
                    <span>Proximatix</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>Customs Duty &amp; Bill of Entry Tracking Software</h3>
                <p>
                    Track Bills of Entry, duty challans, CHA clearances
                    and demurrage alerts in one platform.
                </p>
                <a href="/customs-duty-bill-of-entry-tracking-software">
                    Explore Customs Software →
                </a>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>E-Way Bill &amp; Transporter Dispatch Control Software</h3>
                <p>
                    Monitor Part-B updates, validity alerts and inland
                    delivery proofs cleanly.
                </p>
                <a href="/e-way-bill-transporter-dispatch-control-software">
                    Explore Dispatch Software →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Capex Budget &amp; Commitment Tracking Software</h3>
                <p>
                    Track capital equipment POs, encumbrances and
                    variance sign-offs across sites.
                </p>
                <a href="/capex-budget-commitment-tracking-software">
                    Explore Capex Software →
                </a>
            </article>

        </div>
    </div>
</section>


<!-- CALL TO ACTION -->
<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">CUSTOM IMPORT COSTING SYSTEMS</span>

        <h2>
            Ready to Calculate True Landed Cost on Every Import Shipment?
            <br>
            <span>Let's Build a Custom Business System.</span>
        </h2>

        <p>
            Share your incoterms, allocation rules, FX handling and audit
            goals. Proximatix can help you plan and build a custom
            solution.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Landed Cost Software →
        </a>

    </div>
</section>


<!-- INQUIRY FORM -->
<?php require __DIR__ . "/includes/inquiry.php"; ?>


<!-- FOOTER -->
<?php require __DIR__ . "/includes/footer.php"; ?>