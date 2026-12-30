<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody;

use AlibabaCloud\Dara\Model;

class postApprovalExecution extends Model
{
    /**
     * @var string
     */
    public $defaultMode;

    /**
     * @var string
     */
    public $selectedMode;

    /**
     * @var string[]
     */
    public $supportedModes;
    protected $_name = [
        'defaultMode' => 'DefaultMode',
        'selectedMode' => 'SelectedMode',
        'supportedModes' => 'SupportedModes',
    ];

    public function validate()
    {
        if (\is_array($this->supportedModes)) {
            Model::validateArray($this->supportedModes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->defaultMode) {
            $res['DefaultMode'] = $this->defaultMode;
        }

        if (null !== $this->selectedMode) {
            $res['SelectedMode'] = $this->selectedMode;
        }

        if (null !== $this->supportedModes) {
            if (\is_array($this->supportedModes)) {
                $res['SupportedModes'] = [];
                $n1 = 0;
                foreach ($this->supportedModes as $item1) {
                    $res['SupportedModes'][$n1] = $item1;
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
        if (isset($map['DefaultMode'])) {
            $model->defaultMode = $map['DefaultMode'];
        }

        if (isset($map['SelectedMode'])) {
            $model->selectedMode = $map['SelectedMode'];
        }

        if (isset($map['SupportedModes'])) {
            if (!empty($map['SupportedModes'])) {
                $model->supportedModes = [];
                $n1 = 0;
                foreach ($map['SupportedModes'] as $item1) {
                    $model->supportedModes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
