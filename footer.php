
<?php
$is_en = function_exists('pll_current_language') && pll_current_language('slug') === 'en';

$contact_page = get_page_by_path('contact', OBJECT, 'page');
$contact_url = '';

if ($contact_page && function_exists('pll_get_post')) {
    $translated_contact_id = pll_get_post(
        $contact_page->ID,
        $is_en ? 'en' : 'fa'
    );

    if ($translated_contact_id) {
        $contact_url = get_permalink($translated_contact_id);
    }
}

if (!$contact_url) {
    $contact_url = home_url($is_en ? '/en/contact/' : '/contact/');
}

$home_url = function_exists('pll_home_url')
    ? pll_home_url($is_en ? 'en' : 'fa')
    : home_url('/');
?>

</main>

<footer class="footer">
    <div class="container footer-grid">

        <div>
            <a class="footer-logo" href="<?php echo esc_url($home_url); ?>">
                SURENMAH<span>.</span>
            </a>

            <p>
                <?php
                echo $is_en
                    ? 'We turn digital ideas into practical products.'
                    : 'ایده‌های دیجیتال را به محصولات کاربردی تبدیل می‌کنیم.';
                ?>
            </p>
        </div>

        <div>
            <b><?php echo $is_en ? 'Contact' : 'ارتباط'; ?></b>

            <?php
            foreach (['email' => 'mailto:', 'phone' => 'tel:', 'linkedin' => ''] as $key => $prefix) {
                $value = get_theme_mod('surenmah_' . $key);

                if ($value) {
                    echo '<a href="' . esc_url($prefix . $value) . '">'
                        . esc_html($value)
                        . '</a>';
                }
            }
            ?>
        </div>

        <div>
            <b>
                <?php
                echo $is_en
                    ? 'Ready to get started?'
                    : 'آماده شروع هستید؟';
                ?>
            </b>

            <p>
                <?php
                echo $is_en
                    ? 'Get in touch for consulting, collaboration, or discussing your idea.'
                    : 'برای مشاوره، همکاری یا بررسی ایده‌تان پیام بدهید.';
                ?>
            </p>

            <a href="<?php echo esc_url($contact_url); ?>">
                <?php echo $is_en ? 'Contact Us ↗' : 'تماس با ما ↗'; ?>
            </a>
        </div>

    </div>

    <div class="container copyright">
        © <?php echo date('Y'); ?> Surenmah Digital Studio
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
