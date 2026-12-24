<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">
<html lang="<?= e($language->current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(t('nav.panes')) ?> | <?= e(t('site.name')) ?></title>
</head>

<frameset rows="50%,50%" border="8" bordercolor="#c8553d" frameborder="1" framespacing="8">
    <frameset cols="50%,50%" border="8" bordercolor="#2a6f97">
        <frame src="frame.php?c=novel"    name="pane1" bordercolor="#2a6f97">
        <frame src="frame.php?c=science"  name="pane2" bordercolor="#2a6f97">
    </frameset>
    <frameset cols="50%,50%" border="8" bordercolor="#3d8b37">
        <frame src="frame.php?c=children" name="pane3" bordercolor="#3d8b37">
        <frame src="frame.php?c=history"  name="pane4" bordercolor="#3d8b37">
    </frameset>

    <noframes>
        <body>
            <p><?= e(t('panes.noframes')) ?> <a href="index.php"><?= e(t('nav.home')) ?></a></p>
        </body>
    </noframes>
</frameset>
</html>
