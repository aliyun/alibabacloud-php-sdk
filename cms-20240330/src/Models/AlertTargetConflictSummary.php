<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictSummary extends Model
{
    /**
     * @var AlertTargetConflictCandidate[]
     */
    public $candidates;

    /**
     * @var string[]
     */
    public $conflictKinds;

    /**
     * @var string[]
     */
    public $conflictSources;

    /**
     * @var string[]
     */
    public $differenceFields;

    /**
     * @var string
     */
    public $objectKey;

    /**
     * @var string
     */
    public $objectType;

    /**
     * @var string
     */
    public $observedAt;

    /**
     * @var AlertTargetConflictPrediction
     */
    public $prediction;
    protected $_name = [
        'candidates' => 'candidates',
        'conflictKinds' => 'conflictKinds',
        'conflictSources' => 'conflictSources',
        'differenceFields' => 'differenceFields',
        'objectKey' => 'objectKey',
        'objectType' => 'objectType',
        'observedAt' => 'observedAt',
        'prediction' => 'prediction',
    ];

    public function validate()
    {
        if (\is_array($this->candidates)) {
            Model::validateArray($this->candidates);
        }
        if (\is_array($this->conflictKinds)) {
            Model::validateArray($this->conflictKinds);
        }
        if (\is_array($this->conflictSources)) {
            Model::validateArray($this->conflictSources);
        }
        if (\is_array($this->differenceFields)) {
            Model::validateArray($this->differenceFields);
        }
        if (null !== $this->prediction) {
            $this->prediction->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->candidates) {
            if (\is_array($this->candidates)) {
                $res['candidates'] = [];
                $n1 = 0;
                foreach ($this->candidates as $item1) {
                    $res['candidates'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->conflictKinds) {
            if (\is_array($this->conflictKinds)) {
                $res['conflictKinds'] = [];
                $n1 = 0;
                foreach ($this->conflictKinds as $item1) {
                    $res['conflictKinds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->conflictSources) {
            if (\is_array($this->conflictSources)) {
                $res['conflictSources'] = [];
                $n1 = 0;
                foreach ($this->conflictSources as $item1) {
                    $res['conflictSources'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->differenceFields) {
            if (\is_array($this->differenceFields)) {
                $res['differenceFields'] = [];
                $n1 = 0;
                foreach ($this->differenceFields as $item1) {
                    $res['differenceFields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->objectKey) {
            $res['objectKey'] = $this->objectKey;
        }

        if (null !== $this->objectType) {
            $res['objectType'] = $this->objectType;
        }

        if (null !== $this->observedAt) {
            $res['observedAt'] = $this->observedAt;
        }

        if (null !== $this->prediction) {
            $res['prediction'] = null !== $this->prediction ? $this->prediction->toArray($noStream) : $this->prediction;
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
        if (isset($map['candidates'])) {
            if (!empty($map['candidates'])) {
                $model->candidates = [];
                $n1 = 0;
                foreach ($map['candidates'] as $item1) {
                    $model->candidates[$n1] = AlertTargetConflictCandidate::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['conflictKinds'])) {
            if (!empty($map['conflictKinds'])) {
                $model->conflictKinds = [];
                $n1 = 0;
                foreach ($map['conflictKinds'] as $item1) {
                    $model->conflictKinds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['conflictSources'])) {
            if (!empty($map['conflictSources'])) {
                $model->conflictSources = [];
                $n1 = 0;
                foreach ($map['conflictSources'] as $item1) {
                    $model->conflictSources[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['differenceFields'])) {
            if (!empty($map['differenceFields'])) {
                $model->differenceFields = [];
                $n1 = 0;
                foreach ($map['differenceFields'] as $item1) {
                    $model->differenceFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['objectKey'])) {
            $model->objectKey = $map['objectKey'];
        }

        if (isset($map['objectType'])) {
            $model->objectType = $map['objectType'];
        }

        if (isset($map['observedAt'])) {
            $model->observedAt = $map['observedAt'];
        }

        if (isset($map['prediction'])) {
            $model->prediction = AlertTargetConflictPrediction::fromMap($map['prediction']);
        }

        return $model;
    }
}
