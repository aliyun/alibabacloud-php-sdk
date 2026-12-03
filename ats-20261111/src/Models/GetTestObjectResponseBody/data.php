<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\accessConfigs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\capabilities;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\executionTargetRef;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\knowledgeRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\testObjectRef;

class data extends Model
{
    /**
     * @var accessConfigs[]
     */
    public $accessConfigs;

    /**
     * @var capabilities
     */
    public $capabilities;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $digest;

    /**
     * @var executionTargetRef
     */
    public $executionTargetRef;

    /**
     * @var knowledgeRefs[]
     */
    public $knowledgeRefs;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $revision;

    /**
     * @var testObjectRef
     */
    public $testObjectRef;

    /**
     * @var mixed[]
     */
    public $testScope;
    protected $_name = [
        'accessConfigs' => 'AccessConfigs',
        'capabilities' => 'Capabilities',
        'description' => 'Description',
        'digest' => 'Digest',
        'executionTargetRef' => 'ExecutionTargetRef',
        'knowledgeRefs' => 'KnowledgeRefs',
        'name' => 'Name',
        'revision' => 'Revision',
        'testObjectRef' => 'TestObjectRef',
        'testScope' => 'TestScope',
    ];

    public function validate()
    {
        if (\is_array($this->accessConfigs)) {
            Model::validateArray($this->accessConfigs);
        }
        if (null !== $this->capabilities) {
            $this->capabilities->validate();
        }
        if (null !== $this->executionTargetRef) {
            $this->executionTargetRef->validate();
        }
        if (\is_array($this->knowledgeRefs)) {
            Model::validateArray($this->knowledgeRefs);
        }
        if (null !== $this->testObjectRef) {
            $this->testObjectRef->validate();
        }
        if (\is_array($this->testScope)) {
            Model::validateArray($this->testScope);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessConfigs) {
            if (\is_array($this->accessConfigs)) {
                $res['AccessConfigs'] = [];
                $n1 = 0;
                foreach ($this->accessConfigs as $item1) {
                    $res['AccessConfigs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->capabilities) {
            $res['Capabilities'] = null !== $this->capabilities ? $this->capabilities->toArray($noStream) : $this->capabilities;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->digest) {
            $res['Digest'] = $this->digest;
        }

        if (null !== $this->executionTargetRef) {
            $res['ExecutionTargetRef'] = null !== $this->executionTargetRef ? $this->executionTargetRef->toArray($noStream) : $this->executionTargetRef;
        }

        if (null !== $this->knowledgeRefs) {
            if (\is_array($this->knowledgeRefs)) {
                $res['KnowledgeRefs'] = [];
                $n1 = 0;
                foreach ($this->knowledgeRefs as $item1) {
                    $res['KnowledgeRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->testObjectRef) {
            $res['TestObjectRef'] = null !== $this->testObjectRef ? $this->testObjectRef->toArray($noStream) : $this->testObjectRef;
        }

        if (null !== $this->testScope) {
            if (\is_array($this->testScope)) {
                $res['TestScope'] = [];
                foreach ($this->testScope as $key1 => $value1) {
                    $res['TestScope'][$key1] = $value1;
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
        if (isset($map['AccessConfigs'])) {
            if (!empty($map['AccessConfigs'])) {
                $model->accessConfigs = [];
                $n1 = 0;
                foreach ($map['AccessConfigs'] as $item1) {
                    $model->accessConfigs[$n1] = accessConfigs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Capabilities'])) {
            $model->capabilities = capabilities::fromMap($map['Capabilities']);
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Digest'])) {
            $model->digest = $map['Digest'];
        }

        if (isset($map['ExecutionTargetRef'])) {
            $model->executionTargetRef = executionTargetRef::fromMap($map['ExecutionTargetRef']);
        }

        if (isset($map['KnowledgeRefs'])) {
            if (!empty($map['KnowledgeRefs'])) {
                $model->knowledgeRefs = [];
                $n1 = 0;
                foreach ($map['KnowledgeRefs'] as $item1) {
                    $model->knowledgeRefs[$n1] = knowledgeRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['TestObjectRef'])) {
            $model->testObjectRef = testObjectRef::fromMap($map['TestObjectRef']);
        }

        if (isset($map['TestScope'])) {
            if (!empty($map['TestScope'])) {
                $model->testScope = [];
                foreach ($map['TestScope'] as $key1 => $value1) {
                    $model->testScope[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
