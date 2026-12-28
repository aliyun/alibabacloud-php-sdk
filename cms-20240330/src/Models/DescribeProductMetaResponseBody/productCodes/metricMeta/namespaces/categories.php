<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\metricMeta\namespaces;

use AlibabaCloud\Dara\Model;

class categories extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string[]
     */
    public $entityTypes;
    protected $_name = [
        'category' => 'category',
        'description' => 'description',
        'entityTypes' => 'entityTypes',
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

        if (null !== $this->description) {
            $res['description'] = $this->description;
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

        if (isset($map['description'])) {
            $model->description = $map['description'];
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

        return $model;
    }
}
