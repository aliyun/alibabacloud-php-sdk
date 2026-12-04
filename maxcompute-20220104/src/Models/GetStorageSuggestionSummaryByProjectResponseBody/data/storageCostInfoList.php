<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionSummaryByProjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class storageCostInfoList extends Model
{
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
     * @var float
     */
    public $size;

    /**
     * @var float
     */
    public $suggestedPrice;

    /**
     * @var float
     */
    public $suggestedSize;

    /**
     * @var string
     */
    public $suggestedUnit;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $unit;
    protected $_name = [
        'price' => 'price',
        'priceUnit' => 'priceUnit',
        'project' => 'project',
        'savedPrice' => 'savedPrice',
        'size' => 'size',
        'suggestedPrice' => 'suggestedPrice',
        'suggestedSize' => 'suggestedSize',
        'suggestedUnit' => 'suggestedUnit',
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

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->suggestedPrice) {
            $res['suggestedPrice'] = $this->suggestedPrice;
        }

        if (null !== $this->suggestedSize) {
            $res['suggestedSize'] = $this->suggestedSize;
        }

        if (null !== $this->suggestedUnit) {
            $res['suggestedUnit'] = $this->suggestedUnit;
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

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['suggestedPrice'])) {
            $model->suggestedPrice = $map['suggestedPrice'];
        }

        if (isset($map['suggestedSize'])) {
            $model->suggestedSize = $map['suggestedSize'];
        }

        if (isset($map['suggestedUnit'])) {
            $model->suggestedUnit = $map['suggestedUnit'];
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
