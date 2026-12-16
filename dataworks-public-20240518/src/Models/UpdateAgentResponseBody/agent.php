<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\UpdateAgentResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\UpdateAgentResponseBody\agent\expertSuites;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\UpdateAgentResponseBody\agent\initialConfigOptions;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\UpdateAgentResponseBody\agent\skills;

class agent extends Model
{
    /**
     * @var int
     */
    public $agentVersion;

    /**
     * @var expertSuites[]
     */
    public $expertSuites;

    /**
     * @var int
     */
    public $gmtCreateTime;

    /**
     * @var int
     */
    public $gmtModifiedTime;

    /**
     * @var initialConfigOptions
     */
    public $initialConfigOptions;

    /**
     * @var string
     */
    public $name;

    /**
     * @var skills[]
     */
    public $skills;
    protected $_name = [
        'agentVersion' => 'AgentVersion',
        'expertSuites' => 'ExpertSuites',
        'gmtCreateTime' => 'GmtCreateTime',
        'gmtModifiedTime' => 'GmtModifiedTime',
        'initialConfigOptions' => 'InitialConfigOptions',
        'name' => 'Name',
        'skills' => 'Skills',
    ];

    public function validate()
    {
        if (\is_array($this->expertSuites)) {
            Model::validateArray($this->expertSuites);
        }
        if (null !== $this->initialConfigOptions) {
            $this->initialConfigOptions->validate();
        }
        if (\is_array($this->skills)) {
            Model::validateArray($this->skills);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentVersion) {
            $res['AgentVersion'] = $this->agentVersion;
        }

        if (null !== $this->expertSuites) {
            if (\is_array($this->expertSuites)) {
                $res['ExpertSuites'] = [];
                $n1 = 0;
                foreach ($this->expertSuites as $item1) {
                    $res['ExpertSuites'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->gmtCreateTime) {
            $res['GmtCreateTime'] = $this->gmtCreateTime;
        }

        if (null !== $this->gmtModifiedTime) {
            $res['GmtModifiedTime'] = $this->gmtModifiedTime;
        }

        if (null !== $this->initialConfigOptions) {
            $res['InitialConfigOptions'] = null !== $this->initialConfigOptions ? $this->initialConfigOptions->toArray($noStream) : $this->initialConfigOptions;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->skills) {
            if (\is_array($this->skills)) {
                $res['Skills'] = [];
                $n1 = 0;
                foreach ($this->skills as $item1) {
                    $res['Skills'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['AgentVersion'])) {
            $model->agentVersion = $map['AgentVersion'];
        }

        if (isset($map['ExpertSuites'])) {
            if (!empty($map['ExpertSuites'])) {
                $model->expertSuites = [];
                $n1 = 0;
                foreach ($map['ExpertSuites'] as $item1) {
                    $model->expertSuites[$n1] = expertSuites::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['GmtCreateTime'])) {
            $model->gmtCreateTime = $map['GmtCreateTime'];
        }

        if (isset($map['GmtModifiedTime'])) {
            $model->gmtModifiedTime = $map['GmtModifiedTime'];
        }

        if (isset($map['InitialConfigOptions'])) {
            $model->initialConfigOptions = initialConfigOptions::fromMap($map['InitialConfigOptions']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Skills'])) {
            if (!empty($map['Skills'])) {
                $model->skills = [];
                $n1 = 0;
                foreach ($map['Skills'] as $item1) {
                    $model->skills[$n1] = skills::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
