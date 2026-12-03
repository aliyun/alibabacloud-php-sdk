<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SubmitStoryboardScriptGenerateRequest extends Model
{
    /**
     * @var string
     */
    public $avatarPortrait;

    /**
     * @var string
     */
    public $durationTargetSeconds;

    /**
     * @var string
     */
    public $enableAvatar;

    /**
     * @var bool
     */
    public $overwriteShots;

    /**
     * @var string
     */
    public $scriptParams;

    /**
     * @var string
     */
    public $scriptType;

    /**
     * @var string
     */
    public $storyboardId;

    /**
     * @var string
     */
    public $textContent;

    /**
     * @var string
     */
    public $textType;

    /**
     * @var string
     */
    public $userMaterials;
    protected $_name = [
        'avatarPortrait' => 'AvatarPortrait',
        'durationTargetSeconds' => 'DurationTargetSeconds',
        'enableAvatar' => 'EnableAvatar',
        'overwriteShots' => 'OverwriteShots',
        'scriptParams' => 'ScriptParams',
        'scriptType' => 'ScriptType',
        'storyboardId' => 'StoryboardId',
        'textContent' => 'TextContent',
        'textType' => 'TextType',
        'userMaterials' => 'UserMaterials',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->avatarPortrait) {
            $res['AvatarPortrait'] = $this->avatarPortrait;
        }

        if (null !== $this->durationTargetSeconds) {
            $res['DurationTargetSeconds'] = $this->durationTargetSeconds;
        }

        if (null !== $this->enableAvatar) {
            $res['EnableAvatar'] = $this->enableAvatar;
        }

        if (null !== $this->overwriteShots) {
            $res['OverwriteShots'] = $this->overwriteShots;
        }

        if (null !== $this->scriptParams) {
            $res['ScriptParams'] = $this->scriptParams;
        }

        if (null !== $this->scriptType) {
            $res['ScriptType'] = $this->scriptType;
        }

        if (null !== $this->storyboardId) {
            $res['StoryboardId'] = $this->storyboardId;
        }

        if (null !== $this->textContent) {
            $res['TextContent'] = $this->textContent;
        }

        if (null !== $this->textType) {
            $res['TextType'] = $this->textType;
        }

        if (null !== $this->userMaterials) {
            $res['UserMaterials'] = $this->userMaterials;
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
        if (isset($map['AvatarPortrait'])) {
            $model->avatarPortrait = $map['AvatarPortrait'];
        }

        if (isset($map['DurationTargetSeconds'])) {
            $model->durationTargetSeconds = $map['DurationTargetSeconds'];
        }

        if (isset($map['EnableAvatar'])) {
            $model->enableAvatar = $map['EnableAvatar'];
        }

        if (isset($map['OverwriteShots'])) {
            $model->overwriteShots = $map['OverwriteShots'];
        }

        if (isset($map['ScriptParams'])) {
            $model->scriptParams = $map['ScriptParams'];
        }

        if (isset($map['ScriptType'])) {
            $model->scriptType = $map['ScriptType'];
        }

        if (isset($map['StoryboardId'])) {
            $model->storyboardId = $map['StoryboardId'];
        }

        if (isset($map['TextContent'])) {
            $model->textContent = $map['TextContent'];
        }

        if (isset($map['TextType'])) {
            $model->textType = $map['TextType'];
        }

        if (isset($map['UserMaterials'])) {
            $model->userMaterials = $map['UserMaterials'];
        }

        return $model;
    }
}
