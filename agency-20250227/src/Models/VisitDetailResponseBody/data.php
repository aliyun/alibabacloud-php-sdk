<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\VisitDetailResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Agency\V20250227\Models\VisitDetailResponseBody\data\noteList;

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
     * @var noteList[]
     */
    public $noteList;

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
    protected $_name = [
        'checkInTime' => 'CheckInTime',
        'creatorId' => 'CreatorId',
        'creatorName' => 'CreatorName',
        'customerAccount' => 'CustomerAccount',
        'customerName' => 'CustomerName',
        'customerUid' => 'CustomerUid',
        'noteList' => 'NoteList',
        'partnerUid' => 'PartnerUid',
        'status' => 'Status',
        'visitAddress' => 'VisitAddress',
        'visitDate' => 'VisitDate',
        'visitId' => 'VisitId',
        'visitTitle' => 'VisitTitle',
    ];

    public function validate()
    {
        if (\is_array($this->noteList)) {
            Model::validateArray($this->noteList);
        }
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

        if (null !== $this->noteList) {
            if (\is_array($this->noteList)) {
                $res['NoteList'] = [];
                $n1 = 0;
                foreach ($this->noteList as $item1) {
                    $res['NoteList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['NoteList'])) {
            if (!empty($map['NoteList'])) {
                $model->noteList = [];
                $n1 = 0;
                foreach ($map['NoteList'] as $item1) {
                    $model->noteList[$n1] = noteList::fromMap($item1);
                    ++$n1;
                }
            }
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

        return $model;
    }
}
