<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\accessConfigs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\capabilities;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\coverage;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\executionTargetRef;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\knowledgeRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data\latestTest;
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
     * @var coverage
     */
    public $coverage;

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
     * @var int
     */
    public $featureCatalogRevision;

    /**
     * @var knowledgeRefs[]
     */
    public $knowledgeRefs;

    /**
     * @var latestTest
     */
    public $latestTest;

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
    protected $_name = [
        'accessConfigs' => 'AccessConfigs',
        'capabilities' => 'Capabilities',
        'coverage' => 'Coverage',
        'description' => 'Description',
        'digest' => 'Digest',
        'executionTargetRef' => 'ExecutionTargetRef',
        'featureCatalogRevision' => 'FeatureCatalogRevision',
        'knowledgeRefs' => 'KnowledgeRefs',
        'latestTest' => 'LatestTest',
        'name' => 'Name',
        'revision' => 'Revision',
        'testObjectRef' => 'TestObjectRef',
    ];

    public function validate()
    {
        if (\is_array($this->accessConfigs)) {
            Model::validateArray($this->accessConfigs);
        }
        if (null !== $this->capabilities) {
            $this->capabilities->validate();
        }
        if (null !== $this->coverage) {
            $this->coverage->validate();
        }
        if (null !== $this->executionTargetRef) {
            $this->executionTargetRef->validate();
        }
        if (\is_array($this->knowledgeRefs)) {
            Model::validateArray($this->knowledgeRefs);
        }
        if (null !== $this->latestTest) {
            $this->latestTest->validate();
        }
        if (null !== $this->testObjectRef) {
            $this->testObjectRef->validate();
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

        if (null !== $this->coverage) {
            $res['Coverage'] = null !== $this->coverage ? $this->coverage->toArray($noStream) : $this->coverage;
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

        if (null !== $this->featureCatalogRevision) {
            $res['FeatureCatalogRevision'] = $this->featureCatalogRevision;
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

        if (null !== $this->latestTest) {
            $res['LatestTest'] = null !== $this->latestTest ? $this->latestTest->toArray($noStream) : $this->latestTest;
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

        if (isset($map['Coverage'])) {
            $model->coverage = coverage::fromMap($map['Coverage']);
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

        if (isset($map['FeatureCatalogRevision'])) {
            $model->featureCatalogRevision = $map['FeatureCatalogRevision'];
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

        if (isset($map['LatestTest'])) {
            $model->latestTest = latestTest::fromMap($map['LatestTest']);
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

        return $model;
    }
}
