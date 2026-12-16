<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeBinarySecurityPolicyResponseBody;

use AlibabaCloud\Dara\Model;

class binarySecurityPolicy extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string[]
     */
    public $namespaces;

    /**
     * @var mixed[]
     */
    public $policy;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'name' => 'Name',
        'namespaces' => 'Namespaces',
        'policy' => 'Policy',
        'remark' => 'Remark',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->namespaces)) {
            Model::validateArray($this->namespaces);
        }
        if (\is_array($this->policy)) {
            Model::validateArray($this->policy);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->namespaces) {
            if (\is_array($this->namespaces)) {
                $res['Namespaces'] = [];
                $n1 = 0;
                foreach ($this->namespaces as $item1) {
                    $res['Namespaces'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->policy) {
            if (\is_array($this->policy)) {
                $res['Policy'] = [];
                foreach ($this->policy as $key1 => $value1) {
                    $res['Policy'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Namespaces'])) {
            if (!empty($map['Namespaces'])) {
                $model->namespaces = [];
                $n1 = 0;
                foreach ($map['Namespaces'] as $item1) {
                    $model->namespaces[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Policy'])) {
            if (!empty($map['Policy'])) {
                $model->policy = [];
                foreach ($map['Policy'] as $key1 => $value1) {
                    $model->policy[$key1] = $value1;
                }
            }
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
