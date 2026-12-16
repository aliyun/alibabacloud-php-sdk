<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SubmitStoryboardMaterialGenerateRequest extends Model
{
    /**
     * @var string
     */
    public $generateType;

    /**
     * @var string
     */
    public $materialIds;

    /**
     * @var string
     */
    public $storyboardId;
    protected $_name = [
        'generateType' => 'GenerateType',
        'materialIds' => 'MaterialIds',
        'storyboardId' => 'StoryboardId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->generateType) {
            $res['GenerateType'] = $this->generateType;
        }

        if (null !== $this->materialIds) {
            $res['MaterialIds'] = $this->materialIds;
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
        if (isset($map['GenerateType'])) {
            $model->generateType = $map['GenerateType'];
        }

        if (isset($map['MaterialIds'])) {
            $model->materialIds = $map['MaterialIds'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        return $model;
    }
}
