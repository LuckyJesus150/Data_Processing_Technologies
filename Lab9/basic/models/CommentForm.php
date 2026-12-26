<?php

namespace app\models;

use yii\base\Model;

class CommentForm extends Model
{
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_PRELIMINARY_PASSED = 'preliminary_check_passed';

    public $authorName;
    public $rating;
    public $commentText;

    /** @var string[] */
    private array $prohibitedWords = [
        'спам',
        'реклама',
        'шахрайство',
        'казино',
        'купити дешево',
        'заборонене слово',
    ];

    public function rules()
    {
        return [
            [['authorName', 'commentText'], 'trim'],
            [['authorName', 'rating', 'commentText'], 'required', 'message' => 'Поле «{attribute}» є обов’язковим.'],
            ['authorName', 'string', 'min' => 2, 'max' => 50,
                'tooShort' => 'Ім’я автора повинно містити щонайменше 2 символи.',
                'tooLong' => 'Ім’я автора не може перевищувати 50 символів.',
            ],
            ['rating', 'integer', 'min' => 1, 'max' => 5,
                'message' => 'Оцінка має бути цілим числом від 1 до 5.',
                'tooSmall' => 'Мінімальна оцінка — 1 зірка.',
                'tooBig' => 'Максимальна оцінка — 5 зірок.',
            ],
            ['commentText', 'string', 'min' => 10, 'max' => 1000,
                'tooShort' => 'Текст відгуку повинен містити щонайменше 10 символів.',
                'tooLong' => 'Текст відгуку не може перевищувати 1000 символів.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'authorName' => 'Ім’я автора',
            'rating' => 'Оцінка допису (1–5 зірок)',
            'commentText' => 'Текст відгуку',
        ];
    }

    public function getNumericRating(): int
    {
        return (int)$this->rating;
    }

    public function getRatingCategory(): string
    {
        $numericRating = $this->getNumericRating();

        if ($numericRating <= 2) {
            return 'низька';
        }
        if ($numericRating === 3) {
            return 'середня';
        }

        return 'висока';
    }

    /**
     * @return array{status: string, message: string, matched_words: string[]}
     */
    public function moderateText(): array
    {
        $text = (string)$this->commentText;
        $matched = [];

        foreach ($this->prohibitedWords as $word) {
            if (mb_stripos($text, $word, 0, 'UTF-8') !== false) {
                $matched[] = $word;
            }
        }

        if (!empty($matched)) {
            return [
                'status' => self::STATUS_PENDING_REVIEW,
                'message' => 'Відгук потребує додаткової перевірки модератором через наявність потенційно небажаних слів.',
                'matched_words' => $matched,
            ];
        }

        return [
            'status' => self::STATUS_PRELIMINARY_PASSED,
            'message' => 'Відгук пройшов попередню автоматизовану перевірку. Зверніть увагу: це не означає остаточного схвалення до публікації.',
            'matched_words' => [],
        ];
    }
}
