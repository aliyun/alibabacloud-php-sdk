<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeModelClassListResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\ItemsEngineConfigsValue;

class items extends Model
{
    /**
     * @var string
     */
    public $classCode;

    /**
     * @var int
     */
    public $cpu;

    /**
     * @var int
     */
    public $defaultCapacity;

    /**
     * @var string
     */
    public $defaultEngine;

    /**
     * @var ItemsEngineConfigsValue[]
     */
    public $engineConfigs;

    /**
     * @var string
     */
    public $hourlyConvertedPrice;

    /**
     * @var int
     */
    public $memoryClass;

    /**
     * @var string
     */
    public $monthlyDiscountPrice;

    /**
     * @var string
     */
    public $monthlyOriginalPrice;

    /**
     * @var string[]
     */
    public $supportedEngines;
    protected $_name = [
        'classCode' => 'ClassCode',
        'cpu' => 'Cpu',
        'defaultCapacity' => 'DefaultCapacity',
        'defaultEngine' => 'DefaultEngine',
        'engineConfigs' => 'EngineConfigs',
        'hourlyConvertedPrice' => 'HourlyConvertedPrice',
        'memoryClass' => 'MemoryClass',
        'monthlyDiscountPrice' => 'MonthlyDiscountPrice',
        'monthlyOriginalPrice' => 'MonthlyOriginalPrice',
        'supportedEngines' => 'SupportedEngines',
    ];

    public function validate()
    {
        if (\is_array($this->engineConfigs)) {
            Model::validateArray($this->engineConfigs);
        }
        if (\is_array($this->supportedEngines)) {
            Model::validateArray($this->supportedEngines);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->classCode) {
            $res['ClassCode'] = $this->classCode;
        }

        if (null !== $this->cpu) {
            $res['Cpu'] = $this->cpu;
        }

        if (null !== $this->defaultCapacity) {
            $res['DefaultCapacity'] = $this->defaultCapacity;
        }

        if (null !== $this->defaultEngine) {
            $res['DefaultEngine'] = $this->defaultEngine;
        }

        if (null !== $this->engineConfigs) {
            if (\is_array($this->engineConfigs)) {
                $res['EngineConfigs'] = [];
                foreach ($this->engineConfigs as $key1 => $value1) {
                    $res['EngineConfigs'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->hourlyConvertedPrice) {
            $res['HourlyConvertedPrice'] = $this->hourlyConvertedPrice;
        }

        if (null !== $this->memoryClass) {
            $res['MemoryClass'] = $this->memoryClass;
        }

        if (null !== $this->monthlyDiscountPrice) {
            $res['MonthlyDiscountPrice'] = $this->monthlyDiscountPrice;
        }

        if (null !== $this->monthlyOriginalPrice) {
            $res['MonthlyOriginalPrice'] = $this->monthlyOriginalPrice;
        }

        if (null !== $this->supportedEngines) {
            if (\is_array($this->supportedEngines)) {
                $res['SupportedEngines'] = [];
                $n1 = 0;
                foreach ($this->supportedEngines as $item1) {
                    $res['SupportedEngines'][$n1] = $item1;
                    ++$n1;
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
        if (isset($map['ClassCode'])) {
            $model->classCode = $map['ClassCode'];
        }

        if (isset($map['Cpu'])) {
            $model->cpu = $map['Cpu'];
        }

        if (isset($map['DefaultCapacity'])) {
            $model->defaultCapacity = $map['DefaultCapacity'];
        }

        if (isset($map['DefaultEngine'])) {
            $model->defaultEngine = $map['DefaultEngine'];
        }

        if (isset($map['EngineConfigs'])) {
            if (!empty($map['EngineConfigs'])) {
                $model->engineConfigs = [];
                foreach ($map['EngineConfigs'] as $key1 => $value1) {
                    $model->engineConfigs[$key1] = ItemsEngineConfigsValue::fromMap($value1);
                }
            }
        }

        if (isset($map['HourlyConvertedPrice'])) {
            $model->hourlyConvertedPrice = $map['HourlyConvertedPrice'];
        }

        if (isset($map['MemoryClass'])) {
            $model->memoryClass = $map['MemoryClass'];
        }

        if (isset($map['MonthlyDiscountPrice'])) {
            $model->monthlyDiscountPrice = $map['MonthlyDiscountPrice'];
        }

        if (isset($map['MonthlyOriginalPrice'])) {
            $model->monthlyOriginalPrice = $map['MonthlyOriginalPrice'];
        }

        if (isset($map['SupportedEngines'])) {
            if (!empty($map['SupportedEngines'])) {
                $model->supportedEngines = [];
                $n1 = 0;
                foreach ($map['SupportedEngines'] as $item1) {
                    $model->supportedEngines[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
