<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730\Models;

use AlibabaCloud\Dara\Model;

class UpdateDiskPoolRequest extends Model
{
    /**
     * @var int
     */
    public $capacityGb;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $diskPoolId;

    /**
     * @var string
     */
    public $modifyType;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'capacityGb' => 'CapacityGb',
        'clientToken' => 'ClientToken',
        'diskPoolId' => 'DiskPoolId',
        'modifyType' => 'ModifyType',
        'regionId' => 'RegionId',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capacityGb) {
            $res['CapacityGb'] = $this->capacityGb;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->diskPoolId) {
            $res['DiskPoolId'] = $this->diskPoolId;
        }

        if (null !== $this->modifyType) {
            $res['ModifyType'] = $this->modifyType;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['CapacityGb'])) {
            $model->capacityGb = $map['CapacityGb'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DiskPoolId'])) {
            $model->diskPoolId = $map['DiskPoolId'];
        }

        if (isset($map['ModifyType'])) {
            $model->modifyType = $map['ModifyType'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
