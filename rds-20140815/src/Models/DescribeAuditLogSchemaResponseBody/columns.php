<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeAuditLogSchemaResponseBody;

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
     * @var bool
     */
    public $groupable;

    /**
     * @var int
     */
    public $maxKeywordBytes;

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
    public $selectable;

    /**
     * @var bool
     */
    public $sensitive;

    /**
     * @var bool
     */
    public $sortable;

    /**
     * @var string[]
     */
    public $supportedAggregateFunctions;

    /**
     * @var string[]
     */
    public $supportedOperators;

    /**
     * @var string
     */
    public $textMatchMode;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'aggregatable' => 'Aggregatable',
        'description' => 'Description',
        'filterable' => 'Filterable',
        'groupable' => 'Groupable',
        'maxKeywordBytes' => 'MaxKeywordBytes',
        'name' => 'Name',
        'nullable' => 'Nullable',
        'selectable' => 'Selectable',
        'sensitive' => 'Sensitive',
        'sortable' => 'Sortable',
        'supportedAggregateFunctions' => 'SupportedAggregateFunctions',
        'supportedOperators' => 'SupportedOperators',
        'textMatchMode' => 'TextMatchMode',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->supportedAggregateFunctions)) {
            Model::validateArray($this->supportedAggregateFunctions);
        }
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

        if (null !== $this->groupable) {
            $res['Groupable'] = $this->groupable;
        }

        if (null !== $this->maxKeywordBytes) {
            $res['MaxKeywordBytes'] = $this->maxKeywordBytes;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nullable) {
            $res['Nullable'] = $this->nullable;
        }

        if (null !== $this->selectable) {
            $res['Selectable'] = $this->selectable;
        }

        if (null !== $this->sensitive) {
            $res['Sensitive'] = $this->sensitive;
        }

        if (null !== $this->sortable) {
            $res['Sortable'] = $this->sortable;
        }

        if (null !== $this->supportedAggregateFunctions) {
            if (\is_array($this->supportedAggregateFunctions)) {
                $res['SupportedAggregateFunctions'] = [];
                $n1 = 0;
                foreach ($this->supportedAggregateFunctions as $item1) {
                    $res['SupportedAggregateFunctions'][$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->textMatchMode) {
            $res['TextMatchMode'] = $this->textMatchMode;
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

        if (isset($map['Groupable'])) {
            $model->groupable = $map['Groupable'];
        }

        if (isset($map['MaxKeywordBytes'])) {
            $model->maxKeywordBytes = $map['MaxKeywordBytes'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Nullable'])) {
            $model->nullable = $map['Nullable'];
        }

        if (isset($map['Selectable'])) {
            $model->selectable = $map['Selectable'];
        }

        if (isset($map['Sensitive'])) {
            $model->sensitive = $map['Sensitive'];
        }

        if (isset($map['Sortable'])) {
            $model->sortable = $map['Sortable'];
        }

        if (isset($map['SupportedAggregateFunctions'])) {
            if (!empty($map['SupportedAggregateFunctions'])) {
                $model->supportedAggregateFunctions = [];
                $n1 = 0;
                foreach ($map['SupportedAggregateFunctions'] as $item1) {
                    $model->supportedAggregateFunctions[$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['TextMatchMode'])) {
            $model->textMatchMode = $map['TextMatchMode'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
