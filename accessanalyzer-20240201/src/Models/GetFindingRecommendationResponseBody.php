<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponseBody\error;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponseBody\recommendedSteps;

class GetFindingRecommendationResponseBody extends Model
{
    /**
     * @var string
     */
    public $completedTime;

    /**
     * @var error
     */
    public $error;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $recommendationType;

    /**
     * @var recommendedSteps[]
     */
    public $recommendedSteps;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resourceArn;

    /**
     * @var string
     */
    public $startedTime;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'completedTime' => 'CompletedTime',
        'error' => 'Error',
        'nextToken' => 'NextToken',
        'recommendationType' => 'RecommendationType',
        'recommendedSteps' => 'RecommendedSteps',
        'requestId' => 'RequestId',
        'resourceArn' => 'ResourceArn',
        'startedTime' => 'StartedTime',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (null !== $this->error) {
            $this->error->validate();
        }
        if (\is_array($this->recommendedSteps)) {
            Model::validateArray($this->recommendedSteps);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->completedTime) {
            $res['CompletedTime'] = $this->completedTime;
        }

        if (null !== $this->error) {
            $res['Error'] = null !== $this->error ? $this->error->toArray($noStream) : $this->error;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->recommendationType) {
            $res['RecommendationType'] = $this->recommendationType;
        }

        if (null !== $this->recommendedSteps) {
            if (\is_array($this->recommendedSteps)) {
                $res['RecommendedSteps'] = [];
                $n1 = 0;
                foreach ($this->recommendedSteps as $item1) {
                    $res['RecommendedSteps'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resourceArn) {
            $res['ResourceArn'] = $this->resourceArn;
        }

        if (null !== $this->startedTime) {
            $res['StartedTime'] = $this->startedTime;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['CompletedTime'])) {
            $model->completedTime = $map['CompletedTime'];
        }

        if (isset($map['Error'])) {
            $model->error = error::fromMap($map['Error']);
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RecommendationType'])) {
            $model->recommendationType = $map['RecommendationType'];
        }

        if (isset($map['RecommendedSteps'])) {
            if (!empty($map['RecommendedSteps'])) {
                $model->recommendedSteps = [];
                $n1 = 0;
                foreach ($map['RecommendedSteps'] as $item1) {
                    $model->recommendedSteps[$n1] = recommendedSteps::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResourceArn'])) {
            $model->resourceArn = $map['ResourceArn'];
        }

        if (isset($map['StartedTime'])) {
            $model->startedTime = $map['StartedTime'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
