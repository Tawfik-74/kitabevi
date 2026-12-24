<footer class="site-footer" id="bottom">
    <div class="footer-links">
        <a href="#top"><?= icon('up', 16) ?> <?= e(t('footer.top')) ?></a>
        <a href="contact.php"><?= icon('mail', 16) ?> <?= e(t('nav.contact')) ?></a>
        <a href="https://www.gutenberg.org" target="_blank" rel="noopener"><?= icon('external', 16) ?> <?= e(t('footer.free_books')) ?></a>
    </div>

    <p class="fine-print"><font size="1">© <?= date('Y') ?> <?= e(t('site.name')) ?> — <?= e(t('footer.rights')) ?> <?= e(t('footer.covers')) ?></font></p>
</footer>
