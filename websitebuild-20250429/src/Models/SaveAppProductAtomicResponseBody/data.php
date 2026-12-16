<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppProductAtomicResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $created;

    /**
     * @var mixed[]
     */
    public $product;

    /**
     * @var mixed[][]
     */
    public $productCategoryLinks;

    /**
     * @var mixed[][]
     */
    public $productSkus;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'created' => 'Created',
        'product' => 'Product',
        'productCategoryLinks' => 'ProductCategoryLinks',
        'productSkus' => 'ProductSkus',
        'revision' => 'Revision',
    ];

    public function validate()
    {
        if (\is_array($this->product)) {
            Model::validateArray($this->product);
        }
        if (\is_array($this->productCategoryLinks)) {
            Model::validateArray($this->productCategoryLinks);
        }
        if (\is_array($this->productSkus)) {
            Model::validateArray($this->productSkus);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->created) {
            $res['Created'] = $this->created;
        }

        if (null !== $this->product) {
            if (\is_array($this->product)) {
                $res['Product'] = [];
                foreach ($this->product as $key1 => $value1) {
                    $res['Product'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->productCategoryLinks) {
            if (\is_array($this->productCategoryLinks)) {
                $res['ProductCategoryLinks'] = [];
                $n1 = 0;
                foreach ($this->productCategoryLinks as $item1) {
                    if (\is_array($item1)) {
                        $res['ProductCategoryLinks'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['ProductCategoryLinks'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->productSkus) {
            if (\is_array($this->productSkus)) {
                $res['ProductSkus'] = [];
                $n1 = 0;
                foreach ($this->productSkus as $item1) {
                    if (\is_array($item1)) {
                        $res['ProductSkus'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['ProductSkus'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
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
        if (isset($map['Created'])) {
            $model->created = $map['Created'];
        }

        if (isset($map['Product'])) {
            if (!empty($map['Product'])) {
                $model->product = [];
                foreach ($map['Product'] as $key1 => $value1) {
                    $model->product[$key1] = $value1;
                }
            }
        }

        if (isset($map['ProductCategoryLinks'])) {
            if (!empty($map['ProductCategoryLinks'])) {
                $model->productCategoryLinks = [];
                $n1 = 0;
                foreach ($map['ProductCategoryLinks'] as $item1) {
                    if (!empty($item1)) {
                        $model->productCategoryLinks[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->productCategoryLinks[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['ProductSkus'])) {
            if (!empty($map['ProductSkus'])) {
                $model->productSkus = [];
                $n1 = 0;
                foreach ($map['ProductSkus'] as $item1) {
                    if (!empty($item1)) {
                        $model->productSkus[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->productSkus[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        return $model;
    }
}
