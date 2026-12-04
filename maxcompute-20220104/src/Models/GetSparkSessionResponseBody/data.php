<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSparkSessionResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $cluster;

    /**
     * @var string
     */
    public $errorMsg;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $livyAccessToken;

    /**
     * @var string
     */
    public $livyConfig;

    /**
     * @var string
     */
    public $livyInstId;

    /**
     * @var string
     */
    public $livyName;

    /**
     * @var string
     */
    public $livyQuotaNickName;

    /**
     * @var string
     */
    public $livyStatus;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $sparkConfig;

    /**
     * @var string
     */
    public $sparkId;

    /**
     * @var string
     */
    public $sparkKind;

    /**
     * @var string
     */
    public $sparkState;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var string
     */
    public $ticketId;

    /**
     * @var string
     */
    public $userId;

    /**
     * @var string
     */
    public $userType;
    protected $_name = [
        'cluster' => 'cluster',
        'errorMsg' => 'errorMsg',
        'gmtCreate' => 'gmtCreate',
        'gmtModified' => 'gmtModified',
        'livyAccessToken' => 'livyAccessToken',
        'livyConfig' => 'livyConfig',
        'livyInstId' => 'livyInstId',
        'livyName' => 'livyName',
        'livyQuotaNickName' => 'livyQuotaNickName',
        'livyStatus' => 'livyStatus',
        'projectName' => 'projectName',
        'sparkConfig' => 'sparkConfig',
        'sparkId' => 'sparkId',
        'sparkKind' => 'sparkKind',
        'sparkState' => 'sparkState',
        'status' => 'status',
        'tenantId' => 'tenantId',
        'ticketId' => 'ticketId',
        'userId' => 'userId',
        'userType' => 'userType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cluster) {
            $res['cluster'] = $this->cluster;
        }

        if (null !== $this->errorMsg) {
            $res['errorMsg'] = $this->errorMsg;
        }

        if (null !== $this->gmtCreate) {
            $res['gmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
        }

        if (null !== $this->livyAccessToken) {
            $res['livyAccessToken'] = $this->livyAccessToken;
        }

        if (null !== $this->livyConfig) {
            $res['livyConfig'] = $this->livyConfig;
        }

        if (null !== $this->livyInstId) {
            $res['livyInstId'] = $this->livyInstId;
        }

        if (null !== $this->livyName) {
            $res['livyName'] = $this->livyName;
        }

        if (null !== $this->livyQuotaNickName) {
            $res['livyQuotaNickName'] = $this->livyQuotaNickName;
        }

        if (null !== $this->livyStatus) {
            $res['livyStatus'] = $this->livyStatus;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->sparkConfig) {
            $res['sparkConfig'] = $this->sparkConfig;
        }

        if (null !== $this->sparkId) {
            $res['sparkId'] = $this->sparkId;
        }

        if (null !== $this->sparkKind) {
            $res['sparkKind'] = $this->sparkKind;
        }

        if (null !== $this->sparkState) {
            $res['sparkState'] = $this->sparkState;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
        }

        if (null !== $this->ticketId) {
            $res['ticketId'] = $this->ticketId;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
        }

        if (null !== $this->userType) {
            $res['userType'] = $this->userType;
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
        if (isset($map['cluster'])) {
            $model->cluster = $map['cluster'];
        }

        if (isset($map['errorMsg'])) {
            $model->errorMsg = $map['errorMsg'];
        }

        if (isset($map['gmtCreate'])) {
            $model->gmtCreate = $map['gmtCreate'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
        }

        if (isset($map['livyAccessToken'])) {
            $model->livyAccessToken = $map['livyAccessToken'];
        }

        if (isset($map['livyConfig'])) {
            $model->livyConfig = $map['livyConfig'];
        }

        if (isset($map['livyInstId'])) {
            $model->livyInstId = $map['livyInstId'];
        }

        if (isset($map['livyName'])) {
            $model->livyName = $map['livyName'];
        }

        if (isset($map['livyQuotaNickName'])) {
            $model->livyQuotaNickName = $map['livyQuotaNickName'];
        }

        if (isset($map['livyStatus'])) {
            $model->livyStatus = $map['livyStatus'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['sparkConfig'])) {
            $model->sparkConfig = $map['sparkConfig'];
        }

        if (isset($map['sparkId'])) {
            $model->sparkId = $map['sparkId'];
        }

        if (isset($map['sparkKind'])) {
            $model->sparkKind = $map['sparkKind'];
        }

        if (isset($map['sparkState'])) {
            $model->sparkState = $map['sparkState'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['ticketId'])) {
            $model->ticketId = $map['ticketId'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        if (isset($map['userType'])) {
            $model->userType = $map['userType'];
        }

        return $model;
    }
}
