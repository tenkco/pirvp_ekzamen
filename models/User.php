<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "User".
 *
 * @property int $id
 * @property string $FIO
 * @property string $email
 * @property string $password
 * @property string $phone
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
            [['FIO', 'email', 'password', 'phone', 'username'], 'required'],
            [['FIO'], 'string', 'max' => 255],
            [['email', 'password', 'phone', 'username'], 'string', 'max' => 25],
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
            'password' => 'Password',
            'phone' => 'Phone',
            'username' => 'Username',
        ];
    }

    public static function findIdentity($id): static|null
    {
        return static::findOne(id);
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
        return static::findOne(['username' => $username]);;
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
        $this->pssword = md5($tgis->password);
        return parent::beforeSave($insert);
    }

}
