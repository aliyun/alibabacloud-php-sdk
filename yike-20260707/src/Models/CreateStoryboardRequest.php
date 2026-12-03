<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class CreateStoryboardRequest extends Model
{
    /**
     * @var string
     */
    public $aspectRatio;

    /**
     * @var string
     */
    public $customParams;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $resolution;

    /**
     * @var string
     */
    public $scriptType;

    /**
     * @var string
     */
    public $scriptUrl;

    /**
     * @var string
     */
    public $storyboardType;

    /**
     * @var string
     */
    public $style;

    /**
     * @var string
     */
    public $userData;

    /**
     * @var string
     */
    public $videoModel;
    protected $_name = [
        'aspectRatio' => 'AspectRatio',
        'customParams' => 'CustomParams',
        'language' => 'Language',
        'name' => 'Name',
        'resolution' => 'Resolution',
        'scriptType' => 'ScriptType',
        'scriptUrl' => 'ScriptUrl',
        'storyboardType' => 'StoryboardType',
        'style' => 'Style',
        'userData' => 'UserData',
        'videoModel' => 'VideoModel',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aspectRatio) {
            $res['AspectRatio'] = $this->aspectRatio;
        }

        if (null !== $this->customParams) {
            $res['CustomParams'] = $this->customParams;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->resolution) {
            $res['Resolution'] = $this->resolution;
        }

        if (null !== $this->scriptType) {
            $res['ScriptType'] = $this->scriptType;
        }

        if (null !== $this->scriptUrl) {
            $res['ScriptUrl'] = $this->scriptUrl;
        }

        if (null !== $this->storyboardType) {
            $res['StoryboardType'] = $this->storyboardType;
        }

        if (null !== $this->style) {
            $res['Style'] = $this->style;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
        }

        if (null !== $this->videoModel) {
            $res['VideoModel'] = $this->videoModel;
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
        if (isset($map['AspectRatio'])) {
            $model->aspectRatio = $map['AspectRatio'];
        }

        if (isset($map['CustomParams'])) {
            $model->customParams = $map['CustomParams'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Resolution'])) {
            $model->resolution = $map['Resolution'];
        }

        if (isset($map['ScriptType'])) {
            $model->scriptType = $map['ScriptType'];
        }

        if (isset($map['ScriptUrl'])) {
            $model->scriptUrl = $map['ScriptUrl'];
        }

        if (isset($map['StoryboardType'])) {
            $model->storyboardType = $map['StoryboardType'];
        }

        if (isset($map['Style'])) {
            $model->style = $map['Style'];
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        if (isset($map['VideoModel'])) {
            $model->videoModel = $map['VideoModel'];
        }

        return $model;
    }
}
