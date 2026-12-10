<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class GetTestObjectCaseShrinkRequest extends Model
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
     * @var string
     */
    public $testObjectRefShrink;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'caseId' => 'CaseId',
        'caseVersion' => 'CaseVersion',
        'contentDigest' => 'ContentDigest',
        'testObjectRefShrink' => 'TestObjectRef',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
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

        if (null !== $this->testObjectRefShrink) {
            $res['TestObjectRef'] = $this->testObjectRefShrink;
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
            $model->testObjectRefShrink = $map['TestObjectRef'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
