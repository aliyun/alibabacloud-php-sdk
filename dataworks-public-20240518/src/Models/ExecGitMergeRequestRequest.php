<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class ExecGitMergeRequestRequest extends Model
{
    /**
     * @var string
     */
    public $gitRepositoryId;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'gitRepositoryId' => 'GitRepositoryId',
        'id' => 'Id',
        'projectId' => 'ProjectId',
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

        if (null !== $this->id) {
            $res['Id'] = $this->id;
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
        if (isset($map['GitRepositoryId'])) {
            $model->gitRepositoryId = $map['GitRepositoryId'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
