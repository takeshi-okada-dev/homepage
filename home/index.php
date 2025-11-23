<!DOCTYPE html>
<html lang="ja">

<head>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/functions.php'); // 関数
	?>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/common_meta.php'); // 共通metaタグ類読み込み
	?>

    <title>岡田システム設計事務所</title>
    <meta name="description" content="岡田システム設計事務所のホームページ">
    <meta name="keywords" content="">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "",
        "url": ""
    }
    </script>

    <!-- SEO（TDKC） 終了 -->
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/common_css.php'); // 共通cssファイル読み込み
	?>
    <!-- ページ固有のCSSファイル開始-->
    <link rel="stylesheet" type="text/css"
        href="/home/assets/css/top/top.css?<?php echo date("ymd-His", filemtime($_SERVER['DOCUMENT_ROOT'] . "/home/assets/css/top/top.css")); ?>"
        media="all">
    <!-- ページ固有のCSSファイル終了-->

    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/head_end.php'); // 計測タグ類で使用可能
	?>
</head>

<body id="pagetop">
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/header.php'); // 共通ヘッダー
    ?>

    <main class="l-pagebody">

    </main>

    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/footer.php'); // 共通フッター
    ?>

    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/common_js.php'); // 共通jsファイル読み込み
    ?>
    <!-- ページ固有のJSファイル開始-->
    <script
        src="/home/assets/js/top/top.js?<?php echo date("ymd-His", filemtime($_SERVER['DOCUMENT_ROOT'] . "/home/assets/js/top/top.js")); ?>">
    </script>
    <!-- ページ固有のJSファイル終了-->

    <?php require($_SERVER['DOCUMENT_ROOT'] . '/home/include/body_end.php'); // 計測タグ類で使用可能
    ?>
</body>

</html>