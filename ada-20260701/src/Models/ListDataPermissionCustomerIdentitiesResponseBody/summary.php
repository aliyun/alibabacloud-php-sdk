<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesResponseBody;

use AlibabaCloud\Dara\Model;

class summary extends Model
{
    /**
     * @var int
     */
    public $mappedCount;

    /**
     * @var int
     */
    public $totalCount;

    /**
     * @var int
     */
    public $unmappedCount;
    protected $_name = [
        'mappedCount' => 'MappedCount',
        'totalCount' => 'TotalCount',
        'unmappedCount' => 'UnmappedCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mappedCount) {
            $res['MappedCount'] = $this->mappedCount;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
        }

        if (null !== $this->unmappedCount) {
            $res['UnmappedCount'] = $this->unmappedCount;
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
        if (isset($map['MappedCount'])) {
            $model->mappedCount = $map['MappedCount'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        if (isset($map['UnmappedCount'])) {
            $model->unmappedCount = $map['UnmappedCount'];
        }

        return $model;
    }
}
