<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceRequest\serverlessConfiguration;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceRequest\serverlessConfiguration\rules\metricExpressions;

class rules extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var metricExpressions[]
     */
    public $metricExpressions;

    /**
     * @var int
     */
    public $ruleNum;

    /**
     * @var int
     */
    public $silencePeriod;

    /**
     * @var int
     */
    public $window;
    protected $_name = [
        'category' => 'Category',
        'metricExpressions' => 'MetricExpressions',
        'ruleNum' => 'RuleNum',
        'silencePeriod' => 'SilencePeriod',
        'window' => 'Window',
    ];

    public function validate()
    {
        if (\is_array($this->metricExpressions)) {
            Model::validateArray($this->metricExpressions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->metricExpressions) {
            if (\is_array($this->metricExpressions)) {
                $res['MetricExpressions'] = [];
                $n1 = 0;
                foreach ($this->metricExpressions as $item1) {
                    $res['MetricExpressions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->ruleNum) {
            $res['RuleNum'] = $this->ruleNum;
        }

        if (null !== $this->silencePeriod) {
            $res['SilencePeriod'] = $this->silencePeriod;
        }

        if (null !== $this->window) {
            $res['Window'] = $this->window;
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
        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['MetricExpressions'])) {
            if (!empty($map['MetricExpressions'])) {
                $model->metricExpressions = [];
                $n1 = 0;
                foreach ($map['MetricExpressions'] as $item1) {
                    $model->metricExpressions[$n1] = metricExpressions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RuleNum'])) {
            $model->ruleNum = $map['RuleNum'];
        }

        if (isset($map['SilencePeriod'])) {
            $model->silencePeriod = $map['SilencePeriod'];
        }

        if (isset($map['Window'])) {
            $model->window = $map['Window'];
        }

        return $model;
    }
}
