<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class CreateGitMergeRequestRequest extends Model
{
    /**
     * @var string
     */
    public $gitRepositoryId;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $sourceBranchName;
    protected $_name = [
        'gitRepositoryId' => 'GitRepositoryId',
        'projectId' => 'ProjectId',
        'sourceBranchName' => 'SourceBranchName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gitRepositoryId) {
            $res['GitRepositoryId'] = $this->gitRepositoryId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->sourceBranchName) {
            $res['SourceBranchName'] = $this->sourceBranchName;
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
        if (isset($map['GitRepositoryId'])) {
            $model->gitRepositoryId = $map['GitRepositoryId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['SourceBranchName'])) {
            $model->sourceBranchName = $map['SourceBranchName'];
        }

        return $model;
    }
}
