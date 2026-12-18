<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\ExecuteDashboardQueriesResponseBody\executions;

class ExecuteDashboardQueriesResponseBody extends Model
{
    /**
     * @var executions[]
     */
    public $executions;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'executions' => 'Executions',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->executions)) {
            Model::validateArray($this->executions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->executions) {
            if (\is_array($this->executions)) {
                $res['Executions'] = [];
                $n1 = 0;
                foreach ($this->executions as $item1) {
                    $res['Executions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['Executions'])) {
            if (!empty($map['Executions'])) {
                $model->executions = [];
                $n1 = 0;
                foreach ($map['Executions'] as $item1) {
                    $model->executions[$n1] = executions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
