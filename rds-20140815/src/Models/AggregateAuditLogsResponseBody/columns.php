<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsResponseBody;

use AlibabaCloud\Dara\Model;

class columns extends Model
{
    /**
     * @var bool
     */
    public $aggregatable;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $filterable;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $nullable;

    /**
     * @var bool
     */
    public $sortable;

    /**
     * @var string[]
     */
    public $supportedOperators;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'aggregatable' => 'Aggregatable',
        'description' => 'Description',
        'filterable' => 'Filterable',
        'name' => 'Name',
        'nullable' => 'Nullable',
        'sortable' => 'Sortable',
        'supportedOperators' => 'SupportedOperators',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->supportedOperators)) {
            Model::validateArray($this->supportedOperators);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aggregatable) {
            $res['Aggregatable'] = $this->aggregatable;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->filterable) {
            $res['Filterable'] = $this->filterable;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nullable) {
            $res['Nullable'] = $this->nullable;
        }

        if (null !== $this->sortable) {
            $res['Sortable'] = $this->sortable;
        }

        if (null !== $this->supportedOperators) {
            if (\is_array($this->supportedOperators)) {
                $res['SupportedOperators'] = [];
                $n1 = 0;
                foreach ($this->supportedOperators as $item1) {
                    $res['SupportedOperators'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Aggregatable'])) {
            $model->aggregatable = $map['Aggregatable'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Filterable'])) {
            $model->filterable = $map['Filterable'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Nullable'])) {
            $model->nullable = $map['Nullable'];
        }

        if (isset($map['Sortable'])) {
            $model->sortable = $map['Sortable'];
        }

        if (isset($map['SupportedOperators'])) {
            if (!empty($map['SupportedOperators'])) {
                $model->supportedOperators = [];
                $n1 = 0;
                foreach ($map['SupportedOperators'] as $item1) {
                    $model->supportedOperators[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
