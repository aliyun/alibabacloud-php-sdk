<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\media;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\suggestions;

class content extends Model
{
    /**
     * @var media
     */
    public $media;

    /**
     * @var richCard
     */
    public $richCard;

    /**
     * @var suggestions[]
     */
    public $suggestions;

    /**
     * @var string
     */
    public $text;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'media' => 'Media',
        'richCard' => 'RichCard',
        'suggestions' => 'Suggestions',
        'text' => 'Text',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->media) {
            $this->media->validate();
        }
        if (null !== $this->richCard) {
            $this->richCard->validate();
        }
        if (\is_array($this->suggestions)) {
            Model::validateArray($this->suggestions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->media) {
            $res['Media'] = null !== $this->media ? $this->media->toArray($noStream) : $this->media;
        }

        if (null !== $this->richCard) {
            $res['RichCard'] = null !== $this->richCard ? $this->richCard->toArray($noStream) : $this->richCard;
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

        if (null !== $this->text) {
            $res['Text'] = $this->text;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Media'])) {
            $model->media = media::fromMap($map['Media']);
        }

        if (isset($map['RichCard'])) {
            $model->richCard = richCard::fromMap($map['RichCard']);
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

        if (isset($map['Text'])) {
            $model->text = $map['Text'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
