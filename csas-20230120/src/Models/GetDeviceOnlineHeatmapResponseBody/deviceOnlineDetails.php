<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models\GetDeviceOnlineHeatmapResponseBody;

use AlibabaCloud\Dara\Model;

class deviceOnlineDetails extends Model
{
    /**
     * @var string
     */
    public $appStatus;

    /**
     * @var string
     */
    public $appVersion;

    /**
     * @var string
     */
    public $autoLoginStatus;

    /**
     * @var string
     */
    public $devTag;

    /**
     * @var string
     */
    public $devType;

    /**
     * @var string
     */
    public $dlpStatus;

    /**
     * @var string
     */
    public $edrStatus;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var string
     */
    public $iaStatus;

    /**
     * @var int
     */
    public $minuteTs;

    /**
     * @var string
     */
    public $nacStatus;

    /**
     * @var string
     */
    public $paStatus;

    /**
     * @var string
     */
    public $saseUserId;

    /**
     * @var float
     */
    public $usedCpu;

    /**
     * @var float
     */
    public $usedMemory;

    /**
     * @var string
     */
    public $username;
    protected $_name = [
        'appStatus' => 'AppStatus',
        'appVersion' => 'AppVersion',
        'autoLoginStatus' => 'AutoLoginStatus',
        'devTag' => 'DevTag',
        'devType' => 'DevType',
        'dlpStatus' => 'DlpStatus',
        'edrStatus' => 'EdrStatus',
        'hostname' => 'Hostname',
        'iaStatus' => 'IaStatus',
        'minuteTs' => 'MinuteTs',
        'nacStatus' => 'NacStatus',
        'paStatus' => 'PaStatus',
        'saseUserId' => 'SaseUserId',
        'usedCpu' => 'UsedCpu',
        'usedMemory' => 'UsedMemory',
        'username' => 'Username',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appStatus) {
            $res['AppStatus'] = $this->appStatus;
        }

        if (null !== $this->appVersion) {
            $res['AppVersion'] = $this->appVersion;
        }

        if (null !== $this->autoLoginStatus) {
            $res['AutoLoginStatus'] = $this->autoLoginStatus;
        }

        if (null !== $this->devTag) {
            $res['DevTag'] = $this->devTag;
        }

        if (null !== $this->devType) {
            $res['DevType'] = $this->devType;
        }

        if (null !== $this->dlpStatus) {
            $res['DlpStatus'] = $this->dlpStatus;
        }

        if (null !== $this->edrStatus) {
            $res['EdrStatus'] = $this->edrStatus;
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->iaStatus) {
            $res['IaStatus'] = $this->iaStatus;
        }

        if (null !== $this->minuteTs) {
            $res['MinuteTs'] = $this->minuteTs;
        }

        if (null !== $this->nacStatus) {
            $res['NacStatus'] = $this->nacStatus;
        }

        if (null !== $this->paStatus) {
            $res['PaStatus'] = $this->paStatus;
        }

        if (null !== $this->saseUserId) {
            $res['SaseUserId'] = $this->saseUserId;
        }

        if (null !== $this->usedCpu) {
            $res['UsedCpu'] = $this->usedCpu;
        }

        if (null !== $this->usedMemory) {
            $res['UsedMemory'] = $this->usedMemory;
        }

        if (null !== $this->username) {
            $res['Username'] = $this->username;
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
        if (isset($map['AppStatus'])) {
            $model->appStatus = $map['AppStatus'];
        }

        if (isset($map['AppVersion'])) {
            $model->appVersion = $map['AppVersion'];
        }

        if (isset($map['AutoLoginStatus'])) {
            $model->autoLoginStatus = $map['AutoLoginStatus'];
        }

        if (isset($map['DevTag'])) {
            $model->devTag = $map['DevTag'];
        }

        if (isset($map['DevType'])) {
            $model->devType = $map['DevType'];
        }

        if (isset($map['DlpStatus'])) {
            $model->dlpStatus = $map['DlpStatus'];
        }

        if (isset($map['EdrStatus'])) {
            $model->edrStatus = $map['EdrStatus'];
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['IaStatus'])) {
            $model->iaStatus = $map['IaStatus'];
        }

        if (isset($map['MinuteTs'])) {
            $model->minuteTs = $map['MinuteTs'];
        }

        if (isset($map['NacStatus'])) {
            $model->nacStatus = $map['NacStatus'];
        }

        if (isset($map['PaStatus'])) {
            $model->paStatus = $map['PaStatus'];
        }

        if (isset($map['SaseUserId'])) {
            $model->saseUserId = $map['SaseUserId'];
        }

        if (isset($map['UsedCpu'])) {
            $model->usedCpu = $map['UsedCpu'];
        }

        if (isset($map['UsedMemory'])) {
            $model->usedMemory = $map['UsedMemory'];
        }

        if (isset($map['Username'])) {
            $model->username = $map['Username'];
        }

        return $model;
    }
}
