<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\runtime;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\steps;

class provisioning extends Model
{
    /**
     * @var bool
     */
    public $active;

    /**
     * @var bool
     */
    public $archived;

    /**
     * @var peering
     */
    public $peering;

    /**
     * @var runtime
     */
    public $runtime;

    /**
     * @var steps[]
     */
    public $steps;
    protected $_name = [
        'active' => 'Active',
        'archived' => 'Archived',
        'peering' => 'Peering',
        'runtime' => 'Runtime',
        'steps' => 'Steps',
    ];

    public function validate()
    {
        if (null !== $this->peering) {
            $this->peering->validate();
        }
        if (null !== $this->runtime) {
            $this->runtime->validate();
        }
        if (\is_array($this->steps)) {
            Model::validateArray($this->steps);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->active) {
            $res['Active'] = $this->active;
        }

        if (null !== $this->archived) {
            $res['Archived'] = $this->archived;
        }

        if (null !== $this->peering) {
            $res['Peering'] = null !== $this->peering ? $this->peering->toArray($noStream) : $this->peering;
        }

        if (null !== $this->runtime) {
            $res['Runtime'] = null !== $this->runtime ? $this->runtime->toArray($noStream) : $this->runtime;
        }

        if (null !== $this->steps) {
            if (\is_array($this->steps)) {
                $res['Steps'] = [];
                $n1 = 0;
                foreach ($this->steps as $item1) {
                    $res['Steps'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Active'])) {
            $model->active = $map['Active'];
        }

        if (isset($map['Archived'])) {
            $model->archived = $map['Archived'];
        }

        if (isset($map['Peering'])) {
            $model->peering = peering::fromMap($map['Peering']);
        }

        if (isset($map['Runtime'])) {
            $model->runtime = runtime::fromMap($map['Runtime']);
        }

        if (isset($map['Steps'])) {
            if (!empty($map['Steps'])) {
                $model->steps = [];
                $n1 = 0;
                foreach ($map['Steps'] as $item1) {
                    $model->steps[$n1] = steps::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
