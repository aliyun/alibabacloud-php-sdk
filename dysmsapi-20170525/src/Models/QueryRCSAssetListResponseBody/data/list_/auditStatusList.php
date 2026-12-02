<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponseBody\data\list_;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponseBody\data\list_\auditStatusList\auditFailInfo;

class auditStatusList extends Model
{
    /**
     * @var auditFailInfo
     */
    public $auditFailInfo;

    /**
     * @var int
     */
    public $auditStatus;

    /**
     * @var int
     */
    public $bizProductType;

    /**
     * @var int
     */
    public $carrier;
    protected $_name = [
        'auditFailInfo' => 'AuditFailInfo',
        'auditStatus' => 'AuditStatus',
        'bizProductType' => 'BizProductType',
        'carrier' => 'Carrier',
    ];

    public function validate()
    {
        if (null !== $this->auditFailInfo) {
            $this->auditFailInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->auditFailInfo) {
            $res['AuditFailInfo'] = null !== $this->auditFailInfo ? $this->auditFailInfo->toArray($noStream) : $this->auditFailInfo;
        }

        if (null !== $this->auditStatus) {
            $res['AuditStatus'] = $this->auditStatus;
        }

        if (null !== $this->bizProductType) {
            $res['BizProductType'] = $this->bizProductType;
        }

        if (null !== $this->carrier) {
            $res['Carrier'] = $this->carrier;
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
        if (isset($map['AuditFailInfo'])) {
            $model->auditFailInfo = auditFailInfo::fromMap($map['AuditFailInfo']);
        }

        if (isset($map['AuditStatus'])) {
            $model->auditStatus = $map['AuditStatus'];
        }

        if (isset($map['BizProductType'])) {
            $model->bizProductType = $map['BizProductType'];
        }

        if (isset($map['Carrier'])) {
            $model->carrier = $map['Carrier'];
        }

        return $model;
    }
}
