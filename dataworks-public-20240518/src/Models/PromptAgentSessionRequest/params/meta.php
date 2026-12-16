<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\PromptAgentSessionRequest\params;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\PromptAgentSessionRequest\params\meta\initialConfigOptions;

class meta extends Model
{
    /**
     * @var mixed
     */
    public $context;

    /**
     * @var bool
     */
    public $enableFollowupSuggestions;

    /**
     * @var initialConfigOptions
     */
    public $initialConfigOptions;
    protected $_name = [
        'context' => 'Context',
        'enableFollowupSuggestions' => 'EnableFollowupSuggestions',
        'initialConfigOptions' => 'InitialConfigOptions',
    ];

    public function validate()
    {
        if (null !== $this->initialConfigOptions) {
            $this->initialConfigOptions->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->context) {
            $res['Context'] = $this->context;
        }

        if (null !== $this->enableFollowupSuggestions) {
            $res['EnableFollowupSuggestions'] = $this->enableFollowupSuggestions;
        }

        if (null !== $this->initialConfigOptions) {
            $res['InitialConfigOptions'] = null !== $this->initialConfigOptions ? $this->initialConfigOptions->toArray($noStream) : $this->initialConfigOptions;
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
        if (isset($map['Context'])) {
            $model->context = $map['Context'];
        }

        if (isset($map['EnableFollowupSuggestions'])) {
            $model->enableFollowupSuggestions = $map['EnableFollowupSuggestions'];
        }

        if (isset($map['InitialConfigOptions'])) {
            $model->initialConfigOptions = initialConfigOptions::fromMap($map['InitialConfigOptions']);
        }

        return $model;
    }
}
