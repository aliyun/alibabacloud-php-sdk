<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationJobInfoResponseBody\data;

use AlibabaCloud\Dara\Model;

class mvRecommendationJobInfoList extends Model
{
    /**
     * @var int
     */
    public $executeSeconds;

    /**
     * @var string
     */
    public $extNodeId;

    /**
     * @var string
     */
    public $extTaskId;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $instId;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $startTime;
    protected $_name = [
        'executeSeconds' => 'executeSeconds',
        'extNodeId' => 'extNodeId',
        'extTaskId' => 'extTaskId',
        'id' => 'id',
        'instId' => 'instId',
        'owner' => 'owner',
        'project' => 'project',
        'query' => 'query',
        'startTime' => 'startTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->executeSeconds) {
            $res['executeSeconds'] = $this->executeSeconds;
        }

        if (null !== $this->extNodeId) {
            $res['extNodeId'] = $this->extNodeId;
        }

        if (null !== $this->extTaskId) {
            $res['extTaskId'] = $this->extTaskId;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->instId) {
            $res['instId'] = $this->instId;
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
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
        if (isset($map['executeSeconds'])) {
            $model->executeSeconds = $map['executeSeconds'];
        }

        if (isset($map['extNodeId'])) {
            $model->extNodeId = $map['extNodeId'];
        }

        if (isset($map['extTaskId'])) {
            $model->extTaskId = $map['extTaskId'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['instId'])) {
            $model->instId = $map['instId'];
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        return $model;
    }
}
