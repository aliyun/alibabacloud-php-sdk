<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricUnitListResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricUnitListResponseBody\result\description;

class result extends Model
{
    /**
     * @var mixed[]
     */
    public $conversions;

    /**
     * @var description
     */
    public $description;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'conversions' => 'Conversions',
        'description' => 'Description',
        'name' => 'Name',
    ];

    public function validate()
    {
        if (\is_array($this->conversions)) {
            Model::validateArray($this->conversions);
        }
        if (null !== $this->description) {
            $this->description->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conversions) {
            if (\is_array($this->conversions)) {
                $res['Conversions'] = [];
                foreach ($this->conversions as $key1 => $value1) {
                    $res['Conversions'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->description) {
            $res['Description'] = null !== $this->description ? $this->description->toArray($noStream) : $this->description;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['Conversions'])) {
            if (!empty($map['Conversions'])) {
                $model->conversions = [];
                foreach ($map['Conversions'] as $key1 => $value1) {
                    $model->conversions[$key1] = $value1;
                }
            }
        }

        if (isset($map['Description'])) {
            $model->description = description::fromMap($map['Description']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
