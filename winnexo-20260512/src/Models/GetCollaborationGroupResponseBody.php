<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody\businessScope;

class GetCollaborationGroupResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $agentNames;

    /**
     * @var businessScope
     */
    public $businessScope;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $collaborationGroupId;

    /**
     * @var string
     */
    public $goal;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $scopeVersion;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'agentNames' => 'agentNames',
        'businessScope' => 'businessScope',
        'code' => 'code',
        'collaborationGroupId' => 'collaborationGroupId',
        'goal' => 'goal',
        'message' => 'message',
        'name' => 'name',
        'requestId' => 'requestId',
        'scopeVersion' => 'scopeVersion',
        'version' => 'version',
    ];

    public function validate()
    {
        if (\is_array($this->agentNames)) {
            Model::validateArray($this->agentNames);
        }
        if (null !== $this->businessScope) {
            $this->businessScope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentNames) {
            if (\is_array($this->agentNames)) {
                $res['agentNames'] = [];
                $n1 = 0;
                foreach ($this->agentNames as $item1) {
                    $res['agentNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->businessScope) {
            $res['businessScope'] = null !== $this->businessScope ? $this->businessScope->toArray($noStream) : $this->businessScope;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->collaborationGroupId) {
            $res['collaborationGroupId'] = $this->collaborationGroupId;
        }

        if (null !== $this->goal) {
            $res['goal'] = $this->goal;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->scopeVersion) {
            $res['scopeVersion'] = $this->scopeVersion;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['agentNames'])) {
            if (!empty($map['agentNames'])) {
                $model->agentNames = [];
                $n1 = 0;
                foreach ($map['agentNames'] as $item1) {
                    $model->agentNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['businessScope'])) {
            $model->businessScope = businessScope::fromMap($map['businessScope']);
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['collaborationGroupId'])) {
            $model->collaborationGroupId = $map['collaborationGroupId'];
        }

        if (isset($map['goal'])) {
            $model->goal = $map['goal'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['scopeVersion'])) {
            $model->scopeVersion = $map['scopeVersion'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
