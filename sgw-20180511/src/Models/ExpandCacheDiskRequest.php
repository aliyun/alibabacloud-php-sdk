<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class ExpandCacheDiskRequest extends Model
{
    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $localFilePath;

    /**
     * @var int
     */
    public $newSizeInGB;

    /**
     * @var string
     */
    public $securityToken;
    protected $_name = [
        'gatewayId' => 'GatewayId',
        'localFilePath' => 'LocalFilePath',
        'newSizeInGB' => 'NewSizeInGB',
        'securityToken' => 'SecurityToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->localFilePath) {
            $res['LocalFilePath'] = $this->localFilePath;
        }

        if (null !== $this->newSizeInGB) {
            $res['NewSizeInGB'] = $this->newSizeInGB;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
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
        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['LocalFilePath'])) {
            $model->localFilePath = $map['LocalFilePath'];
        }

        if (isset($map['NewSizeInGB'])) {
            $model->newSizeInGB = $map['NewSizeInGB'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        return $model;
    }
}
