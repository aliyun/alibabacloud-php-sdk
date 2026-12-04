<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateInfoResponseBody\data;

use AlibabaCloud\Dara\Model;

class storageSuggestionInfoList extends Model
{
    /**
     * @var int
     */
    public $createTime;

    /**
     * @var float
     */
    public $inputAmountCostPrice;

    /**
     * @var float
     */
    public $inputAmountPrice;

    /**
     * @var float
     */
    public $inputAmountSuggestedPrice;

    /**
     * @var int
     */
    public $lastAccessTime;

    /**
     * @var string
     */
    public $partition;

    /**
     * @var float
     */
    public $price;

    /**
     * @var string
     */
    public $priceUnit;

    /**
     * @var string
     */
    public $project;

    /**
     * @var float
     */
    public $savedPrice;

    /**
     * @var string
     */
    public $schema;

    /**
     * @var float
     */
    public $size;

    /**
     * @var float
     */
    public $suggestedPrice;

    /**
     * @var string
     */
    public $suggestedType;

    /**
     * @var string
     */
    public $table;

    /**
     * @var int
     */
    public $totalFrequency;

    /**
     * @var float
     */
    public $totalInputAmount;

    /**
     * @var string
     */
    public $totalInputAmountUnit;

    /**
     * @var float
     */
    public $totalSavedPrice;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $unit;
    protected $_name = [
        'createTime' => 'createTime',
        'inputAmountCostPrice' => 'inputAmountCostPrice',
        'inputAmountPrice' => 'inputAmountPrice',
        'inputAmountSuggestedPrice' => 'inputAmountSuggestedPrice',
        'lastAccessTime' => 'lastAccessTime',
        'partition' => 'partition',
        'price' => 'price',
        'priceUnit' => 'priceUnit',
        'project' => 'project',
        'savedPrice' => 'savedPrice',
        'schema' => 'schema',
        'size' => 'size',
        'suggestedPrice' => 'suggestedPrice',
        'suggestedType' => 'suggestedType',
        'table' => 'table',
        'totalFrequency' => 'totalFrequency',
        'totalInputAmount' => 'totalInputAmount',
        'totalInputAmountUnit' => 'totalInputAmountUnit',
        'totalSavedPrice' => 'totalSavedPrice',
        'type' => 'type',
        'unit' => 'unit',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->inputAmountCostPrice) {
            $res['inputAmountCostPrice'] = $this->inputAmountCostPrice;
        }

        if (null !== $this->inputAmountPrice) {
            $res['inputAmountPrice'] = $this->inputAmountPrice;
        }

        if (null !== $this->inputAmountSuggestedPrice) {
            $res['inputAmountSuggestedPrice'] = $this->inputAmountSuggestedPrice;
        }

        if (null !== $this->lastAccessTime) {
            $res['lastAccessTime'] = $this->lastAccessTime;
        }

        if (null !== $this->partition) {
            $res['partition'] = $this->partition;
        }

        if (null !== $this->price) {
            $res['price'] = $this->price;
        }

        if (null !== $this->priceUnit) {
            $res['priceUnit'] = $this->priceUnit;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->savedPrice) {
            $res['savedPrice'] = $this->savedPrice;
        }

        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->suggestedPrice) {
            $res['suggestedPrice'] = $this->suggestedPrice;
        }

        if (null !== $this->suggestedType) {
            $res['suggestedType'] = $this->suggestedType;
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
        }

        if (null !== $this->totalFrequency) {
            $res['totalFrequency'] = $this->totalFrequency;
        }

        if (null !== $this->totalInputAmount) {
            $res['totalInputAmount'] = $this->totalInputAmount;
        }

        if (null !== $this->totalInputAmountUnit) {
            $res['totalInputAmountUnit'] = $this->totalInputAmountUnit;
        }

        if (null !== $this->totalSavedPrice) {
            $res['totalSavedPrice'] = $this->totalSavedPrice;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->unit) {
            $res['unit'] = $this->unit;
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
        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['inputAmountCostPrice'])) {
            $model->inputAmountCostPrice = $map['inputAmountCostPrice'];
        }

        if (isset($map['inputAmountPrice'])) {
            $model->inputAmountPrice = $map['inputAmountPrice'];
        }

        if (isset($map['inputAmountSuggestedPrice'])) {
            $model->inputAmountSuggestedPrice = $map['inputAmountSuggestedPrice'];
        }

        if (isset($map['lastAccessTime'])) {
            $model->lastAccessTime = $map['lastAccessTime'];
        }

        if (isset($map['partition'])) {
            $model->partition = $map['partition'];
        }

        if (isset($map['price'])) {
            $model->price = $map['price'];
        }

        if (isset($map['priceUnit'])) {
            $model->priceUnit = $map['priceUnit'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['savedPrice'])) {
            $model->savedPrice = $map['savedPrice'];
        }

        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['suggestedPrice'])) {
            $model->suggestedPrice = $map['suggestedPrice'];
        }

        if (isset($map['suggestedType'])) {
            $model->suggestedType = $map['suggestedType'];
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        if (isset($map['totalFrequency'])) {
            $model->totalFrequency = $map['totalFrequency'];
        }

        if (isset($map['totalInputAmount'])) {
            $model->totalInputAmount = $map['totalInputAmount'];
        }

        if (isset($map['totalInputAmountUnit'])) {
            $model->totalInputAmountUnit = $map['totalInputAmountUnit'];
        }

        if (isset($map['totalSavedPrice'])) {
            $model->totalSavedPrice = $map['totalSavedPrice'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['unit'])) {
            $model->unit = $map['unit'];
        }

        return $model;
    }
}
