<?php

namespace app\models;

use Yii;

class CommentStorage
{
    private string $postFile;
    private string $commentsFile;

    public function __construct(?string $postFile = null, ?string $commentsFile = null)
    {
        $this->postFile = $postFile ?? Yii::getAlias('@app/data/post.json');
        $this->commentsFile = $commentsFile ?? Yii::getAlias('@app/data/comments.json');
    }

    public function getPost(): array
    {
        if (!is_file($this->postFile)) {
            return [
                'id' => 1,
                'title' => 'Допис блогу не знайдено',
                'author' => 'Система',
                'published_at' => date('Y-m-d'),
                'content' => 'Файл data/post.json відсутній або порожній.',
            ];
        }

        $raw = @file_get_contents($this->postFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [
                'id' => 1,
                'title' => 'Помилка читання допису',
                'author' => 'Система',
                'published_at' => date('Y-m-d'),
                'content' => 'Файл data/post.json містить некоректний JSON.',
            ];
        }

        return $decoded;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function readComments(): array
    {
        if (!is_file($this->commentsFile)) {
            return [];
        }

        $fp = @fopen($this->commentsFile, 'r');
        if ($fp === false) {
            return [];
        }

        $raw = '';
        if (flock($fp, LOCK_SH)) {
            $raw = (string)stream_get_contents($fp);
            flock($fp, LOCK_UN);
        }
        fclose($fp);

        return $this->decodeComments($raw);
    }

    /**
     * @return array{record: array<string, mixed>, average_rating: float}|null
     */
    public function saveComment(int $postId, CommentForm $form, string $moderationStatus): ?array
    {
        $dir = dirname($this->commentsFile);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return null;
        }

        $fp = @fopen($this->commentsFile, 'c+');
        if ($fp === false) {
            return null;
        }

        if (!flock($fp, LOCK_EX)) {
            fclose($fp);
            return null;
        }

        rewind($fp);
        $raw = (string)stream_get_contents($fp);
        $comments = $this->decodeComments($raw);

        $record = [
            'id' => uniqid('cmt_', true),
            'post_id' => $postId,
            'author_name' => (string)$form->authorName,
            'text' => (string)$form->commentText,
            'rating' => $form->getNumericRating(),
            'moderation_status' => $moderationStatus,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $comments[] = $record;

        $json = json_encode($comments, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            flock($fp, LOCK_UN);
            fclose($fp);
            return null;
        }

        rewind($fp);
        ftruncate($fp, 0);
        $written = fwrite($fp, $json);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);

        if ($written === false) {
            return null;
        }

        return [
            'record' => $record,
            'average_rating' => self::calculateAverageRating($comments, $postId),
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $comments
     */
    public static function calculateAverageRating(array $comments, int $postId): float
    {
        $ratings = [];
        foreach ($comments as $item) {
            if (isset($item['post_id'], $item['rating']) && (int)$item['post_id'] === $postId) {
                $ratings[] = (int)$item['rating'];
            }
        }

        if (count($ratings) === 0) {
            return 0.0;
        }

        return round(array_sum($ratings) / count($ratings), 2);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function decodeComments(string $raw): array
    {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [];
        }

        return array_values($decoded);
    }
}
