<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Workorder\V20210510\Models\ListProductsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListProductsResponseBody\data\roots;

class data extends Model
{
    /**
     * @var int
     */
    public $orderNumber;

    /**
     * @var roots[]
     */
    public $roots;

    /**
     * @var int
     */
    public $topCategoryId;

    /**
     * @var string
     */
    public $topCategoryName;
    protected $_name = [
        'orderNumber' => 'OrderNumber',
        'roots' => 'Roots',
        'topCategoryId' => 'TopCategoryId',
        'topCategoryName' => 'TopCategoryName',
    ];

    public function validate()
    {
        if (\is_array($this->roots)) {
            Model::validateArray($this->roots);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->orderNumber) {
            $res['OrderNumber'] = $this->orderNumber;
        }

        if (null !== $this->roots) {
            if (\is_array($this->roots)) {
                $res['Roots'] = [];
                $n1 = 0;
                foreach ($this->roots as $item1) {
                    $res['Roots'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->topCategoryId) {
            $res['TopCategoryId'] = $this->topCategoryId;
        }

        if (null !== $this->topCategoryName) {
            $res['TopCategoryName'] = $this->topCategoryName;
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
        if (isset($map['OrderNumber'])) {
            $model->orderNumber = $map['OrderNumber'];
        }

        if (isset($map['Roots'])) {
            if (!empty($map['Roots'])) {
                $model->roots = [];
                $n1 = 0;
                foreach ($map['Roots'] as $item1) {
                    $model->roots[$n1] = roots::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TopCategoryId'])) {
            $model->topCategoryId = $map['TopCategoryId'];
        }

        if (isset($map['TopCategoryName'])) {
            $model->topCategoryName = $map['TopCategoryName'];
        }

        return $model;
    }
}
