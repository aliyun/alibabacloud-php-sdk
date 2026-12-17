<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobResponseBody\jobs;

use AlibabaCloud\Dara\Model;

class superResolution extends Model
{
    /**
     * @var string
     */
    public $algoType;

    /**
     * @var string
     */
    public $strength;

    /**
     * @var int
     */
    public $targetResolution;
    protected $_name = [
        'algoType' => 'AlgoType',
        'strength' => 'Strength',
        'targetResolution' => 'TargetResolution',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->algoType) {
            $res['AlgoType'] = $this->algoType;
        }

        if (null !== $this->strength) {
            $res['Strength'] = $this->strength;
        }

        if (null !== $this->targetResolution) {
            $res['TargetResolution'] = $this->targetResolution;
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
        if (isset($map['AlgoType'])) {
            $model->algoType = $map['AlgoType'];
        }

        if (isset($map['Strength'])) {
            $model->strength = $map['Strength'];
        }

        if (isset($map['TargetResolution'])) {
            $model->targetResolution = $map['TargetResolution'];
        }

        return $model;
    }
}
