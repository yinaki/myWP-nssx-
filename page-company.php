<?php
/*
Template Name: company-page
*/
get_header();
?>
<main id="company">
    <h2 class="page-title">Company</h2>

    <div class="access-block" id="access">
        <span class="setPoint" id="nss3"></span>
        <div class="access-inner">
            <div class="access-title">
                <p class="en"><span class="text-green">A</span>CCESS</p>
                <p class="ja">アクセス</p>
            </div>
            <div class="access-content">
                <div class="map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1443.6606282673833!2d139.77739162745087!3d35.67925635072107!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x601889597c024993%3A0xcd02dcae62c6d347!2z44CSMTAzLTAwMjUg5p2x5Lqs6YO95Lit5aSu5Yy65pel5pys5qmL6IyF5aC055S677yS5LiB55uu77yT4oiS77yWIOiMheWgtOeUuuWBleaIkOODk-ODqyDvvJnpmo4!5e0!3m2!1sja!2sjp!4v1762262130015!5m2!1sja!2sjp"
                        width="682" height="480" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <p class="txt">
                    東京メトロ 日本橋駅 D1出口から徒歩10分<br>
                    東京メトロ 茅場町駅 2番出口から徒歩4分<br>
                    東京メトロ 茅場町駅 12番出口から徒歩5分
                </p>
            </div>
            <br clear="all">
        </div>
    </div>
    <div class="frofile-block" id="profile">
        <span class="setPoint" id="nss4"></span>
        <div class="frofile-inner">
            <div class="frofile-title">
                <p class="en"><span class="text-green">P</span>ROFILE</p>
                <p class="ja">会社概要</p>
            </div>
            <div class="frofile-content">
                <dl class="clear">
                    <dt>名　 称</dt>
                    <dd><?php the_field('company_name'); ?></dd>
                </dl>
                <dl class="clear">
                    <dt>所 在 地</dt>
                    <dd>
                        <?php echo nl2br(get_field('company_address')); ?>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>事業内容</dt>
                    <dd>
                        <?php echo nl2br(get_field('company_business')); ?>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>役　 員</dt>
                    <dd>
                        <?php echo nl2br(get_field('company_officer')); ?>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>従業員数</dt>
                    <dd>
                        <p><?php the_field('company_employees') ?></p>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>設立年月日</dt>
                    <dd>
                        <p><?php the_field('company_established') ?></p>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>取 引 先</dt>
                    <dd>
                        <p>
                            <?php
                            $deal = get_field('company_deal');
                            if ($deal) {
                                $lines = explode("\n", $deal);
                                foreach ($lines as $line) {
                                    echo '<span>' . esc_html(trim($line)) . '</span>';
                                }
                            }
                            ?>
                        </p>
                        <br clear="all">
                        <p style="margin: 10px 0 0 0; font-size: 10px;">
                            (敬称略 順不同)</p>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>関連企業</dt>
                    <dd>
                        <div class="company-affiliated">
                            <?php
                            $max = 10;
                            for ($i = 1; $i <= $max; $i++):
                                $name = get_field("company_{$i}_name");
                                $link = get_field("company_{$i}_link");

                                if (!$name)
                                    continue;
                                ?>

                                <div class="company-item">
                                    <?php if ($link): ?>
                                        <a class="text-green" href="<?php echo esc_url($link); ?>" target="_blank">
                                            <?php echo esc_html($name); ?>
                                        </a>
                                    <?php else: ?>
                                        <span><?php echo esc_html($name); ?></span>
                                    <?php endif; ?>
                                </div>

                            <?php endfor; ?>
                        </div>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt>その他・資格等</dt>
                    <dd>
                        <p><?php the_field('company_skil') ?></p>
                    </dd>
                </dl>
                <dl class="clear">
                    <dt></dt>
                    <dd>
                        <?php
                        $max = 10; 
                        // 一つ目の要素には「｜」を付けないように
                        $first = true;

                        for ($i = 1; $i <= $max; $i++) {
                            $link = get_field("link_{$i}");
                            if (!$link)
                                continue;

                            $url = $link['url'];
                            $title = $link['title'];
                            // targetが無ければ　_self：同じタブで開く
                            $target = $link['target'] ?: '_self';

                            // 初めの一回目は値がfalseになるか表示されない　!trueだから
                            if (!$first) {
                                echo ' ｜ ';
                            }
                            $first = false;
                            ?>
                            <a class="text-green" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>">
                                <?php echo esc_html($title); ?>
                            </a>
                        <?php } ?>
                    </dd>
                </dl>
            </div>
            <br clear="all">
        </div>
    </div>
    <div class="link-block" id="link">
        <span class="setPoint" id="nss3"></span>
        <div class="link-inner">
            <div class="link-title">
                <p class="en"><span class="text-green">L</span>INK</p>
                <p class="ja">リンク</p>
            </div>
            <div class="link-content">
                <?php
                $max = 10;

                for ($i = 1; $i <= $max; $i++) {

                    $logo = get_field("link_{$i}_logo");
                    $link = get_field("link_{$i}_url");
                    $text = get_field("link_{$i}_text");

                    if (!$logo && !$link && !$text) {
                        continue;
                    }

                    $url    = $link['url'] ?? '';
                    $target = $link['target'] ?: '_self';
                    ?>
                    
                    <div class="link-item">
                        <?php if ($link && $url): ?>
                            <a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>">
                        <?php endif; ?>

                            <?php if ($logo): ?>
                                <?php echo wp_get_attachment_image($logo, 'full'); ?>
                            <?php endif; ?>

                        <?php if ($link && $url): ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($text): ?>
                            <p><?php echo nl2br(esc_html($text)); ?></p>
                        <?php endif; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="contact-block" id="contact">
        <span class="setPoint" id="nss3"></span>
        <div class="contact-inner">
            <div class="contact-title">
                <p class="en"><span class="text-green">C</span>ontact</p>
                <p class="ja">お問い合わせ</p>
            </div>
            <div class="contact-content">
                <div class="contact-item">
                    <div><img src="<?php echo get_template_directory_uri(); ?>./img/contact-mail.jpg" alt=""></div>
                    <div class="contact-cap">
                        <p>弊社へのお問い合わせはこちらのメールアドレスまたは、フォームにてご連絡下さい。</p>
                        <a href="mailto:info@nssx.co.jp">info@nssx.co.jp</a>
                    </div>
                </div>
                <div class="contact-btn">
                    <a href="<?php echo esc_url( home_url('/contact/')) ?>">フォームはこちら</a>
                </div>
            </div>
        </div>
    </div>







</main>








<?php get_footer(); ?>