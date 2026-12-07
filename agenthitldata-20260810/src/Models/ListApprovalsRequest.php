<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models;

use AlibabaCloud\Dara\Model;

class ListApprovalsRequest extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $statusFilter;

    /**
     * @var string
     */
    public $viewType;
    protected $_name = [
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'statusFilter' => 'StatusFilter',
        'viewType' => 'ViewType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->statusFilter) {
            $res['StatusFilter'] = $this->statusFilter;
        }

        if (null !== $this->viewType) {
            $res['ViewType'] = $this->viewType;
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
        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['StatusFilter'])) {
            $model->statusFilter = $map['StatusFilter'];
        }

        if (isset($map['ViewType'])) {
            $model->viewType = $map['ViewType'];
        }

        return $model;
    }
}
