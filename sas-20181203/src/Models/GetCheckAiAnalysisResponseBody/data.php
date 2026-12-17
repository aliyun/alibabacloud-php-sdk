<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetCheckAiAnalysisResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var mixed[][]
     */
    public $analysisResults;

    /**
     * @var int
     */
    public $checkId;
    protected $_name = [
        'analysisResults' => 'AnalysisResults',
        'checkId' => 'CheckId',
    ];

    public function validate()
    {
        if (\is_array($this->analysisResults)) {
            Model::validateArray($this->analysisResults);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisResults) {
            if (\is_array($this->analysisResults)) {
                $res['AnalysisResults'] = [];
                foreach ($this->analysisResults as $key1 => $value1) {
                    $res['AnalysisResults'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->checkId) {
            $res['CheckId'] = $this->checkId;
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
        if (isset($map['AnalysisResults'])) {
            if (!empty($map['AnalysisResults'])) {
                $model->analysisResults = [];
                foreach ($map['AnalysisResults'] as $key1 => $value1) {
                    $model->analysisResults[$key1] = $value1;
                }
            }
        }

        if (isset($map['CheckId'])) {
            $model->checkId = $map['CheckId'];
        }

        return $model;
    }
}
