<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class DescribeAuditStoragePriceRequest extends Model
{
    /**
     * @var float
     */
    public $assumedStorageGB;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var int
     */
    public $estimateHours;
    protected $_name = [
        'assumedStorageGB' => 'AssumedStorageGB',
        'commodityCode' => 'CommodityCode',
        'DBInstanceId' => 'DBInstanceId',
        'estimateHours' => 'EstimateHours',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assumedStorageGB) {
            $res['AssumedStorageGB'] = $this->assumedStorageGB;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->estimateHours) {
            $res['EstimateHours'] = $this->estimateHours;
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
        if (isset($map['AssumedStorageGB'])) {
            $model->assumedStorageGB = $map['AssumedStorageGB'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['EstimateHours'])) {
            $model->estimateHours = $map['EstimateHours'];
        }

        return $model;
    }
}
