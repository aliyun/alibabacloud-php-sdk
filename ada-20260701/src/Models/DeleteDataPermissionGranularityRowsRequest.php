<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDataPermissionGranularityRowsRequest\rows;

class DeleteDataPermissionGranularityRowsRequest extends Model
{
    /**
     * @var string[]
     */
    public $customerUserIds;

    /**
     * @var string
     */
    public $granularityId;

    /**
     * @var string
     */
    public $integrationId;

    /**
     * @var rows[]
     */
    public $rows;
    protected $_name = [
        'customerUserIds' => 'CustomerUserIds',
        'granularityId' => 'GranularityId',
        'integrationId' => 'IntegrationId',
        'rows' => 'Rows',
    ];

    public function validate()
    {
        if (\is_array($this->customerUserIds)) {
            Model::validateArray($this->customerUserIds);
        }
        if (\is_array($this->rows)) {
            Model::validateArray($this->rows);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customerUserIds) {
            if (\is_array($this->customerUserIds)) {
                $res['CustomerUserIds'] = [];
                $n1 = 0;
                foreach ($this->customerUserIds as $item1) {
                    $res['CustomerUserIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->integrationId) {
            $res['IntegrationId'] = $this->integrationId;
        }

        if (null !== $this->rows) {
            if (\is_array($this->rows)) {
                $res['Rows'] = [];
                $n1 = 0;
                foreach ($this->rows as $item1) {
                    $res['Rows'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['CustomerUserIds'])) {
            if (!empty($map['CustomerUserIds'])) {
                $model->customerUserIds = [];
                $n1 = 0;
                foreach ($map['CustomerUserIds'] as $item1) {
                    $model->customerUserIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['IntegrationId'])) {
            $model->integrationId = $map['IntegrationId'];
        }

        if (isset($map['Rows'])) {
            if (!empty($map['Rows'])) {
                $model->rows = [];
                $n1 = 0;
                foreach ($map['Rows'] as $item1) {
                    $model->rows[$n1] = rows::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
