<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestFileDetailsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestFileDetailsResponseBody\fileDetails\sourceFile;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestFileDetailsResponseBody\fileDetails\targetFile;

class fileDetails extends Model
{
    /**
     * @var string
     */
    public $logicalName;

    /**
     * @var string
     */
    public $objectId;

    /**
     * @var sourceFile
     */
    public $sourceFile;

    /**
     * @var targetFile
     */
    public $targetFile;
    protected $_name = [
        'logicalName' => 'LogicalName',
        'objectId' => 'ObjectId',
        'sourceFile' => 'SourceFile',
        'targetFile' => 'TargetFile',
    ];

    public function validate()
    {
        if (null !== $this->sourceFile) {
            $this->sourceFile->validate();
        }
        if (null !== $this->targetFile) {
            $this->targetFile->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->logicalName) {
            $res['LogicalName'] = $this->logicalName;
        }

        if (null !== $this->objectId) {
            $res['ObjectId'] = $this->objectId;
        }

        if (null !== $this->sourceFile) {
            $res['SourceFile'] = null !== $this->sourceFile ? $this->sourceFile->toArray($noStream) : $this->sourceFile;
        }

        if (null !== $this->targetFile) {
            $res['TargetFile'] = null !== $this->targetFile ? $this->targetFile->toArray($noStream) : $this->targetFile;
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
        if (isset($map['LogicalName'])) {
            $model->logicalName = $map['LogicalName'];
        }

        if (isset($map['ObjectId'])) {
            $model->objectId = $map['ObjectId'];
        }

        if (isset($map['SourceFile'])) {
            $model->sourceFile = sourceFile::fromMap($map['SourceFile']);
        }

        if (isset($map['TargetFile'])) {
            $model->targetFile = targetFile::fromMap($map['TargetFile']);
        }

        return $model;
    }
}
