<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest\measures\filter;

class measures extends Model
{
    /**
     * @var string
     */
    public $alias;

    /**
     * @var string
     */
    public $field;

    /**
     * @var filter
     */
    public $filter;

    /**
     * @var string
     */
    public $function;

    /**
     * @var float
     */
    public $percentile;
    protected $_name = [
        'alias' => 'Alias',
        'field' => 'Field',
        'filter' => 'Filter',
        'function' => 'Function',
        'percentile' => 'Percentile',
    ];

    public function validate()
    {
        if (null !== $this->filter) {
            $this->filter->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alias) {
            $res['Alias'] = $this->alias;
        }

        if (null !== $this->field) {
            $res['Field'] = $this->field;
        }

        if (null !== $this->filter) {
            $res['Filter'] = null !== $this->filter ? $this->filter->toArray($noStream) : $this->filter;
        }

        if (null !== $this->function) {
            $res['Function'] = $this->function;
        }

        if (null !== $this->percentile) {
            $res['Percentile'] = $this->percentile;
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
        if (isset($map['Alias'])) {
            $model->alias = $map['Alias'];
        }

        if (isset($map['Field'])) {
            $model->field = $map['Field'];
        }

        if (isset($map['Filter'])) {
            $model->filter = filter::fromMap($map['Filter']);
        }

        if (isset($map['Function'])) {
            $model->function = $map['Function'];
        }

        if (isset($map['Percentile'])) {
            $model->percentile = $map['Percentile'];
        }

        return $model;
    }
}
