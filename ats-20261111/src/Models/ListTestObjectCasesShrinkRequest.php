<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class ListTestObjectCasesShrinkRequest extends Model
{
    /**
     * @var int
     */
    public $caseSetId;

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
    public $testObjectRefShrink;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'caseSetId' => 'CaseSetId',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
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
        if (null !== $this->caseSetId) {
            $res['CaseSetId'] = $this->caseSetId;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
        if (isset($map['CaseSetId'])) {
            $model->caseSetId = $map['CaseSetId'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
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
