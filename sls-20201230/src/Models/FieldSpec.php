<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class FieldSpec extends Model
{
    /**
     * @var bool
     */
    public $analysable;

    /**
     * @var string
     */
    public $dataFormat;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $filterable;

    /**
     * @var string
     */
    public $launchStage;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $orderable;

    /**
     * @var string
     */
    public $shortDescription;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $unit;

    /**
     * @var string[]
     */
    public $valueMapping;
    protected $_name = [
        'analysable' => 'analysable',
        'dataFormat' => 'data_format',
        'description' => 'description',
        'displayName' => 'display_name',
        'filterable' => 'filterable',
        'launchStage' => 'launch_stage',
        'name' => 'name',
        'orderable' => 'orderable',
        'shortDescription' => 'short_description',
        'type' => 'type',
        'unit' => 'unit',
        'valueMapping' => 'value_mapping',
    ];

    public function validate()
    {
        if (\is_array($this->valueMapping)) {
            Model::validateArray($this->valueMapping);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysable) {
            $res['analysable'] = $this->analysable;
        }

        if (null !== $this->dataFormat) {
            $res['data_format'] = $this->dataFormat;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['display_name'] = $this->displayName;
        }

        if (null !== $this->filterable) {
            $res['filterable'] = $this->filterable;
        }

        if (null !== $this->launchStage) {
            $res['launch_stage'] = $this->launchStage;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->orderable) {
            $res['orderable'] = $this->orderable;
        }

        if (null !== $this->shortDescription) {
            $res['short_description'] = $this->shortDescription;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->unit) {
            $res['unit'] = $this->unit;
        }

        if (null !== $this->valueMapping) {
            if (\is_array($this->valueMapping)) {
                $res['value_mapping'] = [];
                foreach ($this->valueMapping as $key1 => $value1) {
                    $res['value_mapping'][$key1] = $value1;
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
        if (isset($map['analysable'])) {
            $model->analysable = $map['analysable'];
        }

        if (isset($map['data_format'])) {
            $model->dataFormat = $map['data_format'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['display_name'])) {
            $model->displayName = $map['display_name'];
        }

        if (isset($map['filterable'])) {
            $model->filterable = $map['filterable'];
        }

        if (isset($map['launch_stage'])) {
            $model->launchStage = $map['launch_stage'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['orderable'])) {
            $model->orderable = $map['orderable'];
        }

        if (isset($map['short_description'])) {
            $model->shortDescription = $map['short_description'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['unit'])) {
            $model->unit = $map['unit'];
        }

        if (isset($map['value_mapping'])) {
            if (!empty($map['value_mapping'])) {
                $model->valueMapping = [];
                foreach ($map['value_mapping'] as $key1 => $value1) {
                    $model->valueMapping[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
