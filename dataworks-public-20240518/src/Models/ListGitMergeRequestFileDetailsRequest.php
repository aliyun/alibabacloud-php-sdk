<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class ListGitMergeRequestFileDetailsRequest extends Model
{
    /**
     * @var string
     */
    public $gitMergeRequestId;

    /**
     * @var string
     */
    public $gitRepositoryId;

    /**
     * @var string
     */
    public $logicalNames;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'gitMergeRequestId' => 'GitMergeRequestId',
        'gitRepositoryId' => 'GitRepositoryId',
        'logicalNames' => 'LogicalNames',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gitMergeRequestId) {
            $res['GitMergeRequestId'] = $this->gitMergeRequestId;
        }

        if (null !== $this->gitRepositoryId) {
            $res['GitRepositoryId'] = $this->gitRepositoryId;
        }

        if (null !== $this->logicalNames) {
            $res['LogicalNames'] = $this->logicalNames;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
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
        if (isset($map['GitMergeRequestId'])) {
            $model->gitMergeRequestId = $map['GitMergeRequestId'];
        }

        if (isset($map['GitRepositoryId'])) {
            $model->gitRepositoryId = $map['GitRepositoryId'];
        }

        if (isset($map['LogicalNames'])) {
            $model->logicalNames = $map['LogicalNames'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
