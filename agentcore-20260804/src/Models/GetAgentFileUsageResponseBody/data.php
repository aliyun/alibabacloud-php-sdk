<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetAgentFileUsageResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string[]
     */
    public $allowedActions;

    /**
     * @var int
     */
    public $availableBytes;

    /**
     * @var string
     */
    public $lastCheckedAt;

    /**
     * @var int
     */
    public $limitBytes;

    /**
     * @var string
     */
    public $manageUrl;

    /**
     * @var string
     */
    public $refreshId;

    /**
     * @var string
     */
    public $refreshState;

    /**
     * @var int
     */
    public $reservedBytes;

    /**
     * @var int
     */
    public $scopeUsedBytes;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $storageMode;

    /**
     * @var int
     */
    public $usedBytes;
    protected $_name = [
        'allowedActions' => 'allowedActions',
        'availableBytes' => 'availableBytes',
        'lastCheckedAt' => 'lastCheckedAt',
        'limitBytes' => 'limitBytes',
        'manageUrl' => 'manageUrl',
        'refreshId' => 'refreshId',
        'refreshState' => 'refreshState',
        'reservedBytes' => 'reservedBytes',
        'scopeUsedBytes' => 'scopeUsedBytes',
        'state' => 'state',
        'storageMode' => 'storageMode',
        'usedBytes' => 'usedBytes',
    ];

    public function validate()
    {
        if (\is_array($this->allowedActions)) {
            Model::validateArray($this->allowedActions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedActions) {
            if (\is_array($this->allowedActions)) {
                $res['allowedActions'] = [];
                $n1 = 0;
                foreach ($this->allowedActions as $item1) {
                    $res['allowedActions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->availableBytes) {
            $res['availableBytes'] = $this->availableBytes;
        }

        if (null !== $this->lastCheckedAt) {
            $res['lastCheckedAt'] = $this->lastCheckedAt;
        }

        if (null !== $this->limitBytes) {
            $res['limitBytes'] = $this->limitBytes;
        }

        if (null !== $this->manageUrl) {
            $res['manageUrl'] = $this->manageUrl;
        }

        if (null !== $this->refreshId) {
            $res['refreshId'] = $this->refreshId;
        }

        if (null !== $this->refreshState) {
            $res['refreshState'] = $this->refreshState;
        }

        if (null !== $this->reservedBytes) {
            $res['reservedBytes'] = $this->reservedBytes;
        }

        if (null !== $this->scopeUsedBytes) {
            $res['scopeUsedBytes'] = $this->scopeUsedBytes;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->storageMode) {
            $res['storageMode'] = $this->storageMode;
        }

        if (null !== $this->usedBytes) {
            $res['usedBytes'] = $this->usedBytes;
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
        if (isset($map['allowedActions'])) {
            if (!empty($map['allowedActions'])) {
                $model->allowedActions = [];
                $n1 = 0;
                foreach ($map['allowedActions'] as $item1) {
                    $model->allowedActions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['availableBytes'])) {
            $model->availableBytes = $map['availableBytes'];
        }

        if (isset($map['lastCheckedAt'])) {
            $model->lastCheckedAt = $map['lastCheckedAt'];
        }

        if (isset($map['limitBytes'])) {
            $model->limitBytes = $map['limitBytes'];
        }

        if (isset($map['manageUrl'])) {
            $model->manageUrl = $map['manageUrl'];
        }

        if (isset($map['refreshId'])) {
            $model->refreshId = $map['refreshId'];
        }

        if (isset($map['refreshState'])) {
            $model->refreshState = $map['refreshState'];
        }

        if (isset($map['reservedBytes'])) {
            $model->reservedBytes = $map['reservedBytes'];
        }

        if (isset($map['scopeUsedBytes'])) {
            $model->scopeUsedBytes = $map['scopeUsedBytes'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['storageMode'])) {
            $model->storageMode = $map['storageMode'];
        }

        if (isset($map['usedBytes'])) {
            $model->usedBytes = $map['usedBytes'];
        }

        return $model;
    }
}
