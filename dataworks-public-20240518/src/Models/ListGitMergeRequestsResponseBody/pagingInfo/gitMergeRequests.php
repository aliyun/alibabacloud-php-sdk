<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestsResponseBody\pagingInfo;

use AlibabaCloud\Dara\Model;

class gitMergeRequests extends Model
{
    /**
     * @var string[]
     */
    public $conflicts;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $creator;

    /**
     * @var int
     */
    public $finishTime;

    /**
     * @var string
     */
    public $gitRepositoryId;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $message;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $sourceBranchCommitId;

    /**
     * @var string
     */
    public $sourceBranchName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $targetBranchCommitId;

    /**
     * @var string
     */
    public $targetBranchName;
    protected $_name = [
        'conflicts' => 'Conflicts',
        'createTime' => 'CreateTime',
        'creator' => 'Creator',
        'finishTime' => 'FinishTime',
        'gitRepositoryId' => 'GitRepositoryId',
        'id' => 'Id',
        'message' => 'Message',
        'projectId' => 'ProjectId',
        'sourceBranchCommitId' => 'SourceBranchCommitId',
        'sourceBranchName' => 'SourceBranchName',
        'status' => 'Status',
        'targetBranchCommitId' => 'TargetBranchCommitId',
        'targetBranchName' => 'TargetBranchName',
    ];

    public function validate()
    {
        if (\is_array($this->conflicts)) {
            Model::validateArray($this->conflicts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflicts) {
            if (\is_array($this->conflicts)) {
                $res['Conflicts'] = [];
                $n1 = 0;
                foreach ($this->conflicts as $item1) {
                    $res['Conflicts'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->creator) {
            $res['Creator'] = $this->creator;
        }

        if (null !== $this->finishTime) {
            $res['FinishTime'] = $this->finishTime;
        }

        if (null !== $this->gitRepositoryId) {
            $res['GitRepositoryId'] = $this->gitRepositoryId;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->sourceBranchCommitId) {
            $res['SourceBranchCommitId'] = $this->sourceBranchCommitId;
        }

        if (null !== $this->sourceBranchName) {
            $res['SourceBranchName'] = $this->sourceBranchName;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetBranchCommitId) {
            $res['TargetBranchCommitId'] = $this->targetBranchCommitId;
        }

        if (null !== $this->targetBranchName) {
            $res['TargetBranchName'] = $this->targetBranchName;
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
        if (isset($map['Conflicts'])) {
            if (!empty($map['Conflicts'])) {
                $model->conflicts = [];
                $n1 = 0;
                foreach ($map['Conflicts'] as $item1) {
                    $model->conflicts[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Creator'])) {
            $model->creator = $map['Creator'];
        }

        if (isset($map['FinishTime'])) {
            $model->finishTime = $map['FinishTime'];
        }

        if (isset($map['GitRepositoryId'])) {
            $model->gitRepositoryId = $map['GitRepositoryId'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['SourceBranchCommitId'])) {
            $model->sourceBranchCommitId = $map['SourceBranchCommitId'];
        }

        if (isset($map['SourceBranchName'])) {
            $model->sourceBranchName = $map['SourceBranchName'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetBranchCommitId'])) {
            $model->targetBranchCommitId = $map['TargetBranchCommitId'];
        }

        if (isset($map['TargetBranchName'])) {
            $model->targetBranchName = $map['TargetBranchName'];
        }

        return $model;
    }
}
