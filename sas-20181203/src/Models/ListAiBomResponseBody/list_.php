<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListAiBomResponseBody;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var string
     */
    public $bomName;

    /**
     * @var string
     */
    public $bomShowName;

    /**
     * @var int
     */
    public $bomType;

    /**
     * @var string
     */
    public $bomTypeShowName;

    /**
     * @var int
     */
    public $count;

    /**
     * @var string
     */
    public $extendInfo;

    /**
     * @var int
     */
    public $riskCount;
    protected $_name = [
        'bomName' => 'BomName',
        'bomShowName' => 'BomShowName',
        'bomType' => 'BomType',
        'bomTypeShowName' => 'BomTypeShowName',
        'count' => 'Count',
        'extendInfo' => 'ExtendInfo',
        'riskCount' => 'RiskCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bomName) {
            $res['BomName'] = $this->bomName;
        }

        if (null !== $this->bomShowName) {
            $res['BomShowName'] = $this->bomShowName;
        }

        if (null !== $this->bomType) {
            $res['BomType'] = $this->bomType;
        }

        if (null !== $this->bomTypeShowName) {
            $res['BomTypeShowName'] = $this->bomTypeShowName;
        }

        if (null !== $this->count) {
            $res['Count'] = $this->count;
        }

        if (null !== $this->extendInfo) {
            $res['ExtendInfo'] = $this->extendInfo;
        }

        if (null !== $this->riskCount) {
            $res['RiskCount'] = $this->riskCount;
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
        if (isset($map['BomName'])) {
            $model->bomName = $map['BomName'];
        }

        if (isset($map['BomShowName'])) {
            $model->bomShowName = $map['BomShowName'];
        }

        if (isset($map['BomType'])) {
            $model->bomType = $map['BomType'];
        }

        if (isset($map['BomTypeShowName'])) {
            $model->bomTypeShowName = $map['BomTypeShowName'];
        }

        if (isset($map['Count'])) {
            $model->count = $map['Count'];
        }

        if (isset($map['ExtendInfo'])) {
            $model->extendInfo = $map['ExtendInfo'];
        }

        if (isset($map['RiskCount'])) {
            $model->riskCount = $map['RiskCount'];
        }

        return $model;
    }
}
