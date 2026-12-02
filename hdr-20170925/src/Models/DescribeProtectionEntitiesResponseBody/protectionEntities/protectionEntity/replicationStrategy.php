<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity;

use AlibabaCloud\Dara\Model;

class replicationStrategy extends Model
{
    /**
     * @var string
     */
    public $appConsistencyPolicy;

    /**
     * @var string
     */
    public $consistentType;

    /**
     * @var string
     */
    public $crashConsistencyPolicy;
    protected $_name = [
        'appConsistencyPolicy' => 'AppConsistencyPolicy',
        'consistentType' => 'ConsistentType',
        'crashConsistencyPolicy' => 'CrashConsistencyPolicy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appConsistencyPolicy) {
            $res['AppConsistencyPolicy'] = $this->appConsistencyPolicy;
        }

        if (null !== $this->consistentType) {
            $res['ConsistentType'] = $this->consistentType;
        }

        if (null !== $this->crashConsistencyPolicy) {
            $res['CrashConsistencyPolicy'] = $this->crashConsistencyPolicy;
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
        if (isset($map['AppConsistencyPolicy'])) {
            $model->appConsistencyPolicy = $map['AppConsistencyPolicy'];
        }

        if (isset($map['ConsistentType'])) {
            $model->consistentType = $map['ConsistentType'];
        }

        if (isset($map['CrashConsistencyPolicy'])) {
            $model->crashConsistencyPolicy = $map['CrashConsistencyPolicy'];
        }

        return $model;
    }
}
