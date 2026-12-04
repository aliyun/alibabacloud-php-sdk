<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class DeleteAppInstanceRequest extends Model
{
    /**
     * @var bool
     */
    public $archiveToOss;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var bool
     */
    public $deleteDBInstance;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'archiveToOss' => 'ArchiveToOss',
        'clientToken' => 'ClientToken',
        'deleteDBInstance' => 'DeleteDBInstance',
        'instanceName' => 'InstanceName',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archiveToOss) {
            $res['ArchiveToOss'] = $this->archiveToOss;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->deleteDBInstance) {
            $res['DeleteDBInstance'] = $this->deleteDBInstance;
        }

        if (null !== $this->instanceName) {
            $res['InstanceName'] = $this->instanceName;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['ArchiveToOss'])) {
            $model->archiveToOss = $map['ArchiveToOss'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DeleteDBInstance'])) {
            $model->deleteDBInstance = $map['DeleteDBInstance'];
        }

        if (isset($map['InstanceName'])) {
            $model->instanceName = $map['InstanceName'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
