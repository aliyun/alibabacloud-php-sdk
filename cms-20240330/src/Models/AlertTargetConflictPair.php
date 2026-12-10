<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictPair extends Model
{
    /**
     * @var string
     */
    public $conflictKind;

    /**
     * @var string[]
     */
    public $differenceFields;

    /**
     * @var string
     */
    public $leftCandidateRef;

    /**
     * @var string
     */
    public $pair;

    /**
     * @var string
     */
    public $rightCandidateRef;
    protected $_name = [
        'conflictKind' => 'conflictKind',
        'differenceFields' => 'differenceFields',
        'leftCandidateRef' => 'leftCandidateRef',
        'pair' => 'pair',
        'rightCandidateRef' => 'rightCandidateRef',
    ];

    public function validate()
    {
        if (\is_array($this->differenceFields)) {
            Model::validateArray($this->differenceFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflictKind) {
            $res['conflictKind'] = $this->conflictKind;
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

        if (null !== $this->leftCandidateRef) {
            $res['leftCandidateRef'] = $this->leftCandidateRef;
        }

        if (null !== $this->pair) {
            $res['pair'] = $this->pair;
        }

        if (null !== $this->rightCandidateRef) {
            $res['rightCandidateRef'] = $this->rightCandidateRef;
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
        if (isset($map['conflictKind'])) {
            $model->conflictKind = $map['conflictKind'];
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

        if (isset($map['leftCandidateRef'])) {
            $model->leftCandidateRef = $map['leftCandidateRef'];
        }

        if (isset($map['pair'])) {
            $model->pair = $map['pair'];
        }

        if (isset($map['rightCandidateRef'])) {
            $model->rightCandidateRef = $map['rightCandidateRef'];
        }

        return $model;
    }
}
