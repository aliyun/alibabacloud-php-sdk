<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListResponseBody\data;

use AlibabaCloud\Dara\Model;

class intelligenceList extends Model
{
    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $intelligenceId;

    /**
     * @var string
     */
    public $intelligenceName;

    /**
     * @var int
     */
    public $intelligenceStatus;

    /**
     * @var int
     */
    public $intelligenceType;

    /**
     * @var string
     */
    public $recommendReason;

    /**
     * @var int
     */
    public $uid;
    protected $_name = [
        'businessRelationType' => 'BusinessRelationType',
        'customerName' => 'CustomerName',
        'gmtCreate' => 'GmtCreate',
        'id' => 'Id',
        'intelligenceId' => 'IntelligenceId',
        'intelligenceName' => 'IntelligenceName',
        'intelligenceStatus' => 'IntelligenceStatus',
        'intelligenceType' => 'IntelligenceType',
        'recommendReason' => 'RecommendReason',
        'uid' => 'Uid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->intelligenceId) {
            $res['IntelligenceId'] = $this->intelligenceId;
        }

        if (null !== $this->intelligenceName) {
            $res['IntelligenceName'] = $this->intelligenceName;
        }

        if (null !== $this->intelligenceStatus) {
            $res['IntelligenceStatus'] = $this->intelligenceStatus;
        }

        if (null !== $this->intelligenceType) {
            $res['IntelligenceType'] = $this->intelligenceType;
        }

        if (null !== $this->recommendReason) {
            $res['RecommendReason'] = $this->recommendReason;
        }

        if (null !== $this->uid) {
            $res['Uid'] = $this->uid;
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
        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IntelligenceId'])) {
            $model->intelligenceId = $map['IntelligenceId'];
        }

        if (isset($map['IntelligenceName'])) {
            $model->intelligenceName = $map['IntelligenceName'];
        }

        if (isset($map['IntelligenceStatus'])) {
            $model->intelligenceStatus = $map['IntelligenceStatus'];
        }

        if (isset($map['IntelligenceType'])) {
            $model->intelligenceType = $map['IntelligenceType'];
        }

        if (isset($map['RecommendReason'])) {
            $model->recommendReason = $map['RecommendReason'];
        }

        if (isset($map['Uid'])) {
            $model->uid = $map['Uid'];
        }

        return $model;
    }
}
