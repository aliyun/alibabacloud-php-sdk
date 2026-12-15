<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class LogSetSpec extends Model
{
    /**
     * @var string
     */
    public $defaultOrder;

    /**
     * @var FieldSpec[]
     */
    public $fields;

    /**
     * @var string[]
     */
    public $hiddenFields;

    /**
     * @var string[]
     */
    public $nameFields;

    /**
     * @var string[]
     */
    public $orderedFields;

    /**
     * @var string[]
     */
    public $tagFields;

    /**
     * @var string
     */
    public $timeField;
    protected $_name = [
        'defaultOrder' => 'default_order',
        'fields' => 'fields',
        'hiddenFields' => 'hidden_fields',
        'nameFields' => 'name_fields',
        'orderedFields' => 'ordered_fields',
        'tagFields' => 'tag_fields',
        'timeField' => 'time_field',
    ];

    public function validate()
    {
        if (\is_array($this->fields)) {
            Model::validateArray($this->fields);
        }
        if (\is_array($this->hiddenFields)) {
            Model::validateArray($this->hiddenFields);
        }
        if (\is_array($this->nameFields)) {
            Model::validateArray($this->nameFields);
        }
        if (\is_array($this->orderedFields)) {
            Model::validateArray($this->orderedFields);
        }
        if (\is_array($this->tagFields)) {
            Model::validateArray($this->tagFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->defaultOrder) {
            $res['default_order'] = $this->defaultOrder;
        }

        if (null !== $this->fields) {
            if (\is_array($this->fields)) {
                $res['fields'] = [];
                $n1 = 0;
                foreach ($this->fields as $item1) {
                    $res['fields'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->hiddenFields) {
            if (\is_array($this->hiddenFields)) {
                $res['hidden_fields'] = [];
                $n1 = 0;
                foreach ($this->hiddenFields as $item1) {
                    $res['hidden_fields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nameFields) {
            if (\is_array($this->nameFields)) {
                $res['name_fields'] = [];
                $n1 = 0;
                foreach ($this->nameFields as $item1) {
                    $res['name_fields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->orderedFields) {
            if (\is_array($this->orderedFields)) {
                $res['ordered_fields'] = [];
                $n1 = 0;
                foreach ($this->orderedFields as $item1) {
                    $res['ordered_fields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tagFields) {
            if (\is_array($this->tagFields)) {
                $res['tag_fields'] = [];
                $n1 = 0;
                foreach ($this->tagFields as $item1) {
                    $res['tag_fields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->timeField) {
            $res['time_field'] = $this->timeField;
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
        if (isset($map['default_order'])) {
            $model->defaultOrder = $map['default_order'];
        }

        if (isset($map['fields'])) {
            if (!empty($map['fields'])) {
                $model->fields = [];
                $n1 = 0;
                foreach ($map['fields'] as $item1) {
                    $model->fields[$n1] = FieldSpec::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['hidden_fields'])) {
            if (!empty($map['hidden_fields'])) {
                $model->hiddenFields = [];
                $n1 = 0;
                foreach ($map['hidden_fields'] as $item1) {
                    $model->hiddenFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['name_fields'])) {
            if (!empty($map['name_fields'])) {
                $model->nameFields = [];
                $n1 = 0;
                foreach ($map['name_fields'] as $item1) {
                    $model->nameFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ordered_fields'])) {
            if (!empty($map['ordered_fields'])) {
                $model->orderedFields = [];
                $n1 = 0;
                foreach ($map['ordered_fields'] as $item1) {
                    $model->orderedFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['tag_fields'])) {
            if (!empty($map['tag_fields'])) {
                $model->tagFields = [];
                $n1 = 0;
                foreach ($map['tag_fields'] as $item1) {
                    $model->tagFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['time_field'])) {
            $model->timeField = $map['time_field'];
        }

        return $model;
    }
}
