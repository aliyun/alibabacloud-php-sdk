<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictPolicyPreview extends Model
{
    /**
     * @var string
     */
    public $action;

    /**
     * @var string[]
     */
    public $desiredCandidateRefs;

    /**
     * @var string
     */
    public $desiredSource;

    /**
     * @var string
     */
    public $fallbackPolicy;

    /**
     * @var bool
     */
    public $fallbackUsed;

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
     * @var string
     */
    public $preferredSource;

    /**
     * @var string
     */
    public $qualityWarning;

    /**
     * @var string
     */
    public $reason;

    /**
     * @var string[]
     */
    public $retainedCandidateRefs;

    /**
     * @var string
     */
    public $retainedSource;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'action' => 'action',
        'desiredCandidateRefs' => 'desiredCandidateRefs',
        'desiredSource' => 'desiredSource',
        'fallbackPolicy' => 'fallbackPolicy',
        'fallbackUsed' => 'fallbackUsed',
        'objectKey' => 'objectKey',
        'objectType' => 'objectType',
        'observedAt' => 'observedAt',
        'preferredSource' => 'preferredSource',
        'qualityWarning' => 'qualityWarning',
        'reason' => 'reason',
        'retainedCandidateRefs' => 'retainedCandidateRefs',
        'retainedSource' => 'retainedSource',
        'state' => 'state',
    ];

    public function validate()
    {
        if (\is_array($this->desiredCandidateRefs)) {
            Model::validateArray($this->desiredCandidateRefs);
        }
        if (\is_array($this->retainedCandidateRefs)) {
            Model::validateArray($this->retainedCandidateRefs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            $res['action'] = $this->action;
        }

        if (null !== $this->desiredCandidateRefs) {
            if (\is_array($this->desiredCandidateRefs)) {
                $res['desiredCandidateRefs'] = [];
                $n1 = 0;
                foreach ($this->desiredCandidateRefs as $item1) {
                    $res['desiredCandidateRefs'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->desiredSource) {
            $res['desiredSource'] = $this->desiredSource;
        }

        if (null !== $this->fallbackPolicy) {
            $res['fallbackPolicy'] = $this->fallbackPolicy;
        }

        if (null !== $this->fallbackUsed) {
            $res['fallbackUsed'] = $this->fallbackUsed;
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

        if (null !== $this->preferredSource) {
            $res['preferredSource'] = $this->preferredSource;
        }

        if (null !== $this->qualityWarning) {
            $res['qualityWarning'] = $this->qualityWarning;
        }

        if (null !== $this->reason) {
            $res['reason'] = $this->reason;
        }

        if (null !== $this->retainedCandidateRefs) {
            if (\is_array($this->retainedCandidateRefs)) {
                $res['retainedCandidateRefs'] = [];
                $n1 = 0;
                foreach ($this->retainedCandidateRefs as $item1) {
                    $res['retainedCandidateRefs'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->retainedSource) {
            $res['retainedSource'] = $this->retainedSource;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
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
        if (isset($map['action'])) {
            $model->action = $map['action'];
        }

        if (isset($map['desiredCandidateRefs'])) {
            if (!empty($map['desiredCandidateRefs'])) {
                $model->desiredCandidateRefs = [];
                $n1 = 0;
                foreach ($map['desiredCandidateRefs'] as $item1) {
                    $model->desiredCandidateRefs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['desiredSource'])) {
            $model->desiredSource = $map['desiredSource'];
        }

        if (isset($map['fallbackPolicy'])) {
            $model->fallbackPolicy = $map['fallbackPolicy'];
        }

        if (isset($map['fallbackUsed'])) {
            $model->fallbackUsed = $map['fallbackUsed'];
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

        if (isset($map['preferredSource'])) {
            $model->preferredSource = $map['preferredSource'];
        }

        if (isset($map['qualityWarning'])) {
            $model->qualityWarning = $map['qualityWarning'];
        }

        if (isset($map['reason'])) {
            $model->reason = $map['reason'];
        }

        if (isset($map['retainedCandidateRefs'])) {
            if (!empty($map['retainedCandidateRefs'])) {
                $model->retainedCandidateRefs = [];
                $n1 = 0;
                foreach ($map['retainedCandidateRefs'] as $item1) {
                    $model->retainedCandidateRefs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['retainedSource'])) {
            $model->retainedSource = $map['retainedSource'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
