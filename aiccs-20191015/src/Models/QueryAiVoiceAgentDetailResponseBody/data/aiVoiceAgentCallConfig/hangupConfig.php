<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiccs\V20191015\Models\QueryAiVoiceAgentDetailResponseBody\data\aiVoiceAgentCallConfig;

use AlibabaCloud\Dara\Model;

class hangupConfig extends Model
{
    /**
     * @var bool
     */
    public $allowInterrupt;

    /**
     * @var string
     */
    public $customJudgePrompt;

    /**
     * @var string
     */
    public $judgeMode;

    /**
     * @var string[]
     */
    public $keywords;

    /**
     * @var string
     */
    public $modelJudgeTiming;
    protected $_name = [
        'allowInterrupt' => 'AllowInterrupt',
        'customJudgePrompt' => 'CustomJudgePrompt',
        'judgeMode' => 'JudgeMode',
        'keywords' => 'Keywords',
        'modelJudgeTiming' => 'ModelJudgeTiming',
    ];

    public function validate()
    {
        if (\is_array($this->keywords)) {
            Model::validateArray($this->keywords);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowInterrupt) {
            $res['AllowInterrupt'] = $this->allowInterrupt;
        }

        if (null !== $this->customJudgePrompt) {
            $res['CustomJudgePrompt'] = $this->customJudgePrompt;
        }

        if (null !== $this->judgeMode) {
            $res['JudgeMode'] = $this->judgeMode;
        }

        if (null !== $this->keywords) {
            if (\is_array($this->keywords)) {
                $res['Keywords'] = [];
                $n1 = 0;
                foreach ($this->keywords as $item1) {
                    $res['Keywords'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelJudgeTiming) {
            $res['ModelJudgeTiming'] = $this->modelJudgeTiming;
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
        if (isset($map['AllowInterrupt'])) {
            $model->allowInterrupt = $map['AllowInterrupt'];
        }

        if (isset($map['CustomJudgePrompt'])) {
            $model->customJudgePrompt = $map['CustomJudgePrompt'];
        }

        if (isset($map['JudgeMode'])) {
            $model->judgeMode = $map['JudgeMode'];
        }

        if (isset($map['Keywords'])) {
            if (!empty($map['Keywords'])) {
                $model->keywords = [];
                $n1 = 0;
                foreach ($map['Keywords'] as $item1) {
                    $model->keywords[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ModelJudgeTiming'])) {
            $model->modelJudgeTiming = $map['ModelJudgeTiming'];
        }

        return $model;
    }
}
