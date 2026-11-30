<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Marketing_event\V20210101\Models\QueryAllActivityInfoResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $activityId;

    /**
     * @var string
     */
    public $channelName;

    /**
     * @var string
     */
    public $companyName;

    /**
     * @var string[]
     */
    public $customerLabels;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var string
     */
    public $email;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $isVipCustomer;

    /**
     * @var string
     */
    public $mobile;

    /**
     * @var string
     */
    public $QRCode;

    /**
     * @var string
     */
    public $reportFields;
    protected $_name = [
        'activityId' => 'ActivityId',
        'channelName' => 'ChannelName',
        'companyName' => 'CompanyName',
        'customerLabels' => 'CustomerLabels',
        'customerName' => 'CustomerName',
        'email' => 'Email',
        'id' => 'Id',
        'isVipCustomer' => 'IsVipCustomer',
        'mobile' => 'Mobile',
        'QRCode' => 'QRCode',
        'reportFields' => 'ReportFields',
    ];

    public function validate()
    {
        if (\is_array($this->customerLabels)) {
            Model::validateArray($this->customerLabels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activityId) {
            $res['ActivityId'] = $this->activityId;
        }

        if (null !== $this->channelName) {
            $res['ChannelName'] = $this->channelName;
        }

        if (null !== $this->companyName) {
            $res['CompanyName'] = $this->companyName;
        }

        if (null !== $this->customerLabels) {
            if (\is_array($this->customerLabels)) {
                $res['CustomerLabels'] = [];
                $n1 = 0;
                foreach ($this->customerLabels as $item1) {
                    $res['CustomerLabels'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->email) {
            $res['Email'] = $this->email;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->isVipCustomer) {
            $res['IsVipCustomer'] = $this->isVipCustomer;
        }

        if (null !== $this->mobile) {
            $res['Mobile'] = $this->mobile;
        }

        if (null !== $this->QRCode) {
            $res['QRCode'] = $this->QRCode;
        }

        if (null !== $this->reportFields) {
            $res['ReportFields'] = $this->reportFields;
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
        if (isset($map['ActivityId'])) {
            $model->activityId = $map['ActivityId'];
        }

        if (isset($map['ChannelName'])) {
            $model->channelName = $map['ChannelName'];
        }

        if (isset($map['CompanyName'])) {
            $model->companyName = $map['CompanyName'];
        }

        if (isset($map['CustomerLabels'])) {
            if (!empty($map['CustomerLabels'])) {
                $model->customerLabels = [];
                $n1 = 0;
                foreach ($map['CustomerLabels'] as $item1) {
                    $model->customerLabels[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['Email'])) {
            $model->email = $map['Email'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IsVipCustomer'])) {
            $model->isVipCustomer = $map['IsVipCustomer'];
        }

        if (isset($map['Mobile'])) {
            $model->mobile = $map['Mobile'];
        }

        if (isset($map['QRCode'])) {
            $model->QRCode = $map['QRCode'];
        }

        if (isset($map['ReportFields'])) {
            $model->reportFields = $map['ReportFields'];
        }

        return $model;
    }
}
