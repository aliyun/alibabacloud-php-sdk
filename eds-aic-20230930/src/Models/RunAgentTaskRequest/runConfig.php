<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsaic\V20230930\Models\RunAgentTaskRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\RunAgentTaskRequest\runConfig\artifact;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\RunAgentTaskRequest\runConfig\inputFiles;

class runConfig extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var artifact
     */
    public $artifact;

    /**
     * @var inputFiles[]
     */
    public $inputFiles;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var string[]
     */
    public $skills;
    protected $_name = [
        'agentId' => 'AgentId',
        'artifact' => 'Artifact',
        'inputFiles' => 'InputFiles',
        'modelId' => 'ModelId',
        'skills' => 'Skills',
    ];

    public function validate()
    {
        if (null !== $this->artifact) {
            $this->artifact->validate();
        }
        if (\is_array($this->inputFiles)) {
            Model::validateArray($this->inputFiles);
        }
        if (\is_array($this->skills)) {
            Model::validateArray($this->skills);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentId) {
            $res['AgentId'] = $this->agentId;
        }

        if (null !== $this->artifact) {
            $res['Artifact'] = null !== $this->artifact ? $this->artifact->toArray($noStream) : $this->artifact;
        }

        if (null !== $this->inputFiles) {
            if (\is_array($this->inputFiles)) {
                $res['InputFiles'] = [];
                $n1 = 0;
                foreach ($this->inputFiles as $item1) {
                    $res['InputFiles'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->skills) {
            if (\is_array($this->skills)) {
                $res['Skills'] = [];
                $n1 = 0;
                foreach ($this->skills as $item1) {
                    $res['Skills'][$n1] = $item1;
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
        if (isset($map['AgentId'])) {
            $model->agentId = $map['AgentId'];
        }

        if (isset($map['Artifact'])) {
            $model->artifact = artifact::fromMap($map['Artifact']);
        }

        if (isset($map['InputFiles'])) {
            if (!empty($map['InputFiles'])) {
                $model->inputFiles = [];
                $n1 = 0;
                foreach ($map['InputFiles'] as $item1) {
                    $model->inputFiles[$n1] = inputFiles::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['Skills'])) {
            if (!empty($map['Skills'])) {
                $model->skills = [];
                $n1 = 0;
                foreach ($map['Skills'] as $item1) {
                    $model->skills[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
