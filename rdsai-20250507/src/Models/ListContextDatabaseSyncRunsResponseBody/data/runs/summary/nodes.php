<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ListContextDatabaseSyncRunsResponseBody\data\runs\summary;

use AlibabaCloud\Dara\Model;

class nodes extends Model
{
    /**
     * @var int
     */
    public $applied;

    /**
     * @var int
     */
    public $blocked;

    /**
     * @var int
     */
    public $conflicts;

    /**
     * @var int
     */
    public $deletePending;

    /**
     * @var int
     */
    public $deleted;

    /**
     * @var int
     */
    public $observed;

    /**
     * @var int
     */
    public $retained;

    /**
     * @var bool
     */
    public $scanComplete;

    /**
     * @var int
     */
    public $targetAbsent;
    protected $_name = [
        'applied' => 'Applied',
        'blocked' => 'Blocked',
        'conflicts' => 'Conflicts',
        'deletePending' => 'DeletePending',
        'deleted' => 'Deleted',
        'observed' => 'Observed',
        'retained' => 'Retained',
        'scanComplete' => 'ScanComplete',
        'targetAbsent' => 'TargetAbsent',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applied) {
            $res['Applied'] = $this->applied;
        }

        if (null !== $this->blocked) {
            $res['Blocked'] = $this->blocked;
        }

        if (null !== $this->conflicts) {
            $res['Conflicts'] = $this->conflicts;
        }

        if (null !== $this->deletePending) {
            $res['DeletePending'] = $this->deletePending;
        }

        if (null !== $this->deleted) {
            $res['Deleted'] = $this->deleted;
        }

        if (null !== $this->observed) {
            $res['Observed'] = $this->observed;
        }

        if (null !== $this->retained) {
            $res['Retained'] = $this->retained;
        }

        if (null !== $this->scanComplete) {
            $res['ScanComplete'] = $this->scanComplete;
        }

        if (null !== $this->targetAbsent) {
            $res['TargetAbsent'] = $this->targetAbsent;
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
        if (isset($map['Applied'])) {
            $model->applied = $map['Applied'];
        }

        if (isset($map['Blocked'])) {
            $model->blocked = $map['Blocked'];
        }

        if (isset($map['Conflicts'])) {
            $model->conflicts = $map['Conflicts'];
        }

        if (isset($map['DeletePending'])) {
            $model->deletePending = $map['DeletePending'];
        }

        if (isset($map['Deleted'])) {
            $model->deleted = $map['Deleted'];
        }

        if (isset($map['Observed'])) {
            $model->observed = $map['Observed'];
        }

        if (isset($map['Retained'])) {
            $model->retained = $map['Retained'];
        }

        if (isset($map['ScanComplete'])) {
            $model->scanComplete = $map['ScanComplete'];
        }

        if (isset($map['TargetAbsent'])) {
            $model->targetAbsent = $map['TargetAbsent'];
        }

        return $model;
    }
}
