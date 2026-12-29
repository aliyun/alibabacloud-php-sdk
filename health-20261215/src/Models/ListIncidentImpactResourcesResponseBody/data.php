<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data\apiPagination;

class data extends Model
{
    /**
     * @var apiPagination
     */
    public $apiPagination;

    /**
     * @var data\data[]
     */
    public $data;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'apiPagination' => 'ApiPagination',
        'data' => 'Data',
        'total' => 'Total',
    ];

    public function validate()
    {
        if (null !== $this->apiPagination) {
            $this->apiPagination->validate();
        }
        if (\is_array($this->data)) {
            Model::validateArray($this->data);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->apiPagination) {
            $res['ApiPagination'] = null !== $this->apiPagination ? $this->apiPagination->toArray($noStream) : $this->apiPagination;
        }

        if (null !== $this->data) {
            if (\is_array($this->data)) {
                $res['Data'] = [];
                $n1 = 0;
                foreach ($this->data as $item1) {
                    $res['Data'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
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
        if (isset($map['ApiPagination'])) {
            $model->apiPagination = apiPagination::fromMap($map['ApiPagination']);
        }

        if (isset($map['Data'])) {
            if (!empty($map['Data'])) {
                $model->data = [];
                $n1 = 0;
                foreach ($map['Data'] as $item1) {
                    $model->data[$n1] = data\data::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        return $model;
    }
}
