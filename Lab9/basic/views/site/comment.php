<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var array $post */
/** @var app\models\CommentForm $model */
/** @var ?string $saveError */

$this->title = 'Допис блогу та відгуки';
$this->registerCss("
    .blog-wrap { max-width: 760px; margin: 24px auto; }
    .post-box, .form-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05); }
    .post-meta { color: #64748b; font-size: 0.9rem; margin-bottom: 14px; }
    .star-rating { display: inline-flex; flex-direction: row-reverse; gap: 6px; margin-top: 4px; }
    .star-rating input { display: none; }
    .star-rating label { font-size: 2rem; line-height: 1; color: #cbd5e1; cursor: pointer; transition: color 0.15s; margin: 0; }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label { color: #f59e0b; }
    .help-block { color: #dc2626; font-size: 0.875rem; margin-top: 4px; }
");
?>

<div class="blog-wrap">
    <article class="post-box">
        <h1><?= Html::encode($post['title'] ?? '') ?></h1>
        <div class="post-meta">
            Автор: <?= Html::encode($post['author'] ?? '') ?> | Дата: <?= Html::encode($post['published_at'] ?? '') ?>
        </div>
        <p><?= nl2br(Html::encode($post['content'] ?? '')) ?></p>
    </article>

    <section class="form-box">
        <h2>Залишити відгук</h2>

        <?php if ($saveError !== null): ?>
            <div class="alert alert-danger"><?= Html::encode($saveError) ?></div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'authorName')->textInput(['class' => 'form-control', 'placeholder' => 'Від 2 до 50 символів']) ?>

            <?= $form->field($model, 'rating')->radioList(
                [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'],
                [
                    'class' => 'star-rating',
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $id = 'rating-star-' . $value;
                        $checkedAttr = $checked ? 'checked' : '';
                        return "<input type=\"radio\" id=\"{$id}\" name=\"{$name}\" value=\"{$value}\" {$checkedAttr}>"
                            . "<label for=\"{$id}\" title=\"{$value} із 5\">&#9733;</label>";
                    },
                ]
            ) ?>

            <?= $form->field($model, 'commentText')->textarea(['rows' => 4, 'class' => 'form-control', 'placeholder' => 'Від 10 до 1000 символів']) ?>

            <div class="form-group mt-3">
                <?= Html::submitButton('Надіслати відгук', ['class' => 'btn btn-primary']) ?>
            </div>

        <?php ActiveForm::end(); ?>
    </section>
</div>
