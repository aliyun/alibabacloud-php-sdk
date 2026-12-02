<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class DescribeThirdAppsRequest extends Model
{
    /**
     * @var string[]
     */
    public $appKeys;

    /**
     * @var string
     */
    public $businessChannel;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;
    protected $_name = [
        'appKeys' => 'AppKeys',
        'businessChannel' => 'BusinessChannel',
        'name' => 'Name',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
    ];

    public function validate()
    {
        if (\is_array($this->appKeys)) {
            Model::validateArray($this->appKeys);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appKeys) {
            if (\is_array($this->appKeys)) {
                $res['AppKeys'] = [];
                $n1 = 0;
                foreach ($this->appKeys as $item1) {
                    $res['AppKeys'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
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
        if (isset($map['AppKeys'])) {
            if (!empty($map['AppKeys'])) {
                $model->appKeys = [];
                $n1 = 0;
                foreach ($map['AppKeys'] as $item1) {
                    $model->appKeys[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        return $model;
    }
}
