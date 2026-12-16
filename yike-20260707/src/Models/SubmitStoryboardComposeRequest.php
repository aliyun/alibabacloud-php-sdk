<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SubmitStoryboardComposeRequest extends Model
{
    /**
     * @var string
     */
    public $composeParams;

    /**
     * @var string
     */
    public $storyboardId;
    protected $_name = [
        'composeParams' => 'ComposeParams',
        'storyboardId' => 'StoryboardId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->composeParams) {
            $res['ComposeParams'] = $this->composeParams;
        }

        if (null !== $this->storyboardId) {
            $res['StoryboardId'] = $this->storyboardId;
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
        if (isset($map['ComposeParams'])) {
            $model->composeParams = $map['ComposeParams'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        return $model;
    }
}
