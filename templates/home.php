<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>XKCD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .wrap { max-width: 720px; margin: 0 auto; padding: 24px; background: #fff; min-height: 100vh; box-sizing: border-box; }
        h1 { font-size: 24px; margin-bottom: 8px; }
        .meta { color: #666; margin-bottom: 16px; }
        img { max-width: 100%; height: auto; }
        .buttons { margin-top: 16px; display: flex; gap: 8px; flex-wrap: wrap; }
        .buttons a { padding: 8px 16px; background: #005f99; color: white; text-decoration: none; border-radius: 4px; }
        .buttons a.disabled { background: #ccc; pointer-events: none; }
        .error { background: #ffe0e0; border: 1px solid #ffaaaa; padding: 12px; margin-bottom: 12px; }
        footer { margin-top: 32px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>XKCD</h1>

        <?php if (!empty($error)): ?>
            <div class="error"> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($comic)): ?>
            <h2><?= htmlspecialchars($comic['safe_title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="meta">
                #<?= $comic['num'] ?> · <?= $comic['year'] ?>-<?= str_pad($comic['month'], 2, '0', STR_PAD_LEFT) ?>-<?= str_pad($comic['day'], 2, '0', STR_PAD_LEFT) ?>
            </div>
            <img src="<?= htmlspecialchars($comic['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($comic['alt'], ENT_QUOTES, 'UTF-8') ?>">
            <p><em><?= htmlspecialchars($comic['alt'], ENT_QUOTES, 'UTF-8') ?></em></p>

            <div class="buttons">
                <a href="?id=<?= $comic['num'] - 1 ?>" class="<?= $comic['num'] <= 1 ? 'disabled' : '' ?>">Anterior</a>
                <a href="?id=<?= $comic['num'] + 1 ?>" class="<?= $comic['num'] >= $latestNum ? 'disabled' : '' ?>">Siguiente</a>
                <a href="?random=1">Aleatorio</a>
                <a href="?">Último</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
