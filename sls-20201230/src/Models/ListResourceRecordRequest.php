<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class ListResourceRecordRequest extends Model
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
    public $offset;

    /**
     * @var string
     */
    public $search;

    /**
     * @var int
     */
    public $size;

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
        'offset' => 'offset',
        'search' => 'search',
        'size' => 'size',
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

        if (null !== $this->offset) {
            $res['offset'] = $this->offset;
        }

        if (null !== $this->search) {
            $res['search'] = $this->search;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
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

        if (isset($map['offset'])) {
            $model->offset = $map['offset'];
        }

        if (isset($map['search'])) {
            $model->search = $map['search'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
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
