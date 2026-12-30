<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220\Models;

use AlibabaCloud\Dara\Model;

class ClaimCodeResponseBody extends Model
{
    /**
     * @var string
     */
    public $activityCode;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $effectiveTime;

    /**
     * @var string
     */
    public $expireTime;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $msg;

    /**
     * @var int
     */
    public $niche;

    /**
     * @var int
     */
    public $ownerHid;

    /**
     * @var int
     */
    public $ownerId;

    /**
     * @var string
     */
    public $promotionCode;

    /**
     * @var int
     */
    public $restrictAllUser;

    /**
     * @var int
     */
    public $restrictSingleUser;

    /**
     * @var int
     */
    public $suitableCrow;
    protected $_name = [
        'activityCode' => 'activityCode',
        'code' => 'code',
        'effectiveTime' => 'effectiveTime',
        'expireTime' => 'expireTime',
        'id' => 'id',
        'msg' => 'msg',
        'niche' => 'niche',
        'ownerHid' => 'ownerHid',
        'ownerId' => 'ownerId',
        'promotionCode' => 'promotionCode',
        'restrictAllUser' => 'restrictAllUser',
        'restrictSingleUser' => 'restrictSingleUser',
        'suitableCrow' => 'suitableCrow',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activityCode) {
            $res['activityCode'] = $this->activityCode;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->effectiveTime) {
            $res['effectiveTime'] = $this->effectiveTime;
        }

        if (null !== $this->expireTime) {
            $res['expireTime'] = $this->expireTime;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->msg) {
            $res['msg'] = $this->msg;
        }

        if (null !== $this->niche) {
            $res['niche'] = $this->niche;
        }

        if (null !== $this->ownerHid) {
            $res['ownerHid'] = $this->ownerHid;
        }

        if (null !== $this->ownerId) {
            $res['ownerId'] = $this->ownerId;
        }

        if (null !== $this->promotionCode) {
            $res['promotionCode'] = $this->promotionCode;
        }

        if (null !== $this->restrictAllUser) {
            $res['restrictAllUser'] = $this->restrictAllUser;
        }

        if (null !== $this->restrictSingleUser) {
            $res['restrictSingleUser'] = $this->restrictSingleUser;
        }

        if (null !== $this->suitableCrow) {
            $res['suitableCrow'] = $this->suitableCrow;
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
        if (isset($map['activityCode'])) {
            $model->activityCode = $map['activityCode'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['effectiveTime'])) {
            $model->effectiveTime = $map['effectiveTime'];
        }

        if (isset($map['expireTime'])) {
            $model->expireTime = $map['expireTime'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['msg'])) {
            $model->msg = $map['msg'];
        }

        if (isset($map['niche'])) {
            $model->niche = $map['niche'];
        }

        if (isset($map['ownerHid'])) {
            $model->ownerHid = $map['ownerHid'];
        }

        if (isset($map['ownerId'])) {
            $model->ownerId = $map['ownerId'];
        }

        if (isset($map['promotionCode'])) {
            $model->promotionCode = $map['promotionCode'];
        }

        if (isset($map['restrictAllUser'])) {
            $model->restrictAllUser = $map['restrictAllUser'];
        }

        if (isset($map['restrictSingleUser'])) {
            $model->restrictSingleUser = $map['restrictSingleUser'];
        }

        if (isset($map['suitableCrow'])) {
            $model->suitableCrow = $map['suitableCrow'];
        }

        return $model;
    }
}
