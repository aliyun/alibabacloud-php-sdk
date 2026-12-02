<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair;

use AlibabaCloud\Dara\Model;

class statistics extends Model
{
    /**
     * @var int
     */
    public $diskCountOfProtectedServers;

    /**
     * @var int
     */
    public $diskCountOfUnprotectedServers;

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
    public $diskSizeOfUnprotectedServers;

    /**
     * @var int
     */
    public $numberOfProtectedServers;

    /**
     * @var int
     */
    public $numberOfProtectionGroups;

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
    protected $_name = [
        'diskCountOfProtectedServers' => 'DiskCountOfProtectedServers',
        'diskCountOfUnprotectedServers' => 'DiskCountOfUnprotectedServers',
        'diskSizeOfProtectedServers' => 'DiskSizeOfProtectedServers',
        'diskSizeOfShadowServers' => 'DiskSizeOfShadowServers',
        'diskSizeOfUnprotectedServers' => 'DiskSizeOfUnprotectedServers',
        'numberOfProtectedServers' => 'NumberOfProtectedServers',
        'numberOfProtectionGroups' => 'NumberOfProtectionGroups',
        'numberOfRecoveryPoints' => 'NumberOfRecoveryPoints',
        'numberOfShadowServers' => 'NumberOfShadowServers',
        'numberOfUnProtectedServers' => 'NumberOfUnProtectedServers',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->diskCountOfProtectedServers) {
            $res['DiskCountOfProtectedServers'] = $this->diskCountOfProtectedServers;
        }

        if (null !== $this->diskCountOfUnprotectedServers) {
            $res['DiskCountOfUnprotectedServers'] = $this->diskCountOfUnprotectedServers;
        }

        if (null !== $this->diskSizeOfProtectedServers) {
            $res['DiskSizeOfProtectedServers'] = $this->diskSizeOfProtectedServers;
        }

        if (null !== $this->diskSizeOfShadowServers) {
            $res['DiskSizeOfShadowServers'] = $this->diskSizeOfShadowServers;
        }

        if (null !== $this->diskSizeOfUnprotectedServers) {
            $res['DiskSizeOfUnprotectedServers'] = $this->diskSizeOfUnprotectedServers;
        }

        if (null !== $this->numberOfProtectedServers) {
            $res['NumberOfProtectedServers'] = $this->numberOfProtectedServers;
        }

        if (null !== $this->numberOfProtectionGroups) {
            $res['NumberOfProtectionGroups'] = $this->numberOfProtectionGroups;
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

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['DiskCountOfProtectedServers'])) {
            $model->diskCountOfProtectedServers = $map['DiskCountOfProtectedServers'];
        }

        if (isset($map['DiskCountOfUnprotectedServers'])) {
            $model->diskCountOfUnprotectedServers = $map['DiskCountOfUnprotectedServers'];
        }

        if (isset($map['DiskSizeOfProtectedServers'])) {
            $model->diskSizeOfProtectedServers = $map['DiskSizeOfProtectedServers'];
        }

        if (isset($map['DiskSizeOfShadowServers'])) {
            $model->diskSizeOfShadowServers = $map['DiskSizeOfShadowServers'];
        }

        if (isset($map['DiskSizeOfUnprotectedServers'])) {
            $model->diskSizeOfUnprotectedServers = $map['DiskSizeOfUnprotectedServers'];
        }

        if (isset($map['NumberOfProtectedServers'])) {
            $model->numberOfProtectedServers = $map['NumberOfProtectedServers'];
        }

        if (isset($map['NumberOfProtectionGroups'])) {
            $model->numberOfProtectionGroups = $map['NumberOfProtectionGroups'];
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

        return $model;
    }
}
