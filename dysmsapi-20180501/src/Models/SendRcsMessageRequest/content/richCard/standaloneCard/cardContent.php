<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\media;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions;

class cardContent extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var media
     */
    public $media;

    /**
     * @var suggestions[]
     */
    public $suggestions;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'description' => 'Description',
        'media' => 'Media',
        'suggestions' => 'Suggestions',
        'title' => 'Title',
    ];

    public function validate()
    {
        if (null !== $this->media) {
            $this->media->validate();
        }
        if (\is_array($this->suggestions)) {
            Model::validateArray($this->suggestions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->media) {
            $res['Media'] = null !== $this->media ? $this->media->toArray($noStream) : $this->media;
        }

        if (null !== $this->suggestions) {
            if (\is_array($this->suggestions)) {
                $res['Suggestions'] = [];
                $n1 = 0;
                foreach ($this->suggestions as $item1) {
                    $res['Suggestions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Media'])) {
            $model->media = media::fromMap($map['Media']);
        }

        if (isset($map['Suggestions'])) {
            if (!empty($map['Suggestions'])) {
                $model->suggestions = [];
                $n1 = 0;
                foreach ($map['Suggestions'] as $item1) {
                    $model->suggestions[$n1] = suggestions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
