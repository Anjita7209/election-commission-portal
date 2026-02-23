<?php include(__DIR__ . "/i18n.php"); ?>
<?php include(__DIR__ . "/assets.php"); ?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($current_lang); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo t("site_title"); ?></title>
<link rel="stylesheet" href="/election_portal/style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
<?php $current_page = basename($_SERVER["PHP_SELF"]); ?>

<div class="utility-bar">
    <div class="utility-inner">
        <a href="#">FAQ</a>
        <span>|</span>
        <a href="<?php echo htmlspecialchars($current_page); ?>?lang=ne"><?php echo t("lang_nepali"); ?></a>
        <span>|</span>
        <a href="<?php echo htmlspecialchars($current_page); ?>?lang=en"><?php echo t("lang_english"); ?></a>
    </div>
</div>

<header class="site-header">
    <div class="site-brand">
        <img src="<?php echo htmlspecialchars(asset_url("logo", "logo.png")); ?>" class="brand-logo-left" alt="Election Commission Logo">
        <div class="brand-text">
            <h1><?php echo t("org_name"); ?></h1>
            <p><?php echo t("org_location"); ?></p>
        </div>
        <img src="<?php echo htmlspecialchars(asset_url("logo_right", "logo.png")); ?>" class="brand-logo-right" alt="Election Commission Emblem">
    </div>

    <nav class="main-nav">
        <a href="index.php"><?php echo t("nav_home"); ?></a>
        <a href="about.php"><?php echo t("nav_about"); ?></a>
        <a href="news.php"><?php echo t("nav_news"); ?></a>
        <a href="contact.php"><?php echo t("nav_contact"); ?></a>
    </nav>

    <div class="latest-strip">
        <div class="latest-label"><?php echo t("latest_updates"); ?></div>
        <div class="latest-items">
            <marquee><?php echo t("ticker_text"); ?></marquee>
        </div>
    </div>
</header>
