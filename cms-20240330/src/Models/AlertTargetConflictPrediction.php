<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictPrediction extends Model
{
    /**
     * @var string
     */
    public $action;

    /**
     * @var string
     */
    public $reason;

    /**
     * @var string
     */
    public $selectedCandidateRef;

    /**
     * @var string
     */
    public $selectedSource;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'action' => 'action',
        'reason' => 'reason',
        'selectedCandidateRef' => 'selectedCandidateRef',
        'selectedSource' => 'selectedSource',
        'state' => 'state',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            $res['action'] = $this->action;
        }

        if (null !== $this->reason) {
            $res['reason'] = $this->reason;
        }

        if (null !== $this->selectedCandidateRef) {
            $res['selectedCandidateRef'] = $this->selectedCandidateRef;
        }

        if (null !== $this->selectedSource) {
            $res['selectedSource'] = $this->selectedSource;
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

        if (isset($map['reason'])) {
            $model->reason = $map['reason'];
        }

        if (isset($map['selectedCandidateRef'])) {
            $model->selectedCandidateRef = $map['selectedCandidateRef'];
        }

        if (isset($map['selectedSource'])) {
            $model->selectedSource = $map['selectedSource'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
