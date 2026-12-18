<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class CancelDashboardExecutionRequest extends Model
{
    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $executionId;
    protected $_name = [
        'dashboardId' => 'DashboardId',
        'executionId' => 'ExecutionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dashboardId) {
            $res['DashboardId'] = $this->dashboardId;
        }

        if (null !== $this->executionId) {
            $res['ExecutionId'] = $this->executionId;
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
        if (isset($map['DashboardId'])) {
            $model->dashboardId = $map['DashboardId'];
        }

        if (isset($map['ExecutionId'])) {
            $model->executionId = $map['ExecutionId'];
        }

        return $model;
    }
}
