<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class ListNextResourceRecordRequest extends Model
{
    /**
     * @var string
     */
    public $ids;

    /**
     * @var bool
     */
    public $includeSystemRecords;

    /**
     * @var bool
     */
    public $jsonFilterAcc;

    /**
     * @var string
     */
    public $jsonPath;

    /**
     * @var string
     */
    public $jsonPathValue;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var bool
     */
    public $reverse;

    /**
     * @var string
     */
    public $search;

    /**
     * @var string
     */
    public $sjson;

    /**
     * @var string
     */
    public $tag;
    protected $_name = [
        'ids' => 'ids',
        'includeSystemRecords' => 'includeSystemRecords',
        'jsonFilterAcc' => 'jsonFilterAcc',
        'jsonPath' => 'jsonPath',
        'jsonPathValue' => 'jsonPathValue',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'reverse' => 'reverse',
        'search' => 'search',
        'sjson' => 'sjson',
        'tag' => 'tag',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ids) {
            $res['ids'] = $this->ids;
        }

        if (null !== $this->includeSystemRecords) {
            $res['includeSystemRecords'] = $this->includeSystemRecords;
        }

        if (null !== $this->jsonFilterAcc) {
            $res['jsonFilterAcc'] = $this->jsonFilterAcc;
        }

        if (null !== $this->jsonPath) {
            $res['jsonPath'] = $this->jsonPath;
        }

        if (null !== $this->jsonPathValue) {
            $res['jsonPathValue'] = $this->jsonPathValue;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->reverse) {
            $res['reverse'] = $this->reverse;
        }

        if (null !== $this->search) {
            $res['search'] = $this->search;
        }

        if (null !== $this->sjson) {
            $res['sjson'] = $this->sjson;
        }

        if (null !== $this->tag) {
            $res['tag'] = $this->tag;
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
        if (isset($map['ids'])) {
            $model->ids = $map['ids'];
        }

        if (isset($map['includeSystemRecords'])) {
            $model->includeSystemRecords = $map['includeSystemRecords'];
        }

        if (isset($map['jsonFilterAcc'])) {
            $model->jsonFilterAcc = $map['jsonFilterAcc'];
        }

        if (isset($map['jsonPath'])) {
            $model->jsonPath = $map['jsonPath'];
        }

        if (isset($map['jsonPathValue'])) {
            $model->jsonPathValue = $map['jsonPathValue'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['reverse'])) {
            $model->reverse = $map['reverse'];
        }

        if (isset($map['search'])) {
            $model->search = $map['search'];
        }

        if (isset($map['sjson'])) {
            $model->sjson = $map['sjson'];
        }

        if (isset($map['tag'])) {
            $model->tag = $map['tag'];
        }

        return $model;
    }
}
