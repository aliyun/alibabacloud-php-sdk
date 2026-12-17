<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions;

use AlibabaCloud\Dara\Model;

class reply extends Model
{
    /**
     * @var string
     */
    public $postbackData;

    /**
     * @var string
     */
    public $text;
    protected $_name = [
        'postbackData' => 'PostbackData',
        'text' => 'Text',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->postbackData) {
            $res['PostbackData'] = $this->postbackData;
        }

        if (null !== $this->text) {
            $res['Text'] = $this->text;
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
        if (isset($map['PostbackData'])) {
            $model->postbackData = $map['PostbackData'];
        }

        if (isset($map['Text'])) {
            $model->text = $map['Text'];
        }

        return $model;
    }
}
