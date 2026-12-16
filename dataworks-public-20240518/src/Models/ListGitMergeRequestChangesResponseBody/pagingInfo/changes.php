<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestChangesResponseBody\pagingInfo;

use AlibabaCloud\Dara\Model;

class changes extends Model
{
    /**
     * @var string
     */
    public $command;

    /**
     * @var string
     */
    public $logicalName;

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
    public $opType;

    /**
     * @var string
     */
    public $originalName;

    /**
     * @var string
     */
    public $originalPath;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $rootDirectory;
    protected $_name = [
        'command' => 'Command',
        'logicalName' => 'LogicalName',
        'name' => 'Name',
        'objectId' => 'ObjectId',
        'opType' => 'OpType',
        'originalName' => 'OriginalName',
        'originalPath' => 'OriginalPath',
        'path' => 'Path',
        'rootDirectory' => 'RootDirectory',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->command) {
            $res['Command'] = $this->command;
        }

        if (null !== $this->logicalName) {
            $res['LogicalName'] = $this->logicalName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->objectId) {
            $res['ObjectId'] = $this->objectId;
        }

        if (null !== $this->opType) {
            $res['OpType'] = $this->opType;
        }

        if (null !== $this->originalName) {
            $res['OriginalName'] = $this->originalName;
        }

        if (null !== $this->originalPath) {
            $res['OriginalPath'] = $this->originalPath;
        }

        if (null !== $this->path) {
            $res['Path'] = $this->path;
        }

        if (null !== $this->rootDirectory) {
            $res['RootDirectory'] = $this->rootDirectory;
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
        if (isset($map['Command'])) {
            $model->command = $map['Command'];
        }

        if (isset($map['LogicalName'])) {
            $model->logicalName = $map['LogicalName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ObjectId'])) {
            $model->objectId = $map['ObjectId'];
        }

        if (isset($map['OpType'])) {
            $model->opType = $map['OpType'];
        }

        if (isset($map['OriginalName'])) {
            $model->originalName = $map['OriginalName'];
        }

        if (isset($map['OriginalPath'])) {
            $model->originalPath = $map['OriginalPath'];
        }

        if (isset($map['Path'])) {
            $model->path = $map['Path'];
        }

        if (isset($map['RootDirectory'])) {
            $model->rootDirectory = $map['RootDirectory'];
        }

        return $model;
    }
}
