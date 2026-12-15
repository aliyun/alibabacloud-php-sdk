<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;

class GetFindingRecommendationRequest extends Model
{
    /**
     * @var string
     */
    public $analyzerName;

    /**
     * @var string
     */
    public $findingId;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'analyzerName' => 'AnalyzerName',
        'findingId' => 'FindingId',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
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

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        return $model;
    }
}
