<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListSchedulingPoliciesResponseBody;

use AlibabaCloud\Dara\Model;

class schedulingPolicies extends Model
{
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
    public $schedulingPolicyId;
    protected $_name = [
        'createTime' => 'CreateTime',
        'name' => 'Name',
        'schedulingPolicyId' => 'SchedulingPolicyId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->schedulingPolicyId) {
            $res['SchedulingPolicyId'] = $this->schedulingPolicyId;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['SchedulingPolicyId'])) {
            $model->schedulingPolicyId = $map['SchedulingPolicyId'];
        }

        return $model;
    }
}
