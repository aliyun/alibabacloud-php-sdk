<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionJobInfoResponseBody\data;

use AlibabaCloud\Dara\Model;

class autoClusterJobList extends Model
{
    /**
     * @var string
     */
    public $extNodeId;

    /**
     * @var string
     */
    public $instId;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $project;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedShuffle;

    /**
     * @var float
     */
    public $savedTime;

    /**
     * @var string
     */
    public $signature;
    protected $_name = [
        'extNodeId' => 'extNodeId',
        'instId' => 'instId',
        'priority' => 'priority',
        'project' => 'project',
        'savedCu' => 'savedCu',
        'savedShuffle' => 'savedShuffle',
        'savedTime' => 'savedTime',
        'signature' => 'signature',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->extNodeId) {
            $res['extNodeId'] = $this->extNodeId;
        }

        if (null !== $this->instId) {
            $res['instId'] = $this->instId;
        }

        if (null !== $this->priority) {
            $res['priority'] = $this->priority;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedShuffle) {
            $res['savedShuffle'] = $this->savedShuffle;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->signature) {
            $res['signature'] = $this->signature;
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
        if (isset($map['extNodeId'])) {
            $model->extNodeId = $map['extNodeId'];
        }

        if (isset($map['instId'])) {
            $model->instId = $map['instId'];
        }

        if (isset($map['priority'])) {
            $model->priority = $map['priority'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedShuffle'])) {
            $model->savedShuffle = $map['savedShuffle'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['signature'])) {
            $model->signature = $map['signature'];
        }

        return $model;
    }
}
