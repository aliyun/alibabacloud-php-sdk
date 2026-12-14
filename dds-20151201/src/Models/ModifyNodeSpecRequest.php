<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dds\V20151201\Models;

use AlibabaCloud\Dara\Model;

class ModifyNodeSpecRequest extends Model
{
    /**
     * @var bool
     */
    public $alignPrimaryZone;

    /**
     * @var bool
     */
    public $autoPay;

    /**
     * @var string
     */
    public $businessInfo;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $couponNo;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $effectiveTime;

    /**
     * @var string
     */
    public $fromApp;

    /**
     * @var string
     */
    public $nodeClass;

    /**
     * @var string
     */
    public $nodeId;

    /**
     * @var int
     */
    public $nodeStorage;

    /**
     * @var string
     */
    public $orderType;

    /**
     * @var string
     */
    public $ownerAccount;

    /**
     * @var int
     */
    public $ownerId;

    /**
     * @var int
     */
    public $readonlyReplicas;

    /**
     * @var string
     */
    public $resourceOwnerAccount;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var string
     */
    public $switchTime;

    /**
     * @var string
     */
    public $targetHiddenZoneId;

    /**
     * @var string
     */
    public $targetSecondaryZoneId;

    /**
     * @var string
     */
    public $targetVswitchId;

    /**
     * @var string
     */
    public $targetZoneId;
    protected $_name = [
        'alignPrimaryZone' => 'AlignPrimaryZone',
        'autoPay' => 'AutoPay',
        'businessInfo' => 'BusinessInfo',
        'clientToken' => 'ClientToken',
        'couponNo' => 'CouponNo',
        'DBInstanceId' => 'DBInstanceId',
        'dryRun' => 'DryRun',
        'effectiveTime' => 'EffectiveTime',
        'fromApp' => 'FromApp',
        'nodeClass' => 'NodeClass',
        'nodeId' => 'NodeId',
        'nodeStorage' => 'NodeStorage',
        'orderType' => 'OrderType',
        'ownerAccount' => 'OwnerAccount',
        'ownerId' => 'OwnerId',
        'readonlyReplicas' => 'ReadonlyReplicas',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceOwnerId' => 'ResourceOwnerId',
        'switchTime' => 'SwitchTime',
        'targetHiddenZoneId' => 'TargetHiddenZoneId',
        'targetSecondaryZoneId' => 'TargetSecondaryZoneId',
        'targetVswitchId' => 'TargetVswitchId',
        'targetZoneId' => 'TargetZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alignPrimaryZone) {
            $res['AlignPrimaryZone'] = $this->alignPrimaryZone;
        }

        if (null !== $this->autoPay) {
            $res['AutoPay'] = $this->autoPay;
        }

        if (null !== $this->businessInfo) {
            $res['BusinessInfo'] = $this->businessInfo;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->couponNo) {
            $res['CouponNo'] = $this->couponNo;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->effectiveTime) {
            $res['EffectiveTime'] = $this->effectiveTime;
        }

        if (null !== $this->fromApp) {
            $res['FromApp'] = $this->fromApp;
        }

        if (null !== $this->nodeClass) {
            $res['NodeClass'] = $this->nodeClass;
        }

        if (null !== $this->nodeId) {
            $res['NodeId'] = $this->nodeId;
        }

        if (null !== $this->nodeStorage) {
            $res['NodeStorage'] = $this->nodeStorage;
        }

        if (null !== $this->orderType) {
            $res['OrderType'] = $this->orderType;
        }

        if (null !== $this->ownerAccount) {
            $res['OwnerAccount'] = $this->ownerAccount;
        }

        if (null !== $this->ownerId) {
            $res['OwnerId'] = $this->ownerId;
        }

        if (null !== $this->readonlyReplicas) {
            $res['ReadonlyReplicas'] = $this->readonlyReplicas;
        }

        if (null !== $this->resourceOwnerAccount) {
            $res['ResourceOwnerAccount'] = $this->resourceOwnerAccount;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->switchTime) {
            $res['SwitchTime'] = $this->switchTime;
        }

        if (null !== $this->targetHiddenZoneId) {
            $res['TargetHiddenZoneId'] = $this->targetHiddenZoneId;
        }

        if (null !== $this->targetSecondaryZoneId) {
            $res['TargetSecondaryZoneId'] = $this->targetSecondaryZoneId;
        }

        if (null !== $this->targetVswitchId) {
            $res['TargetVswitchId'] = $this->targetVswitchId;
        }

        if (null !== $this->targetZoneId) {
            $res['TargetZoneId'] = $this->targetZoneId;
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
        if (isset($map['AlignPrimaryZone'])) {
            $model->alignPrimaryZone = $map['AlignPrimaryZone'];
        }

        if (isset($map['AutoPay'])) {
            $model->autoPay = $map['AutoPay'];
        }

        if (isset($map['BusinessInfo'])) {
            $model->businessInfo = $map['BusinessInfo'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['CouponNo'])) {
            $model->couponNo = $map['CouponNo'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EffectiveTime'])) {
            $model->effectiveTime = $map['EffectiveTime'];
        }

        if (isset($map['FromApp'])) {
            $model->fromApp = $map['FromApp'];
        }

        if (isset($map['NodeClass'])) {
            $model->nodeClass = $map['NodeClass'];
        }

        if (isset($map['NodeId'])) {
            $model->nodeId = $map['NodeId'];
        }

        if (isset($map['NodeStorage'])) {
            $model->nodeStorage = $map['NodeStorage'];
        }

        if (isset($map['OrderType'])) {
            $model->orderType = $map['OrderType'];
        }

        if (isset($map['OwnerAccount'])) {
            $model->ownerAccount = $map['OwnerAccount'];
        }

        if (isset($map['OwnerId'])) {
            $model->ownerId = $map['OwnerId'];
        }

        if (isset($map['ReadonlyReplicas'])) {
            $model->readonlyReplicas = $map['ReadonlyReplicas'];
        }

        if (isset($map['ResourceOwnerAccount'])) {
            $model->resourceOwnerAccount = $map['ResourceOwnerAccount'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['SwitchTime'])) {
            $model->switchTime = $map['SwitchTime'];
        }

        if (isset($map['TargetHiddenZoneId'])) {
            $model->targetHiddenZoneId = $map['TargetHiddenZoneId'];
        }

        if (isset($map['TargetSecondaryZoneId'])) {
            $model->targetSecondaryZoneId = $map['TargetSecondaryZoneId'];
        }

        if (isset($map['TargetVswitchId'])) {
            $model->targetVswitchId = $map['TargetVswitchId'];
        }

        if (isset($map['TargetZoneId'])) {
            $model->targetZoneId = $map['TargetZoneId'];
        }

        return $model;
    }
}
