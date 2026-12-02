<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;

class DescribeSasAttachRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $applicationId;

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
    public $ecsUuID;

    /**
     * @var string[]
     */
    public $hostIdList;

    /**
     * @var string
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
     * @var string
     */
    public $lang;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $saeAppId;

    /**
     * @var string
     */
    public $vendorName;
    protected $_name = [
        'applicationId' => 'ApplicationId',
        'attachRegionId' => 'AttachRegionId',
        'attachState' => 'AttachState',
        'attachSwitch' => 'AttachSwitch',
        'ecsUuID' => 'EcsUuID',
        'hostIdList' => 'HostIdList',
        'installState' => 'InstallState',
        'instanceName' => 'InstanceName',
        'internetIp' => 'InternetIp',
        'intranetIp' => 'IntranetIp',
        'lang' => 'Lang',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'saeAppId' => 'SaeAppId',
        'vendorName' => 'VendorName',
    ];

    public function validate()
    {
        if (\is_array($this->hostIdList)) {
            Model::validateArray($this->hostIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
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

        if (null !== $this->ecsUuID) {
            $res['EcsUuID'] = $this->ecsUuID;
        }

        if (null !== $this->hostIdList) {
            if (\is_array($this->hostIdList)) {
                $res['HostIdList'] = [];
                $n1 = 0;
                foreach ($this->hostIdList as $item1) {
                    $res['HostIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->saeAppId) {
            $res['SaeAppId'] = $this->saeAppId;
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
        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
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

        if (isset($map['EcsUuID'])) {
            $model->ecsUuID = $map['EcsUuID'];
        }

        if (isset($map['HostIdList'])) {
            if (!empty($map['HostIdList'])) {
                $model->hostIdList = [];
                $n1 = 0;
                foreach ($map['HostIdList'] as $item1) {
                    $model->hostIdList[$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['SaeAppId'])) {
            $model->saeAppId = $map['SaeAppId'];
        }

        if (isset($map['VendorName'])) {
            $model->vendorName = $map['VendorName'];
        }

        return $model;
    }
}
