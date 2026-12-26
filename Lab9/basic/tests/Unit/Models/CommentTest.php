<?php

namespace tests\unit\models;

use app\models\CommentForm;
use app\models\CommentStorage;
use yii\helpers\Html;

class CommentTest extends \Codeception\Test\Unit
{
    private string $tempCommentsFile;
    private string $tempPostFile;

    protected function _before(): void
    {
        $prefix = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'yii2_lab9_' . uniqid('', true);
        $this->tempCommentsFile = $prefix . '_comments.json';
        $this->tempPostFile = $prefix . '_post.json';

        file_put_contents($this->tempPostFile, json_encode([
            'id' => 1,
            'title' => 'Тестовий допис',
            'author' => 'Автор',
            'published_at' => '2026-12-26',
            'content' => 'Вміст тестового допису',
        ], JSON_UNESCAPED_UNICODE));
    }

    protected function _after(): void
    {
        if (is_file($this->tempCommentsFile)) {
            @unlink($this->tempCommentsFile);
        }
        if (is_file($this->tempPostFile)) {
            @unlink($this->tempPostFile);
        }
    }

    public function testValidFiveStarComment(): void
    {
        $model = new CommentForm();
        $model->authorName = 'Олександр';
        $model->rating = '5';
        $model->commentText = 'Дуже змістовна та корисна стаття про Yii2.';

        $this->assertTrue($model->validate());
        $this->assertSame(5, $model->getNumericRating());
        $this->assertSame('висока', $model->getRatingCategory());
    }

    public function testEmptyFormFailsValidation(): void
    {
        $model = new CommentForm();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('authorName', $model->errors);
        $this->assertArrayHasKey('rating', $model->errors);
        $this->assertArrayHasKey('commentText', $model->errors);
    }

    public function testOutOfRangeRatingFails(): void
    {
        $model = new CommentForm();
        $model->authorName = 'Іван';
        $model->commentText = 'Коректний текст достатньої довжини.';

        $model->rating = 0;
        $this->assertFalse($model->validate(['rating']));

        $model->rating = 6;
        $this->assertFalse($model->validate(['rating']));
    }

    public function testShortTextFailsValidation(): void
    {
        $model = new CommentForm();
        $model->authorName = 'Марія';
        $model->rating = 4;
        $model->commentText = 'Коротко';

        $this->assertFalse($model->validate(['commentText']));
    }

    public function testModerationDetectsProhibitedWordCaseInsensitive(): void
    {
        $model = new CommentForm();
        $model->commentText = 'Це тестовий відгук, що містить СпАм у тексті.';

        $result = $model->moderateText();

        $this->assertSame(CommentForm::STATUS_PENDING_REVIEW, $result['status']);
        $this->assertContains('спам', $result['matched_words']);
    }

    public function testModerationPassesCleanText(): void
    {
        $model = new CommentForm();
        $model->commentText = 'Гарне пояснення структури MVC у фреймворку Yii2.';

        $result = $model->moderateText();

        $this->assertSame(CommentForm::STATUS_PRELIMINARY_PASSED, $result['status']);
        $this->assertEmpty($result['matched_words']);
    }

    public function testRatingCategories(): void
    {
        $model = new CommentForm();

        $model->rating = 2;
        $this->assertSame('низька', $model->getRatingCategory());

        $model->rating = 3;
        $this->assertSame('середня', $model->getRatingCategory());

        $model->rating = 4;
        $this->assertSame('висока', $model->getRatingCategory());
    }

    public function testJsonStorageUkrainianSymbolsAndAverageRating(): void
    {
        $storage = new CommentStorage($this->tempPostFile, $this->tempCommentsFile);

        $first = new CommentForm();
        $first->authorName = 'Євгенія';
        $first->rating = 5;
        $first->commentText = 'Чудова стаття з прикладами українською мовою!';
        $res1 = $storage->saveComment(1, $first, CommentForm::STATUS_PRELIMINARY_PASSED);

        $second = new CommentForm();
        $second->authorName = 'Дмитро';
        $second->rating = 3;
        $second->commentText = 'Матеріал зрозумілий, але хотілося б більше прикладів.';
        $res2 = $storage->saveComment(1, $second, CommentForm::STATUS_PRELIMINARY_PASSED);

        $this->assertNotNull($res1);
        $this->assertNotNull($res2);
        $this->assertSame(4.0, $res2['average_rating']);

        $rawFile = (string)file_get_contents($this->tempCommentsFile);
        $this->assertStringContainsString('Євгенія', $rawFile);

        $all = $storage->readComments();
        $this->assertCount(2, $all);
        $this->assertSame('Євгенія', $all[0]['author_name']);
    }

    public function testMissingAndCorruptedJsonHandledGracefully(): void
    {
        $storage = new CommentStorage($this->tempPostFile, $this->tempCommentsFile);

        $this->assertSame([], $storage->readComments());

        file_put_contents($this->tempCommentsFile, '{broken json content');
        $this->assertSame([], $storage->readComments());
    }

    public function testHtmlSpecialCharsEscaping(): void
    {
        $unsafe = '<script>alert("XSS")</script>';
        $encoded = Html::encode($unsafe);

        $this->assertSame('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', $encoded);
    }
}
