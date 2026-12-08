<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIDeepSign\V20260511\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AIDeepSign\V20260511\Models\ExtractTextWatermarkResponseBody\pointSummary;

class ExtractTextWatermarkResponseBody extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var int
     */
    public $decisionCode;

    /**
     * @var bool
     */
    public $detected;

    /**
     * @var string
     */
    public $extractionVersion;

    /**
     * @var string
     */
    public $httpStatusCode;

    /**
     * @var string
     */
    public $message;

    /**
     * @var pointSummary[]
     */
    public $pointSummary;

    /**
     * @var string
     */
    public $pointsDetailJson;

    /**
     * @var float
     */
    public $possibleWatermarkProbability;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var string[]
     */
    public $warnings;
    protected $_name = [
        'code' => 'Code',
        'decisionCode' => 'DecisionCode',
        'detected' => 'Detected',
        'extractionVersion' => 'ExtractionVersion',
        'httpStatusCode' => 'HttpStatusCode',
        'message' => 'Message',
        'pointSummary' => 'PointSummary',
        'pointsDetailJson' => 'PointsDetailJson',
        'possibleWatermarkProbability' => 'PossibleWatermarkProbability',
        'requestId' => 'RequestId',
        'scope' => 'Scope',
        'success' => 'Success',
        'warnings' => 'Warnings',
    ];

    public function validate()
    {
        if (\is_array($this->pointSummary)) {
            Model::validateArray($this->pointSummary);
        }
        if (\is_array($this->warnings)) {
            Model::validateArray($this->warnings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->decisionCode) {
            $res['DecisionCode'] = $this->decisionCode;
        }

        if (null !== $this->detected) {
            $res['Detected'] = $this->detected;
        }

        if (null !== $this->extractionVersion) {
            $res['ExtractionVersion'] = $this->extractionVersion;
        }

        if (null !== $this->httpStatusCode) {
            $res['HttpStatusCode'] = $this->httpStatusCode;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->pointSummary) {
            if (\is_array($this->pointSummary)) {
                $res['PointSummary'] = [];
                $n1 = 0;
                foreach ($this->pointSummary as $item1) {
                    $res['PointSummary'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pointsDetailJson) {
            $res['PointsDetailJson'] = $this->pointsDetailJson;
        }

        if (null !== $this->possibleWatermarkProbability) {
            $res['PossibleWatermarkProbability'] = $this->possibleWatermarkProbability;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->warnings) {
            if (\is_array($this->warnings)) {
                $res['Warnings'] = [];
                $n1 = 0;
                foreach ($this->warnings as $item1) {
                    $res['Warnings'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['DecisionCode'])) {
            $model->decisionCode = $map['DecisionCode'];
        }

        if (isset($map['Detected'])) {
            $model->detected = $map['Detected'];
        }

        if (isset($map['ExtractionVersion'])) {
            $model->extractionVersion = $map['ExtractionVersion'];
        }

        if (isset($map['HttpStatusCode'])) {
            $model->httpStatusCode = $map['HttpStatusCode'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['PointSummary'])) {
            if (!empty($map['PointSummary'])) {
                $model->pointSummary = [];
                $n1 = 0;
                foreach ($map['PointSummary'] as $item1) {
                    $model->pointSummary[$n1] = pointSummary::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PointsDetailJson'])) {
            $model->pointsDetailJson = $map['PointsDetailJson'];
        }

        if (isset($map['PossibleWatermarkProbability'])) {
            $model->possibleWatermarkProbability = $map['PossibleWatermarkProbability'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['Warnings'])) {
            if (!empty($map['Warnings'])) {
                $model->warnings = [];
                $n1 = 0;
                foreach ($map['Warnings'] as $item1) {
                    $model->warnings[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
