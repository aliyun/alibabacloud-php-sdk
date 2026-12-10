<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class ListFeatureTestingReferencesShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $featureId;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $referenceType;

    /**
     * @var string
     */
    public $testObjectRefShrink;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'featureId' => 'FeatureId',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'referenceType' => 'ReferenceType',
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
        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->referenceType) {
            $res['ReferenceType'] = $this->referenceType;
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
        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['ReferenceType'])) {
            $model->referenceType = $map['ReferenceType'];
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
