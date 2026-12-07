{{--
| BLOG SECTION (home page). Styles: assets/css/blog.css.
| Posts (title, image, link) are written below in this file; images in public/assets/images/blog/.
--}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/blog.css') }}">
@endPushOnce

<section class="cm-blog-section" id="insights">

    <div class="cm-blog-container">

        <!-- HEADER -->
        <div class="cm-blog-header">

            <span class="cm-blog-eyebrow">
                Discover, Learn and Thrive with Our Blogs
            </span>

            <h2>
                Ideas that help you
                <span>build better online.</span>
            </h2>

            <p>
                Practical guides, hosting insights and cloud resources
                from the CloudMate team.
            </p>

        </div>


        <!-- FEATURED ARTICLE -->
        <article class="cm-featured-blog" data-category="cloud">

            <div class="cm-featured-image">

                <img src="{{ asset('assets/images/blog/database-management.webp') }}" width="1200" height="702"
                    alt="Database management and cloud infrastructure" loading="lazy">

                <div class="cm-image-floating-card">
                    <i class="fa-solid fa-database"></i>
                    <span>Cloud Infrastructure</span>
                </div>

            </div>


            <div class="cm-featured-content">

                <span class="cm-featured-label">
                    FEATURED ARTICLE
                </span>

                <h3>
                    Understanding Database Management:
                    Key Concepts and Cloud Integration
                    for Modern Applications
                </h3>

                <p>
                    Database management and cloud integration form
                    the foundation of every modern digital application
                    and eCommerce platform.
                </p>

                <div class="cm-blog-meta">

                    <span>
                        <i class="fa-regular fa-folder"></i>
                        Cloud
                    </span>

                    <span>
                        <i class="fa-regular fa-clock"></i>
                        8 min read
                    </span>

                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        August 3, 2026
                    </span>

                </div>

                <a href="https://www.cloudmate.in/blog/database-management-and-cloud-integration/" target="_blank"
                    rel="noopener" class="cm-read-featured">
                    READ ARTICLE
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </article>


        <!-- LATEST ARTICLES HEADER -->
        <div class="cm-latest-header">

            <h3>Latest Articles</h3>

            <a href="https://www.cloudmate.in/blog/" target="_blank" rel="noopener">
                VIEW ALL ARTICLES
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <!-- ARTICLE LIST -->
        <div class="cm-article-list">

            <!-- ARTICLE 1 -->
            <article class="cm-article-row" data-category="hosting">

                <div class="cm-article-image">

                    <img src="{{ asset('assets/images/blog/cloud-hosting-database.webp') }}" width="1200" height="395"
                        alt="Cloud hosting database management" loading="lazy">

                </div>

                <div class="cm-article-info">

                    <h4>
                        Best Elements of Cloud Hosting for
                        Effective Database Management
                    </h4>

                    <div class="cm-article-date">
                        August 3, 2026
                        <span>•</span>
                        No Comments
                    </div>

                </div>

                <span class="cm-article-tag hosting">
                    Hosting
                </span>

                <span class="cm-read-time">
                    6 min read
                </span>

                <a href="https://www.cloudmate.in/blog/best-elements-of-cloud-hosting-for-effective-database-management-cloudmate/"
                    target="_blank" rel="noopener" class="cm-article-arrow"
                    aria-label="Read article about cloud hosting database management">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- ARTICLE 2 -->
            <article class="cm-article-row" data-category="cloud">

                <div class="cm-article-image">

                    <img src="{{ asset('assets/images/blog/cloud-ai.webp') }}" width="1200" height="334"
                        alt="Cloud servers and artificial intelligence" loading="lazy">

                </div>

                <div class="cm-article-info">

                    <h4>
                        Exploring the Synergy Between Cloud Servers
                        and Artificial Intelligence
                    </h4>

                    <div class="cm-article-date">
                        August 3, 2026
                        <span>•</span>
                        No Comments
                    </div>

                </div>

                <span class="cm-article-tag cloud">
                    Cloud
                </span>

                <span class="cm-read-time">
                    7 min read
                </span>

                <a href="https://www.cloudmate.in/blog/cloud-servers-and-artificial-intelligence/" target="_blank"
                    rel="noopener" class="cm-article-arrow" aria-label="Read article about cloud servers and AI">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- ARTICLE 3 -->
            <article class="cm-article-row" data-category="cloud">

                <div class="cm-article-image">

                    <img src="{{ asset('assets/images/blog/ai-cloud.webp') }}" width="1200" height="327"
                        alt="AI cloud server solutions" loading="lazy">

                </div>

                <div class="cm-article-info">

                    <h4>
                        Top 10 Benefits of Integrating AI with
                        Cloud Server Solutions
                    </h4>

                    <div class="cm-article-date">
                        August 3, 2026
                        <span>•</span>
                        No Comments
                    </div>

                </div>

                <span class="cm-article-tag cloud">
                    Cloud
                </span>

                <span class="cm-read-time">
                    6 min read
                </span>

                <a href="https://www.cloudmate.in/blog/benefits-of-integrating-ai-with-cloud-server/" target="_blank"
                    rel="noopener" class="cm-article-arrow" aria-label="Read article about AI cloud server benefits">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- ARTICLE 4 -->
            <article class="cm-article-row" data-category="business">

                <div class="cm-article-image">

                    <img src="{{ asset('assets/images/blog/transportation.webp') }}" width="1200" height="351"
                        alt="Cloud hosting in transportation" loading="lazy">

                </div>

                <div class="cm-article-info">

                    <h4>
                        Cloud Hosting in Transportation:
                        How Technology Is Driving the Automotive Industry
                    </h4>

                    <div class="cm-article-date">
                        July 29, 2026
                        <span>•</span>
                        No Comments
                    </div>

                </div>

                <span class="cm-article-tag business">
                    Business
                </span>

                <span class="cm-read-time">
                    6 min read
                </span>

                <a href="https://www.cloudmate.in/blog/cloud-hosting-in-transportation/" target="_blank" rel="noopener"
                    class="cm-article-arrow" aria-label="Read article about cloud hosting in transportation">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- ARTICLE 5 -->
            <article class="cm-article-row" data-category="cloud">

                <div class="cm-article-image">

                    <img src="{{ asset('assets/images/blog/future-ai.webp') }}" width="1200" height="328"
                        alt="Future of AI and cloud servers" loading="lazy">

                </div>

                <div class="cm-article-info">

                    <h4>
                        The Future of AI: Leveraging Cloud Servers
                        for Scalable Solutions
                    </h4>

                    <div class="cm-article-date">
                        August 1, 2026
                        <span>•</span>
                        No Comments
                    </div>

                </div>

                <span class="cm-article-tag cloud">
                    Cloud
                </span>

                <span class="cm-read-time">
                    7 min read
                </span>

                <a href="https://www.cloudmate.in/blog/future-of-ai-and-cloud-servers-cloudmate/" target="_blank"
                    rel="noopener" class="cm-article-arrow"
                    aria-label="Read article about the future of AI and cloud servers">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>

        </div>

    </div>

</section>