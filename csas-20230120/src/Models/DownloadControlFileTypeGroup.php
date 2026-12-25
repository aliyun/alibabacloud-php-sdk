<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlFileTypeGroup extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var int
     */
    public $count;

    /**
     * @var DownloadControlFileType[]
     */
    public $model;
    protected $_name = [
        'category' => 'Category',
        'count' => 'Count',
        'model' => 'Model',
    ];

    public function validate()
    {
        if (\is_array($this->model)) {
            Model::validateArray($this->model);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->count) {
            $res['Count'] = $this->count;
        }

        if (null !== $this->model) {
            if (\is_array($this->model)) {
                $res['Model'] = [];
                $n1 = 0;
                foreach ($this->model as $item1) {
                    $res['Model'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['Count'])) {
            $model->count = $map['Count'];
        }

        if (isset($map['Model'])) {
            if (!empty($map['Model'])) {
                $model->model = [];
                $n1 = 0;
                foreach ($map['Model'] as $item1) {
                    $model->model[$n1] = DownloadControlFileType::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
