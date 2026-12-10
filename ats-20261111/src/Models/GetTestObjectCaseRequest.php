<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseRequest\testObjectRef;

class GetTestObjectCaseRequest extends Model
{
    /**
     * @var int
     */
    public $caseId;

    /**
     * @var int
     */
    public $caseVersion;

    /**
     * @var string
     */
    public $contentDigest;

    /**
     * @var testObjectRef
     */
    public $testObjectRef;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'caseId' => 'CaseId',
        'caseVersion' => 'CaseVersion',
        'contentDigest' => 'ContentDigest',
        'testObjectRef' => 'TestObjectRef',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->testObjectRef) {
            $this->testObjectRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseId) {
            $res['CaseId'] = $this->caseId;
        }

        if (null !== $this->caseVersion) {
            $res['CaseVersion'] = $this->caseVersion;
        }

        if (null !== $this->contentDigest) {
            $res['ContentDigest'] = $this->contentDigest;
        }

        if (null !== $this->testObjectRef) {
            $res['TestObjectRef'] = null !== $this->testObjectRef ? $this->testObjectRef->toArray($noStream) : $this->testObjectRef;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['CaseId'])) {
            $model->caseId = $map['CaseId'];
        }

        if (isset($map['CaseVersion'])) {
            $model->caseVersion = $map['CaseVersion'];
        }

        if (isset($map['ContentDigest'])) {
            $model->contentDigest = $map['ContentDigest'];
        }

        if (isset($map['TestObjectRef'])) {
            $model->testObjectRef = testObjectRef::fromMap($map['TestObjectRef']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
