<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictScope extends Model
{
    /**
     * @var string[]
     */
    public $objectTypes;

    /**
     * @var bool
     */
    public $snapshotConsistentAcrossDetection;

    /**
     * @var string[]
     */
    public $sourceSystems;

    /**
     * @var string
     */
    public $targetSystem;

    /**
     * @var bool
     */
    public $workspaceFiltered;
    protected $_name = [
        'objectTypes' => 'objectTypes',
        'snapshotConsistentAcrossDetection' => 'snapshotConsistentAcrossDetection',
        'sourceSystems' => 'sourceSystems',
        'targetSystem' => 'targetSystem',
        'workspaceFiltered' => 'workspaceFiltered',
    ];

    public function validate()
    {
        if (\is_array($this->objectTypes)) {
            Model::validateArray($this->objectTypes);
        }
        if (\is_array($this->sourceSystems)) {
            Model::validateArray($this->sourceSystems);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->objectTypes) {
            if (\is_array($this->objectTypes)) {
                $res['objectTypes'] = [];
                $n1 = 0;
                foreach ($this->objectTypes as $item1) {
                    $res['objectTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->snapshotConsistentAcrossDetection) {
            $res['snapshotConsistentAcrossDetection'] = $this->snapshotConsistentAcrossDetection;
        }

        if (null !== $this->sourceSystems) {
            if (\is_array($this->sourceSystems)) {
                $res['sourceSystems'] = [];
                $n1 = 0;
                foreach ($this->sourceSystems as $item1) {
                    $res['sourceSystems'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetSystem) {
            $res['targetSystem'] = $this->targetSystem;
        }

        if (null !== $this->workspaceFiltered) {
            $res['workspaceFiltered'] = $this->workspaceFiltered;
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
        if (isset($map['objectTypes'])) {
            if (!empty($map['objectTypes'])) {
                $model->objectTypes = [];
                $n1 = 0;
                foreach ($map['objectTypes'] as $item1) {
                    $model->objectTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['snapshotConsistentAcrossDetection'])) {
            $model->snapshotConsistentAcrossDetection = $map['snapshotConsistentAcrossDetection'];
        }

        if (isset($map['sourceSystems'])) {
            if (!empty($map['sourceSystems'])) {
                $model->sourceSystems = [];
                $n1 = 0;
                foreach ($map['sourceSystems'] as $item1) {
                    $model->sourceSystems[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['targetSystem'])) {
            $model->targetSystem = $map['targetSystem'];
        }

        if (isset($map['workspaceFiltered'])) {
            $model->workspaceFiltered = $map['workspaceFiltered'];
        }

        return $model;
    }
}
