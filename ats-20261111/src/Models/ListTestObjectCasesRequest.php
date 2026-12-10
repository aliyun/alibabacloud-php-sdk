<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCasesRequest\testObjectRef;

class ListTestObjectCasesRequest extends Model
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
     * @var testObjectRef
     */
    public $testObjectRef;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'caseSetId' => 'CaseSetId',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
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
        if (null !== $this->caseSetId) {
            $res['CaseSetId'] = $this->caseSetId;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
            $model->testObjectRef = testObjectRef::fromMap($map['TestObjectRef']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
