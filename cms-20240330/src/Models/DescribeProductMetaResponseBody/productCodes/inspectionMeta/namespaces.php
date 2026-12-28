<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\inspectionMeta;

use AlibabaCloud\Dara\Model;

class namespaces extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string[]
     */
    public $entityTypes;

    /**
     * @var string
     */
    public $namespace;

    /**
     * @var string
     */
    public $productCode;
    protected $_name = [
        'category' => 'category',
        'displayName' => 'displayName',
        'entityTypes' => 'entityTypes',
        'namespace' => 'namespace',
        'productCode' => 'productCode',
    ];

    public function validate()
    {
        if (\is_array($this->entityTypes)) {
            Model::validateArray($this->entityTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['category'] = $this->category;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->entityTypes) {
            if (\is_array($this->entityTypes)) {
                $res['entityTypes'] = [];
                $n1 = 0;
                foreach ($this->entityTypes as $item1) {
                    $res['entityTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
        }

        if (null !== $this->productCode) {
            $res['productCode'] = $this->productCode;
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
        if (isset($map['category'])) {
            $model->category = $map['category'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['entityTypes'])) {
            if (!empty($map['entityTypes'])) {
                $model->entityTypes = [];
                $n1 = 0;
                foreach ($map['entityTypes'] as $item1) {
                    $model->entityTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        if (isset($map['productCode'])) {
            $model->productCode = $map['productCode'];
        }

        return $model;
    }
}
