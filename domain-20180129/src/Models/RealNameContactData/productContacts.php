<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData;

use AlibabaCloud\Dara\Model;

class productContacts extends Model
{
    /**
     * @var mixed[]
     */
    public $extensions;

    /**
     * @var string
     */
    public $productId;

    /**
     * @var string
     */
    public $suffix;
    protected $_name = [
        'extensions' => 'Extensions',
        'productId' => 'ProductId',
        'suffix' => 'Suffix',
    ];

    public function validate()
    {
        if (\is_array($this->extensions)) {
            Model::validateArray($this->extensions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->extensions) {
            if (\is_array($this->extensions)) {
                $res['Extensions'] = [];
                foreach ($this->extensions as $key1 => $value1) {
                    $res['Extensions'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->productId) {
            $res['ProductId'] = $this->productId;
        }

        if (null !== $this->suffix) {
            $res['Suffix'] = $this->suffix;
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
        if (isset($map['Extensions'])) {
            if (!empty($map['Extensions'])) {
                $model->extensions = [];
                foreach ($map['Extensions'] as $key1 => $value1) {
                    $model->extensions[$key1] = $value1;
                }
            }
        }

        if (isset($map['ProductId'])) {
            $model->productId = $map['ProductId'];
        }

        if (isset($map['Suffix'])) {
            $model->suffix = $map['Suffix'];
        }

        return $model;
    }
}
