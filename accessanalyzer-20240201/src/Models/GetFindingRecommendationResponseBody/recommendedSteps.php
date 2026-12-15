<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponseBody\recommendedSteps\overPrivilegedRecommendedStep;

class recommendedSteps extends Model
{
    /**
     * @var overPrivilegedRecommendedStep
     */
    public $overPrivilegedRecommendedStep;
    protected $_name = [
        'overPrivilegedRecommendedStep' => 'OverPrivilegedRecommendedStep',
    ];

    public function validate()
    {
        if (null !== $this->overPrivilegedRecommendedStep) {
            $this->overPrivilegedRecommendedStep->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->overPrivilegedRecommendedStep) {
            $res['OverPrivilegedRecommendedStep'] = null !== $this->overPrivilegedRecommendedStep ? $this->overPrivilegedRecommendedStep->toArray($noStream) : $this->overPrivilegedRecommendedStep;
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
        if (isset($map['OverPrivilegedRecommendedStep'])) {
            $model->overPrivilegedRecommendedStep = overPrivilegedRecommendedStep::fromMap($map['OverPrivilegedRecommendedStep']);
        }

        return $model;
    }
}
