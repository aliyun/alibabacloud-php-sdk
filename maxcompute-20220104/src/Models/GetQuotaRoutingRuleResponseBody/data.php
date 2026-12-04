<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaRoutingRuleResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int[]
     */
    public $priorityRange;

    /**
     * @var string[]
     */
    public $productIdList;

    /**
     * @var string[]
     */
    public $projectList;

    /**
     * @var string[]
     */
    public $settings;

    /**
     * @var string[]
     */
    public $typeList;

    /**
     * @var string[]
     */
    public $userList;
    protected $_name = [
        'mode' => 'mode',
        'name' => 'name',
        'priorityRange' => 'priorityRange',
        'productIdList' => 'productIdList',
        'projectList' => 'projectList',
        'settings' => 'settings',
        'typeList' => 'typeList',
        'userList' => 'userList',
    ];

    public function validate()
    {
        if (\is_array($this->priorityRange)) {
            Model::validateArray($this->priorityRange);
        }
        if (\is_array($this->productIdList)) {
            Model::validateArray($this->productIdList);
        }
        if (\is_array($this->projectList)) {
            Model::validateArray($this->projectList);
        }
        if (\is_array($this->settings)) {
            Model::validateArray($this->settings);
        }
        if (\is_array($this->typeList)) {
            Model::validateArray($this->typeList);
        }
        if (\is_array($this->userList)) {
            Model::validateArray($this->userList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->priorityRange) {
            if (\is_array($this->priorityRange)) {
                $res['priorityRange'] = [];
                $n1 = 0;
                foreach ($this->priorityRange as $item1) {
                    $res['priorityRange'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->productIdList) {
            if (\is_array($this->productIdList)) {
                $res['productIdList'] = [];
                $n1 = 0;
                foreach ($this->productIdList as $item1) {
                    $res['productIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->projectList) {
            if (\is_array($this->projectList)) {
                $res['projectList'] = [];
                $n1 = 0;
                foreach ($this->projectList as $item1) {
                    $res['projectList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->settings) {
            if (\is_array($this->settings)) {
                $res['settings'] = [];
                foreach ($this->settings as $key1 => $value1) {
                    $res['settings'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->typeList) {
            if (\is_array($this->typeList)) {
                $res['typeList'] = [];
                $n1 = 0;
                foreach ($this->typeList as $item1) {
                    $res['typeList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->userList) {
            if (\is_array($this->userList)) {
                $res['userList'] = [];
                $n1 = 0;
                foreach ($this->userList as $item1) {
                    $res['userList'][$n1] = $item1;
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
        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['priorityRange'])) {
            if (!empty($map['priorityRange'])) {
                $model->priorityRange = [];
                $n1 = 0;
                foreach ($map['priorityRange'] as $item1) {
                    $model->priorityRange[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['productIdList'])) {
            if (!empty($map['productIdList'])) {
                $model->productIdList = [];
                $n1 = 0;
                foreach ($map['productIdList'] as $item1) {
                    $model->productIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['projectList'])) {
            if (!empty($map['projectList'])) {
                $model->projectList = [];
                $n1 = 0;
                foreach ($map['projectList'] as $item1) {
                    $model->projectList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['settings'])) {
            if (!empty($map['settings'])) {
                $model->settings = [];
                foreach ($map['settings'] as $key1 => $value1) {
                    $model->settings[$key1] = $value1;
                }
            }
        }

        if (isset($map['typeList'])) {
            if (!empty($map['typeList'])) {
                $model->typeList = [];
                $n1 = 0;
                foreach ($map['typeList'] as $item1) {
                    $model->typeList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['userList'])) {
            if (!empty($map['userList'])) {
                $model->userList = [];
                $n1 = 0;
                foreach ($map['userList'] as $item1) {
                    $model->userList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
