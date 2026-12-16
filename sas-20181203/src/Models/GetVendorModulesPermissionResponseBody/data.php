<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetVendorModulesPermissionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetVendorModulesPermissionResponseBody\data\modulePermissionInfoList;

class data extends Model
{
    /**
     * @var modulePermissionInfoList[]
     */
    public $modulePermissionInfoList;

    /**
     * @var string
     */
    public $vendor;
    protected $_name = [
        'modulePermissionInfoList' => 'ModulePermissionInfoList',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        if (\is_array($this->modulePermissionInfoList)) {
            Model::validateArray($this->modulePermissionInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modulePermissionInfoList) {
            if (\is_array($this->modulePermissionInfoList)) {
                $res['ModulePermissionInfoList'] = [];
                $n1 = 0;
                foreach ($this->modulePermissionInfoList as $item1) {
                    $res['ModulePermissionInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['ModulePermissionInfoList'])) {
            if (!empty($map['ModulePermissionInfoList'])) {
                $model->modulePermissionInfoList = [];
                $n1 = 0;
                foreach ($map['ModulePermissionInfoList'] as $item1) {
                    $model->modulePermissionInfoList[$n1] = modulePermissionInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
