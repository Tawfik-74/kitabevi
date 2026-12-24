<header class="site-header" id="top">

    <div class="header-top">
        <a class="brand" href="index.php" aria-label="<?= e(t('site.name')) ?> — <?= e(t('nav.home')) ?>">
            <img src="assets/images/logo.svg" alt="" width="52" height="52">
            <span class="brand-text">
                <h1><?= e(t('site.name')) ?></h1>
                <span class="slogan"><?= e(t('site.slogan')) ?></span>
            </span>
        </a>

        <div class="header-tools">
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false"
                    data-label-dark="<?= e(t('theme.to_dark')) ?>" data-label-light="<?= e(t('theme.to_light')) ?>"
                    aria-label="<?= e(t('theme.to_dark')) ?>" title="<?= e(t('theme.to_dark')) ?>">
                <span class="theme-icon theme-icon-moon"><?= icon('moon') ?></span>
                <span class="theme-icon theme-icon-sun"><?= icon('sun') ?></span>
            </button>

            <nav class="lang-switch" aria-label="<?= e(t('a11y.language')) ?>">
                <?php foreach ($language->supported() as $code): ?>
                    <a href="<?= e(lang_url($code)) ?>" lang="<?= e($code) ?>"
                       class="<?= $code === $language->current() ? 'active' : '' ?>"
                       <?= $code === $language->current() ? 'aria-current="true"' : '' ?>><?= strtoupper($code) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>

    <hr class="title-line">

    <nav class="top-nav" aria-label="<?= e(t('a11y.main_menu')) ?>">
        <a href="index.php" class="<?= active('home', $active ?? '') ?>"><?= icon('home') ?><?= e(t('nav.home')) ?></a>
        <a href="index.php#books"><?= icon('book') ?><?= e(t('nav.books')) ?></a>
        <a href="book.php" class="<?= active('book', $active ?? '') ?>"><?= icon('info') ?><?= e(t('nav.book_detail')) ?></a>
        <a href="panes.php"><?= icon('grid') ?><?= e(t('nav.panes')) ?></a>
        <a href="contact.php" class="<?= active('contact', $active ?? '') ?>"><?= icon('mail') ?><?= e(t('nav.contact')) ?></a>
        <span class="nav-spacer"></span>
        <?php if ($auth->isAdmin()): ?>
            <a href="admin.php" class="nav-cta <?= active('admin', $active ?? '') ?>"><?= icon('settings') ?><?= e(t('nav.admin')) ?></a>
        <?php endif; ?>
        <?php if ($auth->check()): ?>
            <a href="dashboard.php" class="<?= active('dashboard', $active ?? '') ?>"><?= icon('user') ?><?= e(t('nav.dashboard')) ?></a>
            <a href="logout.php"><?= icon('logout') ?><?= e(t('nav.logout')) ?></a>
        <?php else: ?>
            <a href="login.php" class="<?= active('login', $active ?? '') ?>"><?= icon('login') ?><?= e(t('nav.login')) ?></a>
            <a href="register.php" class="nav-cta <?= active('register', $active ?? '') ?>"><?= icon('user-plus') ?><?= e(t('nav.register')) ?></a>
        <?php endif; ?>
    </nav>

    <marquee class="news" behavior="scroll" direction="left" scrollamount="5"
             onmouseover="this.stop();" onmouseout="this.start();">
        <?= e(t('news.1')) ?> <span class="dot">•</span> <?= e(t('news.2')) ?> <span class="dot">•</span> <?= e(t('news.3')) ?>
    </marquee>

</header>
