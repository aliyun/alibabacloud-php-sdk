<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class UpdateAccountLabelRequest extends Model
{
    /**
     * @var string
     */
    public $labelSeries;

    /**
     * @var string[]
     */
    public $labelTypes;

    /**
     * @var string
     */
    public $operation;
    protected $_name = [
        'labelSeries' => 'LabelSeries',
        'labelTypes' => 'LabelTypes',
        'operation' => 'Operation',
    ];

    public function validate()
    {
        if (\is_array($this->labelTypes)) {
            Model::validateArray($this->labelTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->labelSeries) {
            $res['LabelSeries'] = $this->labelSeries;
        }

        if (null !== $this->labelTypes) {
            if (\is_array($this->labelTypes)) {
                $res['LabelTypes'] = [];
                $n1 = 0;
                foreach ($this->labelTypes as $item1) {
                    $res['LabelTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->operation) {
            $res['Operation'] = $this->operation;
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
        if (isset($map['LabelSeries'])) {
            $model->labelSeries = $map['LabelSeries'];
        }

        if (isset($map['LabelTypes'])) {
            if (!empty($map['LabelTypes'])) {
                $model->labelTypes = [];
                $n1 = 0;
                foreach ($map['LabelTypes'] as $item1) {
                    $model->labelTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Operation'])) {
            $model->operation = $map['Operation'];
        }

        return $model;
    }
}
