<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\analysis\segments;

class analysis extends Model
{
    /**
     * @var string
     */
    public $modelTier;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var string[]
     */
    public $referenceFileIds;

    /**
     * @var string
     */
    public $scenario;

    /**
     * @var segments[]
     */
    public $segments;

    /**
     * @var string[]
     */
    public $skillCodes;

    /**
     * @var string
     */
    public $targetSkillCode;
    protected $_name = [
        'modelTier' => 'modelTier',
        'prompt' => 'prompt',
        'referenceFileIds' => 'referenceFileIds',
        'scenario' => 'scenario',
        'segments' => 'segments',
        'skillCodes' => 'skillCodes',
        'targetSkillCode' => 'targetSkillCode',
    ];

    public function validate()
    {
        if (\is_array($this->referenceFileIds)) {
            Model::validateArray($this->referenceFileIds);
        }
        if (\is_array($this->segments)) {
            Model::validateArray($this->segments);
        }
        if (\is_array($this->skillCodes)) {
            Model::validateArray($this->skillCodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modelTier) {
            $res['modelTier'] = $this->modelTier;
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
        }

        if (null !== $this->referenceFileIds) {
            if (\is_array($this->referenceFileIds)) {
                $res['referenceFileIds'] = [];
                $n1 = 0;
                foreach ($this->referenceFileIds as $item1) {
                    $res['referenceFileIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->scenario) {
            $res['scenario'] = $this->scenario;
        }

        if (null !== $this->segments) {
            if (\is_array($this->segments)) {
                $res['segments'] = [];
                $n1 = 0;
                foreach ($this->segments as $item1) {
                    $res['segments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->skillCodes) {
            if (\is_array($this->skillCodes)) {
                $res['skillCodes'] = [];
                $n1 = 0;
                foreach ($this->skillCodes as $item1) {
                    $res['skillCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetSkillCode) {
            $res['targetSkillCode'] = $this->targetSkillCode;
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
        if (isset($map['modelTier'])) {
            $model->modelTier = $map['modelTier'];
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        if (isset($map['referenceFileIds'])) {
            if (!empty($map['referenceFileIds'])) {
                $model->referenceFileIds = [];
                $n1 = 0;
                foreach ($map['referenceFileIds'] as $item1) {
                    $model->referenceFileIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['scenario'])) {
            $model->scenario = $map['scenario'];
        }

        if (isset($map['segments'])) {
            if (!empty($map['segments'])) {
                $model->segments = [];
                $n1 = 0;
                foreach ($map['segments'] as $item1) {
                    $model->segments[$n1] = segments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['skillCodes'])) {
            if (!empty($map['skillCodes'])) {
                $model->skillCodes = [];
                $n1 = 0;
                foreach ($map['skillCodes'] as $item1) {
                    $model->skillCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['targetSkillCode'])) {
            $model->targetSkillCode = $map['targetSkillCode'];
        }

        return $model;
    }
}
