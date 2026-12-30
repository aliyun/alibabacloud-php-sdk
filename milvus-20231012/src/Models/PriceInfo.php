<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Milvus\V20231012\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Milvus\V20231012\Models\PriceInfo\maxPriceModules;
use AlibabaCloud\SDK\Milvus\V20231012\Models\PriceInfo\priceModules;
use AlibabaCloud\SDK\Milvus\V20231012\Models\PriceInfo\rules;

class PriceInfo extends Model
{
    /**
     * @var string
     */
    public $currency;

    /**
     * @var string
     */
    public $discountAmount;

    /**
     * @var int
     */
    public $maxCu;

    /**
     * @var string
     */
    public $maxDiscountAmount;

    /**
     * @var string
     */
    public $maxOriginalAmount;

    /**
     * @var maxPriceModules[]
     */
    public $maxPriceModules;

    /**
     * @var string
     */
    public $maxTaxAmount;

    /**
     * @var string
     */
    public $maxTradeAmount;

    /**
     * @var int
     */
    public $minCu;

    /**
     * @var PromotionInfo[]
     */
    public $optionalPromotions;

    /**
     * @var string
     */
    public $originalAmount;

    /**
     * @var priceModules[]
     */
    public $priceModules;

    /**
     * @var string
     */
    public $resizeDirection;

    /**
     * @var string[]
     */
    public $resizeItems;

    /**
     * @var string
     */
    public $resizePreviewId;

    /**
     * @var rules[]
     */
    public $rules;

    /**
     * @var string
     */
    public $taxAmount;

    /**
     * @var string
     */
    public $tradeAmount;
    protected $_name = [
        'currency' => 'currency',
        'discountAmount' => 'discountAmount',
        'maxCu' => 'maxCu',
        'maxDiscountAmount' => 'maxDiscountAmount',
        'maxOriginalAmount' => 'maxOriginalAmount',
        'maxPriceModules' => 'maxPriceModules',
        'maxTaxAmount' => 'maxTaxAmount',
        'maxTradeAmount' => 'maxTradeAmount',
        'minCu' => 'minCu',
        'optionalPromotions' => 'optionalPromotions',
        'originalAmount' => 'originalAmount',
        'priceModules' => 'priceModules',
        'resizeDirection' => 'resizeDirection',
        'resizeItems' => 'resizeItems',
        'resizePreviewId' => 'resizePreviewId',
        'rules' => 'rules',
        'taxAmount' => 'taxAmount',
        'tradeAmount' => 'tradeAmount',
    ];

    public function validate()
    {
        if (\is_array($this->maxPriceModules)) {
            Model::validateArray($this->maxPriceModules);
        }
        if (\is_array($this->optionalPromotions)) {
            Model::validateArray($this->optionalPromotions);
        }
        if (\is_array($this->priceModules)) {
            Model::validateArray($this->priceModules);
        }
        if (\is_array($this->resizeItems)) {
            Model::validateArray($this->resizeItems);
        }
        if (\is_array($this->rules)) {
            Model::validateArray($this->rules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->discountAmount) {
            $res['discountAmount'] = $this->discountAmount;
        }

        if (null !== $this->maxCu) {
            $res['maxCu'] = $this->maxCu;
        }

        if (null !== $this->maxDiscountAmount) {
            $res['maxDiscountAmount'] = $this->maxDiscountAmount;
        }

        if (null !== $this->maxOriginalAmount) {
            $res['maxOriginalAmount'] = $this->maxOriginalAmount;
        }

        if (null !== $this->maxPriceModules) {
            if (\is_array($this->maxPriceModules)) {
                $res['maxPriceModules'] = [];
                $n1 = 0;
                foreach ($this->maxPriceModules as $item1) {
                    $res['maxPriceModules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxTaxAmount) {
            $res['maxTaxAmount'] = $this->maxTaxAmount;
        }

        if (null !== $this->maxTradeAmount) {
            $res['maxTradeAmount'] = $this->maxTradeAmount;
        }

        if (null !== $this->minCu) {
            $res['minCu'] = $this->minCu;
        }

        if (null !== $this->optionalPromotions) {
            if (\is_array($this->optionalPromotions)) {
                $res['optionalPromotions'] = [];
                $n1 = 0;
                foreach ($this->optionalPromotions as $item1) {
                    $res['optionalPromotions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->originalAmount) {
            $res['originalAmount'] = $this->originalAmount;
        }

        if (null !== $this->priceModules) {
            if (\is_array($this->priceModules)) {
                $res['priceModules'] = [];
                $n1 = 0;
                foreach ($this->priceModules as $item1) {
                    $res['priceModules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resizeDirection) {
            $res['resizeDirection'] = $this->resizeDirection;
        }

        if (null !== $this->resizeItems) {
            if (\is_array($this->resizeItems)) {
                $res['resizeItems'] = [];
                foreach ($this->resizeItems as $key1 => $value1) {
                    $res['resizeItems'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->resizePreviewId) {
            $res['resizePreviewId'] = $this->resizePreviewId;
        }

        if (null !== $this->rules) {
            if (\is_array($this->rules)) {
                $res['rules'] = [];
                $n1 = 0;
                foreach ($this->rules as $item1) {
                    $res['rules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taxAmount) {
            $res['taxAmount'] = $this->taxAmount;
        }

        if (null !== $this->tradeAmount) {
            $res['tradeAmount'] = $this->tradeAmount;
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
        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['discountAmount'])) {
            $model->discountAmount = $map['discountAmount'];
        }

        if (isset($map['maxCu'])) {
            $model->maxCu = $map['maxCu'];
        }

        if (isset($map['maxDiscountAmount'])) {
            $model->maxDiscountAmount = $map['maxDiscountAmount'];
        }

        if (isset($map['maxOriginalAmount'])) {
            $model->maxOriginalAmount = $map['maxOriginalAmount'];
        }

        if (isset($map['maxPriceModules'])) {
            if (!empty($map['maxPriceModules'])) {
                $model->maxPriceModules = [];
                $n1 = 0;
                foreach ($map['maxPriceModules'] as $item1) {
                    $model->maxPriceModules[$n1] = maxPriceModules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maxTaxAmount'])) {
            $model->maxTaxAmount = $map['maxTaxAmount'];
        }

        if (isset($map['maxTradeAmount'])) {
            $model->maxTradeAmount = $map['maxTradeAmount'];
        }

        if (isset($map['minCu'])) {
            $model->minCu = $map['minCu'];
        }

        if (isset($map['optionalPromotions'])) {
            if (!empty($map['optionalPromotions'])) {
                $model->optionalPromotions = [];
                $n1 = 0;
                foreach ($map['optionalPromotions'] as $item1) {
                    $model->optionalPromotions[$n1] = PromotionInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['originalAmount'])) {
            $model->originalAmount = $map['originalAmount'];
        }

        if (isset($map['priceModules'])) {
            if (!empty($map['priceModules'])) {
                $model->priceModules = [];
                $n1 = 0;
                foreach ($map['priceModules'] as $item1) {
                    $model->priceModules[$n1] = priceModules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['resizeDirection'])) {
            $model->resizeDirection = $map['resizeDirection'];
        }

        if (isset($map['resizeItems'])) {
            if (!empty($map['resizeItems'])) {
                $model->resizeItems = [];
                foreach ($map['resizeItems'] as $key1 => $value1) {
                    $model->resizeItems[$key1] = $value1;
                }
            }
        }

        if (isset($map['resizePreviewId'])) {
            $model->resizePreviewId = $map['resizePreviewId'];
        }

        if (isset($map['rules'])) {
            if (!empty($map['rules'])) {
                $model->rules = [];
                $n1 = 0;
                foreach ($map['rules'] as $item1) {
                    $model->rules[$n1] = rules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['taxAmount'])) {
            $model->taxAmount = $map['taxAmount'];
        }

        if (isset($map['tradeAmount'])) {
            $model->tradeAmount = $map['tradeAmount'];
        }

        return $model;
    }
}
