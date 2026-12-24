<?php
$pageTitle = "Customs Duty & Bill of Entry Tracking Software | Proximatix";

$pageDescription = "Build custom customs duty and bill of entry tracking software covering BOE filings, duty ledgers, CHA handoffs, clearance alerts and audit reports.";

$pageKeywords = "customs duty tracking software, bill of entry tracking system India, BOE management software, import duty reconciliation tool, CHA clearance tracking";

$pageUrl = "https://proximatix.com/customs-duty-bill-of-entry-tracking-software";

$pageImage = "https://proximatix.com/assets/customs-duty-bill-of-entry-tracking-software.png";

$pageImageAlt = "Custom customs duty and bill of entry tracking software by Proximatix";

$pageType = "website";

$faqs = [
    [
        "question" => "Why do customs duty and Bill of Entry records fall out of sync with accounts?",
        "answer" => "Mismatches happen when BOE numbers, duty challans, CHA invoices, demurrage charges and exchange rates are tracked across emails instead of one linked ledger."
    ],
    [
        "question" => "What details should a Bill of Entry and duty record capture?",
        "answer" => "Track BOE number and date, port code, PO or shipment ID, HS codes, assessable value, BCD, IGST/cess, challan proof, clearance status and BOE copy."
    ],
    [
        "question" => "How does the system help prevent demurrage and detention charges?",
        "answer" => "Alert teams on pending document submissions, duty payment deadlines, exam holds and vessel arrival milestones before free days expire."
    ],
    [
        "question" => "Can finance reconcile provisional and final assessments inside the tracker?",
        "answer" => "Yes, you can link provisional BOE entries to final assessments, refund or differential duty notes and approval sign-offs with full audit trails."
    ],
    [
        "question" => "How should access be split across logistics, CHA coordinators, finance and admins?",
        "answer" => "Logistics and CHA teams update filing and clearance milestones, finance verifies challans and tax credits and admins govern ports, rules and logs."
    ],
    [
        "question" => "When should a business build custom customs duty tracking software?",
        "answer" => "Consider a custom system when multi-port imports, high BOE volumes, landed-cost rollups, tax reconciliations or customs audits outgrow spreadsheets."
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
                    "name" => "Customs Duty & Bill of Entry Tracking Software",
                    "item" => $pageUrl
                ]
            ]
        ],
        [
            "@type" => "Service",
            "@id" => $pageUrl . "#service",
            "name" => "Customs Duty & Bill of Entry Tracking Software",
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

        <span class="eyebrow">CUSTOMS &amp; BOE CONTROLS</span>

        <h1>
            Customs Duty &amp; Bill of Entry Tracking
            <span>Software</span>
        </h1>

        <p>
            Track Bills of Entry, duty challans, CHA clearance stages,
            demurrage warnings and landed-cost reconciliations in one custom
            import operations platform.
        </p>

        <div class="actions">
            <a class="btn primary" href="/contact.php">
                Discuss Customs Software →
            </a>

            <a class="btn secondary" href="#customs-boe-features">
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
                <span class="eyebrow">CLEAR IMPORT &amp; DUTY VISIBILITY</span>
                <h2>
                    Stop Reconciling Bills of Entry From Scattered PDFs and
                    <span>Emails</span>
                </h2>
            </div>
        </div>

        <p>
            When import shipments cross multiple ports, missing BOE
            copies, delayed challan approvals and unlinked CHA bills slow
            down tax credit reconciliation and inflate landed costs.
        </p>

        <p>
            Proximatix builds custom customs duty and Bill of Entry
            tracking systems tailored to your import workflows, duty
            heads, hold alerts and audit exports.
        </p>

    </div>
</section>


<!-- FEATURES -->
<section class="section light-section" id="customs-boe-features">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">CORE MODULES</span>
                <h2>
                    Key Features of Custom Customs Duty &amp; BOE Tracking
                    <span>Software</span>
                </h2>
            </div>
        </div>

        <div class="card-grid">

            <article class="service-card">
                <b>01</b>
                <h3>BOE &amp; Shipment Master Linking</h3>
                <p>
                    Connect each Bill of Entry to import POs, invoices,
                    packing lists, port codes and container statuses.
                </p>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>Duty Challan &amp; Tax Breakdown Logs</h3>
                <p>
                    Record assessable values, basic customs duty, IGST,
                    cess, payment references and supporting challan files.
                </p>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Clearance &amp; Demurrage Alerts</h3>
                <p>
                    Monitor assessment, examination, out-of-charge
                    milestones and free-day expiry windows by port.
                </p>
            </article>

            <article class="service-card">
                <b>04</b>
                <h3>Provisional-to-Final Tracking</h3>
                <p>
                    Flag provisional assessments, bonds, differential
                    payments and refund claims until final closure.
                </p>
            </article>

            <article class="service-card">
                <b>05</b>
                <h3>CHA Billing &amp; Variance Checks</h3>
                <p>
                    Compare agency invoices against approved duty
                    receipts, detention proofs and rate cards.
                </p>
            </article>

            <article class="service-card">
                <b>06</b>
                <h3>Duty &amp; Audit Reconciliation Reports</h3>
                <p>
                    Export port-wise duty summaries, open BOEs, tax
                    credit readiness and audit histories.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- FAQ SECTION -->
<section class="section" id="customs-boe-faqs">
    <div class="container">

        <div class="section-head">
            <div>
                <span class="eyebrow">FREQUENTLY ASKED QUESTIONS</span>
                <h2>
                    Customs Duty &amp; Bill of Entry Tracking Software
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
                <h3>Capex Budget &amp; Commitment Tracking Software</h3>
                <p>
                    Track capital budgets, open import POs, FX commitments
                    and variance sign-offs in one platform.
                </p>
                <a href="/capex-budget-commitment-tracking-software">
                    Explore Capex Software →
                </a>
            </article>

            <article class="service-card">
                <b>02</b>
                <h3>RFQ &amp; Supplier Quotation Comparison Software</h3>
                <p>
                    Compare landed supplier quotes including duties,
                    freight and terms before PO release.
                </p>
                <a href="/rfq-supplier-quotation-comparison-software">
                    Explore RFQ Software →
                </a>
            </article>

            <article class="service-card">
                <b>03</b>
                <h3>Document Management &amp; Version Control Software</h3>
                <p>
                    Keep BOE copies, challans, bonds and compliance
                    records in one controlled archive.
                </p>
                <a href="/document-management-version-control-software">
                    Explore DMS Software →
                </a>
            </article>

        </div>
    </div>
</section>


<!-- CALL TO ACTION -->
<section class="cta section">
    <div class="container cta-box">

        <span class="eyebrow">CUSTOM IMPORT FINANCE SYSTEMS</span>

        <h2>
            Ready to Track Every Bill of Entry and Duty Reconciliation?
            <br>
            <span>Let's Build a Custom Business System.</span>
        </h2>

        <p>
            Share your import ports, BOE workflows, challan approvals
            and audit goals. Proximatix can help you plan and build a
            custom solution.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Customs Software →
        </a>

    </div>
</section>


<!-- INQUIRY FORM -->
<?php require __DIR__ . "/includes/inquiry.php"; ?>


<!-- FOOTER -->
<?php require __DIR__ . "/includes/footer.php"; ?>