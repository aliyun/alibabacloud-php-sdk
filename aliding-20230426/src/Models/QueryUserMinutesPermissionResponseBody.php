<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models;

use AlibabaCloud\Dara\Model;

class QueryUserMinutesPermissionResponseBody extends Model
{
    /**
     * @var bool
     */
    public $hasPermission;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $roleType;

    /**
     * @var string
     */
    public $staffId;

    /**
     * @var string
     */
    public $taskUuid;

    /**
     * @var string
     */
    public $vendorRequestId;

    /**
     * @var string
     */
    public $vendorType;
    protected $_name = [
        'hasPermission' => 'hasPermission',
        'requestId' => 'requestId',
        'roleType' => 'roleType',
        'staffId' => 'staffId',
        'taskUuid' => 'taskUuid',
        'vendorRequestId' => 'vendorRequestId',
        'vendorType' => 'vendorType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hasPermission) {
            $res['hasPermission'] = $this->hasPermission;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->roleType) {
            $res['roleType'] = $this->roleType;
        }

        if (null !== $this->staffId) {
            $res['staffId'] = $this->staffId;
        }

        if (null !== $this->taskUuid) {
            $res['taskUuid'] = $this->taskUuid;
        }

        if (null !== $this->vendorRequestId) {
            $res['vendorRequestId'] = $this->vendorRequestId;
        }

        if (null !== $this->vendorType) {
            $res['vendorType'] = $this->vendorType;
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
        if (isset($map['hasPermission'])) {
            $model->hasPermission = $map['hasPermission'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['roleType'])) {
            $model->roleType = $map['roleType'];
        }

        if (isset($map['staffId'])) {
            $model->staffId = $map['staffId'];
        }

        if (isset($map['taskUuid'])) {
            $model->taskUuid = $map['taskUuid'];
        }

        if (isset($map['vendorRequestId'])) {
            $model->vendorRequestId = $map['vendorRequestId'];
        }

        if (isset($map['vendorType'])) {
            $model->vendorType = $map['vendorType'];
        }

        return $model;
    }
}
