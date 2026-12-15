<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;

class GenerateFindingRecommendationRequest extends Model
{
    /**
     * @var string
     */
    public $analyzerName;

    /**
     * @var string
     */
    public $findingId;
    protected $_name = [
        'analyzerName' => 'AnalyzerName',
        'findingId' => 'FindingId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzerName) {
            $res['AnalyzerName'] = $this->analyzerName;
        }

        if (null !== $this->findingId) {
            $res['FindingId'] = $this->findingId;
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
        if (isset($map['AnalyzerName'])) {
            $model->analyzerName = $map['AnalyzerName'];
        }

        if (isset($map['FindingId'])) {
            $model->findingId = $map['FindingId'];
        }

        return $model;
    }
}
