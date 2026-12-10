<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class GetTestObjectShrinkRequest extends Model
{
    /**
     * @var bool
     */
    public $includeOverviewMetrics;

    /**
     * @var string
     */
    public $testObjectRefShrink;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'includeOverviewMetrics' => 'IncludeOverviewMetrics',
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
        if (null !== $this->includeOverviewMetrics) {
            $res['IncludeOverviewMetrics'] = $this->includeOverviewMetrics;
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
        if (isset($map['IncludeOverviewMetrics'])) {
            $model->includeOverviewMetrics = $map['IncludeOverviewMetrics'];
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
