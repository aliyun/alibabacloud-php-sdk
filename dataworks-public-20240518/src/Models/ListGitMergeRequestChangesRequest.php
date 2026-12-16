<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class ListGitMergeRequestChangesRequest extends Model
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
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'gitMergeRequestId' => 'GitMergeRequestId',
        'gitRepositoryId' => 'GitRepositoryId',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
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

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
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

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
