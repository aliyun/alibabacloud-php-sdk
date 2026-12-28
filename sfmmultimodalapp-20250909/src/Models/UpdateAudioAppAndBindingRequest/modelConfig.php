<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\UpdateAudioAppAndBindingRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\UpdateAudioAppAndBindingRequest\modelConfig\functionCalling;
use AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\UpdateAudioAppAndBindingRequest\modelConfig\mcpServers;
use AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\UpdateAudioAppAndBindingRequest\modelConfig\userPromptParams;

class modelConfig extends Model
{
    /**
     * @var string
     */
    public $audioModel;

    /**
     * @var functionCalling[]
     */
    public $functionCalling;

    /**
     * @var int
     */
    public $historyLimit;

    /**
     * @var string
     */
    public $language;

    /**
     * @var mcpServers[]
     */
    public $mcpServers;

    /**
     * @var bool
     */
    public $openFunctionCalling;

    /**
     * @var bool
     */
    public $openMcp;

    /**
     * @var bool
     */
    public $openWebSearch;

    /**
     * @var userPromptParams[]
     */
    public $userPromptParams;
    protected $_name = [
        'audioModel' => 'AudioModel',
        'functionCalling' => 'FunctionCalling',
        'historyLimit' => 'HistoryLimit',
        'language' => 'Language',
        'mcpServers' => 'McpServers',
        'openFunctionCalling' => 'OpenFunctionCalling',
        'openMcp' => 'OpenMcp',
        'openWebSearch' => 'OpenWebSearch',
        'userPromptParams' => 'UserPromptParams',
    ];

    public function validate()
    {
        if (\is_array($this->functionCalling)) {
            Model::validateArray($this->functionCalling);
        }
        if (\is_array($this->mcpServers)) {
            Model::validateArray($this->mcpServers);
        }
        if (\is_array($this->userPromptParams)) {
            Model::validateArray($this->userPromptParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->audioModel) {
            $res['AudioModel'] = $this->audioModel;
        }

        if (null !== $this->functionCalling) {
            if (\is_array($this->functionCalling)) {
                $res['FunctionCalling'] = [];
                $n1 = 0;
                foreach ($this->functionCalling as $item1) {
                    $res['FunctionCalling'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->historyLimit) {
            $res['HistoryLimit'] = $this->historyLimit;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->mcpServers) {
            if (\is_array($this->mcpServers)) {
                $res['McpServers'] = [];
                $n1 = 0;
                foreach ($this->mcpServers as $item1) {
                    $res['McpServers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->openFunctionCalling) {
            $res['OpenFunctionCalling'] = $this->openFunctionCalling;
        }

        if (null !== $this->openMcp) {
            $res['OpenMcp'] = $this->openMcp;
        }

        if (null !== $this->openWebSearch) {
            $res['OpenWebSearch'] = $this->openWebSearch;
        }

        if (null !== $this->userPromptParams) {
            if (\is_array($this->userPromptParams)) {
                $res['UserPromptParams'] = [];
                $n1 = 0;
                foreach ($this->userPromptParams as $item1) {
                    $res['UserPromptParams'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['AudioModel'])) {
            $model->audioModel = $map['AudioModel'];
        }

        if (isset($map['FunctionCalling'])) {
            if (!empty($map['FunctionCalling'])) {
                $model->functionCalling = [];
                $n1 = 0;
                foreach ($map['FunctionCalling'] as $item1) {
                    $model->functionCalling[$n1] = functionCalling::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['HistoryLimit'])) {
            $model->historyLimit = $map['HistoryLimit'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['McpServers'])) {
            if (!empty($map['McpServers'])) {
                $model->mcpServers = [];
                $n1 = 0;
                foreach ($map['McpServers'] as $item1) {
                    $model->mcpServers[$n1] = mcpServers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['OpenFunctionCalling'])) {
            $model->openFunctionCalling = $map['OpenFunctionCalling'];
        }

        if (isset($map['OpenMcp'])) {
            $model->openMcp = $map['OpenMcp'];
        }

        if (isset($map['OpenWebSearch'])) {
            $model->openWebSearch = $map['OpenWebSearch'];
        }

        if (isset($map['UserPromptParams'])) {
            if (!empty($map['UserPromptParams'])) {
                $model->userPromptParams = [];
                $n1 = 0;
                foreach ($map['UserPromptParams'] as $item1) {
                    $model->userPromptParams[$n1] = userPromptParams::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
