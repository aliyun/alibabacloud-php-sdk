<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiam\V20211201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountRequest\cloudAccountOwner;

class UpdateCloudAccountRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $cloudAccountId;

    /**
     * @var string
     */
    public $cloudAccountName;

    /**
     * @var cloudAccountOwner
     */
    public $cloudAccountOwner;

    /**
     * @var string
     */
    public $instanceId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'cloudAccountId' => 'CloudAccountId',
        'cloudAccountName' => 'CloudAccountName',
        'cloudAccountOwner' => 'CloudAccountOwner',
        'instanceId' => 'InstanceId',
    ];

    public function validate()
    {
        if (null !== $this->cloudAccountOwner) {
            $this->cloudAccountOwner->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->cloudAccountId) {
            $res['CloudAccountId'] = $this->cloudAccountId;
        }

        if (null !== $this->cloudAccountName) {
            $res['CloudAccountName'] = $this->cloudAccountName;
        }

        if (null !== $this->cloudAccountOwner) {
            $res['CloudAccountOwner'] = null !== $this->cloudAccountOwner ? $this->cloudAccountOwner->toArray($noStream) : $this->cloudAccountOwner;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['CloudAccountId'])) {
            $model->cloudAccountId = $map['CloudAccountId'];
        }

        if (isset($map['CloudAccountName'])) {
            $model->cloudAccountName = $map['CloudAccountName'];
        }

        if (isset($map['CloudAccountOwner'])) {
            $model->cloudAccountOwner = cloudAccountOwner::fromMap($map['CloudAccountOwner']);
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        return $model;
    }
}
