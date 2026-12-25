<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlPolicy extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var string[]
     */
    public $devTags;

    /**
     * @var string[]
     */
    public $deviceGroupIds;

    /**
     * @var string
     */
    public $downloadAction;

    /**
     * @var DownloadControlMatchExpression
     */
    public $matchExpression;

    /**
     * @var string
     */
    public $matchMode;

    /**
     * @var string
     */
    public $policyId;

    /**
     * @var string
     */
    public $policyName;

    /**
     * @var DownloadControlHintConfig
     */
    public $popHintConfig;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string[]
     */
    public $targetIds;

    /**
     * @var string
     */
    public $targetType;

    /**
     * @var string[]
     */
    public $userGroupIds;
    protected $_name = [
        'description' => 'Description',
        'devTags' => 'DevTags',
        'deviceGroupIds' => 'DeviceGroupIds',
        'downloadAction' => 'DownloadAction',
        'matchExpression' => 'MatchExpression',
        'matchMode' => 'MatchMode',
        'policyId' => 'PolicyId',
        'policyName' => 'PolicyName',
        'popHintConfig' => 'PopHintConfig',
        'priority' => 'Priority',
        'status' => 'Status',
        'targetIds' => 'TargetIds',
        'targetType' => 'TargetType',
        'userGroupIds' => 'UserGroupIds',
    ];

    public function validate()
    {
        if (\is_array($this->devTags)) {
            Model::validateArray($this->devTags);
        }
        if (\is_array($this->deviceGroupIds)) {
            Model::validateArray($this->deviceGroupIds);
        }
        if (null !== $this->matchExpression) {
            $this->matchExpression->validate();
        }
        if (null !== $this->popHintConfig) {
            $this->popHintConfig->validate();
        }
        if (\is_array($this->targetIds)) {
            Model::validateArray($this->targetIds);
        }
        if (\is_array($this->userGroupIds)) {
            Model::validateArray($this->userGroupIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->devTags) {
            if (\is_array($this->devTags)) {
                $res['DevTags'] = [];
                $n1 = 0;
                foreach ($this->devTags as $item1) {
                    $res['DevTags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->deviceGroupIds) {
            if (\is_array($this->deviceGroupIds)) {
                $res['DeviceGroupIds'] = [];
                $n1 = 0;
                foreach ($this->deviceGroupIds as $item1) {
                    $res['DeviceGroupIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->downloadAction) {
            $res['DownloadAction'] = $this->downloadAction;
        }

        if (null !== $this->matchExpression) {
            $res['MatchExpression'] = null !== $this->matchExpression ? $this->matchExpression->toArray($noStream) : $this->matchExpression;
        }

        if (null !== $this->matchMode) {
            $res['MatchMode'] = $this->matchMode;
        }

        if (null !== $this->policyId) {
            $res['PolicyId'] = $this->policyId;
        }

        if (null !== $this->policyName) {
            $res['PolicyName'] = $this->policyName;
        }

        if (null !== $this->popHintConfig) {
            $res['PopHintConfig'] = null !== $this->popHintConfig ? $this->popHintConfig->toArray($noStream) : $this->popHintConfig;
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetIds) {
            if (\is_array($this->targetIds)) {
                $res['TargetIds'] = [];
                $n1 = 0;
                foreach ($this->targetIds as $item1) {
                    $res['TargetIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetType) {
            $res['TargetType'] = $this->targetType;
        }

        if (null !== $this->userGroupIds) {
            if (\is_array($this->userGroupIds)) {
                $res['UserGroupIds'] = [];
                $n1 = 0;
                foreach ($this->userGroupIds as $item1) {
                    $res['UserGroupIds'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DevTags'])) {
            if (!empty($map['DevTags'])) {
                $model->devTags = [];
                $n1 = 0;
                foreach ($map['DevTags'] as $item1) {
                    $model->devTags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DeviceGroupIds'])) {
            if (!empty($map['DeviceGroupIds'])) {
                $model->deviceGroupIds = [];
                $n1 = 0;
                foreach ($map['DeviceGroupIds'] as $item1) {
                    $model->deviceGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DownloadAction'])) {
            $model->downloadAction = $map['DownloadAction'];
        }

        if (isset($map['MatchExpression'])) {
            $model->matchExpression = DownloadControlMatchExpression::fromMap($map['MatchExpression']);
        }

        if (isset($map['MatchMode'])) {
            $model->matchMode = $map['MatchMode'];
        }

        if (isset($map['PolicyId'])) {
            $model->policyId = $map['PolicyId'];
        }

        if (isset($map['PolicyName'])) {
            $model->policyName = $map['PolicyName'];
        }

        if (isset($map['PopHintConfig'])) {
            $model->popHintConfig = DownloadControlHintConfig::fromMap($map['PopHintConfig']);
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetIds'])) {
            if (!empty($map['TargetIds'])) {
                $model->targetIds = [];
                $n1 = 0;
                foreach ($map['TargetIds'] as $item1) {
                    $model->targetIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetType'])) {
            $model->targetType = $map['TargetType'];
        }

        if (isset($map['UserGroupIds'])) {
            if (!empty($map['UserGroupIds'])) {
                $model->userGroupIds = [];
                $n1 = 0;
                foreach ($map['UserGroupIds'] as $item1) {
                    $model->userGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
