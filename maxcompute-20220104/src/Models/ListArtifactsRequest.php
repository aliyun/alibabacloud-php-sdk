<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListArtifactsRequest extends Model
{
    /**
     * @var bool
     */
    public $archived;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var bool
     */
    public $managedOnly;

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
    public $reportPath;

    /**
     * @var string
     */
    public $search;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'archived' => 'archived',
        'conversationId' => 'conversationId',
        'managedOnly' => 'managedOnly',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'reportPath' => 'reportPath',
        'search' => 'search',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archived) {
            $res['archived'] = $this->archived;
        }

        if (null !== $this->conversationId) {
            $res['conversationId'] = $this->conversationId;
        }

        if (null !== $this->managedOnly) {
            $res['managedOnly'] = $this->managedOnly;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->reportPath) {
            $res['reportPath'] = $this->reportPath;
        }

        if (null !== $this->search) {
            $res['search'] = $this->search;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['archived'])) {
            $model->archived = $map['archived'];
        }

        if (isset($map['conversationId'])) {
            $model->conversationId = $map['conversationId'];
        }

        if (isset($map['managedOnly'])) {
            $model->managedOnly = $map['managedOnly'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['reportPath'])) {
            $model->reportPath = $map['reportPath'];
        }

        if (isset($map['search'])) {
            $model->search = $map['search'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
