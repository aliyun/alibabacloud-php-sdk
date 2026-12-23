<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\SendAsyncChatMessageRequest;

use AlibabaCloud\Dara\Model;

class segments extends Model
{
    /**
     * @var string
     */
    public $actionId;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $connectionId;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var bool
     */
    public $isDir;

    /**
     * @var string
     */
    public $mentionType;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $objectId;

    /**
     * @var string
     */
    public $objectType;

    /**
     * @var int
     */
    public $publishedVersion;

    /**
     * @var string
     */
    public $sessionType;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $versionId;
    protected $_name = [
        'actionId' => 'actionId',
        'code' => 'code',
        'connectionId' => 'connectionId',
        'content' => 'content',
        'graphName' => 'graphName',
        'isDir' => 'isDir',
        'mentionType' => 'mentionType',
        'name' => 'name',
        'objectId' => 'objectId',
        'objectType' => 'objectType',
        'publishedVersion' => 'publishedVersion',
        'sessionType' => 'sessionType',
        'type' => 'type',
        'versionId' => 'versionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionId) {
            $res['actionId'] = $this->actionId;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->connectionId) {
            $res['connectionId'] = $this->connectionId;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->isDir) {
            $res['isDir'] = $this->isDir;
        }

        if (null !== $this->mentionType) {
            $res['mentionType'] = $this->mentionType;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->objectId) {
            $res['objectId'] = $this->objectId;
        }

        if (null !== $this->objectType) {
            $res['objectType'] = $this->objectType;
        }

        if (null !== $this->publishedVersion) {
            $res['publishedVersion'] = $this->publishedVersion;
        }

        if (null !== $this->sessionType) {
            $res['sessionType'] = $this->sessionType;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->versionId) {
            $res['versionId'] = $this->versionId;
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
        if (isset($map['actionId'])) {
            $model->actionId = $map['actionId'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['connectionId'])) {
            $model->connectionId = $map['connectionId'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['isDir'])) {
            $model->isDir = $map['isDir'];
        }

        if (isset($map['mentionType'])) {
            $model->mentionType = $map['mentionType'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['objectId'])) {
            $model->objectId = $map['objectId'];
        }

        if (isset($map['objectType'])) {
            $model->objectType = $map['objectType'];
        }

        if (isset($map['publishedVersion'])) {
            $model->publishedVersion = $map['publishedVersion'];
        }

        if (isset($map['sessionType'])) {
            $model->sessionType = $map['sessionType'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['versionId'])) {
            $model->versionId = $map['versionId'];
        }

        return $model;
    }
}
