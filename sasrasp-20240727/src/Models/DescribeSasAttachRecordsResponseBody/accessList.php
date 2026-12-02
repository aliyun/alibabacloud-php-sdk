<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasAttachRecordsResponseBody;

use AlibabaCloud\Dara\Model;

class accessList extends Model
{
    /**
     * @var int
     */
    public $allAttachNum;

    /**
     * @var string
     */
    public $assetType;

    /**
     * @var string
     */
    public $attachRegionId;

    /**
     * @var int
     */
    public $attachState;

    /**
     * @var string
     */
    public $attachSwitch;

    /**
     * @var string
     */
    public $installMsg;

    /**
     * @var int
     */
    public $installState;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $internetIp;

    /**
     * @var string
     */
    public $intranetIp;

    /**
     * @var int
     */
    public $successAttachNum;

    /**
     * @var string
     */
    public $targetId;

    /**
     * @var string
     */
    public $vendorName;
    protected $_name = [
        'allAttachNum' => 'AllAttachNum',
        'assetType' => 'AssetType',
        'attachRegionId' => 'AttachRegionId',
        'attachState' => 'AttachState',
        'attachSwitch' => 'AttachSwitch',
        'installMsg' => 'InstallMsg',
        'installState' => 'InstallState',
        'instanceName' => 'InstanceName',
        'internetIp' => 'InternetIp',
        'intranetIp' => 'IntranetIp',
        'successAttachNum' => 'SuccessAttachNum',
        'targetId' => 'TargetId',
        'vendorName' => 'VendorName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allAttachNum) {
            $res['AllAttachNum'] = $this->allAttachNum;
        }

        if (null !== $this->assetType) {
            $res['AssetType'] = $this->assetType;
        }

        if (null !== $this->attachRegionId) {
            $res['AttachRegionId'] = $this->attachRegionId;
        }

        if (null !== $this->attachState) {
            $res['AttachState'] = $this->attachState;
        }

        if (null !== $this->attachSwitch) {
            $res['AttachSwitch'] = $this->attachSwitch;
        }

        if (null !== $this->installMsg) {
            $res['InstallMsg'] = $this->installMsg;
        }

        if (null !== $this->installState) {
            $res['InstallState'] = $this->installState;
        }

        if (null !== $this->instanceName) {
            $res['InstanceName'] = $this->instanceName;
        }

        if (null !== $this->internetIp) {
            $res['InternetIp'] = $this->internetIp;
        }

        if (null !== $this->intranetIp) {
            $res['IntranetIp'] = $this->intranetIp;
        }

        if (null !== $this->successAttachNum) {
            $res['SuccessAttachNum'] = $this->successAttachNum;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
        }

        if (null !== $this->vendorName) {
            $res['VendorName'] = $this->vendorName;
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
        if (isset($map['AllAttachNum'])) {
            $model->allAttachNum = $map['AllAttachNum'];
        }

        if (isset($map['AssetType'])) {
            $model->assetType = $map['AssetType'];
        }

        if (isset($map['AttachRegionId'])) {
            $model->attachRegionId = $map['AttachRegionId'];
        }

        if (isset($map['AttachState'])) {
            $model->attachState = $map['AttachState'];
        }

        if (isset($map['AttachSwitch'])) {
            $model->attachSwitch = $map['AttachSwitch'];
        }

        if (isset($map['InstallMsg'])) {
            $model->installMsg = $map['InstallMsg'];
        }

        if (isset($map['InstallState'])) {
            $model->installState = $map['InstallState'];
        }

        if (isset($map['InstanceName'])) {
            $model->instanceName = $map['InstanceName'];
        }

        if (isset($map['InternetIp'])) {
            $model->internetIp = $map['InternetIp'];
        }

        if (isset($map['IntranetIp'])) {
            $model->intranetIp = $map['IntranetIp'];
        }

        if (isset($map['SuccessAttachNum'])) {
            $model->successAttachNum = $map['SuccessAttachNum'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        if (isset($map['VendorName'])) {
            $model->vendorName = $map['VendorName'];
        }

        return $model;
    }
}
