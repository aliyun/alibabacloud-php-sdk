<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class QueryEntityPortraitRequest extends Model
{
    /**
     * @var string
     */
    public $dimension;

    /**
     * @var int
     */
    public $lookbackDays;

    /**
     * @var bool
     */
    public $needRawEvidence;

    /**
     * @var bool
     */
    public $strictTimeFilter;

    /**
     * @var string
     */
    public $symptom;

    /**
     * @var int
     */
    public $tokenBudget;
    protected $_name = [
        'dimension' => 'dimension',
        'lookbackDays' => 'lookbackDays',
        'needRawEvidence' => 'needRawEvidence',
        'strictTimeFilter' => 'strictTimeFilter',
        'symptom' => 'symptom',
        'tokenBudget' => 'tokenBudget',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->lookbackDays) {
            $res['lookbackDays'] = $this->lookbackDays;
        }

        if (null !== $this->needRawEvidence) {
            $res['needRawEvidence'] = $this->needRawEvidence;
        }

        if (null !== $this->strictTimeFilter) {
            $res['strictTimeFilter'] = $this->strictTimeFilter;
        }

        if (null !== $this->symptom) {
            $res['symptom'] = $this->symptom;
        }

        if (null !== $this->tokenBudget) {
            $res['tokenBudget'] = $this->tokenBudget;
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
        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['lookbackDays'])) {
            $model->lookbackDays = $map['lookbackDays'];
        }

        if (isset($map['needRawEvidence'])) {
            $model->needRawEvidence = $map['needRawEvidence'];
        }

        if (isset($map['strictTimeFilter'])) {
            $model->strictTimeFilter = $map['strictTimeFilter'];
        }

        if (isset($map['symptom'])) {
            $model->symptom = $map['symptom'];
        }

        if (isset($map['tokenBudget'])) {
            $model->tokenBudget = $map['tokenBudget'];
        }

        return $model;
    }
}
