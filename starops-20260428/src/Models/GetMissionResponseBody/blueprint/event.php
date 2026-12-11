<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint;

use AlibabaCloud\Dara\Model;

class event extends Model
{
    /**
     * @var string
     */
    public $concurrencyPolicy;

    /**
     * @var int
     */
    public $debounceSeconds;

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
     * @var string
     */
    public $logstore;

    /**
     * @var int
     */
    public $maxConcurrency;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var string
     */
    public $spl;

    /**
     * @var int
     */
    public $timeoutSeconds;

    /**
     * @var mixed[]
     */
    public $variables;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'concurrencyPolicy' => 'concurrencyPolicy',
        'debounceSeconds' => 'debounceSeconds',
        'description' => 'description',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'id' => 'id',
        'logstore' => 'logstore',
        'maxConcurrency' => 'maxConcurrency',
        'priority' => 'priority',
        'project' => 'project',
        'prompt' => 'prompt',
        'spl' => 'spl',
        'timeoutSeconds' => 'timeoutSeconds',
        'variables' => 'variables',
        'workspace' => 'workspace',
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

        if (null !== $this->debounceSeconds) {
            $res['debounceSeconds'] = $this->debounceSeconds;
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

        if (null !== $this->logstore) {
            $res['logstore'] = $this->logstore;
        }

        if (null !== $this->maxConcurrency) {
            $res['maxConcurrency'] = $this->maxConcurrency;
        }

        if (null !== $this->priority) {
            $res['priority'] = $this->priority;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
        }

        if (null !== $this->spl) {
            $res['spl'] = $this->spl;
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

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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

        if (isset($map['debounceSeconds'])) {
            $model->debounceSeconds = $map['debounceSeconds'];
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

        if (isset($map['logstore'])) {
            $model->logstore = $map['logstore'];
        }

        if (isset($map['maxConcurrency'])) {
            $model->maxConcurrency = $map['maxConcurrency'];
        }

        if (isset($map['priority'])) {
            $model->priority = $map['priority'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        if (isset($map['spl'])) {
            $model->spl = $map['spl'];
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

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
