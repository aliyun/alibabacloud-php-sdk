<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork\affectedTasks;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork\probeTargets;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork\switches;

class testNetwork extends Model
{
    /**
     * @var affectedTasks[]
     */
    public $affectedTasks;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var probeTargets[]
     */
    public $probeTargets;

    /**
     * @var string[]
     */
    public $readySwitchIds;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $routeError;

    /**
     * @var int
     */
    public $routeRevision;

    /**
     * @var string
     */
    public $routeState;

    /**
     * @var string[]
     */
    public $securityGroupIds;

    /**
     * @var switches[]
     */
    public $switches;

    /**
     * @var int
     */
    public $verifiedRouteRevision;
    protected $_name = [
        'affectedTasks' => 'AffectedTasks',
        'mode' => 'Mode',
        'probeTargets' => 'ProbeTargets',
        'readySwitchIds' => 'ReadySwitchIds',
        'revision' => 'Revision',
        'routeError' => 'RouteError',
        'routeRevision' => 'RouteRevision',
        'routeState' => 'RouteState',
        'securityGroupIds' => 'SecurityGroupIds',
        'switches' => 'Switches',
        'verifiedRouteRevision' => 'VerifiedRouteRevision',
    ];

    public function validate()
    {
        if (\is_array($this->affectedTasks)) {
            Model::validateArray($this->affectedTasks);
        }
        if (\is_array($this->probeTargets)) {
            Model::validateArray($this->probeTargets);
        }
        if (\is_array($this->readySwitchIds)) {
            Model::validateArray($this->readySwitchIds);
        }
        if (\is_array($this->securityGroupIds)) {
            Model::validateArray($this->securityGroupIds);
        }
        if (\is_array($this->switches)) {
            Model::validateArray($this->switches);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->affectedTasks) {
            if (\is_array($this->affectedTasks)) {
                $res['AffectedTasks'] = [];
                $n1 = 0;
                foreach ($this->affectedTasks as $item1) {
                    $res['AffectedTasks'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->probeTargets) {
            if (\is_array($this->probeTargets)) {
                $res['ProbeTargets'] = [];
                $n1 = 0;
                foreach ($this->probeTargets as $item1) {
                    $res['ProbeTargets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->readySwitchIds) {
            if (\is_array($this->readySwitchIds)) {
                $res['ReadySwitchIds'] = [];
                $n1 = 0;
                foreach ($this->readySwitchIds as $item1) {
                    $res['ReadySwitchIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->routeError) {
            $res['RouteError'] = $this->routeError;
        }

        if (null !== $this->routeRevision) {
            $res['RouteRevision'] = $this->routeRevision;
        }

        if (null !== $this->routeState) {
            $res['RouteState'] = $this->routeState;
        }

        if (null !== $this->securityGroupIds) {
            if (\is_array($this->securityGroupIds)) {
                $res['SecurityGroupIds'] = [];
                $n1 = 0;
                foreach ($this->securityGroupIds as $item1) {
                    $res['SecurityGroupIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->switches) {
            if (\is_array($this->switches)) {
                $res['Switches'] = [];
                $n1 = 0;
                foreach ($this->switches as $item1) {
                    $res['Switches'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->verifiedRouteRevision) {
            $res['VerifiedRouteRevision'] = $this->verifiedRouteRevision;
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
        if (isset($map['AffectedTasks'])) {
            if (!empty($map['AffectedTasks'])) {
                $model->affectedTasks = [];
                $n1 = 0;
                foreach ($map['AffectedTasks'] as $item1) {
                    $model->affectedTasks[$n1] = affectedTasks::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ProbeTargets'])) {
            if (!empty($map['ProbeTargets'])) {
                $model->probeTargets = [];
                $n1 = 0;
                foreach ($map['ProbeTargets'] as $item1) {
                    $model->probeTargets[$n1] = probeTargets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ReadySwitchIds'])) {
            if (!empty($map['ReadySwitchIds'])) {
                $model->readySwitchIds = [];
                $n1 = 0;
                foreach ($map['ReadySwitchIds'] as $item1) {
                    $model->readySwitchIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['RouteError'])) {
            $model->routeError = $map['RouteError'];
        }

        if (isset($map['RouteRevision'])) {
            $model->routeRevision = $map['RouteRevision'];
        }

        if (isset($map['RouteState'])) {
            $model->routeState = $map['RouteState'];
        }

        if (isset($map['SecurityGroupIds'])) {
            if (!empty($map['SecurityGroupIds'])) {
                $model->securityGroupIds = [];
                $n1 = 0;
                foreach ($map['SecurityGroupIds'] as $item1) {
                    $model->securityGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Switches'])) {
            if (!empty($map['Switches'])) {
                $model->switches = [];
                $n1 = 0;
                foreach ($map['Switches'] as $item1) {
                    $model->switches[$n1] = switches::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['VerifiedRouteRevision'])) {
            $model->verifiedRouteRevision = $map['VerifiedRouteRevision'];
        }

        return $model;
    }
}
