<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitRepositoriesResponseBody\pagingInfo;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitRepositoriesResponseBody\pagingInfo\gitRepositories\managedBranches;

class gitRepositories extends Model
{
    /**
     * @var string
     */
    public $codeSyncStatus;

    /**
     * @var string
     */
    public $connectionProperties;

    /**
     * @var string
     */
    public $connectionPropertiesMode;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $creator;

    /**
     * @var string
     */
    public $id;

    /**
     * @var managedBranches[]
     */
    public $managedBranches;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $modifier;

    /**
     * @var int
     */
    public $modifyTime;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'codeSyncStatus' => 'CodeSyncStatus',
        'connectionProperties' => 'ConnectionProperties',
        'connectionPropertiesMode' => 'ConnectionPropertiesMode',
        'createTime' => 'CreateTime',
        'creator' => 'Creator',
        'id' => 'Id',
        'managedBranches' => 'ManagedBranches',
        'message' => 'Message',
        'modifier' => 'Modifier',
        'modifyTime' => 'ModifyTime',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        if (\is_array($this->managedBranches)) {
            Model::validateArray($this->managedBranches);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->codeSyncStatus) {
            $res['CodeSyncStatus'] = $this->codeSyncStatus;
        }

        if (null !== $this->connectionProperties) {
            $res['ConnectionProperties'] = $this->connectionProperties;
        }

        if (null !== $this->connectionPropertiesMode) {
            $res['ConnectionPropertiesMode'] = $this->connectionPropertiesMode;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->creator) {
            $res['Creator'] = $this->creator;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->managedBranches) {
            if (\is_array($this->managedBranches)) {
                $res['ManagedBranches'] = [];
                $n1 = 0;
                foreach ($this->managedBranches as $item1) {
                    $res['ManagedBranches'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->modifier) {
            $res['Modifier'] = $this->modifier;
        }

        if (null !== $this->modifyTime) {
            $res['ModifyTime'] = $this->modifyTime;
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
        if (isset($map['CodeSyncStatus'])) {
            $model->codeSyncStatus = $map['CodeSyncStatus'];
        }

        if (isset($map['ConnectionProperties'])) {
            $model->connectionProperties = $map['ConnectionProperties'];
        }

        if (isset($map['ConnectionPropertiesMode'])) {
            $model->connectionPropertiesMode = $map['ConnectionPropertiesMode'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Creator'])) {
            $model->creator = $map['Creator'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['ManagedBranches'])) {
            if (!empty($map['ManagedBranches'])) {
                $model->managedBranches = [];
                $n1 = 0;
                foreach ($map['ManagedBranches'] as $item1) {
                    $model->managedBranches[$n1] = managedBranches::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['Modifier'])) {
            $model->modifier = $map['Modifier'];
        }

        if (isset($map['ModifyTime'])) {
            $model->modifyTime = $map['ModifyTime'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
