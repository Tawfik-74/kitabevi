<section class="table-copy">
    <div class="table-wrap" tabindex="0" aria-label="<?= e(t('home.table_title')) ?>">
    <table class="book-table" border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col"><?= e(t('table.cover')) ?></th>
                <th scope="col"><?= e(t('table.title')) ?></th>
                <th scope="col"><?= e(t('table.author')) ?></th>
                <th scope="col"><?= e(t('table.category')) ?></th>
                <th scope="col"><?= e(t('table.old_price')) ?></th>
                <th scope="col"><?= e(t('table.price')) ?></th>
                <th scope="col"><?= e(t('table.publisher')) ?></th>
                <th scope="col"><?= e(t('table.date')) ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr height="110">
                <td valign="bottom" class="num"><?= (int) $book['id'] ?></td>
                <td valign="bottom"><img src="<?= e($book['cover']) ?>" alt="" width="56" height="84" loading="lazy"></td>
                <td valign="bottom"><b><a class="title-link" href="book.php?id=<?= (int) $book['id'] ?>"><?= e($book['title']) ?></a></b></td>
                <td valign="bottom"><i><a href="<?= e($book['author_link']) ?>" target="_blank" rel="noopener"><?= e($book['author']) ?></a></i></td>
                <td valign="bottom"><u><?= e(t('cat.' . $book['category'])) ?></u></td>
                <td valign="bottom" nowrap><?php if ($book['old_price'] !== null): ?><s><?= money($book['old_price']) ?></s><?php else: ?><span class="muted">—</span><?php endif; ?></td>
                <td valign="bottom" nowrap><b class="price"><?= money($book['price']) ?></b></td>
                <td valign="bottom"><span style="text-decoration: overline;"><?= e($book['publisher']) ?></span></td>
                <td valign="bottom" nowrap><?= e(show_date($book['publish_date'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<section class="hero">
    <p class="eyebrow"><?= e(t('home.eyebrow')) ?></p>
    <h2><?= e(t('home.title')) ?></h2>
    <hr>

    <p class="big-text"><font size="7" face="Playfair Display, Georgia, serif" color="#1C1917"><?= e(t('home.big')) ?></font></p>

    <p class="spaces-demo">
        <?= e(t('home.word1')) ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= e(t('home.word2')) ?><?= spaces(12) ?><?= e(t('home.word3')) ?>
    </p>

    <p class="small-note"><font size="1"><?= e(t('home.small')) ?></font></p>

    <nav class="jump-links" aria-label="<?= e(t('home.jump')) ?>">
        <a href="#books"><?= icon('down', 16) ?> <?= e(t('home.jump_table')) ?></a>
        <a href="#shelf"><?= icon('down', 16) ?> <?= e(t('home.jump_shelf')) ?></a>
        <a href="#corner"><?= icon('down', 16) ?> <?= e(t('home.jump_iframe')) ?></a>
        <a href="#bottom"><?= icon('down', 16) ?> <?= e(t('home.jump_bottom')) ?></a>
    </nav>
</section>



<section aria-labelledby="slider-title">
    <h3 id="slider-title"><?= e(t('home.slider_title')) ?></h3>
    <p class="hint"><?= e(t('home.slider_hint')) ?></p>
    <marquee class="image-slider" behavior="alternate" direction="left" scrollamount="3"
             onmouseover="this.stop();" onmouseout="this.start();">
        <?php foreach ($books as $book): ?>
            <a href="book.php?id=<?= (int) $book['id'] ?>" title="<?= e($book['title']) ?>"><img src="<?= e($book['cover']) ?>" alt="<?= e($book['title']) ?>" width="110" height="165"></a>
        <?php endforeach; ?>
    </marquee>
</section>

<section aria-labelledby="books">
    <h3 id="books"><?= e(t('home.table_title')) ?></h3>
    <p class="hint"><?= e(t('home.table_hint')) ?></p>

    <div class="table-wrap" tabindex="0" aria-label="<?= e(t('home.table_title')) ?>">
    <table class="book-table" border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col"><?= e(t('table.cover')) ?></th>
                <th scope="col"><?= e(t('table.title')) ?></th>
                <th scope="col"><?= e(t('table.author')) ?></th>
                <th scope="col"><?= e(t('table.category')) ?></th>
                <th scope="col"><?= e(t('table.old_price')) ?></th>
                <th scope="col"><?= e(t('table.price')) ?></th>
                <th scope="col"><?= e(t('table.publisher')) ?></th>
                <th scope="col"><?= e(t('table.date')) ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr height="110">
                <td valign="bottom" class="num"><?= (int) $book['id'] ?></td>
                <td valign="bottom"><img src="<?= e($book['cover']) ?>" alt="" width="56" height="84" loading="lazy"></td>
                <td valign="bottom"><b><a class="title-link" href="book.php?id=<?= (int) $book['id'] ?>"><?= e($book['title']) ?></a></b></td>
                <td valign="bottom"><i><a href="<?= e($book['author_link']) ?>" target="_blank" rel="noopener"><?= e($book['author']) ?></a></i></td>
                <td valign="bottom"><u><?= e(t('cat.' . $book['category'])) ?></u></td>
                <td valign="bottom" nowrap><?php if ($book['old_price'] !== null): ?><s><?= money($book['old_price']) ?></s><?php else: ?><span class="muted">—</span><?php endif; ?></td>
                <td valign="bottom" nowrap><b class="price"><?= money($book['price']) ?></b></td>
                <td valign="bottom"><span style="text-decoration: overline;"><?= e($book['publisher']) ?></span></td>
                <td valign="bottom" nowrap><?= e(show_date($book['publish_date'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <ul class="legend">
        <li><b><?= e(t('legend.bold')) ?></b></li>
        <li><i><?= e(t('legend.italic')) ?></i></li>
        <li><u><?= e(t('legend.underline')) ?></u></li>
        <li><s><?= e(t('legend.strike')) ?></s></li>
        <li><span style="text-decoration: overline;"><?= e(t('legend.overline')) ?></span></li>
        <li><?= e(t('legend.bottom')) ?></li>
    </ul>
</section>

<section aria-labelledby="shelf">
    <h3 id="shelf"><?= e(t('home.shelf_title')) ?></h3>
    <p class="hint"><?= e(t('home.shelf_hint')) ?></p>

    <div class="shelf-wrap">
        <img src="assets/images/shelf.svg" alt="<?= e(t('home.shelf_title')) ?>" usemap="#shelfmap" width="480" height="304" data-map-width="480">
        <map name="shelfmap">
            <area shape="rect"   coords="32,32,320,88"    href="category.php?c=novel"    alt="<?= e(t('cat.novel')) ?>"    title="<?= e(t('cat.novel')) ?>">
            <area shape="rect"   coords="32,100,320,156"  href="category.php?c=science"  alt="<?= e(t('cat.science')) ?>"  title="<?= e(t('cat.science')) ?>">
            <area shape="rect"   coords="32,168,320,224"  href="category.php?c=children" alt="<?= e(t('cat.children')) ?>" title="<?= e(t('cat.children')) ?>">
            <area shape="rect"   coords="32,236,320,292"  href="category.php?c=history"  alt="<?= e(t('cat.history')) ?>"  title="<?= e(t('cat.history')) ?>">
            <area shape="circle" coords="400,88,44"       href="panes.php"               alt="<?= e(t('nav.panes')) ?>"    title="<?= e(t('nav.panes')) ?>">
            <area shape="poly"   coords="360,288,400,176,440,288" href="contact.php"     alt="<?= e(t('nav.contact')) ?>"  title="<?= e(t('nav.contact')) ?>">
        </map>
    </div>
</section>

<section aria-labelledby="corner">
    <h3 id="corner"><?= e(t('home.iframe_title')) ?></h3>
    <iframe class="colored-iframe" src="frame.php?c=children" width="100%" height="300" loading="lazy"
            title="<?= e(t('home.iframe_title')) ?>"></iframe>
</section>

<p class="back-top"><a href="#top"><?= icon('up', 16) ?> <?= e(t('footer.top')) ?></a></p>
