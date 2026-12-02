<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models;

use AlibabaCloud\Dara\Model;

class ModifyDiskSizeRequest extends Model
{
    /**
     * @var bool
     */
    public $autoPay;

    /**
     * @var string
     */
    public $diskRole;

    /**
     * @var bool
     */
    public $fastMode;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $nodeGroupId;

    /**
     * @var string
     */
    public $promotionOptionNo;

    /**
     * @var int
     */
    public $target;

    /**
     * @var int
     */
    public $walTarget;
    protected $_name = [
        'autoPay' => 'AutoPay',
        'diskRole' => 'DiskRole',
        'fastMode' => 'FastMode',
        'instanceId' => 'InstanceId',
        'nodeGroupId' => 'NodeGroupId',
        'promotionOptionNo' => 'PromotionOptionNo',
        'target' => 'Target',
        'walTarget' => 'WalTarget',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoPay) {
            $res['AutoPay'] = $this->autoPay;
        }

        if (null !== $this->diskRole) {
            $res['DiskRole'] = $this->diskRole;
        }

        if (null !== $this->fastMode) {
            $res['FastMode'] = $this->fastMode;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->nodeGroupId) {
            $res['NodeGroupId'] = $this->nodeGroupId;
        }

        if (null !== $this->promotionOptionNo) {
            $res['PromotionOptionNo'] = $this->promotionOptionNo;
        }

        if (null !== $this->target) {
            $res['Target'] = $this->target;
        }

        if (null !== $this->walTarget) {
            $res['WalTarget'] = $this->walTarget;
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
        if (isset($map['AutoPay'])) {
            $model->autoPay = $map['AutoPay'];
        }

        if (isset($map['DiskRole'])) {
            $model->diskRole = $map['DiskRole'];
        }

        if (isset($map['FastMode'])) {
            $model->fastMode = $map['FastMode'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['NodeGroupId'])) {
            $model->nodeGroupId = $map['NodeGroupId'];
        }

        if (isset($map['PromotionOptionNo'])) {
            $model->promotionOptionNo = $map['PromotionOptionNo'];
        }

        if (isset($map['Target'])) {
            $model->target = $map['Target'];
        }

        if (isset($map['WalTarget'])) {
            $model->walTarget = $map['WalTarget'];
        }

        return $model;
    }
}
