<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models;

use AlibabaCloud\Dara\Model;

class DescribeTimeTriggerScalingRulesRequest extends Model
{
    /**
     * @var string
     */
    public $nodeGroupId;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $previewRule;

    /**
     * @var int
     */
    public $schemaVersion;
    protected $_name = [
        'nodeGroupId' => 'NodeGroupId',
        'instanceId' => 'instanceId',
        'previewRule' => 'previewRule',
        'schemaVersion' => 'schemaVersion',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nodeGroupId) {
            $res['NodeGroupId'] = $this->nodeGroupId;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->previewRule) {
            $res['previewRule'] = $this->previewRule;
        }

        if (null !== $this->schemaVersion) {
            $res['schemaVersion'] = $this->schemaVersion;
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
        if (isset($map['NodeGroupId'])) {
            $model->nodeGroupId = $map['NodeGroupId'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['previewRule'])) {
            $model->previewRule = $map['previewRule'];
        }

        if (isset($map['schemaVersion'])) {
            $model->schemaVersion = $map['schemaVersion'];
        }

        return $model;
    }
}
