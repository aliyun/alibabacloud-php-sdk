<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\CreateSessionResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $archived;

    /**
     * @var string
     */
    public $archivedAt;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $lifecycleETag;

    /**
     * @var string
     */
    public $modelTier;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $thinkingOption;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'archived' => 'Archived',
        'archivedAt' => 'ArchivedAt',
        'createdAt' => 'CreatedAt',
        'lifecycleETag' => 'LifecycleETag',
        'modelTier' => 'ModelTier',
        'revision' => 'Revision',
        'sessionId' => 'SessionId',
        'thinkingOption' => 'ThinkingOption',
        'title' => 'Title',
        'updatedAt' => 'UpdatedAt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archived) {
            $res['Archived'] = $this->archived;
        }

        if (null !== $this->archivedAt) {
            $res['ArchivedAt'] = $this->archivedAt;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->lifecycleETag) {
            $res['LifecycleETag'] = $this->lifecycleETag;
        }

        if (null !== $this->modelTier) {
            $res['ModelTier'] = $this->modelTier;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->thinkingOption) {
            $res['ThinkingOption'] = $this->thinkingOption;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->updatedAt) {
            $res['UpdatedAt'] = $this->updatedAt;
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
        if (isset($map['Archived'])) {
            $model->archived = $map['Archived'];
        }

        if (isset($map['ArchivedAt'])) {
            $model->archivedAt = $map['ArchivedAt'];
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['LifecycleETag'])) {
            $model->lifecycleETag = $map['LifecycleETag'];
        }

        if (isset($map['ModelTier'])) {
            $model->modelTier = $map['ModelTier'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['ThinkingOption'])) {
            $model->thinkingOption = $map['ThinkingOption'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['UpdatedAt'])) {
            $model->updatedAt = $map['UpdatedAt'];
        }

        return $model;
    }
}
