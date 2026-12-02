<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair;

use AlibabaCloud\Dara\Model;

class secondarySiteInfo extends Model
{
    /**
     * @var int
     */
    public $diskSizeOfProtectedServers;

    /**
     * @var int
     */
    public $diskSizeOfShadowServers;

    /**
     * @var int
     */
    public $numberOfProtectedServers;

    /**
     * @var int
     */
    public $numberOfRecoveryPoints;

    /**
     * @var int
     */
    public $numberOfShadowServers;

    /**
     * @var int
     */
    public $numberOfUnProtectedServers;

    /**
     * @var string
     */
    public $userSecurityGroupId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'diskSizeOfProtectedServers' => 'DiskSizeOfProtectedServers',
        'diskSizeOfShadowServers' => 'DiskSizeOfShadowServers',
        'numberOfProtectedServers' => 'NumberOfProtectedServers',
        'numberOfRecoveryPoints' => 'NumberOfRecoveryPoints',
        'numberOfShadowServers' => 'NumberOfShadowServers',
        'numberOfUnProtectedServers' => 'NumberOfUnProtectedServers',
        'userSecurityGroupId' => 'UserSecurityGroupId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->diskSizeOfProtectedServers) {
            $res['DiskSizeOfProtectedServers'] = $this->diskSizeOfProtectedServers;
        }

        if (null !== $this->diskSizeOfShadowServers) {
            $res['DiskSizeOfShadowServers'] = $this->diskSizeOfShadowServers;
        }

        if (null !== $this->numberOfProtectedServers) {
            $res['NumberOfProtectedServers'] = $this->numberOfProtectedServers;
        }

        if (null !== $this->numberOfRecoveryPoints) {
            $res['NumberOfRecoveryPoints'] = $this->numberOfRecoveryPoints;
        }

        if (null !== $this->numberOfShadowServers) {
            $res['NumberOfShadowServers'] = $this->numberOfShadowServers;
        }

        if (null !== $this->numberOfUnProtectedServers) {
            $res['NumberOfUnProtectedServers'] = $this->numberOfUnProtectedServers;
        }

        if (null !== $this->userSecurityGroupId) {
            $res['UserSecurityGroupId'] = $this->userSecurityGroupId;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['DiskSizeOfProtectedServers'])) {
            $model->diskSizeOfProtectedServers = $map['DiskSizeOfProtectedServers'];
        }

        if (isset($map['DiskSizeOfShadowServers'])) {
            $model->diskSizeOfShadowServers = $map['DiskSizeOfShadowServers'];
        }

        if (isset($map['NumberOfProtectedServers'])) {
            $model->numberOfProtectedServers = $map['NumberOfProtectedServers'];
        }

        if (isset($map['NumberOfRecoveryPoints'])) {
            $model->numberOfRecoveryPoints = $map['NumberOfRecoveryPoints'];
        }

        if (isset($map['NumberOfShadowServers'])) {
            $model->numberOfShadowServers = $map['NumberOfShadowServers'];
        }

        if (isset($map['NumberOfUnProtectedServers'])) {
            $model->numberOfUnProtectedServers = $map['NumberOfUnProtectedServers'];
        }

        if (isset($map['UserSecurityGroupId'])) {
            $model->userSecurityGroupId = $map['UserSecurityGroupId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
