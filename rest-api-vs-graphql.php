<?php

/**
 * Proximatix
 * REST API vs GraphQL: Key Differences and Use Cases
 */

// ================= SEO META DATA =================

$pageTitle = "REST API vs GraphQL: Key Differences and Use Cases | Proximatix";

$pageDescription = "Compare REST API and GraphQL, including how they work, key differences, advantages, limitations and use cases.";

$pageKeywords = "REST API vs GraphQL, REST API, GraphQL, API development, API architecture, REST vs GraphQL differences";

$pageUrl = "https://proximatix.com/blog/rest-api-vs-graphql";

$pageImage = "https://proximatix.com/assets/blog/rest-api-vs-graphql.png";

$pageImageAlt = "REST API and GraphQL comparison for software development";


// ================= FAQ DATA =================

$faqs = [

    [
        "question" => "What is the main difference between REST API and GraphQL?",
        "answer" => "REST typically exposes multiple endpoints that return predefined resource representations. GraphQL commonly uses one endpoint where clients specify the data fields they need."
    ],

    [
        "question" => "Is GraphQL better than REST?",
        "answer" => "Neither approach is universally better. REST is often straightforward for resource-based APIs, while GraphQL can be useful when clients need flexible data selection across related resources."
    ],

    [
        "question" => "Does GraphQL replace REST APIs?",
        "answer" => "No. GraphQL is an alternative API approach, not a complete replacement for REST. Some systems use both approaches for different services."
    ],

    [
        "question" => "Does GraphQL always reduce the number of requests?",
        "answer" => "No. GraphQL can combine related data needs into one query, but the number of network requests depends on the client, query design and application architecture."
    ],

    [
        "question" => "Which is easier to cache: REST or GraphQL?",
        "answer" => "REST commonly works naturally with HTTP caching because resources are accessed through distinct URLs. GraphQL can also be cached, but may require additional planning."
    ],

    [
        "question" => "Can I use REST and GraphQL in the same application?",
        "answer" => "Yes. An application can expose REST endpoints for some operations and GraphQL for others. The right combination depends on client needs and maintenance requirements."
    ],

    [
        "question" => "What should I choose for a new project?",
        "answer" => "Review data needs, relationships, caching, team experience and maintenance requirements. Choose the approach that best fits the project."
    ]

];


// ================= FAQ SCHEMA =================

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


// ================= STRUCTURED DATA =================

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
            "keywords" => $pageKeywords,
            "isPartOf" => [
                "@id" => "https://proximatix.com/#website"
            ],
            "breadcrumb" => [
                "@id" => $pageUrl . "#breadcrumb"
            ],
            "primaryImageOfPage" => [
                "@type" => "ImageObject",
                "url" => $pageImage
            ],
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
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
                    "name" => "Blog",
                    "item" => "https://proximatix.com/blog"
                ],

                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "REST API vs GraphQL",
                    "item" => $pageUrl
                ]

            ]
        ],

        [
            "@type" => "BlogPosting",
            "@id" => $pageUrl . "#article",
            "headline" => $pageTitle,
            "description" => $pageDescription,
            "image" => $pageImage,
            "mainEntityOfPage" => [
                "@id" => $pageUrl . "#webpage"
            ],
            "author" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "publisher" => [
                "@id" => "https://proximatix.com/#organization"
            ],
            "datePublished" => "2026-11-25",
            "dateModified" => "2026-11-25",
            "inLanguage" => "en-IN"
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


// ================= HEADER =================

require __DIR__ . "/includes/header.php";

?>

<?php if ($schemaJson): ?>
<script type="application/ld+json">
    <?php echo $schemaJson; ?>
</script>
<?php endif; ?>


<!-- ================= HERO SECTION ================= -->

<section class="inner-hero">

    <div class="container">

        <span class="eyebrow">
            API DEVELOPMENT
        </span>

        <h1>
            REST API vs
            <span>GraphQL</span>
            Key Differences and Use Cases
        </h1>

        <p>
            Choosing an API approach affects how your
            application exchanges data. Understand
            REST API and GraphQL, compare their
            strengths and limitations, and learn
            how to select the right approach for
            your software project.
        </p>

        <div class="actions">

            <a class="btn primary" href="/contact.php">
                Discuss Your Software Project →
            </a>

            <a class="btn secondary" href="#api-comparison">
                Compare REST and GraphQL
            </a>

        </div>

    </div>

</section>


<!-- ================= INTRODUCTION ================= -->

<section class="section" id="api-comparison">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    API FUNDAMENTALS
                </span>

                <h2>
                    REST API and GraphQL:
                    <span>What Are They?</span>
                </h2>

            </div>

        </div>

        <p>
            Applications often need to exchange data
            with websites, mobile apps, databases
            and external services. An API
            (Application Programming Interface)
            defines how these systems communicate.
        </p>

        <p>
            REST and GraphQL are two approaches
            developers can use to design APIs.
            Both help clients request data from
            a server, but they differ in how
            requests are structured and how
            responses are selected.
        </p>

        <p>
            REST commonly organizes APIs around
            resources and HTTP methods. GraphQL
            allows clients to describe the data
            fields they need through a query
            language and a defined schema.
        </p>

        <p>
            Understanding these differences helps
            teams choose an API design that suits
            their application, client requirements
            and long-term maintenance needs.
        </p>

    </div>

</section>


<!-- ================= REST API ================= -->

<section class="section light-section" id="what-is-rest-api">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    REST API
                </span>

                <h2>
                    What Is a
                    <span>REST API?</span>
                </h2>

            </div>

        </div>

        <p>
            REST stands for Representational State
            Transfer. It is an architectural style
            for designing networked applications.
            REST APIs commonly use HTTP methods
            such as GET, POST, PUT, PATCH and DELETE
            to work with resources.
        </p>

        <p>
            In a REST API, resources are typically
            identified by URLs. For example, a
            customer resource might be available
            through an endpoint such as
            <code>/api/customers/42</code>.
        </p>

        <p>
            The server defines the response
            structure for each endpoint. Clients
            request the resource or operation
            they need and receive the response
            provided by that endpoint.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Resource-Based Endpoints</h3>

                <p>
                    APIs are commonly organized
                    around resources such as
                    customers, orders, products
                    and accounts.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>HTTP Methods</h3>

                <p>
                    HTTP methods communicate the
                    intended action, such as
                    retrieving, creating or
                    updating a resource.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Defined Responses</h3>

                <p>
                    Each endpoint usually returns
                    a predefined response structure
                    that clients can use.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= GRAPHQL ================= -->

<section class="section" id="what-is-graphql">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    GRAPHQL
                </span>

                <h2>
                    What Is
                    <span>GraphQL?</span>
                </h2>

            </div>

        </div>

        <p>
            GraphQL is a query language for APIs
            and a runtime for fulfilling those
            queries with data. It uses a schema
            to describe the data available to
            clients and the operations they can
            perform.
        </p>

        <p>
            Instead of requesting a fixed resource
            representation, a client can specify
            the fields it needs. A GraphQL server
            processes the query and returns data
            in a structure that follows the query.
        </p>

        <p>
            GraphQL APIs commonly expose a single
            endpoint for queries and mutations.
            Queries retrieve data, while mutations
            are used to change data.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Client-Selected Fields</h3>

                <p>
                    Clients request the fields
                    needed for a particular screen
                    or operation.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Schema-Based Structure</h3>

                <p>
                    A schema describes available
                    types, fields and operations
                    that clients can request.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Related Data Queries</h3>

                <p>
                    A query can request connected
                    data through relationships
                    defined in the schema.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= KEY DIFFERENCES ================= -->

<section class="section light-section" id="key-differences">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    SIDE-BY-SIDE COMPARISON
                </span>

                <h2>
                    REST API vs GraphQL:
                    <span>Key Differences</span>
                </h2>

            </div>

        </div>

        <p>
            The main difference is how clients
            request data and how the API defines
            the response. The following cards
            summarize common characteristics
            of each approach.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <h3>API Structure</h3>

                <p>
                    <strong>REST:</strong>
                    Commonly uses multiple
                    resource-based endpoints.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    Commonly uses one endpoint
                    for GraphQL operations.
                </p>

            </article>


            <article class="service-card">

                <h3>Data Selection</h3>

                <p>
                    <strong>REST:</strong>
                    The endpoint generally
                    defines the response fields.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    The client specifies the
                    fields needed in a query.
                </p>

            </article>


            <article class="service-card">

                <h3>Request Methods</h3>

                <p>
                    <strong>REST:</strong>
                    Uses HTTP methods such as
                    GET, POST, PUT, PATCH
                    and DELETE.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    Uses queries, mutations
                    and, where supported,
                    subscriptions.
                </p>

            </article>


            <article class="service-card">

                <h3>Response Shape</h3>

                <p>
                    <strong>REST:</strong>
                    The response is usually
                    defined by the endpoint.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    The response generally
                    follows the requested fields.
                </p>

            </article>


            <article class="service-card">

                <h3>Caching</h3>

                <p>
                    <strong>REST:</strong>
                    Can use standard HTTP
                    caching mechanisms for
                    resource URLs.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    Caching is possible but
                    may need query-aware or
                    client-specific strategies.
                </p>

            </article>


            <article class="service-card">

                <h3>Learning and Maintenance</h3>

                <p>
                    <strong>REST:</strong>
                    Often straightforward for
                    resource-based services.
                </p>

                <p>
                    <strong>GraphQL:</strong>
                    Requires schema and query
                    design, plus care with
                    query complexity.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= REST API BENEFITS ================= -->

<section class="section" id="rest-api-benefits">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    REST API ADVANTAGES
                </span>

                <h2>
                    Benefits of Using
                    <span>REST APIs</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Simple Resource Model</h3>

                <p>
                    Resource-based URLs and
                    standard HTTP methods can
                    make an API easier to
                    understand and document.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>HTTP Caching Support</h3>

                <p>
                    REST endpoints can use
                    established HTTP caching
                    features when the resource
                    and response are suitable.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Broad Tooling Support</h3>

                <p>
                    REST is widely supported
                    by web frameworks, API
                    clients, testing tools
                    and monitoring platforms.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Clear Operations</h3>

                <p>
                    HTTP methods help communicate
                    whether a request retrieves,
                    creates or updates a resource.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= REST API LIMITATIONS ================= -->

<section class="section light-section" id="rest-api-limitations">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    REST API CONSIDERATIONS
                </span>

                <h2>
                    Limitations to Consider
                    <span>When Using REST</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <h3>Multiple Requests May Be Needed</h3>

                <p>
                    A screen that needs data from
                    several resources may require
                    multiple requests, depending
                    on the endpoint design.
                </p>

            </article>


            <article class="service-card">

                <h3>Fixed Response Structures</h3>

                <p>
                    Clients may receive fields
                    they do not need, or need
                    additional endpoints when
                    they require different data.
                </p>

            </article>


            <article class="service-card">

                <h3>Endpoint Coordination</h3>

                <p>
                    As an API grows, teams need
                    to maintain endpoint
                    documentation, versioning
                    and consistent response
                    conventions.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= GRAPHQL BENEFITS ================= -->

<section class="section" id="graphql-benefits">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    GRAPHQL ADVANTAGES
                </span>

                <h2>
                    Benefits of Using
                    <span>GraphQL</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Flexible Data Selection</h3>

                <p>
                    Clients can request the
                    fields they need for a
                    particular use case.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Related Data in One Query</h3>

                <p>
                    A query can request related
                    resources together when
                    the schema supports those
                    relationships.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Schema-Driven Development</h3>

                <p>
                    A defined schema makes
                    available data types and
                    operations explicit for
                    clients and developers.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Client-Specific Data Needs</h3>

                <p>
                    Different clients can ask
                    for different fields without
                    requiring a separate response
                    format for every screen.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= GRAPHQL LIMITATIONS ================= -->

<section class="section light-section" id="graphql-limitations">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    GRAPHQL CONSIDERATIONS
                </span>

                <h2>
                    Limitations to Consider
                    <span>When Using GraphQL</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <h3>Query Complexity</h3>

                <p>
                    Deep or expensive queries
                    can put pressure on a server.
                    Teams may need query depth,
                    complexity and resource
                    limits.
                </p>

            </article>


            <article class="service-card">

                <h3>Caching Needs Planning</h3>

                <p>
                    Since many operations may
                    use the same endpoint,
                    caching can require
                    additional design beyond
                    standard URL-based caching.
                </p>

            </article>


            <article class="service-card">

                <h3>Schema Maintenance</h3>

                <p>
                    Teams need to maintain
                    schema definitions, field
                    behaviour and compatibility
                    as the API evolves.
                </p>

            </article>


            <article class="service-card">

                <h3>Authorization at Field Level</h3>

                <p>
                    Access rules may need to
                    be enforced for individual
                    fields and related data,
                    not only at the endpoint.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= EXAMPLE ================= -->

<section class="section" id="api-example">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    PRACTICAL EXAMPLE
                </span>

                <h2>
                    REST and GraphQL
                    <span>for a Product Page</span>
                </h2>

            </div>

        </div>

        <p>
            Imagine an online store product page
            that needs a product name, price,
            category and a few customer reviews.
            The two API approaches can provide
            that information in different ways.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>REST API</b>

                <h3>Request Resource Endpoints</h3>

                <p>
                    The client might request
                    product details from a
                    product endpoint and reviews
                    from a separate reviews
                    endpoint, depending on the
                    API design.
                </p>

                <p>
                    This approach can be clear
                    when resources have stable
                    response structures.
                </p>

            </article>


            <article class="service-card">

                <b>GraphQL</b>

                <h3>Request Selected Fields</h3>

                <p>
                    The client can request
                    product fields and selected
                    review fields through one
                    query, if those relationships
                    are available in the schema.
                </p>

                <p>
                    This can be useful when
                    different screens need
                    different combinations
                    of product data.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= WHEN TO USE REST ================= -->

<section class="section light-section" id="when-to-use-rest">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    API SELECTION
                </span>

                <h2>
                    When Should You
                    <span>Choose REST API?</span>
                </h2>

            </div>

        </div>

        <p>
            REST can be a practical choice when
            your application has clear resource
            boundaries and clients can work
            effectively with the responses
            provided by individual endpoints.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <h3>Resource-Based Applications</h3>

                <p>
                    Choose REST when the main
                    operations revolve around
                    resources such as users,
                    products, orders or records.
                </p>

            </article>


            <article class="service-card">

                <h3>Standard HTTP Workflows</h3>

                <p>
                    REST may fit applications
                    that benefit from familiar
                    HTTP methods, status codes
                    and caching behaviour.
                </p>

            </article>


            <article class="service-card">

                <h3>Simple and Stable API Needs</h3>

                <p>
                    REST can be suitable when
                    clients have predictable
                    data requirements and a
                    straightforward API is
                    a priority.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= WHEN TO USE GRAPHQL ================= -->

<section class="section" id="when-to-use-graphql">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    API SELECTION
                </span>

                <h2>
                    When Should You
                    <span>Choose GraphQL?</span>
                </h2>

            </div>

        </div>

        <p>
            GraphQL can be useful when clients
            need different combinations of data
            or when an application works with
            connected resources across multiple
            screens and platforms.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <h3>Data-Rich Interfaces</h3>

                <p>
                    Consider GraphQL when a
                    screen needs selected fields
                    from several related resources.
                </p>

            </article>


            <article class="service-card">

                <h3>Multiple Client Applications</h3>

                <p>
                    GraphQL can support web,
                    mobile and other clients
                    that need different data
                    shapes from the same API.
                </p>

            </article>


            <article class="service-card">

                <h3>Frequently Changing Data Needs</h3>

                <p>
                    GraphQL may help when client
                    data requirements evolve
                    and flexible field selection
                    is valuable.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= HOW TO CHOOSE ================= -->

<section class="section light-section" id="choosing-api">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    PROJECT PLANNING
                </span>

                <h2>
                    How to Choose the Right
                    <span>API Approach for Your Project</span>
                </h2>

            </div>

        </div>

        <p>
            Before selecting REST or GraphQL,
            review the requirements of your
            application and the teams that
            will build and maintain it.
        </p>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Understand Client Requirements</h3>

                <p>
                    Identify which data each
                    client needs and whether
                    those requirements are
                    stable or frequently changing.
                </p>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Review Data Relationships</h3>

                <p>
                    Determine whether the
                    application mainly works
                    with independent resources
                    or connected data structures.
                </p>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Evaluate Performance Needs</h3>

                <p>
                    Consider request patterns,
                    payload sizes, query costs,
                    caching and server workload.
                </p>

            </article>


            <article class="service-card">

                <b>04</b>

                <h3>Consider Team Experience</h3>

                <p>
                    Choose an approach your
                    team can design, test,
                    secure, monitor and maintain
                    effectively.
                </p>

            </article>


            <article class="service-card">

                <b>05</b>

                <h3>Plan for API Evolution</h3>

                <p>
                    Review how new fields,
                    endpoints, client features
                    and integrations may be
                    introduced over time.
                </p>

            </article>


            <article class="service-card">

                <b>06</b>

                <h3>Test With Real Use Cases</h3>

                <p>
                    Prototype important requests
                    and measure how well the
                    approach supports actual
                    application workflows.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- ================= PROXIMATIX SOLUTIONS ================= -->

<section class="section" id="proximatix-solutions">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    CUSTOM SOFTWARE DEVELOPMENT
                </span>

                <h2>
                    Build an API Strategy
                    <span>That Fits Your Application</span>
                </h2>

            </div>

        </div>

        <p>
            REST API and GraphQL both support
            application data exchange, but
            their design choices affect
            how clients request information
            and how teams maintain services.
        </p>

        <p>
            Proximatix helps businesses plan
            and develop custom software
            solutions around their application
            requirements, integrations and
            operational needs.
        </p>

        <p>
            Whether you are building a web
            application, mobile platform,
            customer portal or internal
            business system, a clear API
            strategy can support reliable
            communication between services.
        </p>

        <p>
            Share your software requirements
            with Proximatix to discuss an
            appropriate development approach
            for your project.
        </p>

    </div>

</section>


<!-- ================= FAQ SECTION ================= -->

<section class="section" id="api-faqs">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    FREQUENTLY ASKED QUESTIONS
                </span>

                <h2>
                    REST API vs GraphQL
                    <span>FAQs</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <?php foreach ($faqs as $index => $faq): ?>

                <article class="service-card">

                    <b>
                        <?php echo sprintf("%02d", $index + 1); ?>
                    </b>

                    <h3>
                        <?php echo htmlspecialchars(
                            $faq["question"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars(
                            $faq["answer"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- ================= RELATED SERVICES ================= -->

<section class="section light-section" id="related-services">

    <div class="container">

        <div class="section-head">

            <div>

                <span class="eyebrow">
                    RELATED TECHNOLOGY SERVICES
                </span>

                <h2>
                    Explore More
                    <span>Proximatix Services</span>
                </h2>

            </div>

        </div>

        <div class="card-grid">

            <article class="service-card">

                <b>01</b>

                <h3>Custom Software Development</h3>

                <p>
                    Explore custom software
                    solutions designed around
                    your business requirements
                    and operational needs.
                </p>

                <a href="/custom-software-development">
                    Explore Custom Software →
                </a>

            </article>


            <article class="service-card">

                <b>02</b>

                <h3>Custom Web Application Development</h3>

                <p>
                    Build web applications
                    that support business
                    workflows, customer
                    experiences and digital
                    operations.
                </p>

                <a href="/custom-web-application-development">
                    Explore Web Applications →
                </a>

            </article>


            <article class="service-card">

                <b>03</b>

                <h3>Software Development Consulting</h3>

                <p>
                    Discuss software planning,
                    technical requirements
                    and development approaches
                    for your business.
                </p>

                <a href="/contact.php">
                    Discuss Your Project →
                </a>

            </article>

        </div>

    </div>

</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta section">

    <div class="container cta-box">

        <span class="eyebrow">
            CUSTOM SOFTWARE DEVELOPMENT
        </span>

        <h2>
            Planning an API for Your
            Software Project?
            <br>
            <span>Let's Discuss Your Requirements.</span>
        </h2>

        <p>
            Share your application goals,
            data requirements and integration
            needs with Proximatix. Let's
            explore a practical API and
            software development approach
            for your business.
        </p>

        <a class="btn primary" href="/contact.php">
            Discuss Your Software Project →
        </a>

    </div>

</section>


<!-- ================= INQUIRY FORM ================= -->

<?php require __DIR__ . "/includes/inquiry.php"; ?>


<!-- ================= FOOTER ================= -->

<?php require __DIR__ . "/includes/footer.php"; ?>