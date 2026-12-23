<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody\responseRuleExecutionLogs;

use AlibabaCloud\Dara\Model;

class conditionResults extends Model
{
    /**
     * @var mixed
     */
    public $actual;

    /**
     * @var mixed
     */
    public $expected;

    /**
     * @var int
     */
    public $inputIndex;

    /**
     * @var int
     */
    public $itemId;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $operator;

    /**
     * @var bool
     */
    public $redacted;

    /**
     * @var string
     */
    public $result;

    /**
     * @var bool
     */
    public $truncated;

    /**
     * @var string
     */
    public $valueStage;
    protected $_name = [
        'actual' => 'Actual',
        'expected' => 'Expected',
        'inputIndex' => 'InputIndex',
        'itemId' => 'ItemId',
        'key' => 'Key',
        'operator' => 'Operator',
        'redacted' => 'Redacted',
        'result' => 'Result',
        'truncated' => 'Truncated',
        'valueStage' => 'ValueStage',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actual) {
            $res['Actual'] = $this->actual;
        }

        if (null !== $this->expected) {
            $res['Expected'] = $this->expected;
        }

        if (null !== $this->inputIndex) {
            $res['InputIndex'] = $this->inputIndex;
        }

        if (null !== $this->itemId) {
            $res['ItemId'] = $this->itemId;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->operator) {
            $res['Operator'] = $this->operator;
        }

        if (null !== $this->redacted) {
            $res['Redacted'] = $this->redacted;
        }

        if (null !== $this->result) {
            $res['Result'] = $this->result;
        }

        if (null !== $this->truncated) {
            $res['Truncated'] = $this->truncated;
        }

        if (null !== $this->valueStage) {
            $res['ValueStage'] = $this->valueStage;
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
        if (isset($map['Actual'])) {
            $model->actual = $map['Actual'];
        }

        if (isset($map['Expected'])) {
            $model->expected = $map['Expected'];
        }

        if (isset($map['InputIndex'])) {
            $model->inputIndex = $map['InputIndex'];
        }

        if (isset($map['ItemId'])) {
            $model->itemId = $map['ItemId'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['Operator'])) {
            $model->operator = $map['Operator'];
        }

        if (isset($map['Redacted'])) {
            $model->redacted = $map['Redacted'];
        }

        if (isset($map['Result'])) {
            $model->result = $map['Result'];
        }

        if (isset($map['Truncated'])) {
            $model->truncated = $map['Truncated'];
        }

        if (isset($map['ValueStage'])) {
            $model->valueStage = $map['ValueStage'];
        }

        return $model;
    }
}
