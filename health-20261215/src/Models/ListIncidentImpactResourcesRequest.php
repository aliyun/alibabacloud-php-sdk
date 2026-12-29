<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models;

use AlibabaCloud\Dara\Model;

class ListIncidentImpactResourcesRequest extends Model
{
    /**
     * @var string
     */
    public $incidentId;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $resourceId;
    protected $_name = [
        'incidentId' => 'IncidentId',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'resourceId' => 'ResourceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->incidentId) {
            $res['IncidentId'] = $this->incidentId;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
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
        if (isset($map['IncidentId'])) {
            $model->incidentId = $map['IncidentId'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        return $model;
    }
}
