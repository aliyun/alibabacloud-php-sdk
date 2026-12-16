<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class UpdateStoryboardShotRequest extends Model
{
    /**
     * @var string
     */
    public $durationSeconds;

    /**
     * @var string
     */
    public $shotDesc;

    /**
     * @var string
     */
    public $shotId;

    /**
     * @var string
     */
    public $storyboardId;
    protected $_name = [
        'durationSeconds' => 'DurationSeconds',
        'shotDesc' => 'ShotDesc',
        'shotId' => 'ShotId',
        'storyboardId' => 'StoryboardId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->durationSeconds) {
            $res['DurationSeconds'] = $this->durationSeconds;
        }

        if (null !== $this->shotDesc) {
            $res['ShotDesc'] = $this->shotDesc;
        }

        if (null !== $this->shotId) {
            $res['ShotId'] = $this->shotId;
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
        if (isset($map['DurationSeconds'])) {
            $model->durationSeconds = $map['DurationSeconds'];
        }

        if (isset($map['ShotDesc'])) {
            $model->shotDesc = $map['ShotDesc'];
        }

        if (isset($map['ShotId'])) {
            $model->shotId = $map['ShotId'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        return $model;
    }
}
