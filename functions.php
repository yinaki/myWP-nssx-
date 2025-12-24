<?php
// ブラウザから直接アクセスされないようにする（テーマやプラグインで初めに書く）
if ( ! defined( 'ABSPATH' ) ) exit;





// ------------------------------------------------------------
// 初期設定
// ------------------------------------------------------------

// titleタグをWPに管理させる。titleタグを書かなくてよくなる
// WPが出力するタグをhtml5の形で出す
// その後のは出力対象
function mytheme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', ['search-form','comment-form','comment-list','gallery','caption'] );
    // site logoの追加
    add_theme_support('custom-logo');
}
// テーマが読み込まれたときに、設定したテーマ機能を呼ぶ
add_action( 'after_setup_theme', 'mytheme_setup' );


// ------------------------------------------------------------
// CSS/JSの読み込む
// ------------------------------------------------------------

// wp_enqueue_style()    wp_enqueue_script()
// add_action(‘wp_enqueue_scripts’, ‘関数名’);呼び込むタイミング
// get_template_directory_uri()はテーマのURLを返す
// array()は先に読み込むCSSを設定する
// filemtime()は指定したファイルの最終更新時刻を返す関数
// ブラウザキャッシュが強制的に更新される
function mytheme_scripts() {
    // style.css
    wp_enqueue_style( 
        'mytheme-style', 
        get_stylesheet_uri() );

    // main.css
    wp_enqueue_style(
        'mytheme-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('mytheme-style'),
        filemtime( get_template_directory() . '/assets/css/main.css' )
    );

    // header.css
    wp_enqueue_style(
        'mytheme-header',
        get_template_directory_uri() . '/assets/css/header.css',
        array('mytheme-footer'),
        filemtime( get_template_directory() . '/assets/css/header.css' )
    );

    // footer.css
    wp_enqueue_style(
        'mytheme-footer',
        get_template_directory_uri() . '/assets/css/footer.css',
        array(),
        filemtime( get_template_directory() . '/assets/css/footer.css' )
    );
} 
// wp_enqueue_scriptsがCSS/JSの読み込みタイミング。mytheme_scripts()を実行
add_action( 'wp_enqueue_scripts', 'mytheme_scripts' );


function mytheme_enqueue_scripts() {

    wp_enqueue_script(
        'mytheme-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    //PHP → JSに値を渡す
    wp_localize_script(
        'mytheme-main',
        'mythemeData',
        array(
            'thanksUrl' => home_url('/thanks/')
        )
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');

// ------------------------------------------------------------
// セキュリティ
// ------------------------------------------------------------

// XML-RPC 無効化
add_filter('xmlrpc_enabled', '__return_false');

// 未ログインユーザーの REST API 制限
add_filter('rest_authentication_errors', function ($result) {
    if (!is_user_logged_in()) {
        return new WP_Error(
            'rest_forbidden',
            'REST API is restricted.',
            array('status' => 401)
        );
    }
    return $result;
});

// ブラウザキャッシュ
function add_cache_control_headers() {
    if (!is_admin()) {
        header('Cache-Control: public, max-age=31536000');
    }
}
add_action('send_headers', 'add_cache_control_headers');

// WordPress 絵文字機能無効化
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
// 不要なフィードリンクの削除
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'feed_links', 2);






// ------------------------------------------------------------
// メタタグの動的生成
// ------------------------------------------------------------

function add_meta_description() {
    if (is_front_page()) {
        $description = get_bloginfo('description');
    } elseif (is_singular()) {
        $description = get_the_excerpt();
    } else {
        $description = get_bloginfo('description');
    }

    if ($description) {
        echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($description)) . '">' . "\n";
    }
}
add_action('wp_head', 'add_meta_description');


// ------------------------------------------------------------
// OGP設定
// ------------------------------------------------------------
function add_ogp_tags() {
    if (is_front_page()) {
        $title       = get_bloginfo('name');
        $description = get_bloginfo('description');
        $url         = home_url('/');
        $image       = get_theme_file_uri('/img/ogp.jpg');
    } elseif (is_singular()) {
        global $post;
        $title       = get_the_title();
        $description = get_the_excerpt();
        $url         = get_permalink();
        // アイキャッチがあり→設定画像　　なし→デフォルトOGP画像　投稿ごとにOGP画像を切り替えられる
        $image       = has_post_thumbnail()
            ? get_the_post_thumbnail_url($post->ID, 'full')
            : get_theme_file_uri('/img/ogp.jpg');
    } else {
        return;
    }

    // OGPタグ出力
    ?>
    <meta property="og:title" content       ="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content ="<?php echo esc_attr(wp_strip_all_tags($description)); ?>">
    <meta property="og:type" content        ="<?php echo is_front_page() ? 'website' : 'article'; ?>">
    <meta property="og:url" content         ="<?php echo esc_url($url); ?>">
    <meta property="og:image" content       ="<?php echo esc_url($image); ?>">
    <meta property="og:site_name" content   ="<?php bloginfo('name'); ?>">
    <meta name    ="twitter:card" content   ="summary_large_image">
    <?php
}
add_action('wp_head', 'add_ogp_tags');



// ------------------------------------------------------------
// メニュー
// ------------------------------------------------------------
function mytheme_register_menus() {
    register_nav_menus(array(
        'global'=> 'グローバルナビ',
    ));
}
add_action('after_setup_theme','mytheme_register_menus');
class DL_Walker_Nav_Menu extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        if ($depth === 0) {
            $output .= '<dl class="navi">';
            $output .= '<dt class="navi-title">';
            $output .= '<a href="' . esc_url($item->url) . '">';
            $output .= esc_html($item->title);
            $output .= '</a>';
            $output .= '</dt>';
            $this->in_dl = true;
        }

        if ($depth === 1) {
            $output .= '<dd class="navi-item">';
            $output .= '<a href="' . esc_url($item->url) . '">';
            $output .= esc_html($item->title);
            $output .= '</a>';
            $output .= '</dd>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</dl>';
        }
    }
}




// ------------------------------------------------------------
// カスタム投稿「実績」の追加
// ------------------------------------------------------------
function mytheme_register_post_type() {
    register_post_type(
        'works',
        array(
            'label'         => 'Works',
            'public'        => true,
            'has_archive'   => true,
            'menu_position' => 5,
            'supports'      => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
            ),
            'rewrite'  => array(
            'slug'     => 'works'
            ),
        )
    );
}
add_action('init', 'mytheme_register_post_type');



// ------------------------------------------------------------
// works-category  
// ------------------------------------------------------------

// メニューにカテゴリー追加の項目を追加できる（カテゴリー設定ができる）:タクソノミー
// 「works-category」のURLルールが生まれる
function mytheme_register_taxonomy() {
    register_taxonomy(
        'works_category',
        'works',
        array(
            'label'        => '実績カテゴリー',
            'hierarchical' => true, // trueはカテゴリー falseはタグ
            'public'       => true,
            'rewrite'      => array(
            'slug'         => 'works-category'
            ),
        )
    );
}
add_action('init', 'mytheme_register_taxonomy');

// サムネイルの有効化
add_theme_support('post-thumbnails');

add_image_size('works-thumb', 300, 200, true);




// ------------------------------------------------------------
// sidebar  管理画面のウィジェットに「実績サイドバー」エリアを追加
// ------------------------------------------------------------
function mytheme_widgets_init() {
    // register_sidebar：WPに、ここにウィジェットが置けると示す
    register_sidebar(array(
        'name'          => '実績サイドバー',
        'id'            => 'sidebar-works',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',

    ));
}
add_action('widgets_init', 'mytheme_widgets_init');




// ----------------------------------------------
// archive-works  ACFを用い管理画面で表示制限
// ----------------------------------------------

// 投稿内容を取得して$queryとして値を受け取る（投稿取得クエリ：定型文のようなもの）
function mytheme_filter_works_archive($query) {

    if (
        // 管理画面では実行しない
        !is_admin() &&
        // メインクエリのみに適用　　WP_Query get_postsには影響しない　関係ない場所に適用しないために設定
        $query->is_main_query() &&
        // 一覧ページのみ適用させる
        is_post_type_archive('works')
    ) {
        $query->set('posts_per_page', 6);

        // クエリ書き換え
        // meta_quey：カスタムフィールドで絞り込みするための条件
        $query->set('meta_query', array(
            array(
                'key'     => 'show_in_works',
                'value'   => '表示する',
                // 「=」よりLIKEに設定しておく方が安全
                'compare' => 'LIKE',
            ),
        ));
    }
}
// フックを登録
// pre_get_posts：WPがこれから投稿をDBから取得する直前に呼ぶフック設定
add_action('pre_get_posts', 'mytheme_filter_works_archive');





// ------------------------------------------------------
// works_category   カテゴリー別ページの1ページ6投稿表示制限
// ------------------------------------------------------
function mytheme_works_category_posts_per_page($query) {

    if (is_admin()) {
        return;
    }
    if (!$query->is_main_query()) {
        return;
    }
    // worksのカテゴリ別ページかどうか判定
    if (is_tax('works_category')) {
        $query->set('posts_per_page', 6);
    }
}
add_action('pre_get_posts', 'mytheme_works_category_posts_per_page');





