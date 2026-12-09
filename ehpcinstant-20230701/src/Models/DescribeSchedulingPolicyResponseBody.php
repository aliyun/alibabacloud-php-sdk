<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models;

use AlibabaCloud\Dara\Model;

class DescribeSchedulingPolicyResponseBody extends Model
{
    /**
     * @var string
     */
    public $allocationPolicy;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $schedulingPolicyId;

    /**
     * @var int
     */
    public $timeOut;
    protected $_name = [
        'allocationPolicy' => 'AllocationPolicy',
        'createTime' => 'CreateTime',
        'name' => 'Name',
        'requestId' => 'RequestId',
        'schedulingPolicyId' => 'SchedulingPolicyId',
        'timeOut' => 'TimeOut',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allocationPolicy) {
            $res['AllocationPolicy'] = $this->allocationPolicy;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->schedulingPolicyId) {
            $res['SchedulingPolicyId'] = $this->schedulingPolicyId;
        }

        if (null !== $this->timeOut) {
            $res['TimeOut'] = $this->timeOut;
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
        if (isset($map['AllocationPolicy'])) {
            $model->allocationPolicy = $map['AllocationPolicy'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SchedulingPolicyId'])) {
            $model->schedulingPolicyId = $map['SchedulingPolicyId'];
        }

        if (isset($map['TimeOut'])) {
            $model->timeOut = $map['TimeOut'];
        }

        return $model;
    }
}
