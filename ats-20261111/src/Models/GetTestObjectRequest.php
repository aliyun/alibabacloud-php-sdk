<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectRequest\testObjectRef;

class GetTestObjectRequest extends Model
{
    /**
     * @var bool
     */
    public $includeOverviewMetrics;

    /**
     * @var testObjectRef
     */
    public $testObjectRef;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'includeOverviewMetrics' => 'IncludeOverviewMetrics',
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
        if (null !== $this->includeOverviewMetrics) {
            $res['IncludeOverviewMetrics'] = $this->includeOverviewMetrics;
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
        if (isset($map['IncludeOverviewMetrics'])) {
            $model->includeOverviewMetrics = $map['IncludeOverviewMetrics'];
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
