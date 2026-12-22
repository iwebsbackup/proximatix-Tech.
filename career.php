<?php
$pageTitle = "Careers at Proximatix | Explore Job Opportunities";

$pageDescription = "Explore career opportunities at Proximatix Technology. Discover opportunities across software development, HR, finance, business development, project management and digital marketing.";

$pageKeywords = "Proximatix careers, jobs at Proximatix, software developer jobs, Flutter developer jobs, Laravel developer jobs, MERN stack developer jobs, HR jobs, business development jobs";

$pageUrl = "https://proximatix.com/career";

$pageImage = "https://proximatix.com/assets/og-career.png";

$pageImageAlt = "Careers and job opportunities at Proximatix Technology";

$pageType = "website";

require __DIR__ . "/includes/header.php";
require __DIR__ . "/jobs-data.php";
?>

<!-- CAREERS PAGE STRUCTURED DATA -->
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "@id": "https://proximatix.com/career#webpage",
        "url": "https://proximatix.com/career",
        "name": "Careers at Proximatix | Explore Job Opportunities",
        "description": "Explore career opportunities at Proximatix Technology across technology, software engineering, business development and corporate functions.",
        "isPartOf": {
            "@id": "https://proximatix.com/#website"
        },
        "about": {
            "@id": "https://proximatix.com/#organization"
        },
        "publisher": {
            "@id": "https://proximatix.com/#organization"
        },
        "primaryImageOfPage": {
            "@type": "ImageObject",
            "url": "https://proximatix.com/assets/og-career.png"
        },
        "inLanguage": "en"
    }
</script>

<!-- HERO SECTION -->
<section class="inner-hero">
    <div class="container">
        <span class="eyebrow">CAREERS AT PROXIMATIX</span>

        <h1>
            Build Your Career.
            <span>Shape What's Next.</span>
        </h1>

        <p>
            Looking for more than just a job? Build your future with
            Proximatix Technology. Be part of a passionate team of
            innovators, developers, designers and technology professionals
            who are shaping the future of businesses through technology.
        </p>
        <p>
            At Proximatix, you'll get opportunities to work on meaningful
            projects, solve real-world business challenges, explore emerging
            technologies and continuously develop your professional skills.
            Whether you're starting your career or bringing years of
            experience, we encourage curiosity, creativity, collaboration
            and a passion for learning.
        </p>
        <div class="actions">
            <a class="btn primary" href="/career">
                Explore Open Positions →
            </a>

        </div>
    </div>
</section>


<!-- CAREER INTRODUCTION -->
<section class="section light-section">
    <div class="container">

        <div class="section-head">

            <div>
                <span class="eyebrow">BUILD YOUR CAREER WITH US</span>

                <h2>
                    Shape Your Career with
                    <span>Technology and Innovation.</span>
                </h2>

                <p>
                    At Proximatix Technology, we believe that great technology
                    starts with great people. We are a team driven by innovation,
                    creativity and a passion for solving real-world business
                    challenges through technology.
                </p>

                <p>
                    Our work spans software engineering, enterprise applications,
                    AI-powered solutions, cloud technologies and digital
                    transformation. By joining our team, you get the opportunity
                    to contribute to meaningful projects, explore modern
                    technologies and develop solutions that create real business
                    impact.
                </p>

                <p>
                    We encourage continuous learning, teamwork, creative thinking
                    and professional development. Whether you are an aspiring
                    professional starting your journey or an experienced individual
                    looking for new challenges, Proximatix offers opportunities
                    to learn, contribute and grow.
                </p>

                <p>
                    Discover your potential, bring your ideas to life and take
                    the next step in your professional journey with Proximatix
                    Technology.
                </p>

            </div>
        </div>

    </div>
</section>


<!-- OPEN POSITIONS -->
<section class="section">

    <div class="container">

        <div class="section-head">

            <div>
                <span class="eyebrow">JOIN OUR TEAM</span>

                <h2>
                    Explore
                    <span>Career Opportunities</span>
                </h2>

                <p>
                    Find an opportunity that matches your skills, experience
                    and professional goals. At Proximatix Technology, we
                    welcome passionate individuals who are eager to learn,
                    innovate and make a meaningful contribution.
                </p>

                <p>
                    Explore opportunities across technology, software
                    development, project management, business operations,
                    finance and digital marketing. Discover roles where
                    you can apply your expertise, take on new challenges
                    and work alongside a collaborative team.
                </p>

                <p>
                    Whether you are a fresher looking to start your career
                    or an experienced professional ready for the next step,
                    find the right opportunity to showcase your talent,
                    strengthen your skills and grow with us.
                </p>

            </div>
        </div>


        <div class="career-grid">

            <?php foreach ($jobs as $slug => $job): ?>

                <article class="career-card">

                    <span class="career-department">
                        <?= htmlspecialchars($job["dept"], ENT_QUOTES, "UTF-8") ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($job["short"], ENT_QUOTES, "UTF-8") ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($job["summary"], ENT_QUOTES, "UTF-8") ?>
                    </p>

                    <div class="career-meta">

                        <span>
                            <b>Experience:</b>
                            <?= htmlspecialchars($job["experience"], ENT_QUOTES, "UTF-8") ?>
                        </span>

                        <span>
                            <b>Education:</b>
                            <?= htmlspecialchars($job["education"], ENT_QUOTES, "UTF-8") ?>
                        </span>

                    </div>

                    <a
                        href="/career/<?= rawurlencode($slug) ?>"
                        class="career-view-btn">
                        View Job Details
                        <span>→</span>
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<section class="cta section">
    <div class="container cta-box">
        <span class="eyebrow">YOUR NEXT OPPORTUNITY</span>

        <h2>
            Ready to Build
            <br>
            <span>Something Great?</span>
        </h2>

        <p>
            Explore our open positions and take the next step
            in your professional journey with Proximatix Technology.
        </p>

        <a class="btn primary" href="/career">
            View Open Positions →
        </a>
    </div>
</section>


<style>
    /* CAREER HERO */



    /* JOB GRID */
    .career-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }


    /* JOB CARD */
    .career-card {
        display: flex;
        flex-direction: column;
        padding: 27px;
        border: 1px solid #e2eaf5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 34px rgba(20, 53, 104, .055);
        transition: .25s;
    }

    .career-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 40px rgba(20, 53, 104, .10);
    }

    .career-department {
        align-self: flex-start;
        padding: 7px 11px;
        border-radius: 30px;
        background: #eef7ff;
        color: #0873d1;
        font-size: 11px;
        font-weight: 800;
    }

    .career-card h3 {
        margin: 18px 0 10px;
        color: #0b2055;
        font-size: 22px;
    }

    .career-card>p {
        color: #62708a;
        font-size: 14px;
        line-height: 1.7;
    }

    .career-meta {
        display: grid;
        gap: 8px;
        margin: 12px 0 20px;
        color: #586783;
        font-size: 12px;
        line-height: 1.5;
    }

    .career-meta b {
        color: #263b63;
    }

    .career-view-btn {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding: 12px 15px;
        border: 1px solid #d9e8fa;
        border-radius: 10px;
        color: #0873d1 !important;
        text-decoration: none;
        font-weight: 800;
        transition: .25s;
    }

    .career-view-btn:hover {
        background: #087eea;
        color: #fff !important;
    }


    /* CAREER CTA */
    .career-cta {
        padding: 70px 0;
        background: #fff;
    }

    .career-cta-box {
        padding: 55px 25px;
        border-radius: 22px;
        text-align: center;
        background:
            radial-gradient(ellipse at 85% 15%, #dff3ff 0, transparent 38%),
            linear-gradient(120deg, #f5faff, #f5f2ff);
    }

    .career-cta h2 {
        margin: 15px 0;
        color: #091b52;
        font-size: clamp(30px, 4vw, 42px);
    }

    .career-cta p {
        max-width: 650px;
        margin: auto;
        color: #586783;
        line-height: 1.8;
    }


    /* RESPONSIVE */
    @media (max-width: 700px) {

        .career-grid {
            grid-template-columns: 1fr;
        }

        .career-card {
            padding: 22px;
        }

        .career-intro {
            padding: 45px 0;
        }

        .career-cta-box {
            padding: 40px 20px;
        }

    }
</style>


<?php require __DIR__ . "/includes/footer.php"; ?>