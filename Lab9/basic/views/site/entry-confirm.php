<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EntryForm $model */

$this->title = 'Підтвердження даних';
$this->registerCss("
    .confirm-card { max-width: 520px; margin: 32px auto; padding: 28px; border-radius: 14px; background: #f8fafc; border: 1px solid #cbd5e1; }
    .confirm-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; background: #dcfce7; color: #166534; font-weight: 600; font-size: 0.85rem; margin-bottom: 12px; }
    .confirm-list { list-style: none; padding: 0; margin: 16px 0 24px; }
    .confirm-list li { padding: 10px 14px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; }
");
?>

<div class="confirm-card">
    <span class="confirm-badge">Дані успішно перевірено</span>
    <h2>Ви вказали наступну інформацію:</h2>

    <ul class="confirm-list">
        <li><strong>Ім’я:</strong> <?= Html::encode($model->name) ?></li>
        <li><strong>Адреса електронної пошти:</strong> <?= Html::encode($model->email) ?></li>
    </ul>

    <?= Html::a('← Повернутися до форми', ['site/entry'], ['class' => 'btn btn-outline-primary']) ?>
</div>
