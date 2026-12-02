<?php
get_header();

$is_en = function_exists('pll_current_language') && pll_current_language('slug') === 'en';

$page_url = function ($slug) use ($is_en) {
    $page = get_page_by_path($slug, OBJECT, 'page');

    if ($page && function_exists('pll_get_post')) {
        $translated_id = pll_get_post($page->ID, $is_en ? 'en' : 'fa');

        if ($translated_id) {
            return get_permalink($translated_id);
        }
    }

    return home_url(($is_en ? '/en/' : '/') . $slug . '/');
};

$contact_url = $page_url('contact');
$services_url = $page_url('services');
?>

<section class="hero hero-premium">
    <div class="container hero-grid">
        <div class="hero-visual-wrap" aria-hidden="true">
            <img
                class="hero-laptop-image"
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/studio-laptop-blue.jpg'); ?>"
                alt=""
                loading="eager"
                fetchpriority="high"
                decoding="async"
            >
        </div>

        <div class="hero-copy">
            <div class="eyebrow">SURENMAH DIGITAL STUDIO <span></span> WEB · SOFTWARE · AI</div>
            <?php if ($is_en) : ?>
                <h1>We turn ideas into <em>digital reality.</em></h1>
                <p class="lead">Web design, custom software engineering, and practical AI solutions — built around real business needs.</p>
                <div class="actions">
                    <a class="btn primary" href="<?php echo esc_url($contact_url); ?>">Let's Discuss Your Project ↗</a>
                    <a class="simple-link" href="#services">Explore Services ↓</a>
                </div>
            <?php else : ?>
                <h1>ایده‌ها را به <em>واقعیت دیجیتال</em> تبدیل می‌کنیم.</h1>
                <p class="lead">طراحی وب‌سایت، توسعه نرم‌افزارهای اختصاصی و راهکارهای هوش مصنوعی؛ متناسب با نیاز واقعی کسب‌وکار شما.</p>
                <div class="actions">
                    <a class="btn primary" href="<?php echo esc_url($contact_url); ?>">درباره پروژه‌تان صحبت کنیم ↗</a>
                    <a class="simple-link" href="#services">مشاهده نمونه‌کارها ↓</a>
                </div>
            <?php endif; ?>
            <div class="hero-proof"><b>01</b><span><?php echo $is_en ? 'DISCOVER · DESIGN · ENGINEER · DELIVER' : 'شناخت مسئله · طراحی · مهندسی · اجرا'; ?></span></div>
        </div>
    </div>
</section>

<section class="strip strip-premium">
    <div class="container strip-inner">
        <?php if ($is_en) : ?>
            <div class="strip-item"><b>⌘</b><span>Custom software<br><small>Built to scale</small></span></div>
            <div class="strip-item"><b>⌁</b><span>Web & e-commerce<br><small>Designed for people</small></span></div>
            <div class="strip-item"><b>✳</b><span>Applied AI<br><small>Useful by design</small></span></div>
            <div class="strip-item"><b>↗</b><span>Technical guidance<br><small>From idea to delivery</small></span></div>
        <?php else : ?>
            <div class="strip-item"><b>⌘</b><span>توسعه نرم‌افزار اختصاصی<br><small>معماری قابل توسعه</small></span></div>
            <div class="strip-item"><b>⌁</b><span>طراحی وب و فروشگاه<br><small>تجربه‌ای حرفه‌ای و کاربردی</small></span></div>
            <div class="strip-item"><b>✳</b><span>هوش مصنوعی کاربردی<br><small>فناوری برای حل مسئله</small></span></div>
            <div class="strip-item"><b>↗</b><span>مشاوره فنی و محصول<br><small>از ایده تا اجرا</small></span></div>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <div class="section-title">
            <div>
                <div class="eyebrow">WHAT WE DO</div>
                <?php if ($is_en) : ?>
                    <h2>Digital solutions for <em>real business needs</em></h2>
                <?php else : ?>
                    <h2>راهکار دیجیتال، برای <em>نیاز واقعی شما</em></h2>
                <?php endif; ?>
            </div>
            <?php if ($is_en) : ?>
                <p>Services tailored to your goals, budget, and stage of growth — with a focus on quality delivery and future scalability.</p>
            <?php else : ?>
                <p>خدمات متناسب با هدف، بودجه و مرحله رشد کسبوکار؛ با تمرکز بر کیفیت اجرا و امکان توسعه در آینده.</p>
            <?php endif; ?>
        </div>

        <div class="cards">
            <article>
                <small>01 / WEB DESIGN</small>
                <div class="service-icon">▣</div>
                <h3><?php echo $is_en ? 'Website & E-commerce Development' : 'طراحی سایت و فروشگاه اینترنتی'; ?></h3>
                <p><?php echo $is_en ? 'Professional business websites and online stores built with WordPress and WooCommerce — responsive, professional, and easy to manage.' : 'طراحی سایت شرکتی، معرفی خدمات و فروشگاه آنلاین با WordPress و WooCommerce؛ واکنشگرا، حرفهای و قابل مدیریت.'; ?></p>
                <a href="<?php echo esc_url($services_url); ?>"><?php echo $is_en ? 'Explore Services ↗' : 'جزئیات خدمات ↗'; ?></a>
            </article>

            <article class="highlight">
                <small>02 / SOFTWARE ENGINEERING</small>
                <div class="service-icon">⌘</div>
                <h3><?php echo $is_en ? 'Custom Software Development' : 'توسعه نرم‌افزار اختصاصی'; ?></h3>
                <p><?php echo $is_en ? 'Analysis, design, and development of web applications, APIs, and digital platforms with maintainable architecture.' : 'تحلیل، طراحی و پیادهسازی سامانههای تحت وب، API و پلتفرمهای دیجیتال با معماری قابل نگهداری.'; ?></p>
                <a href="<?php echo esc_url($services_url); ?>"><?php echo $is_en ? 'Explore Services ↗' : 'جزئیات خدمات ↗'; ?></a>
            </article>

            <article>
                <small>03 / AI & AUTOMATION</small>
                <div class="service-icon">✳</div>
                <h3><?php echo $is_en ? 'Artificial Intelligence & Automation' : 'هوش مصنوعی و اتوماسیون'; ?></h3>
                <p><?php echo $is_en ? 'AI-powered capabilities for image and data analysis, intelligent recommendations, and streamlined business processes.' : 'اتصال قابلیتهای AI برای تحلیل داده و تصویر، پیشنهاددهی و سادهسازی فرایندهای کسبوکار.'; ?></p>
                <a href="<?php echo esc_url($services_url); ?>"><?php echo $is_en ? 'Explore Services ↗' : 'جزئیات خدمات ↗'; ?></a>
            </article>
        </div>
    </div>
</section>

<section class="about">
    <div class="container about-grid">
        <div class="about-mark">S<span>/</span>01</div>
        <div>
            <div class="eyebrow">ABOUT SURENMAH</div>
            <?php if ($is_en) : ?>
                <h2>Engineering experience, product thinking,<br><em>commitment to results</em></h2>
            <?php else : ?>
                <h2>تجربه مهندسی، نگاه محصولی،<br><em>تعهد به نتیجه</em></h2>
            <?php endif; ?>
        </div>
        <?php if ($is_en) : ?>
            <p>Behind every successful product are a clear problem, sound decisions, and precise execution. With experience in software engineering, digital product development, and emerging technologies, Surenmah focuses on building solutions that create real business value.</p>
        <?php else : ?>
            <p>پشت هر محصول موفق، مسئلهای روشن، تصمیمهای درست و اجرای دقیق قرار دارد. سورنماه با تجربه در مهندسی نرم‌افزار، توسعه محصولات دیجیتال و فناوریهای نو، روی ساخت راهکارهایی تمرکز میکند که برای کسبوکار ارزش واقعی ایجاد کنند.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section work">
    <div class="container">
        <div class="section-title">
            <div>
                <div class="eyebrow">SELECTED WORK</div>
                <?php if ($is_en) : ?>
                    <h2>A real product; <em>from idea to execution</em></h2>
                <?php else : ?>
                    <h2>یک محصول واقعی؛ <em>از ایده تا اجرا</em></h2>
                <?php endif; ?>
            </div>
            <?php if ($is_en) : ?>
                <p>Instead of hypothetical examples, explore our hands-on experience through a live product.</p>
            <?php else : ?>
                <p>بهجای نمایش نمونههای فرضی، بخشی از تجربه عملی ما را در یک محصول فعال ببینید.</p>
            <?php endif; ?>
        </div>

        <div class="work-grid">
            <a class="work-card" href="https://surenmah.ir" target="_blank" rel="noopener noreferrer">
                <div class="work-art mint">
                    <div class="symbol">S<span>✳</span></div>
                </div>
                <div>
                    <small>AI · SKIN ANALYSIS · PRODUCT DISCOVERY</small>
                    <h3>Surenmah.ir — AI Skin Analysis</h3>
                    <p><?php echo $is_en ? 'An AI-powered skin analysis platform with personalized follow-up questions and tailored product recommendations.' : 'پلتفرم واقعی تحلیل هوشمند پوست، پرسشهای تکمیلی و پیشنهاد محصولات متناسب'; ?></p>
                    <span class="project-link"><?php echo $is_en ? 'Visit Live Product ↗' : 'مشاهده محصول زنده ↗'; ?></span>
                </div>
            </a>

            <a class="work-card" href="<?php echo esc_url($contact_url); ?>">
                <div class="work-art navy">
                    <div class="mock-window"><b></b><b></b><b></b><i></i><i></i><i></i></div>
                </div>
                <div>
                    <small>WEB · E-COMMERCE · CUSTOM SOFTWARE</small>
                    <h3><?php echo $is_en ? 'Digital Solutions for Businesses' : 'راهکارهای دیجیتال برای کسبوکارها'; ?></h3>
                    <p><?php echo $is_en ? 'Websites, online stores, and custom software tailored to each business.' : 'طراحی وبسایت، فروشگاه اینترنتی و سامانههای اختصاصی متناسب با نیاز هر کسبوکار'; ?></p>
                    <span class="project-link"><?php echo $is_en ? 'Request a Consultation ↗' : 'درخواست مشاوره ↗'; ?></span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container cta-inner">
        <div>
            <div class="eyebrow">HAVE A PROJECT IN MIND?</div>
            <?php if ($is_en) : ?>
                <h2>Let's build something <em>valuable</em>.</h2>
                <p>Get in touch to discuss your website, software project, or business idea.</p>
            <?php else : ?>
                <h2>بیایید چیزی <em>ارزشمند</em> بسازیم.</h2>
                <p>برای طراحی سایت، توسعه نرم‌افزار یا بررسی ایده‌تان با ما در ارتباط باشید.</p>
            <?php endif; ?>
        </div>
        <a class="btn light" href="<?php echo esc_url($contact_url); ?>">
            <?php echo $is_en ? 'Start a Conversation ↗' : 'شروع گفت‌وگو ↗'; ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>