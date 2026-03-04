<?php

namespace app\models;

use Yii;
use yii\web\Application;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property string $image
 * @property int $year
 * @property string $description
 * @property string $isbn
 * @property int $created_at
 * @property int $updated_at
 */
class Book extends \yii\db\ActiveRecord
{

    public $authorIds;
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'year', 'description', 'isbn'], 'required'],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg', 'skipOnEmpty' => true],
            [['year', 'created_at', 'updated_at'], 'integer'],
            [['description'], 'string'],
            [['title', 'isbn'], 'string', 'max' => 255],
            [['isbn'], 'unique'],
            [['authorIds'], 'safe'],
        ];
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->via('bookAuthors');
    }

    public function afterFind()
    {
        parent::afterFind();

        $this->authorIds = $this->getAuthors()
            ->select('id')
            ->column();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'year' => 'Year',
            'description' => 'Description',
            'isbn' => 'Isbn',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function beforeSave($insert) {
        if ($insert) {
            $this->created_at = time();
        }

        $this->updated_at = time();

        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        BookAuthor::deleteAll(['book_id' => $this->id]);

        if (is_array($this->authorIds)) {
            foreach ($this->authorIds as $authorId) {
                $link = new BookAuthor();
                $link->book_id = $this->id;
                $link->author_id = $authorId;
                $link->save();
            }
        }

        if ($insert) {
            $authorIds = array_unique($this->authorIds);

            $authors = Author::find()
                ->where(['id' => $authorIds])
                ->all();

            $subscribers = Subscription::find()
                ->where(['author_id' => $authorIds])
                ->all();

            foreach ($subscribers as $subscriber) {
                $authorNames = array_map(fn($a) => $a->full_name, $authors);
                $authorList = implode(', ', $authorNames);

                $text = "Новая книга автора {$authorList}: {$this->title}";

                Yii::$app->sms->send($subscriber->phone, $text);
            }
        }
    }
}
