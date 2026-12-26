<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $post */
/** @var array $record */
/** @var string $ratingCategory */
/** @var float $averageRating */
/** @var array $moderation */

$this->title = 'Результат обробки відгуку';
$rating = (int)$record['rating'];
$stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
$isPending = $moderation['status'] === 'pending_review';
?>

<div style="max-width: 720px; margin: 24px auto;">
    <div class="alert alert-success">
        <strong>Відгук успішно збережено!</strong> (ID: <?= Html::encode($record['id']) ?>)
    </div>

    <div class="card p-4 shadow-sm">
        <h3>Допис: <?= Html::encode($post['title'] ?? '') ?></h3>
        <hr>

        <p><strong>Автор відгуку:</strong> <?= Html::encode($record['author_name']) ?></p>
        <p>
            <strong>Оцінка:</strong>
            <span style="color: #f59e0b; font-size: 1.3rem;"><?= Html::encode($stars) ?></span>
            (<?= $rating ?> / 5)
        </p>
        <p><strong>Категорія оцінки:</strong> <?= Html::encode($ratingCategory) ?></p>
        <p><strong>Середня оцінка допису:</strong> <?= Html::encode((string)$averageRating) ?> / 5</p>
        <p><strong>Текст відгуку:</strong><br><?= nl2br(Html::encode($record['text'])) ?></p>
        <p><strong>Дата й час створення:</strong> <?= Html::encode($record['created_at']) ?></p>

        <div class="alert <?= $isPending ? 'alert-warning' : 'alert-info' ?> mt-3">
            <strong>Статус попередньої модерації:</strong> <code><?= Html::encode($moderation['status']) ?></code><br>
            <?= Html::encode($moderation['message']) ?>
        </div>

        <div class="mt-2">
            <?= Html::a('← Написати ще один відгук', ['site/comment'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>
