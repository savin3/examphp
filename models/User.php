<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "User".
 *
 * @property int $id
 * @property string $FIO
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property string $username
 */
class User extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'User';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FIO', 'email', 'phone', 'password', 'username'], 'required'],
            [['FIO', 'email', 'phone', 'password', 'username'], 'string', 'max' => 255],
            ['username', 'match', 'pattern' => '/^[A-z0-9]\w*$/i'],
            ['fullname', 'match', 'pattern' => '/^[А-яЁё -]*$/u'],
            ['email', 'email'],
            ['username', 'unique'],
            ['password', 'string', 'min' => 6]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'FIO' => 'Fio',
            'email' => 'Email',
            'phone' => 'Phone',
            'password' => 'Password',
            'username' => 'Username',
        ];
    }

    public static function findIdentity($id): static|null
    {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null): static|null
    {
        return null;
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername(string $username): static|null
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): int|string
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string|null
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return false;
    }

    public function validatePassword($password){
        return $this->password === md5($password);
    }

    public function beforeSave($insert){
        $this->password = md5($this->password);
        return parent::beforeSave($insert);
    }
}
