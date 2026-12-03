<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\mcp;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\toolPolicies;

class extensions extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $defaultToolMode;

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
    public $extensionName;

    /**
     * @var mcp
     */
    public $mcp;

    /**
     * @var state
     */
    public $state;

    /**
     * @var toolPolicies[]
     */
    public $toolPolicies;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $updateTime;
    protected $_name = [
        'createTime' => 'createTime',
        'defaultToolMode' => 'defaultToolMode',
        'description' => 'description',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'extensionName' => 'extensionName',
        'mcp' => 'mcp',
        'state' => 'state',
        'toolPolicies' => 'toolPolicies',
        'type' => 'type',
        'updateTime' => 'updateTime',
    ];

    public function validate()
    {
        if (null !== $this->mcp) {
            $this->mcp->validate();
        }
        if (null !== $this->state) {
            $this->state->validate();
        }
        if (\is_array($this->toolPolicies)) {
            Model::validateArray($this->toolPolicies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->defaultToolMode) {
            $res['defaultToolMode'] = $this->defaultToolMode;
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

        if (null !== $this->extensionName) {
            $res['extensionName'] = $this->extensionName;
        }

        if (null !== $this->mcp) {
            $res['mcp'] = null !== $this->mcp ? $this->mcp->toArray($noStream) : $this->mcp;
        }

        if (null !== $this->state) {
            $res['state'] = null !== $this->state ? $this->state->toArray($noStream) : $this->state;
        }

        if (null !== $this->toolPolicies) {
            if (\is_array($this->toolPolicies)) {
                $res['toolPolicies'] = [];
                $n1 = 0;
                foreach ($this->toolPolicies as $item1) {
                    $res['toolPolicies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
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
        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['defaultToolMode'])) {
            $model->defaultToolMode = $map['defaultToolMode'];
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

        if (isset($map['extensionName'])) {
            $model->extensionName = $map['extensionName'];
        }

        if (isset($map['mcp'])) {
            $model->mcp = mcp::fromMap($map['mcp']);
        }

        if (isset($map['state'])) {
            $model->state = state::fromMap($map['state']);
        }

        if (isset($map['toolPolicies'])) {
            if (!empty($map['toolPolicies'])) {
                $model->toolPolicies = [];
                $n1 = 0;
                foreach ($map['toolPolicies'] as $item1) {
                    $model->toolPolicies[$n1] = toolPolicies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        return $model;
    }
}
