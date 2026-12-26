<?php

namespace app\models;

use yii\base\Model;

class EntryForm extends Model
{
    public $name;
    public $email;

    public function rules()
    {
        return [
            [['name', 'email'], 'trim'],
            [['name', 'email'], 'required', 'message' => 'Поле «{attribute}» є обов’язковим.'],
            ['email', 'email', 'message' => 'Введіть коректну адресу електронної пошти.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Ім’я',
            'email' => 'Електронна пошта',
        ];
    }
}
