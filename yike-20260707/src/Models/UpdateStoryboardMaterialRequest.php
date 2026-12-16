<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class UpdateStoryboardMaterialRequest extends Model
{
    /**
     * @var string
     */
    public $materials;

    /**
     * @var string
     */
    public $storyboardId;
    protected $_name = [
        'materials' => 'Materials',
        'storyboardId' => 'StoryboardId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->materials) {
            $res['Materials'] = $this->materials;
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
        if (isset($map['Materials'])) {
            $model->materials = $map['Materials'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        return $model;
    }
}
