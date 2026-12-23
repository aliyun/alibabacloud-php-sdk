<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponseBody\data\results;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponseBody\data\sources;

class data extends Model
{
    /**
     * @var string
     */
    public $baseContentHash;

    /**
     * @var int
     */
    public $capturedAt;

    /**
     * @var string
     */
    public $contentHash;

    /**
     * @var string
     */
    public $coverage;

    /**
     * @var string
     */
    public $engine;

    /**
     * @var bool
     */
    public $hasMore;

    /**
     * @var string
     */
    public $inputNormalizationMode;

    /**
     * @var string
     */
    public $kind;

    /**
     * @var int
     */
    public $matchedCount;

    /**
     * @var int
     */
    public $notMatchedCount;

    /**
     * @var results[]
     */
    public $results;

    /**
     * @var string
     */
    public $ruleId;

    /**
     * @var int
     */
    public $sampleCount;

    /**
     * @var mixed[]
     */
    public $samples;

    /**
     * @var string
     */
    public $sourceState;

    /**
     * @var sources[]
     */
    public $sources;

    /**
     * @var int
     */
    public $unknownCount;
    protected $_name = [
        'baseContentHash' => 'BaseContentHash',
        'capturedAt' => 'CapturedAt',
        'contentHash' => 'ContentHash',
        'coverage' => 'Coverage',
        'engine' => 'Engine',
        'hasMore' => 'HasMore',
        'inputNormalizationMode' => 'InputNormalizationMode',
        'kind' => 'Kind',
        'matchedCount' => 'MatchedCount',
        'notMatchedCount' => 'NotMatchedCount',
        'results' => 'Results',
        'ruleId' => 'RuleId',
        'sampleCount' => 'SampleCount',
        'samples' => 'Samples',
        'sourceState' => 'SourceState',
        'sources' => 'Sources',
        'unknownCount' => 'UnknownCount',
    ];

    public function validate()
    {
        if (\is_array($this->results)) {
            Model::validateArray($this->results);
        }
        if (\is_array($this->samples)) {
            Model::validateArray($this->samples);
        }
        if (\is_array($this->sources)) {
            Model::validateArray($this->sources);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->baseContentHash) {
            $res['BaseContentHash'] = $this->baseContentHash;
        }

        if (null !== $this->capturedAt) {
            $res['CapturedAt'] = $this->capturedAt;
        }

        if (null !== $this->contentHash) {
            $res['ContentHash'] = $this->contentHash;
        }

        if (null !== $this->coverage) {
            $res['Coverage'] = $this->coverage;
        }

        if (null !== $this->engine) {
            $res['Engine'] = $this->engine;
        }

        if (null !== $this->hasMore) {
            $res['HasMore'] = $this->hasMore;
        }

        if (null !== $this->inputNormalizationMode) {
            $res['InputNormalizationMode'] = $this->inputNormalizationMode;
        }

        if (null !== $this->kind) {
            $res['Kind'] = $this->kind;
        }

        if (null !== $this->matchedCount) {
            $res['MatchedCount'] = $this->matchedCount;
        }

        if (null !== $this->notMatchedCount) {
            $res['NotMatchedCount'] = $this->notMatchedCount;
        }

        if (null !== $this->results) {
            if (\is_array($this->results)) {
                $res['Results'] = [];
                $n1 = 0;
                foreach ($this->results as $item1) {
                    $res['Results'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->ruleId) {
            $res['RuleId'] = $this->ruleId;
        }

        if (null !== $this->sampleCount) {
            $res['SampleCount'] = $this->sampleCount;
        }

        if (null !== $this->samples) {
            if (\is_array($this->samples)) {
                $res['Samples'] = [];
                $n1 = 0;
                foreach ($this->samples as $item1) {
                    $res['Samples'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceState) {
            $res['SourceState'] = $this->sourceState;
        }

        if (null !== $this->sources) {
            if (\is_array($this->sources)) {
                $res['Sources'] = [];
                $n1 = 0;
                foreach ($this->sources as $item1) {
                    $res['Sources'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->unknownCount) {
            $res['UnknownCount'] = $this->unknownCount;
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
        if (isset($map['BaseContentHash'])) {
            $model->baseContentHash = $map['BaseContentHash'];
        }

        if (isset($map['CapturedAt'])) {
            $model->capturedAt = $map['CapturedAt'];
        }

        if (isset($map['ContentHash'])) {
            $model->contentHash = $map['ContentHash'];
        }

        if (isset($map['Coverage'])) {
            $model->coverage = $map['Coverage'];
        }

        if (isset($map['Engine'])) {
            $model->engine = $map['Engine'];
        }

        if (isset($map['HasMore'])) {
            $model->hasMore = $map['HasMore'];
        }

        if (isset($map['InputNormalizationMode'])) {
            $model->inputNormalizationMode = $map['InputNormalizationMode'];
        }

        if (isset($map['Kind'])) {
            $model->kind = $map['Kind'];
        }

        if (isset($map['MatchedCount'])) {
            $model->matchedCount = $map['MatchedCount'];
        }

        if (isset($map['NotMatchedCount'])) {
            $model->notMatchedCount = $map['NotMatchedCount'];
        }

        if (isset($map['Results'])) {
            if (!empty($map['Results'])) {
                $model->results = [];
                $n1 = 0;
                foreach ($map['Results'] as $item1) {
                    $model->results[$n1] = results::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RuleId'])) {
            $model->ruleId = $map['RuleId'];
        }

        if (isset($map['SampleCount'])) {
            $model->sampleCount = $map['SampleCount'];
        }

        if (isset($map['Samples'])) {
            if (!empty($map['Samples'])) {
                $model->samples = [];
                $n1 = 0;
                foreach ($map['Samples'] as $item1) {
                    $model->samples[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceState'])) {
            $model->sourceState = $map['SourceState'];
        }

        if (isset($map['Sources'])) {
            if (!empty($map['Sources'])) {
                $model->sources = [];
                $n1 = 0;
                foreach ($map['Sources'] as $item1) {
                    $model->sources[$n1] = sources::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['UnknownCount'])) {
            $model->unknownCount = $map['UnknownCount'];
        }

        return $model;
    }
}
