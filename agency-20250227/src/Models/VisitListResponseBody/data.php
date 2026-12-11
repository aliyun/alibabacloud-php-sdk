<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\VisitListResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $checkInTime;

    /**
     * @var int
     */
    public $creatorId;

    /**
     * @var string
     */
    public $creatorName;

    /**
     * @var string
     */
    public $customerAccount;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var int
     */
    public $customerUid;

    /**
     * @var int
     */
    public $evolveId;

    /**
     * @var string
     */
    public $evolveTime;

    /**
     * @var int
     */
    public $partnerUid;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $visitAddress;

    /**
     * @var string
     */
    public $visitDate;

    /**
     * @var int
     */
    public $visitId;

    /**
     * @var string
     */
    public $visitTitle;

    /**
     * @var int
     */
    public $visitType;
    protected $_name = [
        'checkInTime' => 'CheckInTime',
        'creatorId' => 'CreatorId',
        'creatorName' => 'CreatorName',
        'customerAccount' => 'CustomerAccount',
        'customerName' => 'CustomerName',
        'customerUid' => 'CustomerUid',
        'evolveId' => 'EvolveId',
        'evolveTime' => 'EvolveTime',
        'partnerUid' => 'PartnerUid',
        'status' => 'Status',
        'visitAddress' => 'VisitAddress',
        'visitDate' => 'VisitDate',
        'visitId' => 'VisitId',
        'visitTitle' => 'VisitTitle',
        'visitType' => 'VisitType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkInTime) {
            $res['CheckInTime'] = $this->checkInTime;
        }

        if (null !== $this->creatorId) {
            $res['CreatorId'] = $this->creatorId;
        }

        if (null !== $this->creatorName) {
            $res['CreatorName'] = $this->creatorName;
        }

        if (null !== $this->customerAccount) {
            $res['CustomerAccount'] = $this->customerAccount;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->customerUid) {
            $res['CustomerUid'] = $this->customerUid;
        }

        if (null !== $this->evolveId) {
            $res['EvolveId'] = $this->evolveId;
        }

        if (null !== $this->evolveTime) {
            $res['EvolveTime'] = $this->evolveTime;
        }

        if (null !== $this->partnerUid) {
            $res['PartnerUid'] = $this->partnerUid;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->visitAddress) {
            $res['VisitAddress'] = $this->visitAddress;
        }

        if (null !== $this->visitDate) {
            $res['VisitDate'] = $this->visitDate;
        }

        if (null !== $this->visitId) {
            $res['VisitId'] = $this->visitId;
        }

        if (null !== $this->visitTitle) {
            $res['VisitTitle'] = $this->visitTitle;
        }

        if (null !== $this->visitType) {
            $res['VisitType'] = $this->visitType;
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
        if (isset($map['CheckInTime'])) {
            $model->checkInTime = $map['CheckInTime'];
        }

        if (isset($map['CreatorId'])) {
            $model->creatorId = $map['CreatorId'];
        }

        if (isset($map['CreatorName'])) {
            $model->creatorName = $map['CreatorName'];
        }

        if (isset($map['CustomerAccount'])) {
            $model->customerAccount = $map['CustomerAccount'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['CustomerUid'])) {
            $model->customerUid = $map['CustomerUid'];
        }

        if (isset($map['EvolveId'])) {
            $model->evolveId = $map['EvolveId'];
        }

        if (isset($map['EvolveTime'])) {
            $model->evolveTime = $map['EvolveTime'];
        }

        if (isset($map['PartnerUid'])) {
            $model->partnerUid = $map['PartnerUid'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['VisitAddress'])) {
            $model->visitAddress = $map['VisitAddress'];
        }

        if (isset($map['VisitDate'])) {
            $model->visitDate = $map['VisitDate'];
        }

        if (isset($map['VisitId'])) {
            $model->visitId = $map['VisitId'];
        }

        if (isset($map['VisitTitle'])) {
            $model->visitTitle = $map['VisitTitle'];
        }

        if (isset($map['VisitType'])) {
            $model->visitType = $map['VisitType'];
        }

        return $model;
    }
}
