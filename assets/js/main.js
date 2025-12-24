console.log('main.js 読み込まれてる');

// -------------------------------------------
// ハンバーガーメニュー
// -------------------------------------------

document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.querySelector('.hamburger');
    const nav = document.querySelector('.head-navigation');

    if (!hamburger || !nav) return;

    hamburger.addEventListener('click', function () {
        hamburger.classList.toggle('is-open');
        nav.classList.toggle('is-open');
    });
    // 画面幅が760px以下の時だけ表示
    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            hamburger.classList.remove('is-open');
            nav.classList.remove('is-open');
        }
    });
});


// -------------------------------------------
// page-contact.php
// -------------------------------------------

// document.addEventListener('DOMContentLoaded', function () {
//         const confirmBtn  = document.getElementById('confirmBtn');
//         const backBtn     = document.getElementById('backBtn');
//         const confirmArea = document.querySelector('.confirm-area');

//         if (!confirmBtn || !confirmArea) return;

//         //確認ボタン
//         confirmBtn.addEventListener('click', function () {
//             confirmArea.style.display = 'block';
//             confirmBtn.style.display  = 'none';

//             //入力欄を編集不可にする
//             document.querySelectorAll('.wpcf7-form input, .wpcf7-form textarea').forEach(el => {
//                 el.readOnly = true;
//             });
//         });

//         //戻るボタン
//         backBtn.addEventListener('click', function () {
//             confirmArea.style.display = 'none';
//             confirmBtn.style.display  = 'inline-block';

//             document.querySelectorAll('.wpcf7-form input, .wpcf7-form textarea').forEach(el => {
//                 el.readOnly = false;
//             });
//         });
//     });

//     document.addEventListener('wpcf7mailsent', function (event) {
//         window.location.href = '<?php echo esc_url(home_url('/thanks/')); ?>';
//     }, false);



document.addEventListener('DOMContentLoaded', function () {
    const confirmBtn  = document.getElementById('confirmBtn');
    const backBtn     = document.getElementById('backBtn');
    const confirmArea = document.querySelector('.confirm-area');

    if (!confirmBtn || !confirmArea) return;

    // 確認ボタン
    confirmBtn.addEventListener('click', function () {
        confirmArea.style.display = 'block';
        confirmBtn.style.display  = 'none';

        document.querySelectorAll('.wpcf7-form input, .wpcf7-form textarea').forEach(el => {
            el.readOnly = true;
        });
    });

    // 戻るボタン
    backBtn.addEventListener('click', function () {
        confirmArea.style.display = 'none';
        confirmBtn.style.display  = 'inline-block';

        document.querySelectorAll('.wpcf7-form input, .wpcf7-form textarea').forEach(el => {
            el.readOnly = false;
        });
    });
});

// 送信完了後
document.addEventListener('wpcf7mailsent', function () {
    if (typeof mythemeData !== 'undefined') {
        window.location.href = mythemeData.thanksUrl;
    }
}, false);


