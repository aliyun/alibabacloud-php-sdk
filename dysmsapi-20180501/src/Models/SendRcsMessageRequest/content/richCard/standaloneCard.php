<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent;

class standaloneCard extends Model
{
    /**
     * @var cardContent
     */
    public $cardContent;

    /**
     * @var string
     */
    public $cardOrientation;

    /**
     * @var string
     */
    public $thumbnailImageAlignment;
    protected $_name = [
        'cardContent' => 'CardContent',
        'cardOrientation' => 'CardOrientation',
        'thumbnailImageAlignment' => 'ThumbnailImageAlignment',
    ];

    public function validate()
    {
        if (null !== $this->cardContent) {
            $this->cardContent->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cardContent) {
            $res['CardContent'] = null !== $this->cardContent ? $this->cardContent->toArray($noStream) : $this->cardContent;
        }

        if (null !== $this->cardOrientation) {
            $res['CardOrientation'] = $this->cardOrientation;
        }

        if (null !== $this->thumbnailImageAlignment) {
            $res['ThumbnailImageAlignment'] = $this->thumbnailImageAlignment;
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
        if (isset($map['CardContent'])) {
            $model->cardContent = cardContent::fromMap($map['CardContent']);
        }

        if (isset($map['CardOrientation'])) {
            $model->cardOrientation = $map['CardOrientation'];
        }

        if (isset($map['ThumbnailImageAlignment'])) {
            $model->thumbnailImageAlignment = $map['ThumbnailImageAlignment'];
        }

        return $model;
    }
}
