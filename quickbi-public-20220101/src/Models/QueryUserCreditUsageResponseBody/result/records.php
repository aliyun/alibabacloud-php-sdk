<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Quickbipublic\V20220101\Models\QueryUserCreditUsageResponseBody\result;

use AlibabaCloud\Dara\Model;

class records extends Model
{
    /**
     * @var float
     */
    public $consumeProgress;

    /**
     * @var float
     */
    public $creditLimit;

    /**
     * @var string
     */
    public $nick;

    /**
     * @var float
     */
    public $remainingCredit;

    /**
     * @var float
     */
    public $usedCredit;

    /**
     * @var string
     */
    public $userId;

    /**
     * @var string
     */
    public $yunAccount;
    protected $_name = [
        'consumeProgress' => 'ConsumeProgress',
        'creditLimit' => 'CreditLimit',
        'nick' => 'Nick',
        'remainingCredit' => 'RemainingCredit',
        'usedCredit' => 'UsedCredit',
        'userId' => 'UserId',
        'yunAccount' => 'YunAccount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consumeProgress) {
            $res['ConsumeProgress'] = $this->consumeProgress;
        }

        if (null !== $this->creditLimit) {
            $res['CreditLimit'] = $this->creditLimit;
        }

        if (null !== $this->nick) {
            $res['Nick'] = $this->nick;
        }

        if (null !== $this->remainingCredit) {
            $res['RemainingCredit'] = $this->remainingCredit;
        }

        if (null !== $this->usedCredit) {
            $res['UsedCredit'] = $this->usedCredit;
        }

        if (null !== $this->userId) {
            $res['UserId'] = $this->userId;
        }

        if (null !== $this->yunAccount) {
            $res['YunAccount'] = $this->yunAccount;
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
        if (isset($map['ConsumeProgress'])) {
            $model->consumeProgress = $map['ConsumeProgress'];
        }

        if (isset($map['CreditLimit'])) {
            $model->creditLimit = $map['CreditLimit'];
        }

        if (isset($map['Nick'])) {
            $model->nick = $map['Nick'];
        }

        if (isset($map['RemainingCredit'])) {
            $model->remainingCredit = $map['RemainingCredit'];
        }

        if (isset($map['UsedCredit'])) {
            $model->usedCredit = $map['UsedCredit'];
        }

        if (isset($map['UserId'])) {
            $model->userId = $map['UserId'];
        }

        if (isset($map['YunAccount'])) {
            $model->yunAccount = $map['YunAccount'];
        }

        return $model;
    }
}
