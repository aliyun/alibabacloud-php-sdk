<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerInvitationListResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $cancellationTime;

    /**
     * @var string
     */
    public $cancelledBy;

    /**
     * @var int
     */
    public $customerRebateType;

    /**
     * @var string
     */
    public $invitationEmail;

    /**
     * @var int
     */
    public $invitationId;

    /**
     * @var int
     */
    public $invitationStatus;

    /**
     * @var string
     */
    public $nickname;

    /**
     * @var int
     */
    public $recordId;
    protected $_name = [
        'cancellationTime' => 'CancellationTime',
        'cancelledBy' => 'CancelledBy',
        'customerRebateType' => 'CustomerRebateType',
        'invitationEmail' => 'InvitationEmail',
        'invitationId' => 'InvitationId',
        'invitationStatus' => 'InvitationStatus',
        'nickname' => 'Nickname',
        'recordId' => 'RecordId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cancellationTime) {
            $res['CancellationTime'] = $this->cancellationTime;
        }

        if (null !== $this->cancelledBy) {
            $res['CancelledBy'] = $this->cancelledBy;
        }

        if (null !== $this->customerRebateType) {
            $res['CustomerRebateType'] = $this->customerRebateType;
        }

        if (null !== $this->invitationEmail) {
            $res['InvitationEmail'] = $this->invitationEmail;
        }

        if (null !== $this->invitationId) {
            $res['InvitationId'] = $this->invitationId;
        }

        if (null !== $this->invitationStatus) {
            $res['InvitationStatus'] = $this->invitationStatus;
        }

        if (null !== $this->nickname) {
            $res['Nickname'] = $this->nickname;
        }

        if (null !== $this->recordId) {
            $res['RecordId'] = $this->recordId;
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
        if (isset($map['CancellationTime'])) {
            $model->cancellationTime = $map['CancellationTime'];
        }

        if (isset($map['CancelledBy'])) {
            $model->cancelledBy = $map['CancelledBy'];
        }

        if (isset($map['CustomerRebateType'])) {
            $model->customerRebateType = $map['CustomerRebateType'];
        }

        if (isset($map['InvitationEmail'])) {
            $model->invitationEmail = $map['InvitationEmail'];
        }

        if (isset($map['InvitationId'])) {
            $model->invitationId = $map['InvitationId'];
        }

        if (isset($map['InvitationStatus'])) {
            $model->invitationStatus = $map['InvitationStatus'];
        }

        if (isset($map['Nickname'])) {
            $model->nickname = $map['Nickname'];
        }

        if (isset($map['RecordId'])) {
            $model->recordId = $map['RecordId'];
        }

        return $model;
    }
}
