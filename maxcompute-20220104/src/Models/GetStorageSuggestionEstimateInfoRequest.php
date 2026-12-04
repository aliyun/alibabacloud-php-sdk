<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetStorageSuggestionEstimateInfoRequest extends Model
{
    /**
     * @var bool
     */
    public $ascOrder;

    /**
     * @var int
     */
    public $dayToLongTerm;

    /**
     * @var int
     */
    public $dayToLowFrequency;

    /**
     * @var string
     */
    public $orderColumn;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $partition;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $schema;

    /**
     * @var string
     */
    public $suggestType;

    /**
     * @var string
     */
    public $table;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'ascOrder' => 'ascOrder',
        'dayToLongTerm' => 'dayToLongTerm',
        'dayToLowFrequency' => 'dayToLowFrequency',
        'orderColumn' => 'orderColumn',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'partition' => 'partition',
        'region' => 'region',
        'schema' => 'schema',
        'suggestType' => 'suggestType',
        'table' => 'table',
        'tenantId' => 'tenantId',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ascOrder) {
            $res['ascOrder'] = $this->ascOrder;
        }

        if (null !== $this->dayToLongTerm) {
            $res['dayToLongTerm'] = $this->dayToLongTerm;
        }

        if (null !== $this->dayToLowFrequency) {
            $res['dayToLowFrequency'] = $this->dayToLowFrequency;
        }

        if (null !== $this->orderColumn) {
            $res['orderColumn'] = $this->orderColumn;
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->partition) {
            $res['partition'] = $this->partition;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
        }

        if (null !== $this->suggestType) {
            $res['suggestType'] = $this->suggestType;
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['ascOrder'])) {
            $model->ascOrder = $map['ascOrder'];
        }

        if (isset($map['dayToLongTerm'])) {
            $model->dayToLongTerm = $map['dayToLongTerm'];
        }

        if (isset($map['dayToLowFrequency'])) {
            $model->dayToLowFrequency = $map['dayToLowFrequency'];
        }

        if (isset($map['orderColumn'])) {
            $model->orderColumn = $map['orderColumn'];
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['partition'])) {
            $model->partition = $map['partition'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        if (isset($map['suggestType'])) {
            $model->suggestType = $map['suggestType'];
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
