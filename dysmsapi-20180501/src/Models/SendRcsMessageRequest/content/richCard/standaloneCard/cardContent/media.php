<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\media\contentInfo;

class media extends Model
{
    /**
     * @var contentInfo
     */
    public $contentInfo;

    /**
     * @var string
     */
    public $height;
    protected $_name = [
        'contentInfo' => 'ContentInfo',
        'height' => 'Height',
    ];

    public function validate()
    {
        if (null !== $this->contentInfo) {
            $this->contentInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contentInfo) {
            $res['ContentInfo'] = null !== $this->contentInfo ? $this->contentInfo->toArray($noStream) : $this->contentInfo;
        }

        if (null !== $this->height) {
            $res['Height'] = $this->height;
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
        if (isset($map['ContentInfo'])) {
            $model->contentInfo = contentInfo::fromMap($map['ContentInfo']);
        }

        if (isset($map['Height'])) {
            $model->height = $map['Height'];
        }

        return $model;
    }
}
