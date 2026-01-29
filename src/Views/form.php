<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/stylesViews.css">
    <title>Review</title>
</head>

<body>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $message): ?>
                        <li><?= htmlspecialchars($message) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/index.php?id=<?= htmlspecialchars($_GET['id']) ?>">

        <p class="text"><strong>Оцените качество обслуживания:</strong></p>

        <div class="rating">
            <?php for ($i = 5; $i >= 1; $i--) { ?>
                <input type="radio"
                    id="star<?= $i ?>"
                    name="assessment"
                    value="<?= $i ?>">
                <label for="star<?= $i ?>">★</label>
            <?php } ?>
        </div>

        <p class="text"><strong>При желании оставьте комментарий:</strong></p>

        <textarea
            name="comment"
            placeholder="Ваш комментарий..."><?= htmlspecialchars($old['comment'] ?? '') ?></textarea>

        <br><br>

        <button type="submit">Отправить</button>
    </form>

</body>

</html>