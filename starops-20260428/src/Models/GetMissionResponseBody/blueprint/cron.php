<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint;

use AlibabaCloud\Dara\Model;

class cron extends Model
{
    /**
     * @var string
     */
    public $concurrencyPolicy;

    /**
     * @var string
     */
    public $cronExpression;

    /**
     * @var int
     */
    public $delay;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var bool
     */
    public $runImmediately;

    /**
     * @var string
     */
    public $timeZone;

    /**
     * @var int
     */
    public $timeoutSeconds;

    /**
     * @var mixed[]
     */
    public $variables;
    protected $_name = [
        'concurrencyPolicy' => 'concurrencyPolicy',
        'cronExpression' => 'cronExpression',
        'delay' => 'delay',
        'description' => 'description',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'id' => 'id',
        'priority' => 'priority',
        'prompt' => 'prompt',
        'runImmediately' => 'runImmediately',
        'timeZone' => 'timeZone',
        'timeoutSeconds' => 'timeoutSeconds',
        'variables' => 'variables',
    ];

    public function validate()
    {
        if (\is_array($this->variables)) {
            Model::validateArray($this->variables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->concurrencyPolicy) {
            $res['concurrencyPolicy'] = $this->concurrencyPolicy;
        }

        if (null !== $this->cronExpression) {
            $res['cronExpression'] = $this->cronExpression;
        }

        if (null !== $this->delay) {
            $res['delay'] = $this->delay;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->priority) {
            $res['priority'] = $this->priority;
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
        }

        if (null !== $this->runImmediately) {
            $res['runImmediately'] = $this->runImmediately;
        }

        if (null !== $this->timeZone) {
            $res['timeZone'] = $this->timeZone;
        }

        if (null !== $this->timeoutSeconds) {
            $res['timeoutSeconds'] = $this->timeoutSeconds;
        }

        if (null !== $this->variables) {
            if (\is_array($this->variables)) {
                $res['variables'] = [];
                foreach ($this->variables as $key1 => $value1) {
                    $res['variables'][$key1] = $value1;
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
        if (isset($map['concurrencyPolicy'])) {
            $model->concurrencyPolicy = $map['concurrencyPolicy'];
        }

        if (isset($map['cronExpression'])) {
            $model->cronExpression = $map['cronExpression'];
        }

        if (isset($map['delay'])) {
            $model->delay = $map['delay'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['priority'])) {
            $model->priority = $map['priority'];
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        if (isset($map['runImmediately'])) {
            $model->runImmediately = $map['runImmediately'];
        }

        if (isset($map['timeZone'])) {
            $model->timeZone = $map['timeZone'];
        }

        if (isset($map['timeoutSeconds'])) {
            $model->timeoutSeconds = $map['timeoutSeconds'];
        }

        if (isset($map['variables'])) {
            if (!empty($map['variables'])) {
                $model->variables = [];
                foreach ($map['variables'] as $key1 => $value1) {
                    $model->variables[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
