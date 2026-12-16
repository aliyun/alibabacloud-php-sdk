<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SubmitStoryboardShotGenerateRequest extends Model
{
    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $params;

    /**
     * @var string
     */
    public $shotIds;

    /**
     * @var string
     */
    public $storyboardId;
    protected $_name = [
        'mode' => 'Mode',
        'params' => 'Params',
        'shotIds' => 'ShotIds',
        'storyboardId' => 'StoryboardId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->params) {
            $res['Params'] = $this->params;
        }

        if (null !== $this->shotIds) {
            $res['ShotIds'] = $this->shotIds;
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
        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['Params'])) {
            $model->params = $map['Params'];
        }

        if (isset($map['ShotIds'])) {
            $model->shotIds = $map['ShotIds'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        return $model;
    }
}
