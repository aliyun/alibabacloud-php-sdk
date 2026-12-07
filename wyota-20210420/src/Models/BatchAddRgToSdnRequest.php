<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class BatchAddRgToSdnRequest extends Model
{
    /**
     * @var string
     */
    public $officeSiteId;

    /**
     * @var string
     */
    public $officeSiteRegion;

    /**
     * @var string
     */
    public $resourceGroupIdJsonList;

    /**
     * @var string
     */
    public $resourceGroupNameJsonList;
    protected $_name = [
        'officeSiteId' => 'OfficeSiteId',
        'officeSiteRegion' => 'OfficeSiteRegion',
        'resourceGroupIdJsonList' => 'ResourceGroupIdJsonList',
        'resourceGroupNameJsonList' => 'ResourceGroupNameJsonList',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->officeSiteId) {
            $res['OfficeSiteId'] = $this->officeSiteId;
        }

        if (null !== $this->officeSiteRegion) {
            $res['OfficeSiteRegion'] = $this->officeSiteRegion;
        }

        if (null !== $this->resourceGroupIdJsonList) {
            $res['ResourceGroupIdJsonList'] = $this->resourceGroupIdJsonList;
        }

        if (null !== $this->resourceGroupNameJsonList) {
            $res['ResourceGroupNameJsonList'] = $this->resourceGroupNameJsonList;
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
        if (isset($map['OfficeSiteId'])) {
            $model->officeSiteId = $map['OfficeSiteId'];
        }

        if (isset($map['OfficeSiteRegion'])) {
            $model->officeSiteRegion = $map['OfficeSiteRegion'];
        }

        if (isset($map['ResourceGroupIdJsonList'])) {
            $model->resourceGroupIdJsonList = $map['ResourceGroupIdJsonList'];
        }

        if (isset($map['ResourceGroupNameJsonList'])) {
            $model->resourceGroupNameJsonList = $map['ResourceGroupNameJsonList'];
        }

        return $model;
    }
}
