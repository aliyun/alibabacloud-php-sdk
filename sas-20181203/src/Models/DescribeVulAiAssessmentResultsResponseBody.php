<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\DescribeVulAiAssessmentResultsResponseBody\assessmentResults;

class DescribeVulAiAssessmentResultsResponseBody extends Model
{
    /**
     * @var assessmentResults[]
     */
    public $assessmentResults;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'assessmentResults' => 'AssessmentResults',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->assessmentResults)) {
            Model::validateArray($this->assessmentResults);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assessmentResults) {
            if (\is_array($this->assessmentResults)) {
                $res['AssessmentResults'] = [];
                $n1 = 0;
                foreach ($this->assessmentResults as $item1) {
                    $res['AssessmentResults'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['AssessmentResults'])) {
            if (!empty($map['AssessmentResults'])) {
                $model->assessmentResults = [];
                $n1 = 0;
                foreach ($map['AssessmentResults'] as $item1) {
                    $model->assessmentResults[$n1] = assessmentResults::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
