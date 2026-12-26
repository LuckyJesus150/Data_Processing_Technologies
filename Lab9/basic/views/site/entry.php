<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\EntryForm $model */

$this->title = 'Реєстрація контактних даних';
$this->registerCss("
    .custom-card { max-width: 520px; margin: 32px auto; padding: 28px; border-radius: 14px; background: #ffffff; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0; }
    .custom-card h1 { font-size: 1.6rem; margin-bottom: 8px; color: #0f172a; }
    .custom-card p.subtitle { color: #64748b; margin-bottom: 20px; }
    .custom-card .form-group { margin-bottom: 16px; }
    .custom-card .help-block { color: #dc2626; font-size: 0.875rem; margin-top: 4px; }
    .custom-btn { width: 100%; padding: 10px 16px; border-radius: 8px; font-weight: 600; background: #2563eb; border: none; color: #fff; }
    .custom-btn:hover { background: #1d4ed8; }
");
?>

<div class="custom-card">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="subtitle">Заповніть форму нижче, щоб передати контактну інформацію.</p>

    <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'name')->textInput(['class' => 'form-control', 'placeholder' => 'Введіть ваше ім’я']) ?>
        <?= $form->field($model, 'email')->input('email', ['class' => 'form-control', 'placeholder' => 'example@domain.com']) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Надіслати дані', ['class' => 'btn custom-btn']) ?>
        </div>

    <?php ActiveForm::end(); ?>
</div>
