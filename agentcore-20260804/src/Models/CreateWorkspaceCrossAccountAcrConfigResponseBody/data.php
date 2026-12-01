<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateWorkspaceCrossAccountAcrConfigResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $pullRoleArn;

    /**
     * @var int
     */
    public $relatedAgentCount;
    protected $_name = [
        'instanceId' => 'instanceId',
        'instanceName' => 'instanceName',
        'pullRoleArn' => 'pullRoleArn',
        'relatedAgentCount' => 'relatedAgentCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceName) {
            $res['instanceName'] = $this->instanceName;
        }

        if (null !== $this->pullRoleArn) {
            $res['pullRoleArn'] = $this->pullRoleArn;
        }

        if (null !== $this->relatedAgentCount) {
            $res['relatedAgentCount'] = $this->relatedAgentCount;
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
        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['instanceName'])) {
            $model->instanceName = $map['instanceName'];
        }

        if (isset($map['pullRoleArn'])) {
            $model->pullRoleArn = $map['pullRoleArn'];
        }

        if (isset($map['relatedAgentCount'])) {
            $model->relatedAgentCount = $map['relatedAgentCount'];
        }

        return $model;
    }
}
